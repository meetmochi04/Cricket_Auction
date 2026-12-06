<?php
include 'db.php';
// લેટેસ્ટ મેચનો ડેટા મેળવો
$res = $conn->query("SELECT * FROM match_history ORDER BY id DESC LIMIT 1");
$row = $res->fetch_assoc();
echo json_encode($row);
?>