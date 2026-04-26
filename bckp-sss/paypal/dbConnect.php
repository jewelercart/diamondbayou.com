<?php
// Database configuration
define('DB_HOST', 'localhost'); 
define('DB_USERNAME', 'goddev_diamonds'); 
define('DB_PASSWORD', 'Vb9pxPFJx=^Q'); 
define('DB_NAME', 'goddev_diamonds');

// Connect with the database
$db = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Display error if failed to connect
if ($db->connect_errno) {
    printf("Connect failed: %s\n", $db->connect_error);
    exit();
}