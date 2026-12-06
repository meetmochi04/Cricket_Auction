<?php
include 'db.php';

$team = $_GET['team'];

$res = $conn->query("SELECT * FROM team_players WHERE team_name='$team'");

$data = [];

while($p = $res->fetch_assoc()){
  $data[] = [
    "name"=>$p['player_name'],
    "image"=>$p['image']
  ];
}

echo json_encode($data);