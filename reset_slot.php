<?php
include 'db.php';

$category = $_GET['category'];

$conn->query("DELETE FROM team_players WHERE category='$category'");
$conn->query("DELETE FROM team_turns WHERE category='$category'");

echo "done";
?>