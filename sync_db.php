<?php
include 'db.php';

if(isset($_GET['runs'])) {
    $t1 = $_GET['team1'];
    $t2 = $_GET['team2'];
    $runs = $_GET['runs'];
    $wickets = $_GET['wickets'];
    $balls = $_GET['balls'];
    $b1_name = $_GET['b1_name'];
    $b1_runs = $_GET['b1_runs'];
    $b1_balls = $_GET['b1_balls'];
    $bw_name = $_GET['bw_name'];
    $bw_runs = $_GET['bw_runs'];
    $bw_balls = $_GET['bw_balls'];
    $bw_wickets = $_GET['bw_wickets'];

    $sql = "UPDATE live_score SET 
            team1='$t1', 
            team2='$t2', 
            runs=$runs, 
            wickets=$wickets, 
            balls=$balls, 
            b1_name='$b1_name', 
            b1_runs=$b1_runs, 
            b1_balls=$b1_balls, 
            bw_name='$bw_name', 
            bw_runs=$bw_runs, 
            bw_balls=$bw_balls, 
            bw_wickets=$bw_wickets 
            WHERE id=1";
            
    $conn->query($sql);
}
?>