
<?php
require_once "../../config/database.php";

$query = "SELECT products.*, categories.name AS category_name
          FROM products
          INNER JOIN categories
          ON products.category_id = categories.id
          ORDER BY products.id DESC";

$result = mysqli_query($conn, $query);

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

                        <?php if(mysqli_num_rows($result) > 0) { ?>

                            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                                <tr>

                                    <td><?php echo $row['id']; ?></td>

                                    <td><?php echo $row['name']; ?></td>

                                    <td><?php echo $row['category_name']; ?></td>

                                    <td><?php echo $row['price']; ?></td>

                                    <td>

                                        <?php if($row['stock_quantity'] == 0) { ?>

                                            <span class="stock-badge out-of-stock">
                                                Out of Stock
                                            </span>

                                        <?php } elseif($row['stock_quantity'] <= 10) { ?>

                                            <span class="stock-badge low-stock">
                                                Low Stock (<?php echo $row['stock_quantity']; ?>)
                                            </span>

                                        <?php } else { ?>

                                            <span class="stock-badge available-stock">
                                                Available (<?php echo $row['stock_quantity']; ?>)
                                            </span>

                                        <?php } ?>

                                    </td>

                                    <td><?php echo $row['batch_number']; ?></td>

                                    <td><?php echo $row['expiry_date']; ?></td>

                                    <td>
                                        <?php if($row['status'] == 'active') { ?>

                                            <span class="status-badge active-status">
                                                  Active
                                            </span>

                                         <?php } else { ?>

                                             <span class="status-badge inactive-status">
                                                  Inactive
                                             </span>

                                        <?php } ?></td>

                                    <td>
                                        <!-- Edit and Delete buttons -->
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="9" class="table-empty-message">
                                    Products are not available.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>

<?php include '../includes/footer.php'; ?>
