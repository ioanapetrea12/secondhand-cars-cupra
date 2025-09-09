<?php
require_once 'db/db_connect.php';

$message = "";
$car = null;

// Get car from database if ID is passed in URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    $car = $stmt->fetch();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST['id'];
    $model = $_POST['model'];
    $engine_power = $_POST['engine_power'];
    $fuel = $_POST['fuel'];
    $price = $_POST['price'];
    $color = $_POST['color'];
    $age = $_POST['age'];
    $history = $_POST['history'];

    $stmt = $pdo->prepare("UPDATE cars SET model=?, engine_power=?, fuel=?, price=?, color=?, age=?, history=? WHERE id=?");
    $stmt->execute([$model, $engine_power, $fuel, $price, $color, $age, $history, $id]);

    $message = "Cupra updated successfully!";
    // Refresh the form with the updated data
    header("Location: edit_cupra.php?id=" . $id . "&updated=1");
    exit;
}

// Show success message if redirected
if (isset($_GET['updated'])) {
    $message = "Cupra updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Cupra</title>
    <nav class="navbar" style="margin-bottom: 20px;">
        <a href="index.php"> Home</a> |
        <a href="add_car.php"> Add Cupra</a> |
        <a href="about.php"> About</a> |
        <a href="edit_car.php"> Edit Cupra</a> |
        <a href="delete_car.php"> Delete Cupra</a>
    </nav>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_edit.css">
</head>
<body>

<h1 style="text-align: center;">Edit Cupra</h1>

<?php if ($message): ?>
    <p class="message"><?= $message ?></p>
<?php endif; ?>

<?php if ($car): ?>
<form method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($car['id']) ?>">

    <label>Model:
        <input type="text" name="model" value="<?= htmlspecialchars($car['model']) ?>" required>
    </label>

    <label>Engine Power (HP):
        <input type="number" name="engine_power" value="<?= htmlspecialchars($car['engine_power']) ?>" required>
    </label>

    <label>Fuel Type:
        <select name="fuel" required>
            <?php foreach (['Petrol', 'Diesel', 'Electric', 'Hybrid'] as $fuel): ?>
                <option value="<?= $fuel ?>" <?= $car['fuel'] === $fuel ? 'selected' : '' ?>><?= $fuel ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Price (€):
        <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($car['price']) ?>" required>
    </label>

    <label>Color:
        <input type="text" name="color" value="<?= htmlspecialchars($car['color']) ?>" required>
    </label>

    <label>Age (years):
        <input type="number" name="age" value="<?= htmlspecialchars($car['age']) ?>" required>
    </label>

    <label>History:
        <textarea name="history"><?= htmlspecialchars($car['history']) ?></textarea>
    </label>

    <button type="submit">Save Changes</button>
</form>
<?php else: ?>
    <p style="text-align: center; color: red;">No Cupra found with that ID.</p>
<?php endif; ?>

</body>
</html>
