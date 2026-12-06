<?php
include 'db.php';

// ૧. બધી મેચોનો ડેટા એકવાર ખેંચી લો
$matches = $conn->query("SELECT * FROM match_history");

$teams = [];
$player_data = []; 

while ($row = $matches->fetch_assoc()) {
    $t1 = trim($row['team1_name']); // trim વાપર્યું જેથી સ્પેસ ના નડે
    $t2 = trim($row['team2_name']);
    $winner = trim($row['winner']);
    $stats = json_decode($row['match_stats'], true);

    // ટીમોને ઇનિશિયલાઇઝ કરો
    foreach ([$t1, $t2] as $t) {
        if (!isset($teams[$t])) {
            $teams[$t] = ['p' => 0, 'w' => 0, 'l' => 0, 'pts' => 0, 'runs_scored' => 0, 'overs_faced' => 0, 'runs_conceded' => 0, 'overs_bowled' => 0];
        }
    }

    $teams[$t1]['p']++; 
    $teams[$t2]['p']++;
    
    // --- પોઈન્ટ્સ અને વિન/લોસ (Fixed Logic) ---
    if ($winner === $t1) { 
        $teams[$t1]['w']++; 
        $teams[$t1]['pts'] += 2; 
        $teams[$t2]['l']++; 
    } 
    elseif ($winner === $t2) { 
        $teams[$t2]['w']++; 
        $teams[$t2]['pts'] += 2; 
        $teams[$t1]['l']++; 
    }

    // NRR માટે રન અને ઓવર (તારા લોજિક મુજબ)
    $t1_runs = (int)$row['team1_score'];
    $t1_balls = 0;
    if(isset($stats['inning1']['bowlers'])){
        foreach($stats['inning1']['bowlers'] as $b) $t1_balls += (int)$b['balls'];
    }
    
    $t2_runs = (int)$row['team2_score'];
    $t2_balls = 0;
    if(isset($stats['inning2']['bowlers'])){
        foreach($stats['inning2']['bowlers'] as $b) $t2_balls += (int)$b['balls'];
    }

    // ટીમ વાઈઝ NRR અપડેટ
    $teams[$t1]['runs_scored'] += $t1_runs;
    $teams[$t1]['overs_faced'] += ($t1_balls / 6);
    $teams[$t1]['runs_conceded'] += $t2_runs;
    $teams[$t1]['overs_bowled'] += ($t2_balls / 6);

    $teams[$t2]['runs_scored'] += $t2_runs;
    $teams[$t2]['overs_faced'] += ($t2_balls / 6);
    $teams[$t2]['runs_conceded'] += $t1_runs;
    $teams[$t2]['overs_bowled'] += ($t1_balls / 6);

    // પ્લેયર સ્ટેટ્સ
    $seen_in_match = [];
    foreach (['inning1', 'inning2'] as $inn) {
        if (isset($stats[$inn])) {
            // બેટ્સમેન
            if (isset($stats[$inn]['batsmen'])) {
                foreach ($stats[$inn]['batsmen'] as $name => $s) {
                    if (!isset($player_data[$name])) $player_data[$name] = ['runs'=>0, 'balls'=>0, 'wickets'=>0, 'matches'=>0, 'c_runs'=>0, 'b_balls'=>0];
                    $player_data[$name]['runs'] += $s['runs'];
                    $player_data[$name]['balls'] += $s['balls'];
                    if(!isset($seen_in_match[$name])) { $player_data[$name]['matches']++; $seen_in_match[$name] = true; }
                }
            }
            // બોલર
            if (isset($stats[$inn]['bowlers'])) {
                foreach ($stats[$inn]['bowlers'] as $name => $s) {
                    if (!isset($player_data[$name])) $player_data[$name] = ['runs'=>0, 'balls'=>0, 'wickets'=>0, 'matches'=>0, 'c_runs'=>0, 'b_balls'=>0];
                    $player_data[$name]['wickets'] += $s['wickets'];
                    $player_data[$name]['c_runs'] += $s['runs'];
                    $player_data[$name]['b_balls'] += $s['balls'];
                    if(!isset($seen_in_match[$name])) { $player_data[$name]['matches']++; $seen_in_match[$name] = true; }
                }
            }
        }
    }
}

// NRR ગણતરી અને ટીમ સોર્ટિંગ
foreach ($teams as $name => &$t) {
    $bat_avg = ($t['overs_faced'] > 0) ? ($t['runs_scored'] / $t['overs_faced']) : 0;
    $bowl_avg = ($t['overs_bowled'] > 0) ? ($t['runs_conceded'] / $t['overs_bowled']) : 0;
    $t['nrr'] = number_format($bat_avg - $bowl_avg, 3);
}

