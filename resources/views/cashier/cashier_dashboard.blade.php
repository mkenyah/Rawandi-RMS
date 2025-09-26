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

        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    @if(session('success'))
    <div class="toast align-items-center text-white bg-success border-0" 
         role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000" data-bs-autohide="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="toast align-items-center text-white bg-danger border-0" 
         role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000" data-bs-autohide="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('error') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Bootstrap Toasts initialization
    const toastElList = [].slice.call(document.querySelectorAll('.toast'))
    toastElList.forEach(function(toastEl) {
        const toast = new bootstrap.Toast(toastEl)
        toast.show()
    })
});
</script>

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

  <!-- Monthly Earnings -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow h-100 border-left-primary">
      <div class="card-body d-flex justify-content-between align-items-center p-3">
        <div>
          <h6 class="text-primary">Monthly Earnings</h6>
          <h4>Ksh {{ number_format($monthlyEarnings ?? 0, 2) }}</h4>
        </div>
        <div class="text-primary"><i class="fas fa-wallet fa-2x"></i></div>
      </div>
    </div>
  </div>

  <!-- Total Sales -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow h-100 border-left-success">
      <div class="card-body d-flex justify-content-between align-items-center p-3">
        <div>
          <h6 class="text-success">Total Sales (This Year)</h6>
          <h4>{{ $totalSales ?? 0 }}</h4>
        </div>
        <div class="text-success"><i class="fas fa-chart-line fa-2x"></i></div>
      </div>
    </div>
  </div>

  <!-- New Customers -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow h-100 border-left-info">
      <div class="card-body d-flex justify-content-between align-items-center p-3">
        <div>
          <h6 class="text-info">New Customers (This Month)</h6>
          <h4>{{ $newCustomers ?? 0 }}</h4>
        </div>
        <div class="text-info"><i class="fas fa-user-plus fa-2x"></i></div>
      </div>
    </div>
  </div>

  <!-- Pending Orders -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow h-100 border-left-warning">
      <div class="card-body d-flex justify-content-between align-items-center p-3">
        <div>
          <h6 class="text-warning">Pending Orders</h6>
          <h4>{{ $pendingOrders ?? 0 }}</h4>
        </div>
        <div class="text-warning"><i class="fas fa-hourglass-half fa-2x"></i></div>
      </div>
    </div>
  </div>

  <!-- Served Orders -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow h-100 border-left-secondary">
      <div class="card-body d-flex justify-content-between align-items-center p-3">
        <div>
          <h6 class="text-secondary">Served Orders</h6>
          <h4>{{ $servedOrders ?? 0 }}</h4>
        </div>
        <div class="text-secondary"><i class="fas fa-concierge-bell fa-2x"></i></div>
      </div>
    </div>
  </div>

  <!-- Paid Orders -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow h-100 border-left-success">
      <div class="card-body d-flex justify-content-between align-items-center p-3">
        <div>
          <h6 class="text-success">Paid Orders</h6>
          <h4>{{ $paidOrders ?? 0 }}</h4>
        </div>
        <div class="text-success"><i class="fas fa-check-circle fa-2x"></i></div>
      </div>
    </div>
  </div>

  <!-- Cancelled Orders -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow h-100 border-left-danger">
      <div class="card-body d-flex justify-content-between align-items-center p-3">
        <div>
          <h6 class="text-danger">Cancelled Orders</h6>
          <h4>{{ $cancelledOrders ?? 0 }}</h4>
        </div>
        <div class="text-danger"><i class="fas fa-times-circle fa-2x"></i></div>
      </div>
    </div>
  </div>

  <!-- Total Revenue -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card shadow h-100 border-left-dark">
      <div class="card-body d-flex justify-content-between align-items-center p-3">
        <div>
          <h6 class="text-dark">Total Earnings</h6>
          <h4>Ksh {{ number_format($totalRevenue ?? 0, 2) }}</h4>
        </div>
        <div class="text-dark"><i class="fas fa-coins fa-2x"></i></div>
      </div>
    </div>
  </div>

