<?php
include 'db.php';

// 🔥 Check POST data
if(isset($_POST['id']) && isset($_POST['team']) && isset($_POST['category'])){

    $id = intval($_POST['id']);
    $team = mysqli_real_escape_string($conn, $_POST['team']);
    $category = intval($_POST['category']);

    // 🔥 1. PLAYER ALREADY SELECTED CHECK
    $checkPlayer = $conn->query("
        SELECT * FROM team_players 
        WHERE player_id='$id' AND category='$category' AND is_active=1
    ");

    if($checkPlayer->num_rows > 0){
        echo "❌ Player Already Selected";
        exit;
    }

    // 🔥 2. TEAM ALREADY PLAYED CHECK (NEW 🔥)
    $checkTeam = $conn->query("
        SELECT * FROM team_turns 
        WHERE team_name='$team' AND category='$category'
    ");

    if($checkTeam->num_rows > 0){
        echo "❌ Team Already Played";
        exit;
    }

    // 🔥 3. PLAYER FETCH
    $res = $conn->query("SELECT * FROM players WHERE id='$id'");

    if($res->num_rows > 0){

        $p = $res->fetch_assoc();

        // 🔥 4. INSERT INTO team_players
        $conn->query("
            INSERT INTO team_players 
            (team_name, player_name, image, category, player_id, is_active)
            VALUES 
            ('$team', '".$p['name']."', '".$p['image']."', '$category', '$id', 1)
        ");

        // 🔥 5. STORE TEAM TURN (IMPORTANT 🔥)
        $conn->query("
            INSERT INTO team_turns (team_name, category)
            VALUES ('$team', '$category')
        ");

        echo $p['name'];

    } else {
        echo "❌ Player not found";
    }

} else {
    echo "❌ Invalid Request (No Data)";
}
$conn->query("
UPDATE auction_state 
SET player_id='$id', team_name='$team', category='$category'
WHERE id=1
");
$data = [
  "player_id" => $id,
  "team_name" => $team,
  "category" => $category
];

file_put_contents("current.json", json_encode($data));
?>