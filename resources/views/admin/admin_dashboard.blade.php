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

<!-- ✅ Only add DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

<!-- Your existing jQuery (probably already in ruang-admin.js or vendor) -->
<!-- If jQuery is not already loaded, load it ONCE here -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

<!-- ✅ Only add DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>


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
        <div class="sidebar-brand-text mx-3">Rawandi dishes</div>
      </a>
      <hr class="sidebar-divider my-0">
     <li class="nav-item active">
    <a class="nav-link" href="{{ route('admin.admin_dashboard') }}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>
</li>

      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        NAVIGATION
      </div>
     
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseForm" aria-expanded="true"
          aria-controls="collapseForm">
          <i class="fab fa-fw fa-wpforms"></i>
          <span>Forms</span>
        </a>
        <div id="collapseForm" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Forms</h6>
            <a class="collapse-item" href="{{ route('admin.create_users') }}">Create Users</a>
            <a class="collapse-item" href="{{ route('roles.create') }}">Create Roles</a>
            <a class="collapse-item" href="{{ route('tables.create') }}">Create Tables</a>
            <a class="collapse-item" href="{{ route('categories.create') }}">Create Categories</a>
            <a class="collapse-item" href="{{ route('products.create') }}">Create Products</a>
            <a class="collapse-item" href="{{ route('ingredients.create') }}">Create Ingridients</a>
            <a class="collapse-item" href="{{ route('menu_items.create') }}">Create Menu</a>
            <a class="collapse-item" href="{{ route('drinks.create') }}">Create Drinks</a>
            <a class="collapse-item" href="{{ route('expenses.create') }}">Create Expenses</a>
          </div>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTable" aria-expanded="true"
          aria-controls="collapseTable">
          <i class="fas fa-fw fa-table"></i>
          <span>Tables</span>
        </a>
        <div id="collapseTable" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Tables</h6>
            <a class="collapse-item" href="{{ route('admin.users.index') }}">Users Table</a>
       <a class="collapse-item" href="{{ route('roles.index') }}">Roles Table</a>
       <a class="collapse-item" href="{{ route('admin.tables.index') }}">Tables Table</a>
       <a class="collapse-item" href="{{ route('categories.index') }}">Categories Table</a>
       <a class="collapse-item" href="{{ route('products.index') }}">Products Table</a>
       <a class="collapse-item" href="{{ route('ingredients.index') }}">Ingridients Table</a>
       <a class="collapse-item" href="{{ route('menu_items.index') }}">Menu Items Table</a>
       <a class="collapse-item" href="{{ route('drinks.index') }}">Drinks Table</a>
       <a class="collapse-item" href="{{ route('expenses.index') }}">Expenses Table</a>
      


          </div>
        </div>
      </li>
     
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        ANALYSIS
      </div>
     
      <li class="nav-item">
        <a class="nav-link" href="{{ route('charts') }}">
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
                <span class="badge badge-danger badge-counter">2+</span>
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
                    <div class="small text-gray-500">Reminder</div>
                    <span class="font-weight-bold">download monthly report  at the end of every month!</span>
                  </div>
                </a>
                {{-- <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="mr-3">
                    <div class="icon-circle bg-success">
                      <i class="fas fa-donate text-white"></i>
                    </div>
                  </div>
                  <div>
                    <div class="small text-gray-500">December 7, 2019</div>
                    $290.29 has been deposited into your account!
                  </div>
                </a> --}}
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="mr-3">
                    <div class="icon-circle bg-warning">
                      <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                  </div>
                  <div>
                    <div class="small text-gray-500">Reminder</div>
                    Dont forgetv to the the Graphs and the Dashboard before you sleep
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
                {{-- <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="dropdown-list-image mr-3">
                    <img class="rounded-circle" src="{{ asset('img/man.png') }}" alt="">

                    
                    <div class="status-indicator bg-success"></div>
                  </div>
                  <div class="font-weight-bold">
                    <div class="text-truncate">Hi there! I am wondering if you can help me with a problem I've been
                      having.</div>
                    <div class="small text-gray-500">Udin Cilok · 58m</div>
                  </div>
                </a> --}}

                

                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
              </div>
            </li>
            <li class="nav-item dropdown no-arrow mx-1">
              <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-tasks fa-fw"></i>
                <span class="badge badge-success badge-counter">0</span>
              </a>
              {{-- <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="messagesDropdown">
                <h6 class="dropdown-header">
                  Task
                </h6>
                <a class="dropdown-item align-items-center" href="#">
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
                  </div>
                </a>
                <a class="dropdown-item text-center small text-gray-500" href="#">View All Taks</a>
              </div> --}}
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
            {{-- <h1 class="h3 mb-0 text-gray-800">Dashboard</h1> --}}
            <ol class="breadcrumb">
              {{-- <li class="breadcrumb-item"><a href="./">Home</a></li> --}}
              <h2 class="breadcrumb-item active" aria-current="page">Dashboard</h2>
            </ol>
          </div>


