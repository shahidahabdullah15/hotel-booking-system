<?php

session_start();

include 'db.php';

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
$conn,
"SELECT bookings.*, hotels.hotel_name
FROM bookings
JOIN hotels
ON bookings.hotel_id = hotels.id
WHERE bookings.user_id = '$user_id'"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>My Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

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

<h1>My Bookings</h1>

<table class="table">

<tr>
<th>Hotel</th>
<th>Check In</th>
<th>Check Out</th>
<th>Action</th>
</tr>

<?php while($booking = mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?php echo $booking['hotel_name']; ?>
</td>

<td>
<?php echo $booking['checkin']; ?>
</td>

<td>
<?php echo $booking['checkout']; ?>
</td>

<td>

<a href="delete-booking.php?id=<?php echo $booking['id']; ?>">

<button class="btn btn-danger">

Cancel

</button>

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>