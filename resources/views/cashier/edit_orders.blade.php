<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
 <link href="{{ asset('img/logo/logo.png') }}" rel="icon">


  <title>Rawandi dishes</title>
 
<!-- Already in your theme -->
<link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('css/ruang-admin.min.css') }}" rel="stylesheet">

 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- ✅ Only add DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

<!-- Your existing jQuery (probably already in ruang-admin.js or vendor) -->
<!-- If jQuery is not already loaded, load it ONCE here -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

<!-- ✅ Only add DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

<!-- ✅ DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>


</head>

<body id="page-top">
  <div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
           <img src="{{ asset('img/logo/logo.png') }}" alt="Logo">
        </div>
        <div class="sidebar-brand-text mx-3">Rawandi Dishes</div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item active">
        <a class="nav-link" href="{{ route('cashier.dashboard') }}">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span></a>
      </li>
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        Features
      </div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap"
          aria-expanded="true" aria-controls="collapseBootstrap">
          <i class="far fa-fw fa-window-maximize"></i>
          <span>Navigation</span>
        </a>
        <div id="collapseBootstrap" class="collapse" aria-labelledby="headingBootstrap" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            {{-- <h6 class="collapse-header">Bootstrap UI</h6> --}}


<a class="collapse-item" href="{{ route('cashier.drinks') }}">Drinks</a>



           <a class="collapse-item" href="{{ route('cashier.expenses') }}">Expenses</a>

            <a class="collapse-item" href="{{ route('cashier.orders') }}">Cashier Orders</a>

          
          </div>
        </div>
      </li>
      
      <li class="nav-item">
       <a class="nav-link" href="{{ route('charts.index') }}">
          <i class="fas fa-fw fa-chart-area"></i>
          <span>Charts</span>
        </a>
      </li>
      <hr class="sidebar-divider">
      <div class="version" id="version-ruangadmin"></div>
    </ul>
    <!-- Sidebar -->
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- TopBar -->
        <nav class="navbar navbar-expand navbar-light bg-navbar topbar mb-4 static-top">
          <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>
          <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
              </a>
              <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                aria-labelledby="searchDropdown">
                <form class="navbar-search">
                  <div class="input-group">
                    <input type="text" class="form-control bg-light border-1 small" placeholder="What do you want to look for?"
                      aria-label="Search" aria-describedby="basic-addon2" style="border-color: #3f51b5;">
                    <div class="input-group-append">
                      <button class="btn btn-primary" type="button">
                        <i class="fas fa-search fa-sm"></i>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </li>
            <li class="nav-item dropdown no-arrow mx-1">
              <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                <span class="badge badge-danger badge-counter">3+</span>
              </a>
              <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header">
                  Alerts Center
                </h6>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="mr-3">
                    <div class="icon-circle bg-primary">
                      <i class="fas fa-file-alt text-white"></i>
                    </div>
                  </div>
                  <div>
                    <div class="small text-gray-500">Admin</div>
                    <span class="font-weight-bold">Check the mothly Reports</span>
                  </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="mr-3">
                    <div class="icon-circle bg-success">
                      <i class="fas fa-donate text-white"></i>
                    </div>
                  </div>
                  <div>
                    <div class="small text-gray-500">Admin</div>
                 Ensure that Profit is monitored on daily basis
                  </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="mr-3">
                    <div class="icon-circle bg-warning">
                      <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                  </div>
                  <div>
                    <div class="small text-gray-500">Admin</div>
                   Check the Drinks stock and the Analytic Graphs
                  </div>
                </a>
                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
              </div>
            </li>
            <li class="nav-item dropdown no-arrow mx-1">
              <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-envelope fa-fw"></i>
                <span class="badge badge-warning badge-counter">0</span>
              </a>
              <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="messagesDropdown">
                <h6 class="dropdown-header">
                  Message Center
                </h6>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="dropdown-list-image mr-3">
                    
                  
                  
                </a>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="dropdown-list-image mr-3">
                    
                    <div class="status-indicator bg-default"></div>
                  </div>
                  <div>
               
            </li>
            <li class="nav-item dropdown no-arrow mx-1">
              <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-tasks fa-fw"></i>
                <span class="badge badge-success badge-counter">0</span>
              </a>
              <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="messagesDropdown">
                <h6 class="dropdown-header">
                  Task
                </h6>
                {{-- <a class="dropdown-item align-items-center" href="#">
                  <div class="mb-3">
                    <div class="small text-gray-500">Design Button
                      <div class="small float-right"><b>50%</b></div>
                    </div>
                    <div class="progress" style="height: 12px;">
                      <div class="progress-bar bg-success" role="progressbar" style="width: 50%" aria-valuenow="50"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                </a>
                <a class="dropdown-item align-items-center" href="#">
                  <div class="mb-3">
                    <div class="small text-gray-500">Make Beautiful Transitions
                      <div class="small float-right"><b>30%</b></div>
                    </div>
                    <div class="progress" style="height: 12px;">
                      <div class="progress-bar bg-warning" role="progressbar" style="width: 30%" aria-valuenow="30"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                </a>
                <a class="dropdown-item align-items-center" href="#">
                  <div class="mb-3">
                    <div class="small text-gray-500">Create Pie Chart
                      <div class="small float-right"><b>75%</b></div>
                    </div>
                    <div class="progress" style="height: 12px;">
                      <div class="progress-bar bg-danger" role="progressbar" style="width: 75%" aria-valuenow="75"
                        aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div> --}}
                </a>
                <a class="dropdown-item text-center small text-gray-500" href="#">View All Taks</a>
              </div>
            </li>
            <div class="topbar-divider d-none d-sm-block"></div>
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
               <img class="img-profile rounded-circle" src="{{ asset('img/boy.png') }}" style="max-width: 60px">
                            <span class="ml-2 d-none d-lg-inline text-white small">
    {{ Auth::user()->full_name }}
