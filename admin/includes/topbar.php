
<?php
$adminName = $_SESSION['name'] ?? 'Admin';

// Generate initials for the profile avatar
$nameParts = preg_split('/\s+/', trim($adminName));
$adminInitials = strtoupper(substr($nameParts[0], 0, 1));

if (count($nameParts) > 1) {
    $adminInitials .= strtoupper(substr($nameParts[1], 0, 1));
}
?>

<header class="admin-topbar">

    <div class="topbar-search">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m16 16 4 4"></path>
        </svg>
        <input type="search" placeholder="Search products, orders, customers...">
    </div>

    <div class="topbar-right">

        <div class="topbar-notification" title="Notifications">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                <path d="M10 21h4"></path>
            </svg>
        </div>

        <div class="topbar-profile">
            <div class="topbar-avatar">
                <?= htmlspecialchars($adminInitials); ?>
            </div>

            <div class="topbar-admin-info">
                <span class="topbar-admin-name">
                    <?= htmlspecialchars($adminName); ?>
                </span>
                <span class="topbar-admin-role">Administrator</span>
            </div>
        </div>

    </div>

</header>
