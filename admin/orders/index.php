
<?php
require_once "../../config/database.php";

include '../includes/header.php';
include '../includes/sidebar.php';

$query = "SELECT orders.*
   FROM orders
   INNER JOIN users
   ON orders.user_id = users.id
   ORDER BY orders.id DESC";

$result = mysqli_query($conn, $query);

?>


<main class="main-container">

<?php include '../includes/topbar.php'; ?>

    <div class="management-page">

        <div class="management-header">

            <h2 class="management-title">
                Orders Management
            </h2>

            <button type="button" class="management-add-btn">
                + Add Order
            </button>

        </div>

        <div class="table-container">

            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User ID</th>
                            <th>Total Amount</th>
                            <th>Shipping Name</th>
                            <th>Shipping Phone</th>
                            <th>Shipping Address</th>
                            <th>Shipping City</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0) { ?>
                           <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id'] ?></td>
                            <td><?php echo $row['user_id'] ?></td>
                            <td><?php echo $row['total_amount'] ?></td>
                            <td><?php echo $row['shipping_name'] ?></td>
                            <td><?php echo $row['shipping_phone'] ?></td>
                            <td><?php echo $row['shipping_address'] ?></td>
                            <td><?php echo $row['shipping_city'] ?></td>
                            <td><?php echo $row['status'] ?></td>

                        </tr>
                         <?php } ?>
                        <?php } else {?>
                        <tr>
                            <td colspan="9" class="table-empty-message">Orders are not available.</td>
                        </tr>
                        <?php } ?>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>


<?php include '../includes/footer.php'; ?>
