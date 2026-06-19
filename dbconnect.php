<?php
// Pull in the credentials
require_once 'config.php';

try {
    // Set up a simple database connection string
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
    
    // Connect to MySQL using PDO
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    
    // Set error mode so database errors are easy to see during development
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // TEMPORARY SUCCESS CHECK (Remove or comment this out later!)
    echo "<p style='color: green; font-family: sans-serif; font-weight: bold;'>
          Success! Connected to the '" . DB_NAME . "' database using user '" . DB_USER . "' flawlessly.
          </p>";

} catch (PDOException $e) {
    // Stop the page if the connection fails
    die("Database connection failed: " . $e->getMessage());
}
?>