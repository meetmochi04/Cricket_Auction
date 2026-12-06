<?php include 'db.php';

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM innings WHERE match_id='$id'");

while($inn = $res->fetch_assoc()){
echo "<h2>".$inn['batting_team']."</h2>";
echo "Score: ".$inn['total_runs']."/".$inn['wickets']."<br><br>";
}