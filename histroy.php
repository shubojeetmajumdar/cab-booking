<?php
session_start();
$conn = new mysqli("localhost", "root", "", "cab_booking");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

$result = $conn->query("SELECT * FROM bookings WHERE user_name='$user'");
?>

<!DOCTYPE html>
<html>
<head>
<title>History</title>
<style>
table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
}
th, td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;
}
th {
    background: #2a5298;
    color: white;
}
</style>
</head>

<body>

<h2 style="text-align:center;">📊 Booking History</h2>

<table>
<tr>
    <th>Pickup</th>
    <th>Drop</th>
    <th>Car</th>
    <th>Driver</th>
    <th>Car No</th>
    <th>Distance</th>
    <th>Price</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['pickup']; ?></td>
    <td><?php echo $row['drop_location']; ?></td>
    <td><?php echo $row['car_type']; ?></td>
    <td><?php echo $row['driver_name']; ?></td>
    <td><?php echo $row['car_number']; ?></td>
    <td><?php echo $row['distance']; ?> km</td>
    <td>₹<?php echo $row['price']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>