<div class="row">
  <!-- Earnings (Today) -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Earnings (Today)</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
              Ksh {{ number_format($todayEarnings, 2) }}
            </div>
            <div class="mt-2 mb-0 text-muted text-xs">
              <span class="{{ $earningsChange >= 0 ? 'text-success' : 'text-danger' }} mr-2">
                <i class="fa fa-arrow-{{ $earningsChange >= 0 ? 'up' : 'down' }}"></i>
                {{ $earningsChange }}%
              </span>
              <span>Since yesterday</span>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-calendar fa-2x text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Sales (Today) -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Sales (Today)</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todaySales }}</div>
            <div class="mt-2 mb-0 text-muted text-xs">
              <span class="{{ $salesChange >= 0 ? 'text-success' : 'text-danger' }} mr-2">
                <i class="fas fa-arrow-{{ $salesChange >= 0 ? 'up' : 'down' }}"></i>
                {{ $salesChange }}%
              </span>
              <span>Since yesterday</span>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-shopping-cart fa-2x text-success"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Completed Orders (Today) -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Completed Orders (Today)</div>
            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $completedOrders }}</div>
            <div class="mt-2 mb-0 text-muted text-xs">
              <span class="{{ $completedChange >= 0 ? 'text-success' : 'text-danger' }} mr-2">
                <i class="fas fa-arrow-{{ $completedChange >= 0 ? 'up' : 'down' }}"></i>
                {{ $completedChange }}%
              </span>
              <span>Since yesterday</span>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-users fa-2x text-info"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pending Orders (Today) -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Pending Orders (Today)</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingOrders }}</div>
            <div class="mt-2 mb-0 text-muted text-xs">
              <span class="{{ $pendingChange >= 0 ? 'text-success' : 'text-danger' }} mr-2">
                <i class="fas fa-arrow-{{ $pendingChange >= 0 ? 'up' : 'down' }}"></i>
                {{ $pendingChange }}%
              </span>
              <span>Since yesterday</span>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-utensils fa-2x text-warning"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Second Row -->
<div class="row">
  <!-- Expenses (Today) -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Expenses (Today)</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">Ksh {{ number_format($todayExpenses, 2) }}</div>
            <div class="mt-2 mb-0 text-muted text-xs">
              <span class="{{ $expensesChange >= 0 ? 'text-danger' : 'text-success' }} mr-2">
                <i class="fas fa-arrow-{{ $expensesChange >= 0 ? 'up' : 'down' }}"></i>
                {{ $expensesChange }}%
              </span>
              <span>Since yesterday</span>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-concierge-bell fa-2x text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Menu Items -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Menu Items</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $menuItemsCount }}</div>
            <div class="mt-2 mb-0 text-muted text-xs">
              <span class="text-info mr-2"><i class="fas fa-arrow-right"></i> Updated</span>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-hamburger fa-2x text-success"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tables Available -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Tables Available</div>
            <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $tablesCount }}</div>
            <div class="mt-2 mb-0 text-muted text-xs">
              <span class="text-success mr-2"><i class="fas fa-arrow-up"></i> Free</span>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-chair fa-2x text-info"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Staff Members -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-uppercase mb-1">Staff Members</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $usersCount }}</div>
            <div class="mt-2 mb-0 text-muted text-xs">
              <span class="text-success mr-2"><i class="fas fa-arrow-up"></i> Full Team</span>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-user-tie fa-2x text-warning"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



                  <!-- Invoice Example -->
            {{-- <div class="col-xl-8 col-lg-8 mb-8">
              <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Invoice</h6>
                  <a class="m-0 float-right btn btn-danger btn-sm" href="#">View More <i
                      class="fas fa-chevron-right"></i></a>
                </div> --}}

