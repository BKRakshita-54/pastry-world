
<!DOCTYPE html>
<html>
<head>
    <title>All Orders</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php
    $host = "localhost";
    $user = "root";
    $pass = "";
        $dbname = "cake_app_db";

    $conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
<?php

$result = mysqli_query($conn, "SELECT * FROM cake_orders");
?>
</head>

<body style="background:#f8f1f4;">

<nav class="navbar" style="background:#d48ba1;">
  <div class="container-fluid">
    <a class="navbar-brand text-white fw-bold fs-4">Pastry World</a>
  </div>
</nav>

<div class="container mt-4">
    <h2 class="text-center" style="color:#7db8b3;">All Cake Orders</h2>

    <table class="table table-bordered table-white mt-4">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Flavor</th>
            <th>Toppings</th>
            <th>Design File</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['customer_name'] ?></td>
            <td><?= $row['flavor'] ?></td>
            <td><?= $row['toppings'] ?></td>

            <td>
                <?php if($row['design_file'] != "") { ?>
                    <a href="uploads/<?= $row['design_file'] ?>" target="_blank">View</a>
                <?php } else { echo "None"; } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
