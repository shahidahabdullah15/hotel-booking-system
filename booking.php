<?php

session_start();

include 'db.php';

$hotel_id = $_GET['hotel_id'];

if(isset($_POST['book'])){

    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO bookings
    (user_id,hotel_id,checkin,checkout)
    VALUES
    ('$user_id','$hotel_id','$checkin','$checkout')";

    mysqli_query($conn,$sql);

    echo " Booking Successful";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Booking</title>
</head>
<body>

<h1>Book Hotel</h1>

<form method="POST">

<label>Check In Date</label>
<br>

<input type="date"
name="checkin"
required>

<br><br>

<label>Check Out Date</label>
<br>

<input type="date"
name="checkout"
required>

<br><br>

<button
type="submit"
name="book">

Confirm Booking

</button>

</form>

</body>
</html>