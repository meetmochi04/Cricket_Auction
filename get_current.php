<?php
include 'db.php';

// 🔥 Get current selected player
$res = $conn->query("SELECT * FROM auction_state WHERE id=1");

if($res && $res->num_rows > 0){
    $data = $res->fetch_assoc();
    echo json_encode($data);
} else {
    echo json_encode([
        "player_id" => null,
        "team_name" => null,
        "category" => null
    ]);
}
?>