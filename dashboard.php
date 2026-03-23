<?php
session_start();

$conn = new mysqli("localhost", "root", "", "cab_booking");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pickup = $_POST['pickup'];
    $drop = $_POST['drop'];
    $car = $_POST['car_type'];
    $distance = $_POST['distance'];
    $price = $_POST['price'];

    $sql = "INSERT INTO bookings (user_name, pickup, drop_location, car_type, distance, price)
            VALUES ('$user','$pickup','$drop','$car','$distance','$price')";

    if ($conn->query($sql)) {
        echo "<script>alert('🚖 Booking Confirmed!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cab Booking</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #eef2f7;
}

/* HEADER */
.header {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.header h2 {
    margin: 0;
}

.nav {
    display: flex;
    gap: 10px;
}

.nav a {
    text-decoration: none;
    color: white;
    background: rgba(255,255,255,0.2);
    padding: 8px 12px;
    border-radius: 6px;
}

/* CONTAINER */
.container {
    width: 95%;
    max-width: 1000px;
    margin: 20px auto;
}

/* BOOKING BOX */
.box {
    background: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

input {
    width: 40%;
    padding: 12px;
    margin: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

/* BUTTON */
button {
    padding: 10px 15px;
    background: #2a5298;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

/* CARS */
.cars {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    margin-top: 20px;
}

.car {
    width: 260px;
    background: white;
    padding: 15px;
    margin: 10px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.car:hover {
    transform: scale(1.05);
}

.price {
    color: green;
    font-weight: bold;
}

/* MOBILE */
@media(max-width: 768px) {
    input {
        width: 80%;
    }

    .cars {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<script>
function calculateDistance() {
    return Math.floor(Math.random() * 10) + 1;
}

function bookCab(car, rate) {

    let pickup = document.getElementById("pickup").value;
    let drop = document.getElementById("drop").value;

    if (pickup === "" || drop === "") {
        alert("Enter locations!");
        return;
    }

    let distance = calculateDistance();
    let price = distance * rate;

    document.getElementById("car_type").value = car;
    document.getElementById("distance").value = distance;
    document.getElementById("price").value = price;

    alert(
        "🚖 Booking Confirmed!\n\n" +
        "Car: " + car + "\n" +
        "Distance: " + distance + " km\n" +
        "Price: ₹" + price
    );

    document.getElementById("bookingForm").submit();
}
</script>
</head>

<body>

<div class="header">
    <h2>🚖 Cab Booking</h2>

    <div class="nav">
        <span>👤 <?php echo $user; ?></span>
        <a href="history.php">📊 History</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

<div class="box">
    <h3>📍 Enter Ride Details</h3>

    <form id="bookingForm" method="POST">
        <input type="text" name="pickup" id="pickup" placeholder="Pickup Location">
        <input type="text" name="drop" id="drop" placeholder="Drop Location">

        <input type="hidden" name="car_type" id="car_type">
        <input type="hidden" name="distance" id="distance">
        <input type="hidden" name="price" id="price">
    </form>
</div>

<div class="cars">

<div class="car">
    <h3>Mini 🚗</h3>
    <p>₹10/km</p>
    <p class="price">Budget</p>
    <button onclick="bookCab('Mini',10)">Book</button>
</div>

<div class="car">
    <h3>Sedan 🚘</h3>
    <p>₹15/km</p>
    <p class="price">Comfort</p>
    <button onclick="bookCab('Sedan',15)">Book</button>
</div>

<div class="car">
    <h3>SUV 🚙</h3>
    <p>₹20/km</p>
    <p class="price">Luxury</p>
    <button onclick="bookCab('SUV',20)">Book</button>
</div>

</div>

</div>

</body>
</html>