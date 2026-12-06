<?php
require 'vendor/autoload.php';
include 'db.php';

use Dompdf\Dompdf;

$html = "
<style>
body { font-family: DejaVu Sans; }
h1 { text-align:center; }
.team { margin-bottom:20px; }
.team-name {
  font-weight:bold;
  background:#ddd;
  padding:5px;
}
.player { margin-left:20px; }
</style>

<h1>Cricket Auction Report</h1>
";

$teams = $conn->query("SELECT * FROM teams");

while($t = $teams->fetch_assoc()){

  $teamName = $t['team_name'];

  $html .= "<div class='team'>";
  $html .= "<div class='team-name'>$teamName</div>";

  $players = $conn->query("SELECT * FROM team_players WHERE team_name='$teamName'");

  $i = 1;
  while($p = $players->fetch_assoc()){
    $html .= "<div class='player'>$i. ".$p['player_name']."</div>";
    $i++;
  }

  $html .= "</div>";
}

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("Auction_Report.pdf");
?>
<?php include '../includes/header.php'; ?>