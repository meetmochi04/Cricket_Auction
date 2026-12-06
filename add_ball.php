<?php
include 'db.php';

$run = $_POST['run'];
$wicket = isset($_POST['wicket']) ? 1 : 0;
$batsman = $_POST['batsman'];
$bowler = $_POST['bowler'];
$innings_id = $_POST['innings_id'];

$conn->query("INSERT INTO balls 
(innings_id, runs, is_wicket, batsman, bowler)
VALUES 
('$innings_id','$run','$wicket','$batsman','$bowler')");