<div class="table-responsive">
  <table id="ordersTable" class="table table-bordered table-striped">
    <thead class="thead-light">
      <tr>
        <th colspan="7" class="text-primary text-center font-weight-bold">
          Rawandi Dishes Orders - Order Management
        </th>
      </tr>
      <tr>
        <th>Order No</th>
        <th>Customer</th>
        <th>Type</th>
        <th>Items Ordered</th>
        <th>Status</th>
        <th>Total Price</th>
        <th>Created At</th>
      </tr>
    </thead>
    <tbody>
      @foreach($orders as $order)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $order->customer_name }}</td>
          <td>{{ ucfirst($order->type) }}</td>
          <td>
            @if($order->items->isNotEmpty())
              <ul class="list-unstyled mb-0">
                @foreach($order->items as $item)
                  <li>{{ $item->item_name }} (x{{ $item->quantity }})</li>
                @endforeach
              </ul>
            @else
              <em>No items</em>
            @endif
          </td>
          <td>
            @if($order->status == 'paid')
              <span class="badge badge-success">Paid</span>
            @elseif($order->status == 'served')
              <span class="badge badge-info">Served</span>
            @elseif($order->status == 'pending')
              <span class="badge badge-warning">Pending</span>
            @elseif($order->status == 'cancelled')
              <span class="badge badge-danger">Cancelled</span>
            @endif
          </td>
          <td>Ksh {{ number_format($order->total_price, 2) }}</td>
          <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>



<!-- DataTables Script -->
@push('scripts')
<script>
$(document).ready(function() {
    $('#ordersTable').DataTable({
        pagingType: "simple_numbers",
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        searching: true, // ✅ search bar enabled
        autoWidth: false,
        language: {
            paginate: {
                previous: "<",
                next: ">"
            }
        }
    });
});
</script>
@endpush



<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $('#ordersTable').DataTable({
        pagingType: "simple_numbers", 
        pageLength: 5,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        searching: true,  // ✅ enables search bar
        autoWidth: false,
        language: {
            paginate: {
                previous: "<",
                next: ">"
            },
            search: "_INPUT_",
            searchPlaceholder: "Search orders..."
        }
    });
});
</script>




</script>


           <div class="row">
  <!-- Area Chart -->
 <!-- Area Chart -->
<!-- Custom Sales Graph -->
<div class="col-xl-8 col-lg-7">
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">Sales Recap Report</h6>
      <div class="dropdown no-arrow">
        <a class="dropdown-toggle btn btn-sm btn-primary" href="#" role="button" id="salesRecapDropdown" 
           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          This Month <i class="fas fa-chevron-down"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="salesRecapDropdown">
          <a class="dropdown-item recap-filter" href="#" data-period="today">Today</a>
          <a class="dropdown-item recap-filter" href="#" data-period="week">This Week</a>
          <a class="dropdown-item recap-filter" href="#" data-period="month">This Month</a>
          <a class="dropdown-item recap-filter" href="#" data-period="year">This Year</a>
        </div>
      </div>
    </div>
    <div class="card-body">
      <div class="chart-area">
        <canvas id="salesRecapChart" height="350"></canvas>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let ctx = document.getElementById("salesRecapChart").getContext('2d');
    let recapChart;
    let currentPeriod = "month"; // default period

    function fetchChartData() {
        fetch(`/admin/monthly-recap?period=${currentPeriod}`)
            .then(res => res.json())
            .then(data => {
                let labels = data.map(item => item.date);
                let sales = data.map(item => item.total_sales);

                if (recapChart) {
                    // Update chart
                    recapChart.data.labels = labels;
                    recapChart.data.datasets[0].data = sales;
                    recapChart.update();
                } else {
                    // First render
                    recapChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: "Sales (Ksh)",
                                data: sales,
                                backgroundColor: "rgba(54, 162, 235, 0.2)",
                                borderColor: "rgba(54, 162, 235, 1)",
                                borderWidth: 2,
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: true },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return "Ksh " + context.formattedValue;
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: { title: { display: true, text: "Date" } },
                                y: { 
                                    title: { display: true, text: "Sales (Ksh)" },
                                    ticks: {
                                        callback: function(value) {
                                            return "Ksh " + value;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            });
    }

    // Dropdown filter events
    document.querySelectorAll(".recap-filter").forEach(item => {
        item.addEventListener("click", function(e) {
            e.preventDefault();
            currentPeriod = this.dataset.period;
            document.getElementById("salesRecapDropdown").innerHTML = 
                this.innerText + ' <i class="fas fa-chevron-down"></i>';
            fetchChartData();
        });
    });

    // First load
    fetchChartData();

    // Refresh every 10 seconds for realtime updates
    setInterval(fetchChartData, 10000);
});
</script>



  <!-- Pie Chart -->
<div class="col-xl-4 col-lg-5">
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">Most Products Sold</h6>
      <div class="dropdown no-arrow">
        <a class="dropdown-toggle btn btn-primary btn-sm" href="#" role="button" id="dropdownMenuLink"
          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <span id="selectedPeriod">Month</span> <i class="fas fa-chevron-down"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
          aria-labelledby="dropdownMenuLink">
          <div class="dropdown-header">Select Period</div>
          <a class="dropdown-item period-filter" data-period="today" href="#">Today</a>
          <a class="dropdown-item period-filter" data-period="week" href="#">Week</a>
          <a class="dropdown-item period-filter active" data-period="month" href="#">Month</a>
          <a class="dropdown-item period-filter" data-period="year" href="#">This Year</a>
        </div>
      </div>
    </div>
    <div class="card-body" id="topProductsContainer">
      @foreach($topProducts as $product)
        <div class="mb-3">
          <div class="small text-gray-500">
            {{ $product->product->name ?? 'Unknown Product' }}
            <div class="small float-right">
              <b>{{ $product->total_sold }} sold</b>
            </div>
          </div>
          <div class="progress" style="height: 12px;">
            @php
              $max = $topProducts->max('total_sold');
              $percent = $max > 0 ? ($product->total_sold / $max) * 100 : 0;
              $colors = ['bg-warning','bg-success','bg-danger','bg-info','bg-primary'];
            @endphp
            <div class="progress-bar {{ $colors[$loop->index % count($colors)] }}"
                 role="progressbar"
                 style="width: {{ $percent }}%"
                 aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div>
      @endforeach
    </div>
    <div class="card-footer text-center">
      <a class="m-0 small text-primary card-link" href="#">View More <i class="fas fa-chevron-right"></i></a>
    </div>
  </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".period-filter").forEach(item => {
        item.addEventListener("click", function(e) {
            e.preventDefault();
            let period = this.dataset.period;

            // 🔹 Update dropdown label
            document.getElementById("selectedPeriod").textContent = this.textContent;

            // 🔹 Fetch only Top Products
            fetch(`/admin/top-products?period=${period}`)
                .then(res => res.json())
                .then(data => {
                    let container = document.getElementById("topProductsContainer");
                    container.innerHTML = "";

                    let max = Math.max(...data.map(p => p.total_sold));
                    let colors = ['bg-warning','bg-success','bg-danger','bg-info','bg-primary'];

                    data.forEach((product, index) => {
                        let percent = max > 0 ? (product.total_sold / max) * 100 : 0;

                        container.innerHTML += `
                          <div class="mb-3">
                            <div class="small text-gray-500">
                              ${product.product?.name ?? 'Unknown Product'}
                              <div class="small float-right">
                                <b>${product.total_sold} sold</b>
                              </div>
                            </div>
                            <div class="progress" style="height: 12px;">
                              <div class="progress-bar ${colors[index % colors.length]}"
                                role="progressbar"
                                style="width: ${percent}%"
                                aria-valuenow="${percent}" aria-valuemin="0" aria-valuemax="100">
                              </div>
                            </div>
                          </div>
                        `;
                    });
                });
        });
    });
});
</script>