</div>
<script>
function fetchFlexboxData() {
  fetch("{{ route('cashier.dashboard') }}")
    .then(response => response.text())
    .then(html => {
      let parser = new DOMParser();
      let doc = parser.parseFromString(html, "text/html");
      document.querySelector(".row.gx-4.gy-4").innerHTML =
        doc.querySelector(".row.gx-4.gy-4").innerHTML;
    });
}

// refresh every 30 seconds
setInterval(fetchFlexboxData, 30000);
</script>










            <!-- Earnings (Monthly) Card Example -->
           
            <!-- Area Chart -->
            {{-- <div class="col-xl-8 col-lg-7">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Monthly Recap Report</h6>
                  <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"
                      aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                      aria-labelledby="dropdownMenuLink">
                      <div class="dropdown-header">Dropdown Header:</div>
                      <a class="dropdown-item" href="#">Action</a>
                      <a class="dropdown-item" href="#">Another action</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="#">Something else here</a>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <div class="chart-area">
                    <canvas id="myAreaChart"></canvas>
                  </div>
                </div>
              </div>
            </div> --}}
            <!-- Pie Chart -->
  
<body class="bg-light">

<div class="container py-4">
  {{-- <h2 class="mb-4 text-primary">Cashier Dashboard</h2> --}}

<!-- Flash Success Message -->
@if(session('success'))
  <div aria-live="polite" aria-atomic="true" class="position-relative">
    <!-- Position it -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
      <div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">
            {{ session('success') }}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      var toastEl = document.querySelector('.toast');
      var toast = new bootstrap.Toast(toastEl, { delay: 3000 }); // auto hide after 3s
      toast.show();
    });
  </script>
@endif

<div class="row gx-4"> <!-- gx-4 adds horizontal gap between columns -->

  <!-- Place Order -->
<div class="col-lg-4 col-md-5 mb-4">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      Place New Order
    </div>
    <div class="card-body">
      <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <!-- Order Type -->
        <div class="mb-3">
          <label for="order_type" class="form-label">Order Type</label>
          <select name="order_type" id="order_type" class="form-control" required>
            <option value="">-- Select Type --</option>
            <option value="menu">Menu Item</option>
            <option value="custom">Custom Order</option>
          </select>
        </div>

        <!-- Customer Name -->
        <div class="mb-3">
          <label for="customer_name" class="form-label">Customer Name</label>
          <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="Enter customer name" required>
        </div>

        <!-- Table -->
        <div class="mb-3">
          <label for="table_id" class="form-label">Table</label>
          <select name="table_id" id="table_id" class="form-control" required>
            <option value="">-- Select Table --</option>
            @foreach($tables as $table)
              <option value="{{ $table->id }}">
                Table {{ $table->table_number }} (Capacity: {{ $table->capacity }})
              </option>
            @endforeach
          </select>
        </div>

        <!-- Menu Section -->
        <div id="menu_section" class="d-none">
          <div class="mb-3">
            <label for="menu_item" class="form-label">Select Menu Item</label>
            <select name="menu_item" id="menu_item" class="form-control">
              <option value="">-- Choose Menu Item --</option>
              @foreach($menuItems as $item)
                <option value="{{ $item->id }}">{{ $item->name }} - Ksh {{ $item->price }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label for="menu_quantity" class="form-label">Food Quantity</label>
            <input type="number" name="menu_quantity" id="menu_quantity" class="form-control" min="1" value="1">
          </div>

          <div class="mb-3">
            <label for="menu_drink" class="form-label">Select Drink (Optional)</label>
            <select name="menu_drink" id="menu_drink" class="form-control">
              <option value="">-- No Drink --</option>
              @foreach($drinks as $drink)
                <option value="{{ $drink->id }}">{{ $drink->name }} - Ksh {{ $drink->price }} (Stock: {{ $drink->quantity }})</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label for="menu_drink_quantity" class="form-label">Drink Quantity</label>
            <input type="number" name="menu_drink_quantity" id="menu_drink_quantity" class="form-control" min="1" value="1">
          </div>
        </div>

        <!-- Custom Section -->
        <div id="custom_section" class="d-none">
          <div class="mb-3">
            <label for="new_custom_description" class="form-label">Custom Order</label>
            <textarea name="new_custom_description" id="new_custom_description" class="form-control" rows="3"
              placeholder="E.g., Ugali with extra sukuma, less oil..."></textarea>
          </div>

          <div class="mb-3">
            <label for="custom_price" class="form-label">Price (Ksh)</label>
            <input type="number" name="custom_price" id="custom_price" class="form-control" min="0" placeholder="Enter price">
          </div>

          <div class="mb-3">
            <label for="custom_quantity" class="form-label">Food Quantity</label>
            <input type="number" name="custom_quantity" id="custom_quantity" class="form-control" min="1" value="1">
          </div>

          <div class="mb-3">
            <label for="custom_drink" class="form-label">Select Drink (Optional)</label>
            <select name="custom_drink" id="custom_drink" class="form-control">
              <option value="">-- No Drink --</option>
              @foreach($drinks as $drink)
                <option value="{{ $drink->id }}">{{ $drink->name }} - Ksh {{ $drink->price }} (Stock: {{ $drink->quantity }})</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label for="custom_drink_quantity" class="form-label">Drink Quantity</label>
            <input type="number" name="custom_drink_quantity" id="custom_drink_quantity" class="form-control" min="1" value="1">
          </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary w-100">Add Order</button>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const orderType = document.getElementById("order_type");
  const menuSection = document.getElementById("menu_section");
  const customSection = document.getElementById("custom_section");

  orderType.addEventListener("change", function() {
    if (this.value === "menu") {
      menuSection.classList.remove("d-none");
      customSection.classList.add("d-none");
    } else if (this.value === "custom") {
      customSection.classList.remove("d-none");
      menuSection.classList.add("d-none");
    } else {
      menuSection.classList.add("d-none");
      customSection.classList.add("d-none");
    }
  });
});
</script>


