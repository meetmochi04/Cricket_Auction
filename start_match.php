<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Start Match</title>
<link rel="stylesheet" href="assets/css/scoreboard.css">
<a href="points_table.php" style="background:purple; color:white; padding:10px; border-radius:5px; text-decoration:none;">📊 View Points Table & Stats</a>
</head>

<body>

<h1>🏏 Start Match</h1>

<form action="scoreboard.php" method="GET" class="start-box">

<select name="team1" required>
<option value="">Select Team 1</option>
<?php
$res = $conn->query("SELECT DISTINCT team_name FROM team_players");
while($t = $res->fetch_assoc()){
  echo "<option>".$t['team_name']."</option>";
}
?>
</select>

<select name="team2" required>
<option value="">Select Team 2</option>
<?php
$res = $conn->query("SELECT DISTINCT team_name FROM team_players");
while($t = $res->fetch_assoc()){
  echo "<option>".$t['team_name']."</option>";
}
?>
</select>

<input type="number" name="overs" placeholder="Total Overs" required>

<select name="batting" required>
<option value="">Who Bat First?</option>
<option value="team1">Team 1</option>
<option value="team2">Team 2</option>
</select>

<button type="submit">🚀 Start Match</button>

</form>
<div style="margin: 20px 0;">
    <a href="history.php">
        <button style="background: gold; color: black; padding: 10px 20px; font-weight: bold; border-radius: 5px; cursor: pointer; border: none;">
            📜 View Match History
        </button>
    </a>
</div>

</body>
</html>