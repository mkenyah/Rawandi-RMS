<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin_DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\CreateTablesController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\DrinkController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\chefCategoryController;

// CASHIER
use App\Http\Controllers\CashierDashboardController;
use App\Http\Controllers\Chef_DashboardController;
use App\Http\Controllers\ChefProductController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\CashierDrinksController;

use App\Http\Controllers\ChefMenuController;
 use App\Http\Controllers\ChefIngredientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CashierExpensesController;
use App\Http\Controllers\CashierChartController;



Route::get('/', [LoginController::class, 'showlogin_form'])->name('login');
Route::get('/login', [LoginController::class, 'showlogin_form'])->name('login.login_form');

Route::post('/login', [LoginController::class, 'login'])->name('login_form.submit');
Route::get('/orders/{id}/json', [CashierDashboardController::class, 'getOrder'])->name('orders.json');

Route::put('/orders/{order}', [CashierDashboardController::class, 'update'])->name('orders.update');

Route::get('/orders/{order}/json', [CashierDashboardController::class, 'showJson'])->name('orders.json');
Route::put('/orders/{order}', [CashierDashboardController::class, 'update'])->name('orders.update');
Route::prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/dashboard', [CashierDashboardController::class, 'index'])->name('dashboard');
    Route::get('/live-orders', [CashierDashboardController::class, 'liveOrders'])->name('liveOrders');
});








// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');


Route::get('/send-test-email', [MailController::class, 'sendTestEmail']);

// Admin dashboard
Route::get('/admin/dashboard', function () {
    return view('admin.admin_dashboard');
})->name('admin.admin_dashboard');

// Chef dashboard
Route::get('/chef/dashboard', function () {
    return view('chef.chef_dashboard');
})->name('chef.dashboard');

// Cashier dashboard
Route::get('/cashier/dashboard', function () {
    return view('cashier.cashier_dashboard');
})->name('cashier.cashier_dashboard');


Route::prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/dashboard', [CashierDashboardController::class, 'index'])->name('dashboard');
    Route::get('/live-orders', [CashierDashboardController::class, 'liveOrders'])->name('liveOrders');
});

// routes/web.php
Route::prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/live-orders', [App\Http\Controllers\CashierDashboardController::class, 'liveOrders'])
        ->name('liveOrders');
});



// Drinks index page



Route::prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/drinks', [CashierDrinksController::class, 'index'])->name('drinks');
});



// Admin Dashboard Route
Route::get('/admin/admin_dashboard', [Admin_DashboardController::class, 'admin_dashboard'])
    ->name('admin.admin_dashboard');

// Show the create user form
Route::get('/admin/create_users', [UserController::class, 'create'])
    ->name('admin.create_users');

Route::post('/admin/create_users', [UserController::class, 'store'])
    ->name('admin.store_users');

// Roles CRUD (no duplicates, RESTful)
Route::prefix('admin')->group(function () {
    Route::resource('roles', RoleController::class)->except(['show']);
});

// Create tables routes
Route::get('admin/create_tables', [CreateTablesController::class, 'create'])->name('tables.create');
Route::post('admin/create_tables', [CreateTablesController::class, 'store'])->name('tables.store');
Route::get('tables', [CreateTablesController::class, 'index'])->name('admin.tables.index');

Route::get('tables/{id}/edit', [CreateTablesController::class, 'edit'])->name('tables.edit');
    Route::put('tables/{id}', [CreateTablesController::class, 'update'])->name('tables.update');
    Route::delete('tables/{id}', [CreateTablesController::class, 'destroy'])->name('tables.destroy');


