<?php

include 'db.php';

if(isset($_POST['add'])){

    $hotel_name = $_POST['hotel_name'];
    $location = $_POST['location'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $sql = "INSERT INTO hotels
    (hotel_name,location,price,image)
    VALUES
    ('$hotel_name','$location','$price','$image')";

    mysqli_query($conn,$sql);

    echo "Hotel Added Successfully";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Hotel</title>
</head>
<body>

<h1>Add Hotel</h1>

<form method="POST">

    <input type="text"
           name="hotel_name"
           placeholder="Hotel Name"
           required>

    <br><br>

    <input type="text"
           name="location"
           placeholder="Location"
           required>

    <br><br>

    <input type="number"
           name="price"
           placeholder="Price"
           required>

    <br><br>

    <input type="text"
           name="image"
           placeholder="Image URL"
           required>

    <br><br>

    <button type="submit"
            name="add">
        Add Hotel
    </button>

</form>

</body>
</html>