<?php
require_once 'db/db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $model = $_POST['model'] ?? '';
    $engine_power = $_POST['engine_power'] ?? '';
    $fuel = $_POST['fuel'] ?? '';
    $price = $_POST['price'] ?? '';
    $color = $_POST['color'] ?? '';
    $age = $_POST['age'] ?? '';
    $history = $_POST['history'] ?? '';

    if ($model && $engine_power && $fuel && $price && $color && $age) {
        $errors = [];

        if (!preg_match("/^[A-Za-z0-9 ]+$/", $model)) {
            $errors[] = "Model should contain only letters.";
        }

        if (!is_numeric($engine_power) || $engine_power <= 0 || $engine_power > 2000) {
            $errors[] = "Engine power should be a number";
        }

        if (!is_numeric($price) || $price <= 0) {
            $errors[] = "Price should be a number";
        }

        if (!preg_match("/^[A-Za-z ]+$/", $color)) {
            $errors[] = "Color should contain only letters.";
        }

        if (!is_numeric($age) || $age < 0 || $age > 30) {
            $errors[] = "Age should be maximum 30 years";
        }

        if(empty($errors)){
            $stmt = $pdo->prepare("INSERT INTO cars (model, engine_power, fuel, price, color, age, history)
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$model, $engine_power, $fuel, $price, $color, $age, $history]);

            $message = "Cupra successfully added!";
        }else {
            $message = "Please see these errors:<br>" . implode("<br>", $errors);
        }
        
    } else {
        $message = "Please fill out all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add a Cupra</title>
    <link rel="stylesheet" href="css/style.css">
    <nav class="navbar" style="margin-bottom: 20px;">
        <a href="index.php"> Home</a> |
        <a href="add_car.php"> Add Cupra</a> |
        <a href="about.php"> About</a> |
        <a href="edit_car.php"> Edit Cupra</a> |
        <a href="delete_car.php"> Delete Cupra</a>
    </nav>
</head>
<body>
    <div class="container">
        <h1>Add a New Cupra</h1>

        <?php if ($message): ?>
            <p style="color: <?= strpos($message, 'successfully') ? 'green' : 'red' ?>"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Model:
                <select name="model" required>
                    <option value="">Select</option>
                    <option value="Cupra Formentor">Formentor</option>
                    <option value="Cupra Leon">Leon</option>
                    <option value="Cupra Born">Born</option>
                    <option value="Cupra Ateca">Ateca</option>
                    <!--<option value="Cupra Formentor VZ5">Formentor VZ5</option>-->
                </select>
            </label><br><br>

            <label>Engine Power (HP): <input type="number" name="engine_power" required></label><br><br>
            <label>Fuel Type:
                <select name="fuel" required>
                    <option value="">Select</option>
                    <option>Petrol</option>
                    <option>Diesel</option>
                    <option>Electric</option>
                    <option>Hybrid</option>
                </select>
            </label><br><br>

            <label>Price (€): <input type="number" step="0.01" name="price" required></label><br><br>
        <!--<label>Color: <input type="text" name="color" required></label><br><br>-->
            <label>Color:
                <select name="color" required>
                    <option value="">Select</option>
                    <option value="black">Black</option>
                    <option value="red">Red</option>
                    <option value="grey">Grey</option>
                    <option value="white">White</option>
                </select>
            </label><br><br>
            <label>Age (in years): <input type="number" name="age" required></label><br><br>
            <label>History (optional):<br>
                <textarea name="history" rows="4" cols="40"></textarea>
            </label><br><br>

            <button type="submit">Add Cupra</button>
        </form>
    </div>
</body>
</html>