</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
               
                
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="javascript:void(0);" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Logout
                </a>
              </div>
            </li>
          </ul>
        </nav>
        <!-- Topbar -->

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Cashier's Dashboard</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>


<div class="row gx-4 gy-4">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Order</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('orders.update', $order->id) }}" method="POST" id="edit-order-form">
                        @csrf
                        @method('PUT')

                        <!-- Customer Name -->
                        <div class="mb-3">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="customer_name" class="form-control"
                                value="{{ old('customer_name', $order->customer_name) }}" required>
                        </div>

                        <!-- Table -->
                        <div class="mb-3">
                            <label class="form-label">Table</label>
                            <select name="table_id" class="form-select" required>
                                @foreach($tables as $table)
                                    <option value="{{ $table->id }}" {{ $order->table_id == $table->id ? 'selected' : '' }}>
                                        {{ $table->name ?? 'Table ' . $table->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Order Type -->
                        <div class="mb-3">
                            <label class="form-label">Order Type</label>
                            <select name="type" id="order_type" class="form-select" required>
                                <option value="menu" {{ $order->type == 'menu' ? 'selected' : '' }}>Menu</option>
                                <option value="custom" {{ $order->type == 'custom' ? 'selected' : '' }}>Custom</option>
                            </select>
                        </div>

                        <!-- Menu Items -->
                        <div id="menu_section" class="{{ $order->type == 'menu' ? '' : 'd-none' }}">
                            <div id="menu-items-container">
                                @foreach($order->items->where('item_type','menu') as $index => $item)
                                    <div class="row mb-2 menu-item-row">
                                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                        <div class="col-5">
                                            <select name="items[{{ $index }}][item_id]" class="form-control menu-select" required>
                                                @foreach($menuItems as $food)
                                                    <option value="{{ $food->id }}" {{ $food->id == $item->item_id ? 'selected' : '' }} data-price="{{ $food->price }}">
                                                        {{ $food->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <input type="number" name="items[{{ $index }}][quantity]" class="form-control item-qty" value="{{ $item->quantity }}" min="1">
                                        </div>
                                        <div class="col-3">
                                            <input type="number" name="items[{{ $index }}][price]" class="form-control item-price" value="{{ $item->price }}" step="0.01" min="0">
                                        </div>
                                        <div class="col-1">
                                            <button type="button" class="btn btn-danger btn-sm remove-item">×</button>
                                        </div>
                                        <input type="hidden" name="items[{{ $index }}][item_type]" value="menu">
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" id="add-menu-item">+ Add Menu Item</button>
                        </div>

                        <!-- Custom Items -->
                        <div id="custom_section" class="{{ $order->type == 'custom' ? '' : 'd-none' }}">
                            <div id="custom-items-container">
                                @foreach($order->items->where('item_type','custom') as $index => $item)
                                    <div class="row mb-2 custom-item-row">
                                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                        <div class="col-5">
                                            <input type="text" name="items[{{ $index }}][item_name]" class="form-control custom-name" value="{{ $item->item_name }}" required>
                                        </div>
                                        <div class="col-3">
                                            <input type="number" name="items[{{ $index }}][quantity]" class="form-control item-qty" value="{{ $item->quantity }}" min="1">
                                        </div>
                                        <div class="col-3">
                                            <input type="number" name="items[{{ $index }}][price]" class="form-control item-price" value="{{ $item->price }}" step="0.01" min="0">
                                        </div>
                                        <div class="col-1">
                                            <button type="button" class="btn btn-danger btn-sm remove-item">×</button>
                                        </div>
                                        <input type="hidden" name="items[{{ $index }}][item_type]" value="custom">
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" id="add-custom-item">+ Add Custom Item</button>
                        </div>

                        <!-- Drinks -->
                        <div id="drink_section">
                            <div id="drinks-container">
                                @foreach($order->items->where('item_type','drink') as $index => $item)
                                    <div class="row mb-2 drink-item-row">
                                        <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                        <div class="col-5">
                                            <select name="items[{{ $index }}][item_id]" class="form-control drink-select" required>
                                                @foreach($drinks as $drink)
                                                    <option value="{{ $drink->id }}" {{ $drink->id == $item->item_id ? 'selected' : '' }} data-price="{{ $drink->price }}">
                                                        {{ $drink->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <input type="number" name="items[{{ $index }}][quantity]" class="form-control item-qty" value="{{ $item->quantity }}" min="1">
                                        </div>
                                        <div class="col-3">
                                            <input type="number" name="items[{{ $index }}][price]" class="form-control item-price" value="{{ $item->price }}" step="0.01" min="0">
                                        </div>
                                        <div class="col-1">
                                            <button type="button" class="btn btn-danger btn-sm remove-item">×</button>
                                        </div>
                                        <input type="hidden" name="items[{{ $index }}][item_type]" value="drink">
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-sm btn-success mt-2" id="add-drink-item">+ Add Drink</button>
                        </div>

                        <!-- Total Price -->
                        <div class="mb-3 mt-3">
                            <label class="form-label">Total Price (Ksh)</label>
                            <input type="number" name="total_price" id="total_price" class="form-control" step="0.01" min="0" value="{{ $order->total_price }}" readonly>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const totalPriceInput = document.getElementById("total_price");

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.item-qty').forEach((input, idx) => {
            const price = parseFloat(document.querySelectorAll('.item-price')[idx].value) || 0;
            total += (parseInt(input.value) || 0) * price;
        });
        totalPriceInput.value = total.toFixed(2);
    }

    document.addEventListener('click', function(e){
        if(e.target.classList.contains('remove-item')) {
            e.target.closest('.row').remove();
            calculateTotal();
        }
    });

    document.addEventListener('input', function(e){
        if(e.target.classList.contains('item-qty') || e.target.classList.contains('item-price')) {
            calculateTotal();
        }
    });

    // Add menu item
    document.getElementById('add-menu-item').addEventListener('click', function(){
        const container = document.getElementById('menu-items-container');
        const index = container.querySelectorAll('.menu-item-row').length + 1000;
        const html = `<div class="row mb-2 menu-item-row">
            <div class="col-5">
                <select name="items[${index}][item_id]" class="form-control menu-select" required>
                    <option value="">-- Select Menu Item --</option>
                    @foreach($menuItems as $menu)
                        <option value="{{ $menu->id }}" data-price="{{ $menu->price }}">{{ $menu->name }} - Ksh {{ $menu->price }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-3">
                <input type="number" name="items[${index}][quantity]" class="form-control item-qty" value="1" min="1">
            </div>
            <div class="col-3">
                <input type="number" name="items[${index}][price]" class="form-control item-price" value="0" step="0.01" min="0">
            </div>
            <div class="col-1"><button type="button" class="btn btn-danger btn-sm remove-item">×</button></div>
            <input type="hidden" name="items[${index}][item_type]" value="menu">
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
    });

    // Add custom item
    document.getElementById('add-custom-item').addEventListener('click', function(){
        const container = document.getElementById('custom-items-container');
        const index = container.querySelectorAll('.custom-item-row').length + 1000;
        const html = `<div class="row mb-2 custom-item-row">
            <div class="col-5">
                <input type="text" name="items[${index}][item_name]" class="form-control" placeholder="Custom Item">
            </div>
            <div class="col-3">
                <input type="number" name="items[${index}][quantity]" class="form-control item-qty" value="1" min="1">
            </div>
            <div class="col-3">
                <input type="number" name="items[${index}][price]" class="form-control item-price" value="0" step="0.01" min="0">
            </div>
            <div class="col-1"><button type="button" class="btn btn-danger btn-sm remove-item">×</button></div>
            <input type="hidden" name="items[${index}][item_type]" value="custom">
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
    });

    // Add drink
    document.getElementById('add-drink-item').addEventListener('click', function(){
        const container = document.getElementById('drinks-container');
        const index = container.querySelectorAll('.drink-item-row').length + 1000;
        const html = `<div class="row mb-2 drink-item-row">
            <div class="col-5">
                <select name="items[${index}][item_id]" class="form-control drink-select" required>
                    <option value="">-- Select Drink --</option>
                    @foreach($drinks as $drink)
                        <option value="{{ $drink->id }}" data-price="{{ $drink->price }}">{{ $drink->name }} - Ksh {{ $drink->price }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-3">
                <input type="number" name="items[${index}][quantity]" class="form-control item-qty" value="1" min="1">
            </div>
            <div class="col-3">
                <input type="number" name="items[${index}][price]" class="form-control item-price" value="0" step="0.01" min="0">
            </div>
            <div class="col-1"><button type="button" class="btn btn-danger btn-sm remove-item">×</button></div>
            <input type="hidden" name="items[${index}][item_type]" value="drink">
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
    });

    // Auto-set price
    document.addEventListener('change', function(e){
        if(e.target.classList.contains('menu-select') || e.target.classList.contains('drink-select')){
            const row = e.target.closest('.row');
            const priceInput = row.querySelector('.item-price');
            priceInput.value = parseFloat(e.target.selectedOptions[0].dataset.price || 0);
            calculateTotal();
        }
    });

    calculateTotal();
});
</script>






        

          <!-- Modal Logout -->
          <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabelLogout">Ohh No!</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <p>Are you sure you want to logout?</p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Cancel</button>
                  <a href="login.html" class="btn btn-primary">Logout</a>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!---Container Fluid-->
      </div>
      <!-- Footer -->
      <footer class="sticky-footer bg-white" text-center >
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>copyright &copy; <script> document.write(new Date().getFullYear()); </script> - developed by JTech Softwares
             
            </span>
          </div>
        </div>

       
      </footer>
      <!-- Footer -->
    </div>
  </div>

  <!-- Scroll to top -->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/ruang-admin.min.js') }}"></script>
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('js/demo/chart-area-demo.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
</body>

</html>