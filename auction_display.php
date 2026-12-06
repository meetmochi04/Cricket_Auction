<?php include 'db.php'; ?>

<?php
$category = isset($_GET['category']) ? $_GET['category'] : '1';
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Live Auction</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<h1 class="title">🏏 LIVE AUCTION DISPLAY</h1>

<h3 style="text-align:center;">Slot: <?php echo $category; ?></h3>

<div class="grid">

<?php
// 🔥 SAME ORDER (NO RANDOM)
$result = $conn->query("
SELECT * FROM players 
WHERE category='$category'
AND id NOT IN (
  SELECT player_id FROM team_players 
  WHERE category='$category' AND is_active=1
)
ORDER BY id ASC
");

$i = 1;

while($row = $result->fetch_assoc()) {
?>

<div class="card" data-id="<?php echo $row['id']; ?>">
  <div class="inner">

    <!-- FRONT -->
    <div class="front">
      <img src="assets/images/cards/<?php echo $i; ?>.png" class="card-front-img">
    </div>

    <!-- BACK -->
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

<!-- 🔥 AUTO SYNC -->
<script>
setInterval(() => {
  location.reload();
}, 2000);

</script>
<script>

let lastPlayer = null;

setInterval(() => {

  fetch("current.json")
  .then(res => res.json())
  .then(data => {

    if(!data.player_id) return;

    if(lastPlayer == data.player_id) return;

    lastPlayer = data.player_id;

    // 🔥 find card
    let card = document.querySelector(`.card[data-id='${data.player_id}']`);

    if(!card) return;

    let img = card.querySelector(".back img");

    // 🔥 flip
    card.classList.add("flipped");

    // 🔥 popup
    let popup = document.createElement("div");
    popup.style.position = "fixed";
    popup.style.top = "0";
    popup.style.left = "0";
    popup.style.width = "100%";
    popup.style.height = "100%";
    popup.style.background = "black";
    popup.style.display = "flex";
    popup.style.flexDirection = "column";
    popup.style.alignItems = "center";
    popup.style.justifyContent = "center";

    popup.innerHTML = `
      <img src="${img.src}" style="width:300px;">
      <h1 style="color:gold;">
        🎉 Welcome to ${data.team_name}
      </h1>
    `;

    document.body.appendChild(popup);

    // 🔥 sound
    let sound = new Audio("assets/sounds/win.mp3");
    sound.play();

    setTimeout(() => popup.remove(), 5000);

  });

}, 1000);

</script>
</body>
</html>