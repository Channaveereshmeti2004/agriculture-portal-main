
<?php
// XAMPP local database settings
$servername = "localhost";     // XAMPP default
$username   = "root";          // XAMPP default
$password   = "Channa@12";              // XAMPP default (empty)
$dbname     = "agriculture_porta";  // Replace with your actual database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

