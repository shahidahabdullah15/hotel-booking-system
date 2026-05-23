<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

}

$hotel_count = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM hotels")
);

$user_id = $_SESSION['user_id'];

$booking_count = mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM bookings WHERE user_id='$user_id'"
)
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="dashboard.php">
Hotel Booking
</a>

<div>

<a class="btn btn-light me-2" href="dashboard.php">
Home
</a>

<a class="btn btn-light me-2" href="hotels.php">
Hotels
</a>

<a class="btn btn-light me-2" href="my-bookings.php">
My Bookings
</a>

<a class="btn btn-danger" href="logout.php">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<h1>
Welcome <?php echo $_SESSION['name']; ?>
</h1>

<div class="card mt-4">
<div class="card-body">

<h3>
Total Hotels:
<?php echo $hotel_count; ?>
</h3>

<h3>
My Bookings:
<?php echo $booking_count; ?>
</h3>

<br>

<div class="d-grid gap-2">

<div class="d-grid gap-2">

<a href="hotels.php"
class="btn btn-primary">
View Hotels
</a>

<br><br>

<a href="my-bookings.php"
class="btn btn-success">
My Bookings
</a>

</div>

</div>

</div>
</div>

</div>
<a href="logout.php">
    <button>Logout</button>
</a>

</body>
</html>