<?php
require 'connect.php';

$hotels = $pdo->query("SELECT exam_hotels.*, exam_hotels.hotel_id FROM exam_hotels
    LEFT JOIN exam_cities ON exam_cities.city_id = exam_cities.city_id")->fetchAll();
?>
<link rel="stylesheet" href="style.css">
<h1>Hotels</h1>
<a href="add.php">Add a Hotel</a>

<table>
    <tr><th>City</th><th>Hotel</th></tr>
    <?php foreach ($hotels as $h): ?>
    <tr>
        <td><?= htmlspecialchars($h['hotel_name']) ?></td>
        <td><?= htmlspecialchars($h['city_name']) ?></td>
        <td><?= htmlspecialchars($h['PRICE'] ?? 'None') ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<!DOCTYPE html>
<html>
<body>

<form action="/add.php">
  <label for="name">Hotel_name:</label><br>
  <input type="text" id="hotel_id" name="Hotel_name" value=""><br>
  <label for="price">price:</label><br>
  <input type="number" id="PRICE" name="Price" value=""><br><br>
  <label for="city_id">city:</label><br>
  <input type="number" id="city_id" name="city_id" value=""><br><br>
  <input type="submit" value="Submit">
</form> 

</body>
</html>
