<!DOCTYPE html>
<html>
<head>
    <title>Pastry World - Cake Order</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            background: #f8f1f4;
            font-family: 'Segoe UI';
        }
        .navbar {
            background: #d48ba1 !important;
        }
        .card {
            border-radius: 12px;
            background: #ffffff;
        }
    </style>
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

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand text-white fw-bold fs-4">
            Pastry World
        </a>
    </div>
</nav>

<!-- MAIN FORM -->
<div class="container mt-5">

    <div class="card p-4 shadow-lg mx-auto" style="max-width:650px;">
        <h2 class="text-center mb-4" style="color:#7db8b3;">Cake Order Form</h2>

        <form action="submit.php" method="POST" enctype="multipart/form-data" id="orderForm">

            <div class="mb-3">
                <label class="form-label" style="color:#4e342e;">Customer Name</label>
                <input type="text" name="name" class="form-control border-secondary">
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#4e342e;">Phone Number</label>
                <input type="text" name="phone" class="form-control border-secondary">
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#4e342e;">Cake Flavor</label>
                <select name="flavor" class="form-select border-secondary">
                    <option value="">Select</option>
                    <option>Chocolate</option>
                    <option>Vanilla</option>
                    <option>Red Velvet</option>
                    <option>Butterscotch</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#4e342e;">Weight (kg)</label>
                <select name="weight" class="form-select border-secondary">
                    <option value="">Select</option>
                    <option>0.5</option>
                    <option>1</option>
                    <option>2</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#4e342e;">Select Toppings</label><br>
                <input type="checkbox" name="toppings[]" value="Choco Chips"> Choco Chips <br>
                <input type="checkbox" name="toppings[]" value="Nuts"> Nuts <br>
                <input type="checkbox" name="toppings[]" value="Sprinkles"> Sprinkles <br>
                <input type="checkbox" name="toppings[]" value="Extra Cream"> Extra Cream <br>
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#4e342e;">Message on Cake</label>
                <textarea name="message" class="form-control border-secondary"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label" style="color:#4e342e;">Upload Cake Design (optional)</label>
                <input type="file" name="design" class="form-control border-secondary">
            </div>

            <button type="submit" class="btn w-100"
                    style="background:#7db8b3; color:white; font-size:18px;">
                Submit Order
            </button>

        </form>
    </div>
</div>

<!-- jQuery Validation + Animation -->
<script>
    $("#orderForm").on("submit", function(e){
        if ($("input[name='name']").val().trim() === "" ||
            $("input[name='phone']").val().trim() === "" ||
            $("select[name='flavor']").val() === "" ||
            $("select[name='weight']").val() === "") {

            alert("Please fill all required fields!");
            e.preventDefault();
        }
    });

    // fade-in animation
    $(".card").hide().fadeIn(800);
</script>

</body>
</html>
