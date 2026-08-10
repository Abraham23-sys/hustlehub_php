<?php
/**
 * db_connect.php
 * Shared MySQLi database connection for HustleHub.
 * Included by process_registration.php and view_listings.php.
 */

$db_host = "localhost";
$db_user = "root";
$db_pass = "";        // default XAMPP MySQL has no password
$db_name = "hustlehub_db";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