</div>

      
                
                <div class="card-footer"></div>
              </div>
            </div>
            <!-- Message From Customer-->
            {{-- <div class="col-xl-4 col-lg-5 ">
              <div class="card">
                <div class="card-header py-4 bg-primary d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-light">Message From Customer</h6>
                </div>
                <div>
                  <div class="customer-message align-items-center">
                    <a class="font-weight-bold" href="#">
                      <div class="text-truncate message-title">Hi there! I am wondering if you can help me with a
                        problem I've been having.</div>
                      <div class="small text-gray-500 message-time font-weight-bold">Udin Cilok · 58m</div>
                    </a>
                  </div>
                  <div class="customer-message align-items-center">
                    <a href="#">
                      <div class="text-truncate message-title">But I must explain to you how all this mistaken idea
                      </div>
                      <div class="small text-gray-500 message-time">Nana Haminah · 58m</div>
                    </a>
                  </div>
                  <div class="customer-message align-items-center">
                    <a class="font-weight-bold" href="#">
                      <div class="text-truncate message-title">Lorem ipsum dolor sit amet, consectetur adipiscing elit
                      </div>
                      <div class="small text-gray-500 message-time font-weight-bold">Jajang Cincau · 25m</div>
                    </a>
                  </div>
                  <div class="customer-message align-items-center">
                    <a class="font-weight-bold" href="#">
                      <div class="text-truncate message-title">At vero eos et accusamus et iusto odio dignissimos
                        ducimus qui blanditiis
                      </div>
                      <div class="small text-gray-500 message-time font-weight-bold">Udin Wayang · 54m</div>
                    </a>
                  </div>
                  <div class="card-footer text-center">
                    <a class="m-0 small text-primary card-link" href="#">View More <i
                        class="fas fa-chevron-right"></i></a>
                  </div>
                </div>
              </div>
            </div> --}}
          </div>
          <!--Row-->

          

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
                  <a href="{{ route('login.login_form') }}" class="btn btn-primary">Logout</a>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!---Container Fluid-->
      </div>
      <!-- Footer -->
      <footer class="sticky-footer bg-white">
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

<!-- ✅ DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
</body>

</html>