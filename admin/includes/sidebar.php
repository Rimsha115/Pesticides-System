
<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <!-- Sidebar Toggle Button -->
    <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Collapse sidebar" title="Collapse sidebar">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="m15 18-6-6 6-6" />
        </svg>
    </button>

    <!-- Logo -->
    <div class="sidebar-logo">
        <div class="logo-title">
            <h2>PestiCare</h2>
        </div>
        <p>Admin Panel</p>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">

        <a href="../dashboard/index.php"
           class="<?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>"
           data-label="Dashboard"
           title="Dashboard">

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="../products/index.php"
           class="<?= ($current_page == 'products.php') ? 'active' : ''; ?>"
           data-label="Products"
           title="Products">

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m12 3 9 5-9 5-9-5 9-5z"/>
                <path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>
            </svg>
            <span>Products</span>
        </a>

        <a href="../categories/index.php"
           data-label="Categories"
           title="Categories">

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="3" y="3" width="8" height="8" rx="1"/>
                <rect x="13" y="3" width="8" height="8" rx="1"/>
                <rect x="3" y="13" width="8" height="8" rx="1"/>
                <rect x="13" y="13" width="8" height="8" rx="1"/>
            </svg>
            <span>Categories</span>
        </a>

        <a href="../orders/index.php"
           data-label="Orders"
           title="Orders">

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 3h16v18H4z"/>
                <path d="M8 8h8M8 12h8M8 16h5"/>
            </svg>
            <span>Orders</span>
        </a>

        <a href="../customers/index.php"
           data-label="Customers"
           title="Customers">

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="10" cy="7" r="4"/>
                <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span>Customers</span>
        </a>

        <a href="../reports/index.php"
           data-label="Reports"
           title="Reports">

            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 3v18h18"/>
                <path d="m8 15 4-4 4 3 5-7"/>
            </svg>
            <span>Reports</span>
        </a>

    </nav>

    <!-- Logout -->
    <div class="sidebar-bottom">
        <a href="../customers/logout.php" data-label="Logout" title="Logout">

            <span>Logout</span>

             <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M10 17l5-5-5-5"/>
                <path d="M15 12H3"/>
                <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
            </svg>

        </a>
    </div>

</aside>
