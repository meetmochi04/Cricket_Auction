<?php
$conn = new mysqli("localhost", "root", "", "auction");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>