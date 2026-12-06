<?php
include 'db.php';

// બ્રાઉઝરને જણાવો કે આપણે POST ડેટા સ્વીકારીએ છીએ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // scoreboard.php માંથી મોકલેલો ડેટા મેળવો
    $team1_name = $_POST['team1_name'] ?? 'Team 1';
    $team2_name = $_POST['team2_name'] ?? 'Team 2';
    $team1_score = intval($_POST['team1_score'] ?? 0);
    $team2_score = intval($_POST['team2_score'] ?? 0);
    $team1_wickets = intval($_POST['team1_wickets'] ?? 0);
    $team2_wickets = intval($_POST['team2_wickets'] ?? 0);
    $winner = $_POST['winner'] ?? '';
    $result_desc = $_POST['result_desc'] ?? '';
    $match_stats = $_POST['match_stats'] ?? ''; // આ JSON સ્ટ્રિંગ છે

    // ડેટાબેઝમાં ઇન્સર્ટ કરવાની ક્વેરી
    // ખાતરી કરજે કે તારા ટેબલનું નામ 'match_history' છે
    $sql = "INSERT INTO match_history (team1_name, team2_name, team1_score, team2_score, team1_wickets, team2_wickets, winner, result_desc, match_stats) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiiiisss", $team1_name, $team2_name, $team1_score, $team2_score, $team1_wickets, $team2_wickets, $winner, $result_desc, $match_stats);

    if ($stmt->execute()) {
        echo "Success: Match saved successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid Request Method";
}
?>