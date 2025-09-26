<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /** Show payment page */
    public function showPayment(Order $order)
    {
        $order->load(['items.menuItem', 'items.drink']);
        $totalPrice = $order->total_price;

        return view('cashier.payment', compact('order', 'totalPrice'));
    }

    /** Format phone number to 2547XXXXXXXX */
    private function formatPhone($phone)
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (preg_match('/^0(7|1)\d{8}$/', $phone)) {
            return '254' . substr($phone, 1);
        }
        if (preg_match('/^254(7|1)\d{8}$/', $phone)) {
            return $phone;
        }

        throw new \Exception('Invalid phone number format: ' . $phone);
    }

    /** Get access token from MPESA */
    private function getAccessToken()
    {
        $consumerKey = env('MPESA_CONSUMER_KEY');
        $consumerSecret = env('MPESA_CONSUMER_SECRET');

        if (!$consumerKey || !$consumerSecret) {
            throw new \Exception('MPESA consumer key or secret is not set in .env');
        }

        $env = env('MPESA_ENV', 'sandbox');
        $base = $env === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';

        $response = Http::withBasicAuth($consumerKey, $consumerSecret)
            ->get($base . '/oauth/v1/generate?grant_type=client_credentials');

        if (!$response->ok()) {
            throw new \Exception('Failed to get MPESA access token: ' . $response->body());
        }

        return $response->json()['access_token']
            ?? throw new \Exception('Access token missing from response');
    }

    /** Initiate STK Push */
    public function initiateStkPush(Request $request, Order $order)
    {
        try {
            $amount = intval($order->total_price);
            if ($amount <= 0) {
                return back()->with('error', 'Invalid payment amount.');
            }

            if (env('MPESA_ENV', 'sandbox') === 'sandbox' && $amount > 5000) {
                return back()->with('error', 'Sandbox only accepts amounts below 5000.');
            }

            $phone = $this->formatPhone($request->phone);

            $shortCode = env('MPESA_SHORTCODE');
            $passkey   = env('MPESA_PASSKEY');
            $timestamp = date('YmdHis');
            $password  = base64_encode($shortCode . $passkey . $timestamp);

            $token = $this->getAccessToken();

            $base = env('MPESA_ENV', 'sandbox') === 'production'
                ? 'https://api.safaricom.co.ke'
                : 'https://sandbox.safaricom.co.ke';

            $stkResponse = Http::withToken($token)->post(
                $base . '/mpesa/stkpush/v1/processrequest',
                [
                    "BusinessShortCode" => $shortCode,
                    "Password"          => $password,
                    "Timestamp"         => $timestamp,
                    "TransactionType"   => "CustomerPayBillOnline",
                    "Amount"            => $amount,
                    "PartyA"            => $phone,
                    "PartyB"            => $shortCode,
                    "PhoneNumber"       => $phone,
                    "CallBackURL"       => env('MPESA_CALLBACK_URL'),
                    "AccountReference"  => "Order-" . $order->id,
                    "TransactionDesc"   => "OrderPayment"
                ]
            );

            Log::info("📤 STK Response: " . $stkResponse->body());

            $response = $stkResponse->json();

            if (isset($response['ResponseCode']) && $response['ResponseCode'] == "0") {
                $order->update([
                    'checkout_request_id' => $response['CheckoutRequestID'],
                    'phone' => $phone,
                ]);
                return back()->with('success', 'STK push sent! Enter PIN on your phone to complete.');
            }

            $err = $response['errorMessage'] ?? ($response['ResponseDescription'] ?? 'Unknown');
            return back()->with('error', 'Failed to initiate STK push: ' . $err);

        } catch (\Throwable $e) {
            Log::error("❌ STK Push Error: " . $e->getMessage());
            return back()->with('error', 'Payment initiation failed: ' . $e->getMessage());
        }
    }

    /** ✅ STK Callback: Save to DB first, then return JSON */
    public function stkCallback(Request $request)
    {
        try {
            $data = $request->json()->all();
            Log::info("📩 STK Callback Raw", $data);

            if (!isset($data['Body']['stkCallback'])) {
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'No stkCallback found']);
            }

            $callback = $data['Body']['stkCallback'];

            // If failed
            if ($callback['ResultCode'] != 0) {
                Log::warning("❌ STK Failed", $callback);
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            // Extract metadata
            $items = collect($callback['CallbackMetadata']['Item'] ?? [])->pluck('Value', 'Name');

            $mpesaReceipt = $items['MpesaReceiptNumber'] ?? Str::random(8);
            $amountPaid   = $items['Amount'] ?? 0;
            $phone        = $items['PhoneNumber'] ?? null;
            $transDateStr = $items['TransactionDate'] ?? null;

            $paymentDate = $transDateStr
                ? \DateTime::createFromFormat('YmdHis', $transDateStr)->format('Y-m-d H:i:s')
                : now();

            // Find related order
            $order = Order::where('checkout_request_id', $callback['CheckoutRequestID'])->first();
            $customerName = $order?->customer_name ?? 'Unknown';

            DB::beginTransaction();

            // Save customer payment
            $customer = Customer::updateOrCreate(
                ['mpesa_receipt' => $mpesaReceipt],
                [
                    'name'         => $customerName,
                    'phone'        => $phone,
                    'amount'       => $amountPaid,
                    'payment_date' => $paymentDate,
                    'order_id'     => $order?->id,
                ]
            );

            if ($order) {
                $order->update(['status' => 'paid']);
            }

            DB::commit();

            Log::info("✅ Payment saved", [
                'order_id' => $order?->id,
                'receipt'  => $mpesaReceipt,
                'amount'   => $amountPaid,
                'phone'    => $phone,
            ]);

            // Only return AFTER saving
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Callback processed successfully']);

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("❌ Callback Error: " . $e->getMessage());
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Error handled']);
        }
    }
}
