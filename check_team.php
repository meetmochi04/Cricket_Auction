<?php
include 'db.php';

$team = $_GET['team'];
$category = $_GET['category'];

$res = $conn->query("SELECT * FROM team_turns 
WHERE team_name='$team' AND category='$category'");

if($res->num_rows > 0){
  echo "USED";
} else {
  echo "OK";
}
?>