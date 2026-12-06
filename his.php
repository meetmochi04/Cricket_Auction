<?php
include 'db.php';
// અહીં આપણે 'match_history' ટેબલમાંથી ડેટા લઈશું
$query = "SELECT * FROM match_history ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Match History</title>
    <style>
        body { background: #111; color: white; font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: #222; }
        th, td { padding: 12px; border: 1px solid #333; text-align: left; }
        th { background: #facc15; color: black; }
        .win-tag { color: #4caf50; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Keshav Cup 4 - Match History</h2>
    <table>
        <tr>
            <th>Teams</th>
            <th>Result</th>
            <th>Total Score</th>
            <th>Date</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['team1'] . " vs " . $row['team2']; ?></td>
            <td class="win-tag"><?php echo $row['winner_msg']; ?></td>
            <td><?php echo $row['final_score']; ?></td>
            <td><?php echo $row['match_date']; ?></td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="live.php" style="color: #facc15;">← Back to Live Score</a>
</body>
</html>