
<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../customers/login.php");
    exit;
}

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<main class="main-container">

    <?php include '../includes/topbar.php'; ?>

    <div class="dashboard-content">
        <h1>Dashboard View</h1>
        <p>Welcome to PestiCare Admin Panel.</p>
    </div>

</main>

<?php include '../includes/footer.php'; ?>
