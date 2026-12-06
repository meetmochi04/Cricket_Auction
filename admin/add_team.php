<?php
include '../db.php';

if(isset($_POST['submit'])){
  $team = $_POST['team'];

  $conn->query("INSERT INTO teams (team_name)
  VALUES ('$team')");
}
?>

<!DOCTYPE html>
<html>
<head><title>Add Team</title>
<link rel="stylesheet" href="../assets/css/admin.css"></head>
<body>
<?php include '../includes/header.php'; ?>


<div class="container">

<h2>➕ Add Team</h2>

<form method="POST">
  <input type="text" name="team" placeholder="Team Name" required><br>
  <button name="submit">Add Team</button>
</form>

</div>
<hr>

<h3>All Teams</h3>

<?php
$res = $conn->query("SELECT * FROM teams");
while($row = $res->fetch_assoc()){
  echo $row['team_name']."<br>";
}
?>

</body>
</html>