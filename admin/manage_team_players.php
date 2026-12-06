<?php
include '../db.php';

// DELETE player from team
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $conn->query("DELETE FROM team_players WHERE id=$id");
}

// UPDATE team name
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $team = $_POST['team'];

  $conn->query("UPDATE team_players SET team_name='$team' WHERE id=$id");
}
?>
<?php include '../includes/header.php'; ?>
<h2>Manage Team Players</h2>
<link rel="stylesheet" href="../assets/css/admin.css">
<table border="1" cellpadding="10">
<tr>
  <th>Player</th>
  <th>Team</th>
  <th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM team_players");
while($row = $res->fetch_assoc()){
?>
<tr>
     <div class="container">
<h2>Manage Teams</h2>
<form method="POST">
  <td><?php echo $row['player_name']; ?></td>
  <td>
    <input type="text" name="team" value="<?php echo $row['team_name']; ?>">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
  </td>
  <td>
    <button name="update">Update</button>
<a class="delete-btn" href="?delete=<?php echo $row['id']; ?>">Delete</a>
  </td>
</form>
</div>
</tr>
<?php } ?>
</table>