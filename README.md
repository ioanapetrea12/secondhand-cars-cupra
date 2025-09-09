# Second-Hand Cars Inventory

## Overview
This project is a **PHP + MySQL web application** for managing a second-hand car inventory.  
It provides a simple web interface to add new cars, edit existing ones, and delete entries from the database.  
The system is designed as a CRUD (Create, Read, Update, Delete) application, with a clear frontend and backend separation.

---

## Features
- 🚗 **Add Cars** – insert new car details into the inventory.  
- ✏️ **Edit Cars** – update information about existing cars.  
- ❌ **Delete Cars** – remove cars from the inventory.  
- 📋 **View Cars** – display all cars stored in the database.  
- 🔎 **Filtering** – filter cars by fuel type, model, age, or price.  
- 🎨 **User-friendly UI** – built with PHP, CSS, and JavaScript.  

---

## Project Structure
- **api/** – backend API endpoints (PHP)  
  - `get_cars.php` – fetch all cars from the database 

- **css/** – stylesheets for pages  
- **db/** – database connection  
  - `db_connect.php` – MySQL connection script  

- **js/** – JavaScript scripts  
  - `main.js` – frontend logic and API calls  

- **Root PHP pages**  
  - `index.php` – home page (list all cars)  
  - `add_car.php` – add car form  
  - `edit_car.php` – edit car form  
  - `delete_car.php` – delete confirmation  
  - `about.php` – about page  

---

## Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) or another Apache + MySQL environment  
- PHP 8.x  
- MySQL 5.7+  

### Installation
1. Clone this repository:
   ```bash
   git clone https://github.com/ioanapetrea12/secondhand-cars.git
2. Access (https://localhost/secondhand_cars/)
