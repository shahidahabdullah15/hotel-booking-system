<?php

include 'db.php';

if(isset($_GET['search'])){

    $search = $_GET['search'];

    $result = mysqli_query(
    $conn,
    "SELECT * FROM hotels
    WHERE hotel_name LIKE '%$search%'
    OR location LIKE '%$search%'"
    );

}else{

    $result = mysqli_query(
    $conn,
    "SELECT * FROM hotels"
    );

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Hotels</title>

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

<h1>Available Hotels</h1>
<form method="GET" class="mb-4">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Hotel">

<br>

<button
class="btn btn-primary">

Search

</button>

</form>

<?php while($hotel = mysqli_fetch_assoc($result)){ ?>

<div class="card mt-3">

    <div class="card-body">

        <h3>
            <?php echo $hotel['hotel_name']; ?>
        </h3>

        <p>
            Location:
            <?php echo $hotel['location']; ?>
        </p>

        <p>
            RM <?php echo $hotel['price']; ?>
        </p>

        <img
        src="<?php echo $hotel['image']; ?>"
        width="300">

        <br><br>

        <a href="hotel-details.php?id=<?php echo $hotel['id']; ?>">

        <button class="btn btn-primary">

        View Details

        </button>

        </a>

    </div>

</div>

<?php } ?>

</div>

</body>
</html>