// Products routes
Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');
Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');
Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
Route::get('/products/{id}/edit', [ProductsController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductsController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');





Route::get('/categories/create', [CategoriesController::class, 'create'])->name('categories.create');
Route::get('/categories', [CategoriesController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store');
Route::get('/categories/{id}/edit', [CategoriesController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{id}', [CategoriesController::class, 'update'])->name('categories.update');
Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');







// Show ingredients table
Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients.index');

// Create ingredient
Route::get('/ingredients/create', [IngredientController::class, 'create'])->name('ingredients.create');
Route::post('/ingredients', [IngredientController::class, 'store'])->name('ingredients.store');

// Edit & Update ingredient
Route::get('/ingredients/{id}/edit', [IngredientController::class, 'edit'])->name('ingredients.edit');
Route::put('/ingredients/{id}', [IngredientController::class, 'update'])->name('ingredients.update');

// Delete ingredient
Route::delete('/ingredients/{id}', [IngredientController::class, 'destroy'])->name('ingredients.destroy');
Route::post('/chef/products/{id}/use', [ChefProductController::class, 'useProduct'])->name('chef.products.use');





// use App\Http\Controllers\MenuItemController;

// Menu Items CRUD
Route::get('/admin/menu-items', [MenuItemController::class, 'index'])->name('menu_items.index');
Route::get('/admin/menu-items/create', [MenuItemController::class, 'create'])->name('menu_items.create');
Route::post('/admin/menu-items', [MenuItemController::class, 'store'])->name('menu_items.store');
Route::get('/admin/menu-items/{id}/edit', [MenuItemController::class, 'edit'])->name('menu_items.edit');
Route::put('/admin/menu-items/{id}', [MenuItemController::class, 'update'])->name('menu_items.update');
Route::delete('/admin/menu-items/{id}', [MenuItemController::class, 'destroy'])->name('menu_items.destroy');






// Show all drinks
Route::get('/admin/drinks', [DrinkController::class, 'index'])->name('drinks.index');

// Show the form to create a new drink
Route::get('/admin/drinks/create', [DrinkController::class, 'create'])->name('drinks.create');

// Handle form submission to store the drink
Route::post('/admin/drinks', [DrinkController::class, 'store'])->name('drinks.store');

// Show the form to edit a drink
Route::get('/admin/drinks/{drink}/edit', [DrinkController::class, 'edit'])->name('drinks.edit');

// Handle update of a drink
Route::put('/admin/drinks/{drink}', [DrinkController::class, 'update'])->name('drinks.update');

// Delete a drink
Route::delete('/admin/drinks/{drink}', [DrinkController::class, 'destroy'])->name('drinks.destroy');





Route::prefix('expenses')->group(function () {
    Route::get('admin/list', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('admin/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('admin/create', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('admin/edit/{id}', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('admin/update/{id}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('admin/delete/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
});


Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');

// Show edit user form
Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');

// Update user
Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');

// Delete user
Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');


Route::get('/dashboard/top-products', [App\Http\Controllers\Admin_DashboardController::class, 'fetchTopProducts'])
    ->name('dashboard.topProducts');

Route::get('/admin/top-products', [App\Http\Controllers\Admin_DashboardController::class, 'getTopProducts']);
Route::get('/admin/monthly-recap', [Admin_DashboardController::class, 'getMonthlyRecap']);


// CASHIER ROUTES


// CASHIER ROUTES
// show the form (GET) — use this name in redirects: 'cashier.dashboard'
Route::get('/cashier/cashier_dashboard', [CashierDashboardController::class, 'index'])
    ->name('cashier.cashier_dashboard');

// form submit (POST)
Route::post('/cashier/cashier_dashboard', [CashierDashboardController::class, 'store'])
    ->name('orders.store');

    // show route (already referenced)
Route::get('/orders/{order}', [CashierDashboardController::class, 'show'])->name('orders.show');

// status update endpoint - POST for state change
Route::post('/orders/{order}/status', [CashierDashboardController::class, 'updateStatus'])
     ->name('orders.update_status');

    

// Example route (adjust as needed)
Route::get('/cashier/orders/live', [CashierDashboardController::class, 'liveOrders'])->name('cashier.orders.live');
Route::post('/cashier/orders', [CashierDashboardController::class, 'store'])->name('cashier.orders.store');



Route::resource('orders', CashierDashboardController::class);
Route::post('/orders/{order}/pay', [CashierDashboardController::class, 'pay'])->name('orders.pay');

// 
Route::post('/orders/{order}/pay', [CashierDashboardController::class, 'pay'])->name('orders.pay');

Route::post('/cashier/orders/{order}/pay', [CashierDashboardController::class, 'pay'])
    ->name('orders.pay');
Route::post('/cashier/orders', [CashierDashboardController::class, 'store'])->name('cashier.orders.store');
Route::post('/orders/{order}/pay', [CashierDashboardController::class, 'pay'])->name('orders.pay');

Route::post('/mpesa/callback', [CashierDashboardController::class, 'mpesaCallback']);

use App\Http\Controllers\CashierOrdersController;

Route::get('/cashier/orders', [CashierOrdersController::class, 'index'])->name('cashier.orders');



// Cashier Charts
Route::get('/cashier/charts', [CashierChartController::class, 'index'])->name('charts.index');
Route::get('/charts/orders', [CashierChartController::class, 'orders'])->name('charts.orders');
Route::get('/charts/drinks', [CashierChartController::class, 'drinks'])->name('charts.drinks');
Route::get('/charts/expenses', [CashierChartController::class, 'expenses'])->name('charts.expenses');
Route::get('/charts/profit', [CashierChartController::class, 'profit'])->name('charts.profit');




Route::prefix('cashier/charts')->group(function () {
    Route::get('/', [CashierChartController::class, 'index'])->name('charts.index');
    Route::get('/orders', [CashierChartController::class, 'orders'])->name('charts.orders');
    Route::get('/drinks', [CashierChartController::class, 'drinks'])->name('charts.drinks');
    Route::get('/expenses', [CashierChartController::class, 'expenses'])->name('charts.expenses');
    Route::get('/profit', [CashierChartController::class, 'profit'])->name('charts.profit');
});
// ✅ Receipt route (only ONE, with optional status)
Route::get('/cashier/orders/{order}/receipt/{status?}', 
    [CashierDashboardController::class, 'printReceipt']
)->name('cashier.orders.receipt');

// Chef Dashboard Route
Route::get('/chef/chef_dashboard', [Chef_DashboardController::class, 'index'])->name('chef.chef_dashboard');





Route::get('/chef/dashboard', [Chef_DashboardController::class, 'index'])->name('chef.dashboard');
Route::post('/chef/orders/{id}/status', [Chef_DashboardController::class, 'updateStatus'])->name('chef.orders.updateStatus');
Route::get('/chef/orders/stats', [Chef_DashboardController::class, 'getOrderStats'])->name('chef.orders.stats');
Route::get('/chef/dishes/stats', [Chef_DashboardController::class, 'getTopDishes'])->name('chef.dishes.stats');
Route::get('/chef/orders/stats', [Chef_DashboardController::class, 'getOrderStats']);

Route::get('/chef/products', [ChefProductController::class, 'index'])->name('chef.products.index');



Route::get('/chef/menu-items', [ChefMenuController::class, 'index'])
     ->name('chef.menu_items.index');



Route::get('/chef/ingredients', [ChefIngredientController::class, 'index'])
    ->name('chef.ingredients.index');

Route::post('/chef/ingredients/update', [ChefIngredientController::class, 'updateQuantities'])
    ->name('chef.ingredients.update');



    Route::get('/chef/categories', [ChefCategoryController::class, 'index'])->name('chef.categories.index');
    Route::post('/chef/categories', [ChefCategoryController::class, 'store'])->name('chef.categories.store');
    Route::put('/chef/categories/{category}', [ChefCategoryController::class, 'update'])->name('chef.categories.update');
    Route::delete('/chef/categories/{category}', [ChefCategoryController::class, 'destroy'])->name('chef.categories.destroy');





Route::get('/cashier/dashboard', [CashierDashboardController::class, 'flexboxes'])->name('cashier.dashboard');

// Cashier Dashboard
Route::get('/cashier', [CashierDashboardController::class, 'index'])->name('cashier.dashboard');



Route::get('/cashier/cashier_drinks', [CashierDrinksController::class, 'index'])->name('cashier.drinks');




Route::get('/cashier/expenses', [CashierExpensesController::class, 'index'])->name('cashier.expenses');


// JSON for modals
Route::get('/orders/{order}/json', [CashierDashboardController::class, 'showJson'])->name('orders.json');


Route::post('/orders', [CashierDashboardController::class, 'store'])->name('orders.store');

// Update and Pay endpoints
Route::put('/orders/{order}', [CashierDashboardController::class, 'update'])->name('orders.update');
Route::post('/orders/{order}/pay', [CashierDashboardController::class, 'pay'])->name('orders.pay');

Route::get('/orders/{order}/json', [CashierDashboardController::class, 'showJson']);
Route::put('/orders/{order}', [CashierDashboardController::class, 'update']);
Route::post('/orders/{order}/pay', [CashierDashboardController::class, 'pay']);

Route::get('/orders/{order}/edit', [CashierDashboardController::class, 'edit'])->name('orders.edit');
Route::put('/orders/{order}', [CashierDashboardController::class, 'updateOrder'])->name('orders.update');

Route::get('/live-orders', [CashierDashboardController::class, 'liveOrders'])->name('live.orders');
Route::put('/orders/{id}', [CashierDashboardController::class, 'updateOrder'])->name('orders.update');

Route::get('/orders/{order}/payment', [CashierDashboardController::class, 'showPayment'])->name('orders.payment');



Route::get('/payment/{order}', [PaymentController::class, 'showPayment'])->name('payment.show');
Route::post('/payment/stkpush/{order}', [PaymentController::class, 'initiateStkPush'])->name('payment.stkpush');




Route::post('/mpesa/status/result', [PaymentController::class, 'statusResult']);
Route::post('/mpesa/status/timeout', [PaymentController::class, 'statusTimeout']);



Route::post('/mpesa/callback', [PaymentController::class, 'stkCallback']);

Route::post('/mpesa/callback', [PaymentController::class, 'handleStkCallback']);

Route::get('/order/{order}/status', [PaymentController::class, 'checkTransactionStatus'])
     ->name('order.status');




Route::get('/charts', [ChartController::class, 'index'])->name('charts');