// સોર્ટિંગ લોજિક (Points first, then NRR)
uasort($teams, function($a, $b) {
    if ($a['pts'] == $b['pts']) {
        return (float)$b['nrr'] <=> (float)$a['nrr'];
    }
    return $b['pts'] - $a['pts'];
});

// કેપ સોર્ટિંગ
$orange_cap = $player_data;
uasort($orange_cap, function($a, $b) { return $b['runs'] - $a['runs']; });

$purple_cap = $player_data;
uasort($purple_cap, function($a, $b) { return $b['wickets'] - $a['wickets']; });
?>

<!DOCTYPE html>
<html>
<head>
    <title>KeshavCup Standings</title>
    <style>
        body{ background:#000; color:#fff; font-family:sans-serif; padding:20px; text-align:center; }
        table{ width:95%; margin:10px auto; border-collapse:collapse; background:#111; font-size: 14px; }
        th, td{ border:1px solid #333; padding:12px; }
        th{ background:gold; color:black; }
        .nrr-plus{ color: #00ff99; }
        .nrr-minus{ color: #ff4444; }
        .section-title{ color:gold; margin-top:40px; border-bottom:2px solid gold; display:inline-block; padding-bottom:5px; margin-bottom: 10px; }
        .nav-buttons { margin-bottom: 20px; display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; color: white; display: inline-block; }
        .btn-home { background: #555; }
        .btn-new { background: #00c6ff; }
    </style>
</head>
<body>

    <div class="nav-buttons">
        <a href="scoreboard.php" class="btn btn-home">🏠 ScoreBoard</a>
        <a href="start_match.php" class="btn btn-new">+ New Match</a>
    </div>

    <h1 class="section-title">🏆 KeshavCup Points Table</h1>
    <table>
        <tr>
            <th>POS</th>
            <th>TEAM</th>
            <th>P</th>
            <th>W</th>
            <th>L</th>
            <th>PTS</th>
            <th>NRR</th>
        </tr>
        <?php $pos=1; foreach($teams as $name => $t): ?>
        <tr>
            <td><?php echo $pos++; ?></td>
            <td style="font-weight:bold;"><?php echo $name; ?></td>
            <td><?php echo $t['p']; ?></td>
            <td><?php echo $t['w']; ?></td>
            <td><?php echo $t['l']; ?></td>
            <td style="color:gold; font-weight:bold;"><?php echo $t['pts']; ?></td>
            <td class="<?php echo ($t['nrr'] >= 0) ? 'nrr-plus' : 'nrr-minus'; ?>">
                <?php echo ($t['nrr'] >= 0) ? '+'.$t['nrr'] : $t['nrr']; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div style="display: flex; justify-content: space-around; flex-wrap: wrap; margin-top: 50px;">
        <div style="width: 45%; min-width: 350px;">
            <h2 class="section-title" style="color: #ff9800; border-color: #ff9800;">🧡 Orange Cap</h2>
            <table>
                <tr><th>Player</th><th>Mat</th><th>Runs</th><th>SR</th></tr>
                <?php $i=0; foreach($orange_cap as $name => $p): if($p['runs'] == 0 || $i++ > 4) continue; 
                    $sr = ($p['balls'] > 0) ? number_format(($p['runs'] / $p['balls']) * 100, 1) : '0.0'; ?>
                <tr>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $p['matches']; ?></td>
                    <td style="font-weight:bold; color:orange;"><?php echo $p['runs']; ?></td>
                    <td><?php echo $sr; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div style="width: 45%; min-width: 350px;">
            <h2 class="section-title" style="color: #a020f0; border-color: #a020f0;">💜 Purple Cap</h2>
            <table>
                <tr><th>Player</th><th>Mat</th><th>Wkts</th><th>Eco</th></tr>
                <?php $i=0; foreach($purple_cap as $name => $p): if($p['wickets'] == 0 || $i++ > 4) continue; 
                    $overs = $p['b_balls'] / 6;
                    $eco = ($overs > 0) ? number_format($p['c_runs'] / $overs, 2) : '0.00'; ?>
                <tr>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $p['matches']; ?></td>
                    <td style="font-weight:bold; color:#d8b4fe;"><?php echo $p['wickets']; ?></td>
                    <td><?php echo $eco; ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

</body>
</html>