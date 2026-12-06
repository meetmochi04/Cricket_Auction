<?php
include '../db.php';

if(isset($_POST['submit'])){

  $name = $_POST['name'];
  $category = $_POST['category']; // 🔥 MOVE INSIDE IF

  // 🔥 Unique Image Name
  $image_name = time() . "_" . $_FILES['image']['name'];
  $tmp_name = $_FILES['image']['tmp_name'];

  // 🔥 Upload path
  $upload_path = "../assets/images/players/" . $image_name;

  // 🔥 Move file
  if(move_uploaded_file($tmp_name, $upload_path)){

    // Save path in DB
    $image_path = "assets/images/players/" . $image_name;

    $conn->query("INSERT INTO players (name, image, category)
    VALUES ('$name','$image_path','$category')");

    echo "<script>alert('✅ Player Added Successfully');</script>";

  } else {
    echo "<script>alert('❌ Image Upload Failed');</script>";
  }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Player</title>
<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
body {
  font-family: Arial;
  text-align: center;
}

form {
  margin-top: 20px;
}

input {
  padding: 10px;
  margin: 10px;
  width: 250px;
}

button {
  padding: 10px 20px;
  background: green;
  color: white;
  border: none;
  cursor: pointer;
}

table {
  margin: auto;
  margin-top: 20px;
  border-collapse: collapse;
}

td, th {
  padding: 10px;
  border: 1px solid #ccc;
}

img {
  width: 60px;
  border-radius: 5px;
}
</style>

</head>
<body>



<div class="container">

<h2>➕ Add Player</h2>

<form method="POST" enctype="multipart/form-data">
  <input type="text" name="name" placeholder="Player Name" required><br>
 <select name="category" required>
  <option value="">Select Category</option>
  <option value="1">SLOT 1</option>
  <option value="2">SLOT 2</option>
  <option value="3">SLOT 3</option>
  <option value="4">SLOT 4</option>
  <option value="5">SLOT 5</option>
  <option value="6">SLOT 6</option>
  <option value="7">SLOT 7</option>
  <option value="8">SLOT 8</option>
  <option value="9">SLOT 9</option>
</select><br>
  <input type="file" name="image" required><br>
  <button name="submit">Add Player</button>
</form>

</div>

<hr>

<h2>📋 All Players</h2>

<table>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Image</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM players");

while($row = $res->fetch_assoc()){
?>
<tr>
  <td><?php echo $row['id']; ?></td>
  <td><?php echo $row['name']; ?></td>
  <td>
    <img src="../<?php echo $row['image']; ?>">
  </td>
</tr>
<?php } ?>

</table>

</body>
</html>