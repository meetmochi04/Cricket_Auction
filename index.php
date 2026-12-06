<?php include 'db.php'; ?>

<?php
$category = isset($_GET['category']) ? $_GET['category'] : '1';
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cricket Auction</title>
<link rel="stylesheet" href="assets/css/style.css">
<?php include 'includes/header.php'; ?>
</head>

<body>
  <!-- 🔥 Left Logo -->


<!-- 🔥 Right Logo -->


<h1 class="title">🏏 Keshavcup Auction 4.0</h1>

<!-- 🔥 SLOT BUTTONS -->
<div class="teams">
  <?php for($i=1; $i<=9; $i++){ ?>
    <button onclick="changeCategory('<?php echo $i; ?>')">
      SLOT <?php echo $i; ?>
    </button>
  <?php } ?>
</div>

<!-- 🔥 TEAM BUTTONS -->
<div class="teams">
<?php
$teams = $conn->query("SELECT * FROM teams");
while($t = $teams->fetch_assoc()){
?>
  <button onclick="selectTeam('<?php echo $t['team_name']; ?>', this)">
    <?php echo $t['team_name']; ?>
  </button>
<?php } ?>
</div>

<!-- 🔥 TIMER -->
<h2 id="timer">15</h2>

<!-- 🔥 CURRENT TEAM -->
<h2 id="currentTeam">Select Team</h2>

<!-- 🔥 CATEGORY -->
<h3 style="text-align:center;">Slot: <?php echo $category; ?></h3>
<div style="text-align:center; margin-top:10px;">
  <button onclick="resetSlot()" style="
    padding:10px 20px;
    background:red;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
  ">
    🔄 Reset Slot
  </button>
  <button onclick="undoPlayer()" style="
  margin-top:10px;
  padding:10px 20px;
  background:orange;
  color:black;
  border:none;
  border-radius:10px;
">
  ↩️ Return Player
</button>
</div>

<!-- 🔥 PLAYER GRID -->
<div class="grid">

<?php
$result = $conn->query("
SELECT * FROM players 
WHERE category='$category'
AND id NOT IN (
  SELECT player_id FROM team_players 
  WHERE category='$category' AND is_active=1
)
ORDER BY RAND()
");

$i = 1; // 🔥 card image counter

while($row = $result->fetch_assoc()) {
?>

<div class="card" onclick="flipAndSelect(this, <?php echo $row['id']; ?>)">
  <div class="inner">

    <!-- 🔥 FRONT (DIFFERENT IMAGE) -->
    <div class="front">
      <img src="assets/images/cards/<?php echo $i; ?>.png" class="card-front-img">
    </div>

    <!-- 🔥 BACK -->
    <div class="back">
      <img src="<?php echo $row['image']; ?>">
    </div>

  </div>
</div>

<?php 
$i++; 
} 
?>

</div>

<!-- 🔥 POPUP -->
<div id="popup" onclick="closePopup()">
  <canvas id="fireworks"></canvas>
  <img id="popupImg">
  <h2 id="popupText"></h2>
</div>

<!-- JS -->
<script src="assets/js/script.js?v=4"></script>

<!-- 🔥 CATEGORY CHANGE -->
<script>
function changeCategory(cat){
  window.location.href = "index.php?category=" + cat;
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>