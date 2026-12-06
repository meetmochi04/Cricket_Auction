<?php
include 'db.php';

$id = $_GET['id'];
$category = $_GET['category'];

// 🔥 GET TEAM NAME FIRST
$res = $conn->query("
SELECT team_name FROM team_players 
WHERE player_id='$id' AND category='$category' AND is_active=1
");

if($res->num_rows > 0){

    $row = $res->fetch_assoc();
    $team = $row['team_name'];

    // 🔥 MAKE INACTIVE + REMOVE TEAM
    $conn->query("
    UPDATE team_players 
    SET is_active=0, team_name='' 
    WHERE player_id='$id' AND category='$category'
    ");

    // 🔥 REMOVE TEAM TURN (IMPORTANT)
    $conn->query("
    DELETE FROM team_turns 
    WHERE team_name='$team' AND category='$category'
    ");

    // 🔥 RETURN TEAM NAME TO JS
    echo $team;

} else {
    echo "ERROR";
}
?>