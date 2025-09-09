<?php
require_once 'db/db_connect.php';

$message = "";
$car = null;

// Load Cupra details based on ID from URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    $car = $stmt->fetch();
}

// Handle deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = $_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$id]);

    $message = "Cupra deleted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Cupra</title>
    <nav class="navbar" style="margin-bottom: 20px;">
        <a href="index.php"> Home</a> |
        <a href="add_car.php"> Add Cupra</a> |
        <a href="about.php"> About</a> |
        <a href="edit_car.php"> Edit Cupra</a> |
        <a href="delete_car.php"> Delete Cupra</a>
    </nav>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_delete.css">
</head>
<body>

<h1 style="text-align: center;">Delete Cupra</h1>

<?php if ($message): ?>
    <p class="message" style="text-align:center; color: green;"><?= $message ?></p>

<?php elseif ($car): ?>
    <div class="delete-box">
        <p>Are you sure you want to delete the following Cupra?</p>
        <ul>
            <li><strong>Model:</strong> <?= htmlspecialchars($car['model']) ?></li>
            <li><strong>Fuel:</strong> <?= htmlspecialchars($car['fuel']) ?></li>
            <li><strong>Price:</strong> €<?= htmlspecialchars($car['price']) ?></li>
        </ul>

        <form method="POST" onsubmit="return confirm('Are you absolutely sure you want to delete this Cupra?');">
            <input type="hidden" name="id" value="<?= $car['id'] ?>">
            <button type="submit" class="confirm-btn">Confirm Delete</button>
        </form>
    </div>

<?php else: ?>
    <p style="text-align: center; color: red;">Cupra not found or ID missing.</p>
<?php endif; ?>

</body>
</html>
