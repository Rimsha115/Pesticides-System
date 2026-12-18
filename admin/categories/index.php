
<?php
// create database connection 
require_once "../../config/database.php";

include '../includes/header.php';
include '../includes/sidebar.php';

// to fetch all data from table 
$query = "SELECT * FROM categories ORDER BY id DESC";
// to execute that query 
$result = mysqli_query($conn, $query);

?>


<main class="main-container">

<?php include '../includes/topbar.php'; ?>

    <div class="management-page">

        <div class="management-header">

            <h2 class="management-title">
                Categories Management
            </h2>

            <button type="button" class="management-add-btn">
                + Add Category
            </button>

        </div>

        <div class="table-container">

            <div class="table-wrapper">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0) { ?>
                          <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['id'] ?></td>  
                            <td><?php echo $row['name'] ?></td> 
                            <td><?php echo $row['description'] ?></td>             
                        </tr>
                        <?php } ?>
                        <?php } else { ?>

                        <tr>
                            Categories Not Found.
                        </tr>
                        <?php } ?>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</main>

<?php include '../includes/footer.php'; ?>

