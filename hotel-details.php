<?php

include 'db.php';

$id = $_GET['id'];

$result = mysqli_query(
$conn,
"SELECT * FROM hotels WHERE id=$id"
);

$hotel = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Hotel Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

<h1>

<?php echo $hotel['hotel_name']; ?>

</h1>

<img
src="<?php echo $hotel['image']; ?>"
width="500">

<br><br>

<p>

Location:
<?php echo $hotel['location']; ?>

</p>

<p>

Price:
RM <?php echo $hotel['price']; ?>

</p>

<a href="booking.php?hotel_id=<?php echo $hotel['id']; ?>">

<button class="btn btn-success">

Book Now

</button>

</a>

</div>

</body>
</html>