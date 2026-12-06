<?php include '../db.php'; ?>

<?php
// 🔥 DELETE
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $conn->query("DELETE FROM team_players WHERE id=$id");
}

// 🔥 UPDATE TEAM
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $team = $_POST['team'];

  $conn->query("UPDATE team_players SET team_name='$team' WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Team Players</title>

<style>
body {
  font-family: Arial;
  background: #0f2027;
  color: white;
  text-align: center;
}

h2 {
  margin-top: 20px;
}

.team-box {
  background: rgba(255,255,255,0.05);
  margin: 20px auto;
  padding: 15px;
  width: 80%;
  border-radius: 10px;
}

table {
  width: 100%;
  margin-top: 10px;
  border-collapse: collapse;
}

th, td {
  padding: 10px;
  border-bottom: 1px solid #555;
}

button {
  padding: 6px 12px;
  background: #00c6ff;
  border: none;
  color: white;
  cursor: pointer;
  border-radius: 5px;
}

.delete {
  color: red;
  text-decoration: none;
  margin-left: 10px;
}
</style>
<?php include '../includes/header.php'; ?>

</head>
<body>

<h2>🏏 Team Players Result</h2>

<?php
$teams = $conn->query("SELECT * FROM teams");

while($t = $teams->fetch_assoc()){

  $teamName = $t['team_name'];
?>

<div class="team-box">

<h3><?php echo $teamName; ?></h3>

<table>
<tr>
  <th>Player</th>
  <th>Team</th>
  <th>Action</th>
</tr>

<?php
$players = $conn->query("SELECT * FROM team_players WHERE team_name='$teamName'");

while($p = $players->fetch_assoc()){
?>

<tr>
<form method="POST">
  <td><?php echo $p['player_name']; ?></td>

  <td>
    <input type="text" name="team" value="<?php echo $p['team_name']; ?>">
    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
  </td>

  <td>
    <button name="update">Update</button>
    <a class="delete" href="?delete=<?php echo $p['id']; ?>">Delete</a>
  </td>
</form>
</tr>

<?php } ?>

</table>

</div>

<?php } ?>

<br>

<a href="../export_pdf.php" style="color:yellow;">⬇ Download PDF</a>

</body>
</html>