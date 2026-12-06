<?php
include '../db.php';

// 🔥 DELETE PLAYER
if(isset($_GET['delete'])){
  $id = $_GET['delete'];

  // Get player name
  $res = $conn->query("SELECT name FROM players WHERE id=$id");
  $p = $res->fetch_assoc();
  $name = $p['name'];

  // Delete from players
  $conn->query("DELETE FROM players WHERE id=$id");

  // 🔥 Delete from team_players also
  $conn->query("DELETE FROM team_players WHERE player_name='$name'");
}

// 🔥 UPDATE PLAYER
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $name = $_POST['name'];

  // Get old name
  $old = $conn->query("SELECT name FROM players WHERE id=$id")->fetch_assoc();
  $oldName = $old['name'];

  // Update players table
  $conn->query("UPDATE players SET name='$name' WHERE id=$id");

  // 🔥 Update team_players also
  $conn->query("UPDATE team_players SET player_name='$name' WHERE player_name='$oldName'");
}
?>
<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">
<h2>Manage Players</h2>

<table border="1" cellpadding="10">
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM players");
while($row = $res->fetch_assoc()){
?>
<tr>
<form method="POST">
  <td><?php echo $row['id']; ?></td>
  <td>
    <input type="text" name="name" value="<?php echo $row['name']; ?>">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
  </td>
  <td>
    <button name="update">Update</button>
    <a href="?delete=<?php echo $row['id']; ?>">Delete</a>
  </td>
</form>
</tr>
<?php } ?>
</table>