<!-- JS to toggle sections -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const orderType = document.getElementById("order_type");
  const menuSection = document.getElementById("menu_section");
  const customSection = document.getElementById("custom_section");

  orderType.addEventListener("change", function() {
    if (this.value === "menu") {
      menuSection.classList.remove("d-none");
      customSection.classList.add("d-none");
    } else if (this.value === "custom") {
      customSection.classList.remove("d-none");
      menuSection.classList.add("d-none");
    } else {
      menuSection.classList.add("d-none");
      customSection.classList.add("d-none");
    }
  });
});
</script>

  <!-- Invoice -->

<!-- ============================= -->
<!-- LIVE ORDERS -->
<!-- ============================= -->
<!-- Invoice -->


<!-- Toast container -->


 <!-- ============================= -->
<!-- LIVE ORDERS -->

<div class="col-lg-8 col-md-7 mb-4">
  <div class="card shadow-sm border-0">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
      <h6 class="m-0 font-weight-bold text-primary">LIVE ORDERS</h6>
      <a class="m-0 float-right btn btn-danger btn-sm shadow-sm" href="{{ route('cashier.dashboard') }}">
        View More <i class="fas fa-chevron-right"></i>
      </a>
    </div>

    <!-- 🔍 Search bar -->
    <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
      <div class="input-group" style="max-width: 500px; width: 100%;">
        <span class="input-group-text bg-primary text-white rounded-start-pill">
          <i class="fas fa-search"></i>
        </span>
        <input type="text" id="orderSearch" class="form-control rounded-end-pill" placeholder="Search by customer, item, or status...">
      </div>

      <!-- 🔽 Pagination dropdown -->
      <div class="ms-3">
        <select id="rowsPerPage" class="form-select form-select-sm">
          <option value="5" selected>5 rows</option>
          <option value="10">10 rows</option>
          <option value="20">20 rows</option>
          <option value="50">50 rows</option>
        </select>
      </div>
    </div>

    <!-- 📋 Orders Table -->
    <div class="table-responsive">
      <table class="table table-hover align-items-center mb-0">
        <thead class="thead-light">
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Item(s)</th> <!-- ✅ Updated to show foods/drinks -->
            <th>Amount (Ksh)</th>
            <th>Status</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody id="orders-body">
          <tr>
            <td colspan="6" class="text-center text-muted">Loading orders...</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- 📌 Pagination Controls -->
    <div class="d-flex justify-content-between align-items-center p-3">
      <div id="pagination-info" class="small text-muted">Showing 0 to 0 of 0 orders</div>
      <nav>
        <ul id="pagination" class="pagination pagination-sm mb-0"></ul>
      </nav>
    </div>

    <div class="card-footer text-right small text-muted">
      Updated automatically every 5 seconds
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const ordersBody = document.getElementById("orders-body");
    const searchInput = document.getElementById("orderSearch");
    const rowsPerPageSelect = document.getElementById("rowsPerPage");
    const pagination = document.getElementById("pagination");
    const paginationInfo = document.getElementById("pagination-info");

    let allOrders = [];
    let currentPage = 1;
    let rowsPerPage = parseInt(rowsPerPageSelect.value);

    // Fetch orders from backend
    async function fetchOrders() {
        try {
            const res = await fetch("{{ route('cashier.orders.live') }}");
            const orders = await res.json();

            allOrders = orders;
            renderPaginatedOrders();
        } catch (err) {
            console.error("Error fetching orders:", err);
            ordersBody.innerHTML = `
                <tr><td colspan="6" class="text-center text-danger">Failed to load orders</td></tr>
            `;
        }
    }

    // Render paginated orders
    function renderPaginatedOrders() {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const paginatedOrders = allOrders.slice(start, end);

        renderOrders(paginatedOrders);
        renderPagination(allOrders.length);
    }

    // Render orders into the table
    function renderOrders(orders) {
        if (orders.length === 0) {
            ordersBody.innerHTML = `
                <tr><td colspan="6" class="text-center text-muted">No orders found</td></tr>
            `;
            return;
        }

        let rows = "";
        orders.forEach((order, index) => {
            // Build item list from order.items
            let itemsHtml = "";
            if (order.items && order.items.length > 0) {
                itemsHtml = order.items.map(i => `<strong>${i.item_name}</strong> (${i.quantity})`).join(", ");
            } else {
                itemsHtml = `<span class="text-muted">No items</span>`;
            }

            // ✅ FIX: Use order.total_price from JSON, not Blade $totalPrice
            let totalPrice = order.total_price ?? 0;

            rows += `
                <tr>
                    <td>${(currentPage - 1) * rowsPerPage + index + 1}</td>
                    <td>${order.customer_name}</td>
                    <td>${itemsHtml}</td>
                    <td>Total: Ksh ${parseFloat(totalPrice).toFixed(2)}</td>
                    <td>
                        <span class="badge badge-${getStatusColor(order.status)}">
                            ${order.status}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="/cashier/orders/${order.id}/edit" 
                           class="btn btn-sm btn-outline-warning rounded-pill me-2">
                           <i class="fas fa-edit"></i> Edit
                        </a>
                         <a href="/orders/${order.id}/payment" 
                           class="btn btn-sm btn-outline-success rounded-pill">
                           <i class="fas fa-credit-card"></i> Pay
                        </a>
                    </td>
                </tr>
            `;
        });

        ordersBody.innerHTML = rows;
    }

    // Render pagination controls
    function renderPagination(totalItems) {
        const totalPages = Math.ceil(totalItems / rowsPerPage);
        let html = "";

        if (totalPages <= 1) {
            pagination.innerHTML = "";
            paginationInfo.textContent = `Showing ${totalItems} of ${totalItems} orders`;
            return;
        }

        for (let i = 1; i <= totalPages; i++) {
            html += `
                <li class="page-item ${i === currentPage ? "active" : ""}">
                  <a class="page-link" href="#">${i}</a>
                </li>
            `;
        }

        pagination.innerHTML = html;

        pagination.querySelectorAll(".page-link").forEach((btn, index) => {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                currentPage = index + 1;
                renderPaginatedOrders();
            });
        });

        const start = (currentPage - 1) * rowsPerPage + 1;
        const end = Math.min(currentPage * rowsPerPage, totalItems);
        paginationInfo.textContent = `Showing ${start} to ${end} of ${totalItems} orders`;
    }

    // Status color helper
    function getStatusColor(status) {
        switch (status) {
            case "pending": return "warning";
            case "served": return "success";
            case "paid": return "info";
            case "cancelled": return "danger";
            default: return "secondary";
        }
    }

    // Search filter
    searchInput.addEventListener("input", function () {
        const term = this.value.toLowerCase();
        const filtered = allOrders.filter(order =>
            order.customer_name.toLowerCase().includes(term) ||
            (order.items && order.items.some(i => i.item_name.toLowerCase().includes(term))) ||
            order.status.toLowerCase().includes(term)
        );
        currentPage = 1;
        allOrders = filtered;
        renderPaginatedOrders();
    });

    // Rows per page dropdown
    rowsPerPageSelect.addEventListener("change", function () {
        rowsPerPage = parseInt(this.value);
        currentPage = 1;
        renderPaginatedOrders();
    });

    // Auto refresh every 5 seconds
    fetchOrders();
    setInterval(fetchOrders, 5000);
});
</script>




