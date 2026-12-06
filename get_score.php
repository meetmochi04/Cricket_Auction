<?php
include 'db.php';

$innings_id = $_GET['innings_id'];

$inn = $conn->query("SELECT * FROM innings WHERE id=$innings_id")->fetch_assoc();

$balls = $conn->query("SELECT COUNT(*) as t FROM balls WHERE innings_id=$innings_id")->fetch_assoc()['t'];

$overs = floor($balls/6).".".($balls%6);

echo json_encode([
  "score" => $inn['total_runs']."/".$inn['wickets'],
  "overs" => $overs
]);
?>