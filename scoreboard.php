<?php
include 'db.php';

// Form માંથી ડેટા મેળવો
$team1 = $_GET['team1'] ?? 'Team 1';
$team2 = $_GET['team2'] ?? 'Team 2';
$maxOvers = $_GET['overs'] ?? 5; 
$battingFirst = $_GET['batting'] ?? 'team1';

if($battingFirst == 'team1'){
    $batting_team = $team1; $bowling_team = $team2;
} else {
    $batting_team = $team2; $bowling_team = $team1;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Live Scoreboard</title>
    <style>
        body{background:#000;color:#fff;text-align:center;font-family:'Poppins', sans-serif; margin:0; padding:20px;}
        .player{display:inline-block;margin:10px;padding:10px;background:#111;border-radius:10px;cursor:pointer;}
        .player img{width:70px;height:70px;border-radius:50%; object-fit: cover;}
        .selected{border:3px solid gold;}
        button{margin:5px;padding:10px 20px;background:#00c6ff;border:none;border-radius:8px; color:white; font-weight:bold; cursor:pointer;}
        #balls span{display:inline-flex;width:40px;height:40px;align-items:center;justify-content:center;margin:5px;border-radius:50%; font-weight:bold; background:#333;}
        table{margin:20px auto; border-collapse:collapse; width: 90%; background: #111;}
        th,td{border:1px solid #333;padding:10px; text-align:center;}
        th{background: #222; color: gold;}
        .target-box{background: gold; color: black; padding: 10px; border-radius: 5px; margin-top: 10px; font-weight: bold;}
        #nextInningBtn{background: #ff9800; display: none; padding: 15px 30px; font-size: 18px; margin: 20px auto;}
    </style>
    <a href="points_table.php" style="background:purple; color:white; padding:10px; border-radius:5px; text-decoration:none;">📊 View Points Table & Stats</a>
</head>
<body>

    <h2 id="matchTitle"><?php echo $batting_team; ?> Batting</h2>
    <h4 id="inningTitle">1st Inning</h4>
    <h1 id="score">0/0</h1>
    <h3 id="oversDisplay">Overs: 0.0 / <?php echo $maxOvers; ?></h3>
    <div id="equation" style="color: gold; font-size: 20px; margin: 10px; font-weight: bold;"></div>
    <div id="targetDisplay" class="target-box" style="display:none;"></div>
    
    <button id="nextInningBtn" onclick="startSecondInning()">Start Second Inning</button>

    <div id="controls">
        <div id="batsmanList"></div>
        <h3 id="batsman">🏏 Select Batsman</h3>
        <hr>
        <h3>Select Bowler</h3>
        <select id="bowlerSelect" style="padding:10px; border-radius: 5px;"></select>
        <div id="balls" style="margin-top:20px; min-height:50px;"></div>
        <div class="buttons" style="margin-top:20px;">
            <button onclick="run(0)">0</button>
            <button onclick="run(1)">1</button>
            <button onclick="run(2)">2</button>
            <button onclick="run(4)" style="background: #00c6ff;">4</button>
            <button onclick="run(6)" style="background: #00ff99; color: black;">6</button>
            <button onclick="wide()" style="background: orange;">WD</button>
            <button onclick="deadball()" style="background: #555;">Dead Ball</button>
            <button onclick="wicket()" style="background: red;">W</button>
            <button onclick="undoLastBall()" style="background: #ff4444; color: white;">Undo ↩</button>
        </div>
    </div>

    <hr>
    <h3>Batsman Stats</h3>
    <div id="batStats"></div>
    <h3>Bowler Stats</h3>
    <div id="bowlStats"></div>

<script>
// --- GLOBAL VARIABLES ---
var isGameOver = false;
var inning1BatsmenStats = {};
var inning1BowlersStats = {};

let lastAction = null; // છેલ્લો બોલ રિવર્સ કરવા માટે
let maxOvers = <?php echo $maxOvers; ?>;
let team1Name = "<?php echo $team1; ?>";
let team2Name = "<?php echo $team2; ?>";
let currentBattingTeam = "<?php echo $batting_team; ?>";
let currentBowlingTeam = "<?php echo $bowling_team; ?>";

let currentInning = 1;
let firstInningScore = 0;
let firstInningWickets = 0;
let totalRuns = 0;
let wickets = 0;
let legalBalls = 0;



let currentBatsman = "";
let currentBowler = "";
let lastBowler = "";

let batsmanStats = {};
let bowlerStats = {};
let outPlayers = [];

// આમાં બંને ઇનિંગનો ડેટા સંગ્રહ થશે
let allMatchStats = { inning1: null, inning2: null };

window.onload = function() {
    loadPlayers(currentBattingTeam, "batsman");
    loadPlayers(currentBowlingTeam, "bowler");
};

function loadPlayers(team, type) {
    fetch("get_players.php?team=" + team)
    .then(res => res.json())
    .then(data => {
        if(type === "batsman") {
            let div = document.getElementById("batsmanList");
            div.innerHTML = "";
            data.forEach(p => {
                if (outPlayers.includes(p.name.trim())) return;
                let d = document.createElement("div");
                d.className = "player";
                d.innerHTML = `<img src="${p.image}"><p>${p.name}</p>`;
                d.onclick = function() {
                    currentBatsman = p.name.trim();
                    document.getElementById("batsman").innerText = "🏏 " + p.name;
                    document.querySelectorAll(".player").forEach(x => x.classList.remove("selected"));
                    d.classList.add("selected");
                };
                div.appendChild(d);
            });
        } else {
            let select = document.getElementById("bowlerSelect");
            select.innerHTML = "<option value=''>-- Select Bowler --</option>";
            data.forEach(p => {
                let opt = document.createElement("option");
                opt.value = p.name.trim();
                opt.innerText = p.name;
                select.appendChild(opt);
            });
        }
    });
}

document.getElementById("bowlerSelect").onchange = function() {
    let val = this.value.trim();
    if (val === lastBowler) {
        alert("Same bowler cannot bowl consecutive overs!");
        this.value = ""; return;
    }
    currentBowler = val;
};

// Variable to track how many legal balls were bowled when the last over ended
let ballsAtStartOfOver = 0; 

function updateOverDisplay() {
    let over = Math.floor(legalBalls / 6);
    let ball = legalBalls % 6;
    document.getElementById("oversDisplay").innerText = `Overs: ${over}.${ball} / ${maxOvers}`;

    // --- Equation Logic (જે તેં હમણાં ઉમેર્યું) ---
    if (currentInning == 2) {
        let target = firstInningScore + 1;
        let runsNeeded = target - totalRuns;
        let ballsRemaining = (maxOvers * 6) - legalBalls;
        if (runsNeeded > 0 && ballsRemaining >= 0) {
            document.getElementById("equation").innerText = `Need ${runsNeeded} runs in ${ballsRemaining} balls to win`;
        } else if (runsNeeded <= 0) {
            document.getElementById("equation").innerText = "Target Chased!";
        }
    } else {
        document.getElementById("equation").innerText = ""; 
    }

    // 🔥 સુધારો અહીં છે: ઇનિંગ ત્યારે જ પૂરી થાય જ્યારે 6ઠ્ઠો બોલ લીગલ હોય (ball == 0)
    // જૂની લાઇન: if ((legalBalls > 0 && legalBalls == maxOvers * 6) || wickets == 10)
    // નવી લાઇન નીચે મુજબ:
    if ((legalBalls > 0 && legalBalls == maxOvers * 6 && ball == 0) || wickets == 10) {
        setTimeout(() => {
            if (currentInning == 1) endFirstInning();
            else finishMatch();
        }, 500); 
        return; 
    }

    // Logic for Over Completion (તારો જૂનો કોડ)
    if (ball == 0 && legalBalls > ballsAtStartOfOver) {
        ballsAtStartOfOver = legalBalls; 
        setTimeout(() => {
            alert("Over Complete! Select New Bowler.");
            lastBowler = currentBowler;
            currentBowler = "";
            document.getElementById("bowlerSelect").value = "";
            document.getElementById("balls").innerHTML = ""; 
        }, 500); 
    }
}
function endFirstInning() {
    firstInningScore = totalRuns;
    firstInningWickets = wickets;
    
    // ૧લી ઇનિંગનો ડેટા ફ્રીઝ કરો
    allMatchStats.inning1 = { 
        batsmen: JSON.parse(JSON.stringify(batsmanStats)), 
        bowlers: JSON.parse(JSON.stringify(bowlerStats)) 
    };
    
    document.getElementById("controls").style.display = "none";
    document.getElementById("nextInningBtn").style.display = "block";
    alert("First Inning Finished! Target: " + (firstInningScore + 1));
}

function startSecondInning() {
    window.isGameOver = false; // આ લાઈન ખાસ ઉમેરો, જેથી બટન ફરીથી કામ કરવા માંડે
    currentInning = 2;
    totalRuns = 0; 
    wickets = 0; 
    legalBalls = 0; 
    ballsAtStartOfOver = 0;
    batsmanStats = {}; 
    bowlerStats = {}; 
    outPlayers = [];
    currentBatsman = ""; 
    currentBowler = ""; 
    lastBowler = "";

    let temp = currentBattingTeam;
    currentBattingTeam = currentBowlingTeam;
    currentBowlingTeam = temp;

    document.getElementById("matchTitle").innerText = currentBattingTeam + " Batting";
    document.getElementById("inningTitle").innerText = "2nd Inning";
    document.getElementById("score").innerText = "0/0";
    
    // UI કંટ્રોલ્સ પાછા બતાવો
    document.getElementById("controls").style.display = "block";
    document.getElementById("nextInningBtn").style.display = "none";
    document.getElementById("balls").innerHTML = "";
    
    // પ્લેયર્સ લોડ કરો
    loadPlayers(currentBattingTeam, "batsman");
    loadPlayers(currentBowlingTeam, "bowler");
    
    renderStats();
    updateOverDisplay();
    alert("Second Inning Started! Target: " + (firstInningScore + 1));
}
function finishMatch() {
    let matchData = {
        // ... બાકીનો ટીમનો ડેટા ...
        stats: {
            inning1: { 
                batsmen: inning1BatsmenStats, // ૧લી ઇનિંગનો બેટ્સમેન ડેટા
                bowlers: inning1BowlersStats  // ૧લી ઇનિંગનો બોલર ડેટા
            },
            inning2: { 
                batsmen: batsmanStats, // ૨જી ઇનિંગનો બેટ્સમેન ડેટા
                bowlers: bowlerStats  // ૨જી ઇનિંગનો બોલર ડેટા
            }
        }
    };

    fetch('save_history.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(matchData)
    }).then(() => { window.location.href = "history.php"; });
}
function finishMatch() {
    // ૧. જે ટીમ અત્યારે બેટિંગ કરે છે તે જ વિનર હોઈ શકે જો ટાર્ગેટ ચેઝ થયો હોય
    // નહિતર પહેલી ઇનિંગ વાળી ટીમ વિનર ગણાય
    let winnerName = (totalRuns > firstInningScore) ? currentBattingTeam : currentBowlingTeam;
    
    let matchData = {
        // ૨. ટીમોના નામ ડાયનેમિકલી સેટ કરો જેથી અદલાબદલી ન થાય
        // જો અત્યારે ૨જી ઇનિંગ છે, તો currentBowlingTeam એ ૧લી ઇનિંગ રમી હોય
        team1_name: (currentInning == 2) ? currentBowlingTeam : currentBattingTeam,
        team2_name: (currentInning == 2) ? currentBattingTeam : currentBowlingTeam,
        
        team1_score: firstInningScore,
        team1_wickets: firstInningWickets,
        team2_score: totalRuns,
        team2_wickets: wickets,
        winner: winnerName,
        result_desc: winnerName + " Won!",
        
        // ૩. સ્ટેટ્સ મેપિંગ (JSON format)
        match_stats: JSON.stringify({
            inning1: allMatchStats.inning1, 
            inning2: { 
                batsmen: batsmanStats, 
                bowlers: bowlerStats 
            }
        })
    };

    // ૪. ડેટા સેવ કરવા માટે save_history.php ને મોકલો
    fetch('save_history.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams(matchData)
    })
    .then(res => res.text())
    .then(response => {
        console.log("Match Saved:", response);
        window.location.href = "history.php"; 
    })
    .catch(err => console.error("Error saving match:", err));
}
// --- Scoring Functions ---
/*function run(r) {
    if (!currentBatsman || !currentBowler) { alert("Select Players"); return; }
    if (window.isGameOver) return;

    totalRuns += r;
    updateStats(r, false, false);
    ballUI(r);
    document.getElementById("score").innerText = totalRuns + "/" + wickets;
    
    // લાઈવ સ્કોર અપડેટ (આપણે કાલે સેટ કર્યું હતું)
    updateLiveScore();

    // --- રન ચેઝ લોજિક (મેચ સેવ કરવા માટે) ---
    if (typeof currentInning !== 'undefined' && currentInning === 2) {
        let target = firstInningScore + 1;

        if (totalRuns >= target) {
            window.isGameOver = true; // મેચ પૂરી
            
            setTimeout(() => {
                let winDesc = team2Name + " won by " + (maxWickets - wickets) + " wickets";
                alert("Congratulations! " + winDesc);
                
                // ડેટા સેવ કરવા માટેનું પેકેજ
                let matchData = {
                    team1_name: team1Name,
                    team2_name: team2Name,
                    team1_score: firstInningScore,
                    team2_score: totalRuns,
                    team1_wickets: firstInningWickets,
                    team2_wickets: wickets,
                    winner: team2Name,
                    result_desc: winDesc,
                    match_stats: JSON.stringify({
                        inning1: { 
                            batsmen: allMatchStats.inning1.batsmen, 
                            bowlers: allMatchStats.inning1.bowlers 
                        },
                        inning2: { 
                            batsmen: batsmanStats, 
                            bowlers: bowlerStats 
                        }
                    })
                };

                // ડેટાબેઝમાં સેવ કરવા માટે fetch કોલ
                fetch('save_history.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams(matchData)
                })
                .then(res => res.text())
                .then(response => {
                    console.log("Match Saved:", response);
                    window.location.href = "history.php"; // સેવ થયા પછી હિસ્ટ્રી પેજ પર રીડાયરેક્ટ
                })
                .catch(err => console.error("Error saving match:", err));
            }, 500);
        }
    }
}*/
function run(r) {
    if (!currentBatsman || !currentBowler) { 
        alert("Please Select Batsman and Bowler first!"); 
        return; 
    }
    if (window.isGameOver) return;

    // Undo માટે ડેટા સ્ટોર કરો
    lastAction = { 
        type: 'run', 
        runs: r, 
        batsman: currentBatsman, 
        bowler: currentBowler 
    };

    totalRuns += r;
    updateStats(r, false, false);
    ballUI(r);
    document.getElementById("score").innerText = totalRuns + "/" + wickets;
    
    updateLiveScore();

    // --- ૧લી ઇનિંગ પૂરી થવાનું લોજિક ---
    if (currentInning === 1) {
        if (legalBalls >= maxOvers * 6 || wickets >= 10) {
            window.isGameOver = true;
            setTimeout(() => {
                alert("First Inning Over!");
                endFirstInning();
            }, 500);
            return;
        }
    }

    // --- ૨જી ઇનિંગ પૂરી થવાનું અને સેવ કરવાનું લોજિક ---
    if (currentInning === 2) {
        let target = firstInningScore + 1;

        // ૧. જો ટાર્ગેટ ચેઝ થઈ જાય
        if (totalRuns >= target) {
            window.isGameOver = true; 
            setTimeout(() => {
                alert("Match Finished! " + currentBattingTeam + " Won!");
                saveMatchData(); 
            }, 500);
        } 
        // ૨. જો બોલ પૂરા થઈ જાય અથવા ઓલ-આઉટ થઈ જાય અને ટાર્ગેટ ચેઝ ના થાય
        else if (legalBalls >= maxOvers * 6 || wickets >= 10) {
            window.isGameOver = true;
            setTimeout(() => {
                alert("Match Finished! " + currentBowlingTeam + " Won!");
                saveMatchData(); 
            }, 500);
        }
    }
}

function wide() {
    if (window.isGameOver) return;

    // ૧. સ્કોરમાં ૧ રન ઉમેરો
    totalRuns += 1;
    
    // ૨. UI માં સ્કોર અપડેટ
    document.getElementById("score").innerText = totalRuns + "/" + wickets;

    // ૩. બોલરના સ્ટેટ્સમાં રન ઉમેરો
    if (currentBowler && bowlerStats[currentBowler]) {
        bowlerStats[currentBowler].runs += 1;
    }

    // ૪. **નવું લોજિક:** વાઈડ બોલને પણ ballUI માં મોકલો
    // ballUI ફંક્શનમાં 'WD' પાસ કરીશું જેથી તે 'WD' તરીકે દેખાય
    ballUI("WD"); 

    // ૫. લાઈવ સ્કોર અપડેટ કરો
    updateLiveScore();
}
function ballUI(r) {
    let ballContainer = document.getElementById("ball-container"); // જે પણ તારા ડિવનું આઈડી હોય
    let ballSpan = document.createElement("span");
    
    // વાઈડ બોલ હોય તો અલગ કલર આપો
    if (r === "WD") {
        ballSpan.innerText = "WD";
        ballSpan.style.backgroundColor = "orange"; // વાઈડ માટે કેસરી કલર
    } else {
        ballSpan.innerText = r;
        ballSpan.style.backgroundColor = "#333"; // સાદા રન માટે
    }
    
    ballSpan.style.padding = "5px 10px";
    ballSpan.style.margin = "2px";
    ballSpan.style.borderRadius = "4px";
    ballContainer.appendChild(ballSpan);
}
function deadball() {
    alert("Dead Ball!");
    ballUI("DB"); // UI માં DB બતાવશે
}
function wicket() {
    if(!currentBatsman || !currentBowler) return;
    wickets++; 
    lastAction = { 
        type: 'wicket', 
        batsman: currentBatsman, 
        bowler: currentBowler.toLowerCase().trim() 
    };
    updateStats(0, true, false);
    ballUI("W");
    outPlayers.push(currentBatsman);
    currentBatsman = "";
    loadPlayers(currentBattingTeam, "batsman");
    document.getElementById("score").innerText = totalRuns + "/" + wickets;
}
function undoLastBall() {
    if (!lastAction) {
        alert("કોઈ એક્શન બાકી નથી!");
        return;
    }

    // ૧. જો ઓવર પૂરી થઈ ગઈ હોય અને બોલર નીકળી ગયો હોય, તો તેને પાછો લાવો
    if (!currentBowler || currentBowler === "") {
        currentBowler = lastAction.bowler;
        // UI માં બોલરનું નામ દેખાડવા માટે (જો ડ્રોપડાઉન હોય તો)
        let bSelect = document.getElementById("bowlerSelect");
        if(bSelect) bSelect.value = lastAction.bowler;
        
        alert("ઓવર પાછી ખેંચી: બોલર " + currentBowler + " ફરીથી સિલેક્ટ થયો છે.");
    }

    if (lastAction.type === 'run') {
        let r = lastAction.runs;
        totalRuns -= r;
        legalBalls--;

        if (batsmanStats[lastAction.batsman]) {
            batsmanStats[lastAction.batsman].runs -= r;
            batsmanStats[lastAction.batsman].balls--;
        }
        if (bowlerStats[lastAction.bowler]) {
            bowlerStats[lastAction.bowler].runs -= r;
            bowlerStats[lastAction.bowler].balls--;
        }
    } 
    else if (lastAction.type === 'wicket') {
        wickets--;
        outPlayers = outPlayers.filter(p => p !== lastAction.batsman);
        currentBatsman = lastAction.batsman;
        
        if (bowlerStats[lastAction.bowler]) {
            bowlerStats[lastAction.bowler].wickets--;
            bowlerStats[lastAction.bowler].balls--;
        }
        legalBalls--;
    }

    // સ્કોર અપડેટ
    document.getElementById("score").innerText = totalRuns + "/" + wickets;
    
    // બોલ હિસ્ટ્રી (Dot symbols) માંથી છેલ્લો બોલ કાઢો
    let ballDiv = document.getElementById("balls");
    if (ballDiv && ballDiv.lastChild) {
        ballDiv.removeChild(ballDiv.lastChild);
    }

    lastAction = null; 
    
    // UI રિફ્રેશ કરો
    renderStats();
    updateOverDisplay();
    updateLiveScore();
}
function updateLiveScore() {
    console.log("Syncing with database...");

    // ૧. ઓવર અને બોલ માટે સેફ્ટી ચેક
    let displayOvers = (typeof currentOver !== 'undefined') ? currentOver : 0;
    let displayBalls = (typeof currentBall !== 'undefined') ? currentBall : 0;

    let formData = new FormData();
    
    // ૨. સ્કોર અને ટીમની વિગતો
    formData.append('score', totalRuns);
    formData.append('wickets', wickets);
    formData.append('team1', (typeof team1Name !== 'undefined') ? team1Name : 'Team 1');
    formData.append('team2', (typeof team2Name !== 'undefined') ? team2Name : 'Team 2');
    formData.append('overs', displayOvers + "." + displayBalls);
    
    // ૩. બેટ્સમેન ડેટા (Safety Check સાથે)
    if(typeof currentBatsman !== 'undefined' && currentBatsman && batsmanStats[currentBatsman]) {
        formData.append('batsman', currentBatsman);
        formData.append('b_runs', batsmanStats[currentBatsman].runs || 0);
        formData.append('b_balls', batsmanStats[currentBatsman].balls || 0);
    } else {
        formData.append('batsman', 'Waiting...');
        formData.append('b_runs', 0);
        formData.append('b_balls', 0);
    }
    
    // ૪. બોલર ડેટા (Waiting પ્રોબ્લેમ માટે ફિક્સ)
    let bName = "Waiting...";
    let bRuns = 0, bOvers = 0, bWickets = 0;

    // જો currentBowler ખાલી ના હોય અને એનો ડેટા bowlerStats માં હોય
    if(typeof currentBowler !== 'undefined' && currentBowler && currentBowler !== "") {
        bName = currentBowler;
        if(bowlerStats && bowlerStats[currentBowler]) {
            bRuns = bowlerStats[currentBowler].runs || 0;
            bOvers = bowlerStats[currentBowler].overs || 0;
            bWickets = bowlerStats[currentBowler].wickets || 0;
        }
    }
    
    formData.append('bowler', bName);
    formData.append('bw_runs', bRuns);
    formData.append('bw_overs', bOvers);
    formData.append('bw_wickets', bWickets);

    // ૫. ઇનિંગ અને ટાર્ગેટ
    formData.append('inning', (typeof currentInning !== 'undefined') ? currentInning : 1);
    let targetVal = (typeof firstInningScore !== 'undefined') ? (firstInningScore + 1) : 0;
    formData.append('target', targetVal);

    // ૬. PHP ફાઈલને ડેટા મોકલવા માટે
    fetch('update_db_live.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(msg => {
        console.log("Server Response: " + msg);
    })
    .catch(err => {
        console.error("Fetch Error: ", err);
    });
}
function updateStats(r, isW, isExtra) {
    let bKey = currentBowler.toLowerCase().trim();
    if(!bowlerStats[bKey]) bowlerStats[bKey] = {name:currentBowler, runs:0, balls:0, wickets:0};
    
    bowlerStats[bKey].runs += r;
    if(!isExtra) {
        bowlerStats[bKey].balls++;
        legalBalls++; 
    }
    
    if(isW) {
        bowlerStats[bKey].wickets++;
        
        // 🔥 લોચો ૧ સોલ્વ: ૯ પ્લેયર છે તો ૯મી વિકેટે જ ઓલ-આઉટ થશે
        if (wickets >= 9) { 
            renderStats(); 
            syncScore(); 
            
            setTimeout(() => {
                alert("9 Wickets Down! All Out.");
                if (currentInning == 1) {
                    // 🔥 લોચો ૨ સોલ્વ: ઇનિંગ બદલાતા પહેલા સ્કોર સેવ કરવો જરૂરી છે
                    firstInningScore = totalRuns; 
                    startSecondInning(); 
                } else {
                    finishMatch(); 
                }
            }, 500);
            return; 
        }
    }

    if(!isExtra && currentBatsman) {
        if(!batsmanStats[currentBatsman]) batsmanStats[currentBatsman] = {runs:0, balls:0};
        batsmanStats[currentBatsman].runs += r;
        batsmanStats[currentBatsman].balls++;
    }

    renderStats();
    syncScore();

    // 2nd Inning Target Check
    if (currentInning == 2 && totalRuns > firstInningScore) {
        document.getElementById("equation").innerText = "Congratulations! Target Chased.";
        setTimeout(() => {
            alert("Match Finished!");
            finishMatch(); 
        }, 500);
        return; 
    }

    updateOverDisplay();
}
function updateLiveFile() {
    let liveData = {
        team1: team1Name,
        team2: team2Name,
        t1_score: (currentInning === 1) ? totalRuns : firstInningScore,
        t1_wickets: (currentInning === 1) ? wickets : firstInningWickets,
        t2_score: (currentInning === 2) ? totalRuns : 0,
        t2_wickets: (currentInning === 2) ? wickets : 0,
        current_batsman: currentBatsman,
        current_bowler: currentBowler,
        inning: currentInning,
        target: (currentInning === 2) ? firstInningScore + 1 : 0
    };

    // આ ડેટાને એક નાની PHP ફાઇલ દ્વારા સેવ કરો
    fetch('update_live_json.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(liveData)
    });
}

// તારા run(r) ફંક્શનની છેલ્લે આ લાઈન ઉમેરી દેજે:
// updateLiveFile();
// ડેટાબેઝમાં સ્કોર મોકલવા માટેનું અલગ ફંક્શન
function syncScore() {
    let bKey = currentBowler.toLowerCase().trim();
    let bStat = bowlerStats[bKey];

    // બધા વેરિયેબલ્સ એકસાથે મોકલો
    let url = `sync_db.php?runs=${totalRuns}&wickets=${wickets}&balls=${legalBalls}` + 
              `&b1_name=${currentBatsman}&b1_runs=${batsmanStats[currentBatsman].runs}&b1_balls=${batsmanStats[currentBatsman].balls}` +
              `&bw_name=${currentBowler}&bw_runs=${bStat.runs}&bw_balls=${bStat.balls}&bw_wickets=${bStat.wickets}`;
    
    fetch(url);
}

function ballUI(text) {
    let s = document.createElement("span");
    s.innerText = text;
    s.style.background = (text=="4") ? "#00c6ff" : (text=="6") ? "#00ff99" : (text=="W") ? "red" : (text=="WD"||text=="NB") ? "orange" : "#333";
    document.getElementById("balls").appendChild(s);
}

function renderStats() {
    // Batsman Table with Strike Rate (SR)
    let batHtml = "<table><tr><th>Batsman</th><th>Runs</th><th>Balls</th><th>SR</th></tr>";
    for(let b in batsmanStats) {
        // Strike Rate Calculation: (Runs / Balls) * 100
        let runs = batsmanStats[b].runs;
        let balls = batsmanStats[b].balls;
        let sr = (balls > 0) ? ((runs / balls) * 100).toFixed(1) : "0.0";
        
        batHtml += `<tr><td>${b}</td><td>${runs}</td><td>${balls}</td><td style="color:cyan;">${sr}</td></tr>`;
    }
    document.getElementById("batStats").innerHTML = batHtml + "</table>";

    // Bowler Table with Economy (Eco)
    let bowlHtml = "<table><tr><th>Bowler</th><th>Overs</th><th>Runs</th><th>W</th><th>Eco</th></tr>";
    for(let k in bowlerStats) {
        let b = bowlerStats[k];
        let bRuns = b.runs;
        let bBalls = b.balls;
        
        // Overs calculation (e.g., 1.2)
        let overs = Math.floor(bBalls / 6) + "." + (bBalls % 6);
        
        // Economy Calculation: Runs / (Balls / 6)
        let eco = (bBalls > 0) ? (bRuns / (bBalls / 6)).toFixed(2) : "0.00";
        
        bowlHtml += `<tr><td>${b.name}</td><td>${overs}</td><td>${bRuns}</td><td>${b.wickets}</td><td style="color:orange;">${eco}</td></tr>`;
    }
    document.getElementById("bowlStats").innerHTML = bowlHtml + "</table>";
}


function saveMatchData() {
    // સાચો વિનર નક્કી કરો
    let winnerName = (totalRuns > firstInningScore) ? currentBattingTeam : currentBowlingTeam;
    
    // PHP માં $_POST મળે તે માટે URLSearchParams વાપરો
    let matchData = new URLSearchParams();
    matchData.append('team1_name', (currentInning == 2) ? currentBowlingTeam : currentBattingTeam);
    matchData.append('team2_name', (currentInning == 2) ? currentBattingTeam : currentBowlingTeam);
    matchData.append('team1_score', firstInningScore);
    matchData.append('team2_score', totalRuns);
    matchData.append('team1_wickets', firstInningWickets);
    matchData.append('team2_wickets', wickets);
    matchData.append('winner', winnerName);
    matchData.append('result_desc', winnerName + " Won!");
    
    // પ્લેયર સ્ટેટ્સને JSON સ્ટ્રિંગ બનાવીને મોકલો
    let stats = {
        inning1: allMatchStats.inning1,
        inning2: { 
            batsmen: batsmanStats, 
            bowlers: bowlerStats 
        }
    };
    matchData.append('match_stats', JSON.stringify(stats));

    fetch('save_history.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, // આ હેડર જરૂરી છે
        body: matchData
    })
    .then(res => res.text())
    .then(data => {
        console.log("Response:", data);
        window.location.href = "history.php"; 
    })
    .catch(err => {
        console.error("Error:", err);
        alert("સેવ કરવામાં ભૂલ આવી!");
    });
}
</script>
<hr>
    <div style="margin: 30px 0;">
        <a href="history.php">
            <button style="background: gold; color: black; padding: 10px 20px; font-weight: bold; border-radius: 5px; cursor: pointer; border: none;">
                📜 View Match History
            </button>
        </a>
    </div>
</body>
</body>
</html>