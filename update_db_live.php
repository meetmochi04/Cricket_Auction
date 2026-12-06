<?php
include 'db.php';

// બધો ડેટા મેળવો
$s   = $_POST['score'] ?? 0;
$w   = $_POST['wickets'] ?? 0;
$t1  = $_POST['team1'] ?? 'Team A';
$t2  = $_POST['team2'] ?? 'Team B';
$ov  = $_POST['overs'] ?? '0.0';
$b   = $_POST['batsman'] ?? 'No Player';
$br  = $_POST['b_runs'] ?? 0;
$bb  = $_POST['b_balls'] ?? 0;
$bw  = $_POST['bowler'] ?? 'No Player';
$bwr = $_POST['bw_runs'] ?? 0;
$bwo = $_POST['bw_overs'] ?? '0.0';
$bww = $_POST['bw_wickets'] ?? 0;
$tgt = $_POST['target'] ?? 0;
$inn = $_POST['inning'] ?? 1;

// ID=1 ફિક્સ રાખીને REPLACE INTO વાપરો
$sql = "REPLACE INTO live_score 
        SET id = 1,
            team1_name = '$t1',
            team2_name = '$t2',
            score = '$s',
            wickets = '$w',
            overs = '$ov',
            batsman = '$b',
            b_runs = '$br',
            b_balls = '$bb',
            bowler = '$bw',
            bw_runs = '$bwr',
            bw_overs = '$bwo',
            bw_wickets = '$bww',
            target = '$tgt',
            inning = '$inn'";

if($conn->query($sql)) {
    echo "Success";
} else {
    echo "SQL Error: " . $conn->error;
}
?>