<!-- ✅ Script for Live Orders -->


<!-- ============================= -->
<!-- MOST ORDERED FOODS -->
<div class="col-xl-12 col-lg-12">
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">Most Ordered Foods</h6>

      <div class="dropdown no-arrow">
        <a class="dropdown-toggle btn btn-primary btn-sm" href="#" role="button" id="dropdownMenuLink"
           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
           @php
               $periodLabel = match($period) {
                   'today' => 'Today',
                   'week'  => 'Week',
                   'month' => 'Month',
                   'year'  => 'This Year',
                   default => ucfirst($period),
               };
           @endphp
           <span id="period-label">{{ $periodLabel }}</span>
           <i class="fas fa-chevron-down"></i>
        </a>

        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
             aria-labelledby="dropdownMenuLink">
          <div class="dropdown-header">Select Period</div>
          <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['period' => 'today']) }}">Today</a>
          <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['period' => 'week']) }}">Week</a>
          <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['period' => 'month']) }}">Month</a>
          <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['period' => 'year']) }}">This Year</a>
        </div>
      </div>
    </div>

    <div class="card-body">
        @if($foods->isEmpty())
            <div class="text-center text-muted small">No ordered foods for the selected period.</div>
        @else
            @php $maxQty = $foods->max('total_qty') ?: 1; @endphp

            @foreach($foods as $f)
                @php $percentage = round(($f->total_qty / $maxQty) * 100); @endphp
                <div class="mb-3">
                    <div class="small text-gray-500">
                        {{ $f->food_name ?? 'Unknown Food' }}
                        <div class="small float-right"><b>{{ $f->total_qty }} orders</b></div>
                    </div>
                    <div class="progress" style="height: 12px;">
                        <div class="progress-bar
                            @if($loop->index % 4 == 0) bg-warning
                            @elseif($loop->index % 4 == 1) bg-success
                            @elseif($loop->index % 4 == 2) bg-danger
                            @else bg-info @endif"
                             role="progressbar"
                             style="width: {{ $percentage }}%"
                             aria-valuenow="{{ $percentage }}"
                             aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <div class="card-footer text-center">
        <a class="m-0 small text-primary card-link" href="#">View More <i class="fas fa-chevron-right"></i></a>
    </div>
  </div>
</div>





<!-- ============================= -->
<!-- FOOTER + LOGOUT MODAL -->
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
         <a href="{{ route('login.login_form') }}" class="btn btn-primary">Logout</a>
      </div>
    </div>
  </div>
</div>

<footer class="sticky-footer bg-white text-center">
  <div class="container my-auto">
    <div class="copyright text-center my-auto">
      <span>copyright &copy; <script> document.write(new Date().getFullYear()); </script> - developed by JTech Softwares</span>
    </div>
  </div>
</footer>

<!-- ============================= -->
<!-- SCRIPTS -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/ruang-admin.min.js') }}"></script>
<script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

<!-- ✅ DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $('#invoiceTable').DataTable({
        dom: 'lrtip',
        lengthMenu: [10, 25, 50, 100],
        pageLength: 5
    });
});
</script>
