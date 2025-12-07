<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cake_app_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


$name = $_POST['name'];
$phone = $_POST['phone'];
$flavor = $_POST['flavor'];
$weight = $_POST['weight'];
$message = $_POST['message'];


$toppings = "";
if (isset($_POST['toppings'])) {
    $toppings = implode(", ", $_POST['toppings']);
}


$filename = "";
if(!empty($_FILES['design']['name'])) {
    $filename = time() . "_" . $_FILES['design']['name'];
    move_uploaded_file($_FILES['design']['tmp_name'], "uploads/" . $filename);
}


$sql = "INSERT INTO cake_orders 
        (customer_name, phone, flavor, weight, message, toppings, design_file)
        VALUES ('$name', '$phone', '$flavor', '$weight', '$message', '$toppings', '$filename')";

mysqli_query($conn, $sql);


$last_id = mysqli_insert_id($conn);


$orderResult = mysqli_query($conn, "SELECT * FROM cake_orders WHERE id = $last_id");
$order = mysqli_fetch_assoc($orderResult);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Successful</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background:#f8f1f4;
            font-family:'Segoe UI';
        }
        .box {
            max-width:650px;
            margin:auto;
            margin-top:40px;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }
        .heading {
            color:#7db8b3;
            text-align:center;
            margin-bottom:20px;
        }
    </style>
</head>
<body>

<div class="box">

    <h2 class="heading">Your Order Has Been Recorded!</h2>

    <h4 style="color:#d48ba1;">Order Details</h4>
    <hr>

    <p><strong>Name:</strong> <?= $order['customer_name'] ?></p>
    <p><strong>Phone:</strong> <?= $order['phone'] ?></p>
    <p><strong>Flavor:</strong> <?= $order['flavor'] ?></p>
    <p><strong>Weight:</strong> <?= $order['weight'] ?> kg</p>
    <p><strong>Toppings:</strong> <?= $order['toppings'] ?></p>

    <p><strong>Message on Cake:</strong><br>
        <?= nl2br($order['message']) ?>
    </p>

    <p><strong>Uploaded Design:</strong><br>
        <?php if($order['design_file'] != "") { ?>
            <a href="uploads/<?= $order['design_file'] ?>" target="_blank">View Design File</a>
        <?php } else { ?>
            No file uploaded.
        <?php } ?>
    </p>

    <hr>

    <p class="text-center">
        <a href="view_orders.php" class="btn btn-success">View All Orders (Admin)</a>
    </p>
</div>

</body>
</html>
