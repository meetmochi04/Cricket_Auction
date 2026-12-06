<?php
include 'db.php';

// મેચ ડિલીટ કરવાનું લોજિક (SQL Injection થી બચવા માટે intval વાપર્યું છે)
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM match_history WHERE id = $id");
    header("Location: history.php");
    exit;
}

// નવી મેચ હંમેશા ટોપ પર આવે તે માટે ORDER BY id DESC
$sql = "SELECT * FROM match_history ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Match History - Keshav Cup</title>
    <style>
        body { background: #0c0c0c; color: #fff; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; text-align: center; margin: 0; }
        .nav-buttons { margin-bottom: 30px; display: flex; justify-content: center; gap: 10px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; color: white; background: #333; transition: 0.3s; font-size: 14px; }
        .btn:hover { background: #555; transform: translateY(-2px); }
        
        .history-card { 
            background: #1a1a1a; 
            border: 1px solid #333; 
            border-radius: 12px; 
            margin: 15px auto; 
            width: 95%; 
            max-width: 850px; 
            overflow: hidden; 
            text-align: left; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }
        
        .match-summary { 
            padding: 15px 25px; 
            cursor: pointer; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            background: #222; 
            transition: 0.2s;
        }
        .match-summary:hover { background: #2a2a2a; border-left: 4px solid gold; }
        
        .match-title h3 { margin: 0; font-size: 18px; color: gold; text-transform: uppercase; }
        .match-title small { color: #aaa; font-size: 13px; }

        .winner-section { display: flex; align-items: center; gap: 20px; }
        .winner-tag { color: #00ff99; font-weight: bold; font-size: 16px; }

        .btn-delete { 
            background: #ff4444; 
            color: white; 
            padding: 7px 14px; 
            border-radius: 6px; 
            font-size: 13px; 
            border: none; 
            cursor: pointer; 
            text-decoration: none; 
            transition: 0.3s;
        }
        .btn-delete:hover { background: #d32f2f; box-shadow: 0 0 10px rgba(255, 68, 68, 0.4); }

        /* Details Section */
        .match-details { display: none; padding: 20px; background: #111; border-top: 1px solid #333; animation: slideDown 0.3s ease-out; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        .inning-row { display: flex; gap: 20px; flex-wrap: wrap; margin-top: 10px; }
        .inning-box { flex: 1; min-width: 300px; background: #1a1a1a; padding: 15px; border-radius: 8px; border: 1px solid #333; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #333; padding: 10px; text-align: left; }
        th { background: #252525; color: gold; }
        .score-title { color: #00c6ff; margin-bottom: 8px; border-bottom: 1px solid #333; padding-bottom: 5px; }
        
        h1 { font-size: 28px; margin-bottom: 30px; letter-spacing: 2px; }
    </style>
</head>
<body>

    <div class="nav-buttons">
        <a href="scoreboard.php" class="btn">🏠 ScoreBoard</a>
        <a href="points_table.php" class="btn" style="background:#6a1b9a;">📊 Points Table</a>
        <a href="start_match.php" class="btn" style="background:#2e7d32;">+ New Match</a>
    </div>

    <h1>📜 MATCH HISTORY</h1>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="history-card">
                <div class="match-summary" onclick="toggleDetails(<?php echo $row['id']; ?>)">
                    <div class="match-title">
                        <h3><?php echo htmlspecialchars($row['team1_name']); ?> vs <?php echo htmlspecialchars($row['team2_name']); ?></h3>
                        <small><?php echo htmlspecialchars($row['result_desc']); ?></small>
                    </div>
                    
                    <div class="winner-section">
                        <span class="winner-tag"><?php echo htmlspecialchars($row['winner']); ?> Won!</span>
                        <a href="history.php?delete_id=<?php echo $row['id']; ?>" 
                           class="btn-delete" 
                           onclick="event.stopPropagation(); return confirm('આ મેચ કાયમી માટે ડિલીટ કરવી છે?')">Delete</a>
                    </div>
                </div>

                <div id="details-<?php echo $row['id']; ?>" class="match-details">
                    <?php $stats = json_decode($row['match_stats'], true); ?>
                    
                    <div class="inning-row">
                        <div class="inning-box">
                            <h4 class="score-title">1st Inn: <?php echo htmlspecialchars($row['team1_name']); ?> (<?php echo $row['team1_score']; ?>/<?php echo $row['team1_wickets']; ?>)</h4>
                            
                            <b>Batting:</b>
                            <table>
                                <tr><th>Batsman</th><th>R (B)</th></tr>
                                <?php if(!empty($stats['inning1']['batsmen'])): ?>
                                    <?php foreach($stats['inning1']['batsmen'] as $p => $d): ?>
                                        <tr><td><?php echo $p; ?></td><td><?php echo "{$d['runs']} ({$d['balls']})"; ?></td></tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </table>

                            <b style="display:block; margin-top:15px;">Bowling:</b>
                            <table>
                                <tr><th>Bowler</th><th>W-R</th></tr>
                                <?php if(!empty($stats['inning1']['bowlers'])): ?>
                                    <?php foreach($stats['inning1']['bowlers'] as $p => $d): ?>
                                        <tr><td><?php echo $p; ?></td><td><?php echo "{$d['wickets']}-{$d['runs']}"; ?></td></tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </table>
                        </div>

                        <div class="inning-box">
                            <h4 class="score-title">2nd Inn: <?php echo htmlspecialchars($row['team2_name']); ?> (<?php echo $row['team2_score']; ?>/<?php echo $row['team2_wickets']; ?>)</h4>
                            
                            <b>Batting:</b>
                            <table>
                                <tr><th>Batsman</th><th>R (B)</th></tr>
                                <?php if(!empty($stats['inning2']['batsmen'])): ?>
                                    <?php foreach($stats['inning2']['batsmen'] as $p => $d): ?>
                                        <tr><td><?php echo $p; ?></td><td><?php echo "{$d['runs']} ({$d['balls']})"; ?></td></tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </table>

                            <b style="display:block; margin-top:15px;">Bowling:</b>
                            <table>
                                <tr><th>Bowler</th><th>W-R</th></tr>
                                <?php if(!empty($stats['inning2']['bowlers'])): ?>
                                    <?php foreach($stats['inning2']['bowlers'] as $p => $d): ?>
                                        <tr><td><?php echo $p; ?></td><td><?php echo "{$d['wickets']}-{$d['runs']}"; ?></td></tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="padding:50px; background:#1a1a1a; border-radius:10px; display:inline-block; margin-top:20px;">
            <p style="color:#888;">હજી સુધી કોઈ મેચ રમાઈ નથી. નવી મેચ શરૂ કરો!</p>
        </div>
    <?php endif; ?>

    <script>
        function toggleDetails(id) {
            const element = document.getElementById('details-' + id);
            const allDetails = document.querySelectorAll('.match-details');
            
            // જો બીજી કોઈ વિગત ખુલ્લી હોય તો બંધ કરો (Optional - accordion style)
            // allDetails.forEach(el => { if(el.id !== 'details-'+id) el.style.display = 'none'; });

            if (element.style.display === "block") {
                element.style.display = "none";
            } else {
                element.style.display = "block";
            }
        }
    </script>
</body>
</html>