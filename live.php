<?php
include 'db.php';

// ૧. લાઈવ ડેટા મેળવો
$res = $conn->query("SELECT * FROM live_score WHERE id=1");
$data = $res->fetch_assoc();

if (!$data) {
    echo "<body style='background:#0f172a;color:#fff;text-align:center;padding:100px;font-family:sans-serif;'><h2>મેચ લાઈવ નથી...</h2></body>";
    exit;
}

// વેરીએબલ્સ સેટઅપ
$score   = (int)$data['score'];
$wickets = (int)$data['wickets'];
$overs   = $data['overs']; // આમાં "0.2" જેવું આવશે
$target  = (int)$data['target'];

// બોલર સ્ટેટ્સ
$bw_name    = $data['bowler'];
$bw_runs    = (int)$data['bw_runs'];
$bw_wickets = (int)$data['bw_wickets'];
$bw_overs   = $data['bw_overs']; // આ બોલરની ઓવર બતાવશે (દા.ત. 0.4)

// ઓવર ડિસ્પ્લે માટે લોજિક (જો 0.0 હોય તો ખાલી OV બતાવે)
$display_overs = ($overs == "" || $overs == "0.0") ? "0" : $overs;
?>

<!DOCTYPE html>
<html lang="gu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keshav Cup Live</title>
    <meta http-equiv="refresh" content="5"> <style>
        :root { --bg: #0f172a; --card: #1e293b; --accent: #22c55e; --text: #f8fafc; }
        body { background: var(--bg); color: var(--text); font-family: 'Segoe UI', sans-serif; margin: 0; padding: 15px; }
        
        /* સ્કોર કાર્ડ */
        .main-card { background: var(--card); border-radius: 20px; padding: 25px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: 1px solid #334155; }
        .score-row { display: flex; align-items: center; justify-content: center; gap: 10px; }
        .big-score { font-size: 60px; font-weight: 800; margin: 0; }
        .wickets { font-size: 35px; color: #64748b; font-weight: 600; }
        .ov-badge { background: #0f172a; padding: 5px 15px; border-radius: 10px; font-weight: 700; color: #94a3b8; font-size: 18px; }
        
        /* બોલર અને બેટ્સમેન સેક્શન */
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px; }
        .stat-box { background: rgba(15, 23, 42, 0.5); padding: 15px; border-radius: 15px; border: 1px solid #334155; }
        .label { font-size: 12px; color: #64748b; font-weight: bold; text-transform: uppercase; margin-bottom: 5px; }
        .val { font-size: 16px; font-weight: 600; }
        .live-balls { color: var(--accent); font-size: 13px; margin-top: 4px; }

        /* મેચ હિસ્ટ્રી (સ્ક્રોલબલ લિસ્ટ) */
        .history-section { margin-top: 30px; }
        .history-title { font-size: 18px; font-weight: 800; margin-bottom: 15px; color: #94a3b8; display: flex; justify-content: space-between; }
        .history-list { display: flex; flex-direction: column; gap: 12px; }
        .history-card { background: var(--card); padding: 15px; border-radius: 15px; border: 1px solid #334155; text-decoration: none; color: inherit; transition: 0.3s; cursor: pointer; }
        .history-card:hover { transform: translateY(-3px); border-color: var(--accent); }
        .h-teams { font-weight: bold; font-size: 14px; }
        .h-res { color: #eab308; font-size: 12px; margin-top: 5px; font-weight: 600; }
    </style>
</head>
<body>

    <div class="main-card">
        <div style="font-size: 12px; color: #64748b; margin-bottom: 10px; letter-spacing: 1px; font-weight: 700;">
            <?php echo strtoupper($data['team1_name']); ?> vs <?php echo strtoupper($data['team2_name']); ?>
        </div>
        <div class="score-row">
            <span class="big-score"><?php echo $score; ?></span>
            <span class="wickets">/<?php echo $wickets; ?></span>
        </div>
        <div style="margin-top: 10px;">
            <span class="ov-badge"><?php echo $display_overs; ?> OV</span>
        </div>
        
        <?php if($target > 0): ?>
            <div style="margin-top: 15px; color: var(--accent); font-weight: bold; font-size: 14px;">
                Target: <?php echo $target; ?> | Need <?php echo ($target - $score); ?> in <?php 
                    // ઓવર ગણતરી
                    $total_balls = 18; // ૩ ઓવરની મેચ હોય તો
                    $current_balls = (floor($overs) * 6) + (($overs - floor($overs)) * 10);
                    echo ($total_balls - $current_balls); 
                ?> balls
            </div>
        <?php endif; ?>
    </div>

    <div class="stats-grid">
        <div class="stat-box">
            <div class="label">Batsman</div>
            <div class="val">🏏 <?php echo $data['batsman']; ?></div>
            <div class="live-balls"><?php echo $data['b_runs']; ?> (<?php echo $data['b_balls']; ?>)</div>
        </div>
        <div class="stat-box">
            <div class="label">Bowler</div>
            <div class="val">⚾ <?php echo $bw_name; ?></div>
            <div class="live-balls"><?php echo $bw_wickets; ?> W | <?php echo $bw_runs; ?> R (<?php echo $bw_overs; ?> ov)</div>
        </div>
    </div>

    <div class="history-section">
        <div class="history-title">
            <span>Recent Matches</span>
            <span style="color: var(--accent); font-size: 12px;">View All</span>
        </div>
        <div class="history-list">
            <?php
            // ડેટાબેઝમાંથી બધી જૂની મેચો લેવા માટે
            $history = $conn->query("SELECT * FROM match_history ORDER BY id DESC");
            while($row = $history->fetch_assoc()):
            ?>
                <a href="full_history.php?id=<?php echo $row['id']; ?>" class="history-card">
                    <div class="h-teams"><?php echo $row['team1_name']; ?> vs <?php echo $row['team2_name']; ?></div>
                    <div style="display: flex; justify-content: space-between; margin-top: 5px;">
                        <span style="font-size: 12px; color: #64748b;"><?php echo $row['team1_score']; ?>/<?php echo $row['team1_wickets']; ?> vs <?php echo $row['team2_score']; ?>/<?php echo $row['team2_wickets']; ?></span>
                        <span class="h-res"><?php echo $row['result_desc']; ?></span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <div style="text-align: center; margin-top: 40px; font-size: 10px; color: #475569; letter-spacing: 1px;">
        DEVELOPED BY PETLAD-YUVA 
    </div>

</body>
</html>