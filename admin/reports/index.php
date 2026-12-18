
<?php
require_once "../../config/database.php";

include '../includes/header.php';
include '../includes/sidebar.php';

?>


<main class="main-container">

<?php include '../includes/topbar.php'; ?>

    <div class="management-page">

        <div class="management-header">

            <h2 class="management-title">
                Products Management
            </h2>

            <button type="button" class="management-add-btn">
                + Add Product
            </button>

        </div>

        <div class="table-container">

            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Batch Number</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="9" class="table-empty-message">
                                No products found.
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>


<?php include '../includes/footer.php'; ?>
