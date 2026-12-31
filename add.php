<?php
require 'connect.php';

$city_id = '';
$price = '';
$hotel_id = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $city = $_POST['city_name'] ?? '';
    $price = trim($_POST['price'] ?? '');
    $hotel = $_POST['hotel_name'] ?? '';

    if ($city === '' || mb_strlen($city) > 100) {
        $error = 'Enter a city name.';
    } elseif (!filter_var($price, FILTER_VALIDATE_INT) || $price < 1) {
        $error = 'Enter a price.';
    } elseif (!filter_var($hotel_ID, FILTER_VALIDATE_INT)) {
        $error = 'Choose an hotel.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO exam_cities (city_ID) VALUES (?, ?, ?)');
        $stmt->execute([$city_name, $price, $city_ID]);
        header('Location: index.php');
        exit;
    }
}

$citiess = $pdo->query('SELECT * FROM exam_cities')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add Hotel</h1>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <p>city: <input type="text" name="city" value="<?= htmlspecialchars($city_id) ?>"></p>
        <p>:price <input type="number" name="price" value="<?= htmlspecialchars($PRICE) ?>"></p>
        <p>:hotel <input type="text" name="hotel" value="<?= htmlspecialchars($hotel_id)?>"></p>
        <button type="submit">Add</button>
    </form>
    <p><a href="index.php">Back</a></p>
</body>
</html>