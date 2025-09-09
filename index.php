<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Second-Hand Cupras</title>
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
    <h1>Get yourself a cool Cupra today!!</h1>

    <label>Filter by fuel type:</label>
        <select id="fuelFilter">
            <option value="">All</option>
            <option value="Petrol">Petrol</option>
            <option value="Diesel">Diesel</option>
            <option value="Electric">Electric</option>
            <option value="Hybrid">Hybrid</option>
        </select>

    <label>Model: </label>
        <select id="modelFilter">
            <option value="">All</option>
            <option>Cupra Formentor</option>
            <option>Cupra Leon</option>
            <option>Cupra Born</option>
            <option>Cupra Ateca</option>
        </select>
   

    <label>Max Age (years):
        <input type="number" id="ageFilter" min="0">
    </label>

    <label>Max Price (€):
        <input type="number" id="priceFilter" min="0">
    </label>

    <button id="applyFilters">🔍 Apply Filters</button>
    <p id="filterInfo" style="margin-top: 10px; font-weight: bold;"></p>

    <div id="carList" style="margin-top: 20px;"></div>
    <script src="js/main.js"></script>
</body>
</html>
