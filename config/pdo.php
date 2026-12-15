<?php
// config/pdo.php
// The one database connection file for the whole project.
// Follows section 8 of the PHP handout ("Connecting with PDO").

$conn = new PDO("mysql:host=localhost;dbname=stockify_db;charset=utf8mb4", "root", "");

// Tell PDO to show SQL errors as exceptions instead of hiding them.
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
