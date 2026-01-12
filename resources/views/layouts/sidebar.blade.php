<!-- Sidebar - Same as your code -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">ZEE Marketers</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Interface
    </div>
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Pages Collapse Menu -->
    <!-- Products -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages1"
            aria-expanded="true" aria-controls="collapsePages">
            <i class="fas fa-fw fa-folder"></i>
            <span>Products</span>
        </a>
        <div id="collapsePages1" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Active Products:</h6>
                <a class="collapse-item" href="{{ route('addproducts') }}">Add Product</a>
                <a class="collapse-item" href="{{ route('activeproducts') }}">Active Products</a>
                <a class="collapse-item" href="{{ route('disabledproducts') }}">Disabled Products</a>
                <a class="collapse-item" href="{{ route('deletedproducts') }}">Deleted Products</a>

            </div>
        </div>
    </li>

    <!-- Orders -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
            aria-expanded="true" aria-controls="collapsePages">
            <i class="fas fa-fw fa-folder"></i>
            <span>Orders</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Active Products:</h6>
                <a class="collapse-item" href="{{ route('allorders') }}">All orders</a>
                <a class="collapse-item" href="{{ route('addorders') }}">Add orders</a>
                <a class="collapse-item" href="{{ route('ordered') }}">Ordered</a>
                <a class="collapse-item" href="{{ route('reviewed') }}">Reviewed</a>
                <a class="collapse-item" href="{{ route('refunded') }}">Refunded</a>
                <a class="collapse-item" href="{{ route('completed') }}">Completed</a>
                <a class="collapse-item" href="{{ route('canceled') }}">Canceled</a>
                <a class="collapse-item" href="{{ route('deleted') }}">Deleted</a>
                <a class="collapse-item" href="{{ route('onhold') }}">On Hold</a>
                <a class="collapse-item" href="{{ route('scamed') }}">Scamed</a>

            </div>
        </div>
    </li>

    <!-- Commissions -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages2"
            aria-expanded="true" aria-controls="collapsePages">
            <i class="fas fa-fw fa-folder"></i>
            <span>Commissions</span>
        </a>
        <div id="collapsePages2" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Over all Commissions:</h6>
                <a class="collapse-item" href="{{ route('unpaidcommission') }}">Unpaid Commissions</a>
                <a class="collapse-item" href="{{ route('paidcommission') }}">Paid Commissions</a>

            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

</ul>
<!-- End of Sidebar -->


        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                   

                   

                </nav>
                <!-- End of Topbar -->

