console.log("NEW JS LOADED");

// 🔥 GLOBAL
let currentTeam = "";
let sound = null;
let timerInterval = null;
let currentCategory = new URLSearchParams(window.location.search).get("category") || 1;

// 🔥 BACKGROUND MUSIC
let bgMusic = new Audio("assets/sounds/bg.mp3");
bgMusic.loop = true;
bgMusic.volume = 0.3;

window.addEventListener("click", () => {
  bgMusic.play().catch(()=>{});
}, { once: true });

// ✅ PLAY SOUND
function playSound() {
  if (sound) {
    sound.pause();
    sound.currentTime = 0;
  }
  sound = new Audio("assets/sounds/win.mp3");
  sound.play().catch(() => {});
}

// ✅ STOP SOUND
function stopSound() {
  if (sound) {
    sound.pause();
    sound.currentTime = 0;
  }
}

// 🔥 TIMER
function startTimer() {
  let time = 15;

  clearInterval(timerInterval);
  document.getElementById("timer").innerText = time;

  timerInterval = setInterval(() => {
    time--;
    document.getElementById("timer").innerText = time;

    if (time <= 0) {
      clearInterval(timerInterval);
      alert("⏰ Time Up!");
    }
  }, 1000);
}

// ✅ SELECT TEAM
function selectTeam(team, btn) {

  // 🔥 CHECK TEAM ALREADY USED
  fetch("check_team.php?team=" + team + "&category=" + currentCategory)
  .then(res => res.text())
  .then(data => {

    if(data === "USED"){
      alert("❌ This team already played in this slot!");
      return;
    }

    currentTeam = team;

    document.querySelectorAll(".teams button").forEach(b => {
      b.classList.remove("active");
    });

    if (btn) btn.classList.add("active");

    document.getElementById("currentTeam").innerText = "Turn: " + team;

    startTimer();

  });

}

// 🔥 MAIN FUNCTION
function flipAndSelect(card, id) {

  if (!currentTeam) {
    alert("⚠️ First select team!");
    return;
  }

  if (card.classList.contains("flipped")) return;

  card.classList.add("flipped");

  let img = card.querySelector(".back img");

  setTimeout(() => {

    fetch("save_player.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: "id=" + id + "&team=" + currentTeam + "&category=" + currentCategory
    })
    .then(res => res.text())
    .then(name => {

      playSound();

      let popup = document.getElementById("popup");
      let popupImg = document.getElementById("popupImg");
      let popupText = document.getElementById("popupText");

      popup.style.display = "flex";
      popupImg.src = img.src;

      popupText.innerHTML = `
        🎉 Congratulations! <br><br>
        <b>${name}</b><br>
        Welcome to <b>${currentTeam}</b>
      `;

      // 🔥 STORE PLAYER ID FOR UNDO
      popup.setAttribute("data-player-id", id);

      popup.currentCard = card;

      card.style.position = "fixed";
      card.style.top = "50%";
      card.style.left = "50%";
      card.style.transform = "translate(-50%, -50%) scale(1.6)";
      card.style.zIndex = "1000";

      startFireworks();

    });

  }, 500);
}

// 🔥 CLOSE POPUP
function closePopup() {
  let popup = document.getElementById("popup");

  if (popup.currentCard) {
    popup.currentCard.style.display = "none";
  }

  popup.style.display = "none";

  stopSound();
}

// 🔥 RESET SLOT
function resetSlot() {
  let cat = currentCategory;

  fetch("reset_slot.php?category=" + cat)
  .then(() => {
    alert("✅ Slot Reset");
    location.reload();
  });
}

// 🔥 UNDO PLAYER (🔥 NEW FEATURE)
function undoPlayer() {

  let popup = document.getElementById("popup");
  let playerId = popup.getAttribute("data-player-id");

  fetch("undo_player.php?id=" + playerId + "&category=" + currentCategory)
  .then(res => res.text())
  .then(team => {

    if(team === "ERROR"){
      alert("❌ Error");
      return;
    }

    alert("↩️ Player Returned");

    // 🔥 AUTO SELECT SAME TEAM
    document.querySelectorAll(".teams button").forEach(btn => {
      if(btn.innerText.trim() === team){
        btn.click(); // auto click
      }
    });

    location.reload();

  });

}
function selectSlot(cat, btn) {

  // 🔥 remove old active
  document.querySelectorAll(".teams button").forEach(b => {
    b.classList.remove("active");
  });

  // 🔥 add active to clicked
  btn.classList.add("active");

  // 🔥 redirect
  window.location.href = "index.php?category=" + cat;
}
// 🔥 FIREWORKS
function startFireworks() {

  let canvas = document.getElementById("fireworks");
  if (!canvas) return;

  let ctx = canvas.getContext("2d");

  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;

  let particles = [];

  for (let i = 0; i < 80; i++) {
    particles.push({
      x: canvas.width / 2,
      y: canvas.height / 2,
      angle: Math.random() * 2 * Math.PI,
      speed: Math.random() * 6 + 2,
      life: 60
    });
  }

  function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach(p => {
      p.x += Math.cos(p.angle) * p.speed;
      p.y += Math.sin(p.angle) * p.speed;
      p.life--;

      ctx.fillStyle = "gold";
      ctx.fillRect(p.x, p.y, 3, 3);
    });

    particles = particles.filter(p => p.life > 0);

    if (particles.length > 0) {
      requestAnimationFrame(animate);
    }
  }

  animate();
}