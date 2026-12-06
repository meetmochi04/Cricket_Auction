<?php
include 'db.php';

$match_id = $_GET['id'] ?? 0;
$res = $conn->query("SELECT * FROM match_history WHERE id = $match_id");
$match = $res->fetch_assoc();

if (!$match) {
    echo "<body style='background:#0f172a;color:#fff;text-align:center;padding:50px;'><h2>મેચ મળી નથી!</h2></body>";
    exit;
}

$stats = json_decode($match['match_stats'], true);
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Match Summary | Keshav Cup</title>
    <style>
        :root { --bg: #0f172a; --card: #1e293b; --accent: #22c55e; --text: #f8fafc; }
        body { background: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; margin: 0; padding: 10px; }
        .container { max-width: 600px; margin: auto; padding-bottom: 30px; }
        .header { text-align: center; padding: 15px 0; border-bottom: 1px solid #334155; }
        .result-banner { background: rgba(34, 197, 94, 0.1); color: var(--accent); padding: 10px; border-radius: 10px; text-align: center; font-weight: bold; margin: 15px 0; border: 1px solid rgba(34, 197, 94, 0.3); font-size: 13px; }
        .inning-title { font-size: 16px; font-weight: 800; margin: 20px 0 10px; color: #fff; background: #334155; padding: 8px 12px; border-radius: 6px; }
        .table-label { font-size: 11px; font-weight: 700; color: #94a3b8; margin: 10px 0 5px 5px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 10px; overflow: hidden; margin-bottom: 15px; border: 1px solid #334155; }
        th { background: rgba(15, 23, 42, 0.5); color: #64748b; text-align: left; padding: 8px; font-size: 10px; }
        td { padding: 8px; border-bottom: 1px solid #334155; font-size: 12px; }
        .hl { font-weight: bold; color: #fff; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2 style="margin:0; font-size:20px;"><?php echo $match['team1_name']; ?> <span style="color:#64748b; font-size:14px;">vs</span> <?php echo $match['team2_name']; ?></h2>
        <div style="margin-top:5px; font-size: 12px; color:#94a3b8;">
            Final Score: <?php echo $match['team1_score']; ?>/<?php echo $match['team1_wickets']; ?> & <?php echo $match['team2_score']; ?>/<?php echo $match['team2_wickets']; ?>
        </div>
    </div>

    <div class="result-banner">🏆 <?php echo strtoupper($match['result_desc']); ?></div>

    <?php 
    $innings = ['inning1' => $match['team1_name'], 'inning2' => $match['team2_name']];
    $opponents = ['inning1' => $match['team2_name'], 'inning2' => $match['team1_name']];

    foreach ($innings as $key => $team_name): 
        if (!isset($stats[$key])) continue;
    ?>
        <div class="inning-title"><?php echo ($key == 'inning1' ? "1st" : "2nd"); ?> Inning: <?php echo $team_name; ?></div>
        
        <div class="table-label">Batting</div>
        <table>
            <thead><tr><th>Batsman</th><th>R</th><th>B</th><th>SR</th></tr></thead>
            <tbody>
                <?php foreach($stats[$key]['batsmen'] as $name => $p): ?>
                <tr>
                    <td class="hl"><?php echo $name; ?></td>
                    <td class="hl"><?php echo $p['runs'] ?? 0; ?></td>
                    <td><?php echo $p['balls'] ?? 0; ?></td>
                    <td style="color:#64748b;"><?php 
                        $r = $p['runs'] ?? 0; $b = $p['balls'] ?? 0;
                        echo ($b > 0) ? number_format(($r/$b)*100, 1) : '0.0'; 
                    ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="table-label">Bowling (by <?php echo $opponents[$key]; ?>)</div>
        <table>
            <thead><tr><th>Bowler</th><th>O</th><th>R</th><th>W</th><th>ER</th></tr></thead>
            <tbody>
                <?php foreach($stats[$key]['bowlers'] as $name => $p): ?>
                <tr>
                    <td class="hl"><?php echo $name; ?></td>
                    <td><?php 
                        // અહીં ચેક કરશે કે ડેટા 'overs' માં છે કે 'ov' માં
                        echo isset($p['overs']) ? $p['overs'] : (isset($p['ov']) ? $p['ov'] : '0.0'); 
                    ?></td>
                    <td><?php echo $p['runs'] ?? 0; ?></td>
                    <td style="color:#22c55e; font-weight:800;"><?php echo $p['wickets'] ?? 0; ?></td>
                    <td style="color:#64748b;"><?php 
                        $ovs = isset($p['overs']) ? (float)$p['overs'] : (isset($p['ov']) ? (float)$p['ov'] : 0);
                        $rns = $p['runs'] ?? 0;
                        echo ($ovs > 0) ? number_format($rns/$ovs, 1) : '0.0'; 
                    ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>

    <div style="text-align: center; margin-top: 20px;">
        <button onclick="window.history.back()" style="background:#334155; color:#fff; border:none; padding:10px 20px; border-radius:8px; cursor:pointer; font-weight:bold;">← Back to List</button>
    </div>
</div>

</body>
</html>