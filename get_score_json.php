<?php
include 'db.php';
// ખાતરી કરો કે તમારી ટેબલમાં આ બધી કોલમ છે
$sql = "SELECT * FROM live_score WHERE id=1";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

// જો ડેટા ના મળે તો ખાલી એરે મોકલો
if (!$data) {
    echo json_encode(["error" => "No data found"]);
} else {
    echo json_encode($data);
}
?>