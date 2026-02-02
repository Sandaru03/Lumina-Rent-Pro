<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuminaRent Pro - Dashboard</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-active: #2563eb;
            --sidebar-text: #94a3b8;
            --sidebar-text-hover: #ffffff;
            --bg-light: #f8fafc; /* Lighter background */
            --card-bg: #ffffff;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border-radius: 16px; /* Soft roundness */
        }
        
        body {
            font-family: 'Google Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            font-size: 0.9rem;
            overflow: hidden;
            height: 100vh;
        }

        #wrapper {
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ------------------ SIDEBAR (Preserved) ------------------ */
        #accordionSidebar {
            background-color: var(--sidebar-bg);
            background-image: none;
            width: 250px !important;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            height: 100vh;
            border-right: 1px solid rgba(255,255,255,0.05);
        }
        #accordionSidebar::-webkit-scrollbar { display: none; }

        .sidebar-brand {
            height: auto !important;
            padding: 2rem 1.5rem 1.5rem !important;
            text-align: left !important;
            justify-content: flex-start !important;
            flex-shrink: 0;
        }
        .sidebar-brand-text {
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            text-transform: none !important;
            margin-right: 0 !important;
            letter-spacing: -0.5px;
            font-style: italic;
        }
        .sidebar-brand-text span { color: #fff; }
        .sidebar-brand-text .highlight { color: #3b82f6; }
        .sidebar-brand-sub {
            font-size: 0.65rem;
            color: #64748b;
            display: block;
            margin-top: 4px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar-menu-wrapper {
            flex-grow: 1;
            padding: 0 1rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .nav-item { margin-bottom: 0.2rem; }
        .nav-item .nav-link {
            color: var(--sidebar-text) !important;
            font-weight: 600;
            padding: 0.7rem 0.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 8px;
            transition: all 0.2s;
            font-size: 0.9rem;
        }
        .nav-item .nav-link:hover {
            color: var(--sidebar-text-hover) !important;
            background: rgba(255,255,255,0.03);
        }
        .nav-item.active .nav-link {
            color: #3b82f6 !important;
            font-weight: 700;
            background: transparent;
        }
        .nav-link-content { display: flex; align-items: center; }
        .nav-item .nav-link i {
            width: 24px;
            margin-right: 10px;
            text-align: center;
            font-size: 1rem;
            color: inherit;
        }
        .arrow-icon {
            font-size: 0.7rem;
            transition: transform 0.3s ease;
            color: #64748b;
        }
        .nav-link[aria-expanded="true"] .arrow-icon {
            transform: rotate(-180deg);
            color: #fff;
        }
        .collapse-inner {
            padding-left: 2.2rem;
            padding-top: 0.2rem;
            padding-bottom: 0.5rem;
        }
        .collapse-item {
            color: #64748b !important;
            display: flex;
            align-items: center;
            padding: 0.4rem 0;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
            transition: color 0.2s;
        }
        .collapse-item:hover {
            color: #e2e8f0 !important;
            text-decoration: none;
            background: transparent !important;
        }
        .collapse-item i { margin-right: 8px; font-size: 0.7rem; width: 15px; text-align: center; }
        
        .sidebar-user {
            padding: 1.5rem;
            background: #0b1120;
            border-top: 1px solid rgba(255,255,255,0.05);
            flex-shrink: 0;
        }
        .user-info { display: flex; align-items: center; margin-bottom: 1rem; }
        .user-avatar {
            width: 38px;
            height: 38px;
            background: #2563eb;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.9rem;
            margin-right: 12px;
        }
        .user-details h6 { margin: 0; font-size: 0.9rem; font-weight: 600; color: white; line-height: 1.2; }
        .user-details span { font-size: 0.65rem; color: #64748b; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; }
        .logout-link {
            color: #ef4444;
            display: flex;
            align-items: center;
            font-size: 0.75rem;
            text-decoration: none;
            font-weight: 700;
            padding-left: 0;
            margin-top: 5px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .logout-link i { margin-right: 8px; font-size: 1rem; }

        /* ------------------ CONTENT BODY ------------------ */
        #content-wrapper {
            flex-grow: 1;
            height: 100vh;
            overflow: hidden;
            background-color: var(--bg-light);
            display: flex;
            flex-direction: column;
        }
        #content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        
        .container-fluid {
            flex: 1;
            overflow-y: auto;
            padding: 2rem 2.5rem; /* More padding for spacious look */
        }
        
        /* Topbar */
        .topbar {
            height: 4.5rem;
            background-color: transparent !important; /* Transparent as per modern look, or white if needed */
            /* border-bottom: 1px solid #e2e8f0; */ /* Removed border for cleaner look */
            padding: 0 2.5rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
        }
        
        .page-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #94a3b8; /* Lighter text for dashboard title */
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .search-wrapper {
            background: #f1f5f9; /* Light grey background */
            border-radius: 8px;
            padding: 0.5rem 1rem;
            width: 320px;
            display: flex;
            align-items: center;
            border: none; /* No border for soft look */
        }
        .search-wrapper i { color: #94a3b8; margin-right: 12px; font-size: 0.9rem; }
        .search-wrapper input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            font-size: 0.9rem;
            color: var(--text-dark);
        }
        .search-wrapper input::placeholder { color: #cbd5e1; }

        /* ------------------ CARDS ------------------ */
        .stats-card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0,0,0,0.03); /* Very subtle shadow */
            padding: 1.5rem;
            height: 100%;
            background: white;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        
        .icon-box {
            width: 56px; /* Larger icons */
            height: 56px;
            border-radius: 12px; /* Soft square */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: white;
            margin-right: 1.2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        /* Custom Colors from Screenshot */
        .bg-blue { background-color: #3b82f6; } /* Active Rentals */
        .bg-purple { background-color: #a855f7; } /* Inventory */
        .bg-green { background-color: #22c55e; } /* Customers */
        .bg-orange { background-color: #f59e0b; } /* Revenue */

        .stats-info h6 {
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 2px;
        }
        .stats-info h3 {
            color: #1e293b;
            font-weight: 700;
            margin: 0;
            font-size: 1.6rem;
        }

        /* Content Cards */
        .content-card {
            background: white;
            border-radius: var(--border-radius);
            border: 1px solid #f8fafc; /* Nearly invisible border */
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            height: 100%;
        }

        .card-header-clean {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .card-title-text {
            font-weight: 700;
            font-size: 1rem;
            color: #1e293b;
        }
        
        .view-all {
            color: #3b82f6;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
        }
        .view-all:hover { text-decoration: underline; }

        /* Tables */
        .table-custom thead th {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 700;
            border-top: none;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 1rem;
            background: #f8fafc; /* Header background */
            letter-spacing: 0.5px;
        }
        .table-custom tbody td {
            font-size: 0.9rem;
            color: #334155;
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 0;
            color: #cbd5e1;
            font-size: 1rem;
            font-weight: 500;
        }

        /* Inventory Alerts */
        .inventory-section {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .alert-title-red {
            color: #ef4444; /* Red */
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }
        .alert-title-red i { font-size: 1rem; margin-right: 8px; }
        
        .badge-red {
            background: #ef4444;
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .critical-item-box {
            background: #fffbeb; /* Light yellow */
            border: 1px solid #fef3c7;
            border-radius: 12px;
            padding: 1.2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .item-name-lg {
            font-weight: 700;
            color: #78350f;
            font-size: 1rem;
            display: block;
            margin-bottom: 4px;
        }
        .item-status-sm {
            font-size: 0.7rem;
            color: #b45309;
            font-weight: 800;
            text-transform: uppercase;
        }
        
        .item-avail-qty {
            font-size: 1.5rem;
            font-weight: 700;
            color: #78350f;
            display: block;
            text-align: right;
            line-height: 1;
        }
        .item-avail-label {
            font-size: 0.65rem;
            color: #b45309;
            text-transform: uppercase;
            font-weight: 700;
            display: block;
            text-align: right;
        }

        /* Right Column Cards */
        .alert-side-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            padding: 2rem 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
            height: auto; /* Allow auto height */
        }
        
        .alert-icon-title {
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Left align header */
            margin-bottom: 1.5rem;
            font-weight: 600;
            color: #1e293b;
        }
        .alert-icon-title i { margin-right: 10px; font-size: 1.1rem; }
        .text-orange { color: #f59e0b; }
        
        .empty-text-italic {
            font-style: italic;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        /* Health Bar */
        .health-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .progress-group { margin-bottom: 1.5rem; }
        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }
        .progress {
            height: 6px;
            background-color: #f1f5f9;
            border-radius: 10px;
            overflow: hidden;
        }

        /* Responsive Fixes */
        @media (max-width: 768px) {
            .stats-card { margin-bottom: 1rem; }
            #content-wrapper { height: auto; overflow: auto; }
            #accordionSidebar { display: none; } /* Hide sidebar on mobile for now or handle comfortably */
        }

    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex flex-column" href="<?php echo base_url('dashboard'); ?>">
                <div class="sidebar-brand-text"><span class="highlight">LuminaRent</span><span>Pro</span></div>
                <div class="sidebar-brand-sub">MANAGEMENT SYSTEM</div>
            </a>

            <!-- Menu Wrapper for Centering -->
            <div class="sidebar-menu-wrapper">
                
                <!-- Dashboard -->
                <li class="nav-item active">
                    <a class="nav-link" href="#">
                        <div class="nav-link-content"><i class="fas fa-th-large"></i> <span>Dashboard</span></div>
                    </a>
                </li>

                <!-- Rentals Group -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseRentals"
                        aria-expanded="false" aria-controls="collapseRentals">
                        <div class="nav-link-content"><i class="fas fa-shopping-cart"></i> <span>Rentals & Orders</span></div>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </a>
                    <div id="collapseRentals" class="collapse" data-parent="#accordionSidebar">
                        <div class="collapse-inner">
                            <a class="collapse-item" href="#">
                                <i class="fas fa-plus"></i> RENT OUT
                            </a>
                            <a class="collapse-item" href="#">
                                <i class="fas fa-file-invoice"></i> CREATE QUOTATION
                            </a>
                            <a class="collapse-item" href="#">
                                <i class="fas fa-undo"></i> RETURN ORDER
                            </a>
                        </div>
                    </div>
                </li>

                <!-- Inventory Group -->
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseInventory"
                        aria-expanded="false" aria-controls="collapseInventory">
                        <div class="nav-link-content"><i class="fas fa-box"></i> <span>Inventory</span></div>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </a>
                    <div id="collapseInventory" class="collapse" data-parent="#accordionSidebar">
                        <div class="collapse-inner">
                            <a class="collapse-item" href="#">
                                <i class="fas fa-plus"></i> ADD ITEM
                            </a>
                            <a class="collapse-item" href="#">
                                <i class="fas fa-tags"></i> ADD CATEGORIES
                            </a>
                        </div>
                    </div>
                </li>

                <!-- Customers Group -->
                 <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCustomers"
                        aria-expanded="false" aria-controls="collapseCustomers">
                        <div class="nav-link-content"><i class="fas fa-users"></i> <span>Customers</span></div>
                        <i class="fas fa-chevron-down arrow-icon"></i>
                    </a>
                    <div id="collapseCustomers" class="collapse" data-parent="#accordionSidebar">
                        <div class="collapse-inner">
                            <a class="collapse-item" href="#">
                                <i class="fas fa-user-plus"></i> ADD NEW CUSTOMER
                            </a>
                        </div>
                    </div>
                </li>

                 <li class="nav-item">
                    <a class="nav-link" href="#">
                        <div class="nav-link-content"><i class="fas fa-chart-bar"></i> <span>Reports</span></div>
                    </a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="#">
                        <div class="nav-link-content"><i class="fas fa-database"></i> <span>Backup & Restore</span></div>
                    </a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="#">
                        <div class="nav-link-content"><i class="fas fa-cog"></i> <span>Settings</span></div>
                    </a>
                </li>

            </div>

            <!-- User Profile Bottom -->
            <div class="sidebar-user">
                <div class="user-info">
                    <div class="user-avatar">LR</div>
                    <div class="user-details">
                        <h6>dilshansandaru</h6>
                        <span>AUTHORIZED OPERATOR</span>
                    </div>
                </div>
                <a href="#" class="logout-link">
                    <i class="fas fa-sign-out-alt"></i> LOGOUT SESSION
                </a>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar topbar mb-4">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <div class="page-title">DASHBOARD</div>
                    <ul class="navbar-nav ml-auto">
                        <div class="search-wrapper">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Quick search...">
                        </div>
                    </ul>
                </nav>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Content Row Ratings -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
                            <div class="stats-card d-flex align-items-center">
                                <div class="icon-box bg-blue"><i class="fas fa-shopping-cart"></i></div>
                                <div class="stats-info">
                                    <h6>Active Rentals</h6>
                                    <h3>0</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
                            <div class="stats-card d-flex align-items-center">
                                <div class="icon-box bg-purple"><i class="fas fa-box-open"></i></div>
                                <div class="stats-info">
                                    <h6>Total Inventory</h6>
                                    <h3>3</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
                            <div class="stats-card d-flex align-items-center">
                                <div class="icon-box bg-green"><i class="fas fa-users"></i></div>
                                <div class="stats-info">
                                    <h6>Total Customers</h6>
                                    <h3>1</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4 mb-xl-0">
                            <div class="stats-card d-flex align-items-center">
                                <div class="icon-box bg-orange"><i class="fas fa-dollar-sign"></i></div>
                                <div class="stats-info">
                                    <h6>Total Revenue</h6>
                                    <h3>$0.00</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Layout Grid 2 Rows -->
                    <div class="row">
                        <!-- Left Column (Orders) -->
                        <div class="col-lg-8">
                            <!-- Recent Orders Table -->
                            <div class="content-card">
                                <div class="card-header-clean">
                                    <span class="card-title-text">Recent Orders</span>
                                    <a href="#" class="view-all">View all</a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-custom">
                                        <thead>
                                            <tr>
                                                <th scope="col" style="width: 25%;">Customer</th>
                                                <th scope="col" style="width: 25%;">Date Range</th>
                                                <th scope="col" style="width: 25%;">Amount</th>
                                                <th scope="col" style="width: 25%;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody><!-- Dynamic Rows --></tbody>
                                    </table>
                                </div>
                                <div class="empty-state">No orders yet</div>
                            </div>

                            <!-- Inventory Alerts -->
                            <div class="inventory-section">
                                <div class="alert-header-row">
                                    <div class="alert-title-red">
                                        <i class="fas fa-exclamation-circle"></i> Inventory Priority Alerts
                                    </div>
                                    <div class="badge-red">1 ITEMS</div>
                                </div>
                                
                                <div class="critical-item-box">
                                    <div>
                                        <span class="item-name-lg">Yamaha TF5 Mixer</span>
                                        <span class="item-status-sm">STATUS: CRITICAL AVAILABILITY</span>
                                    </div>
                                    <div>
                                        <span class="item-avail-qty">2</span>
                                        <span class="item-avail-label">AVAILABLE</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column (Alerts) -->
                        <div class="col-lg-4">
                            <!-- Delayed Returns -->
                            <div class="alert-side-card">
                                <div class="alert-icon-title">
                                    <i class="fas fa-exclamation-triangle text-orange"></i>
                                    <span>Delayed Returns</span>
                                </div>
                                <div class="empty-text-italic">All equipment on schedule</div>
                            </div>

                            <!-- Upcoming Returns -->
                            <div class="alert-side-card">
                                <div class="alert-icon-title">
                                    <i class="far fa-clock text-primary"></i>
                                    <span>Upcoming Returns (3 Days)</span>
                                </div>
                                <div class="empty-text-italic">No returns due within 3 days</div>
                            </div>

                            <!-- Inventory Health -->
                            <div class="health-card">
                                <div class="card-title-text mb-4">Inventory Health</div>
                                
                                <div class="progress-group">
                                    <div class="progress-label">
                                        <span>Good Condition</span>
                                        <span>3/3</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>

                                <div class="progress-group mb-0">
                                    <div class="progress-label">
                                        <span>Damaged/Under Repair</span>
                                        <span>0/3</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Bootstrap core JavaScript-->
    <script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/vendor/jquery-easing/jquery.easing.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/sb-admin-2.min.js'); ?>"></script>

    <script>
        // Accordion behavior
        $('.collapse').on('show.bs.collapse', function () {
            $('.collapse.show').not(this).collapse('hide');
        });
    </script>

</body>
</html>