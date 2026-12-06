<?php
include '../db.php';

// DELETE
if(isset($_GET['delete'])){
  $id = $_GET['delete'];
  $conn->query("DELETE FROM teams WHERE id=$id");
}

// UPDATE
if(isset($_POST['update'])){
  $id = $_POST['id'];
  $team = $_POST['team'];

  $conn->query("UPDATE teams SET team_name='$team' WHERE id=$id");
}
?>
<?php include '../includes/header.php'; ?>
<h2>Manage Teams</h2>
<link rel="stylesheet" href="../assets/css/admin.css">
<table border="1" cellpadding="10">
<tr>
  <th>ID</th>
  <th>Team</th>
  <th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM teams");
while($row = $res->fetch_assoc()){
?>
<tr>
<form method="POST">
  <td><?php echo $row['id']; ?></td>
  <td>
    <input type="text" name="team" value="<?php echo $row['team_name']; ?>">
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