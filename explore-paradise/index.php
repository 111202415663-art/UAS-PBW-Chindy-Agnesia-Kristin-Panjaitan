<?php
session_start();
$isLogin = isset($_SESSION['login']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Explore Paradise</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f0f8ff;
      color: #000;
      overflow-y: auto !important; /* 🔥 FIX SCROLL */
    }

    /* ===== NAVBAR ===== */
    header {
      background: #c1dade;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    nav a {
      margin-left: 15px;
      text-decoration: none;
      color: #01579b;
      font-weight: 500;
    }

    nav a:hover {
      color: #4cb1e7;
    }

    section {
      padding: 60px 80px;
    }

    /* ===== HOME ===== */
    .home {
      background: #b3e5fc;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .search-bar {
      margin: 15px 0;
    }

    .search-bar input {
      padding: 8px;
      border-radius: 5px;
      border: 1px solid #88c2e3;
    }

    .search-bar button {
      padding: 8px 12px;
      border: none;
      background: #01579b;
      color: white;
      border-radius: 5px;
      cursor: pointer;
    }

    /* ===== DESTINASI ===== */
    .cards {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    .card {
      background: #b2ebf2;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
    }

    .card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
    }

    .card button {
      background: #0288d1;
      color: white;
      border: none;
      padding: 6px 10px;
      border-radius: 5px;
      cursor: pointer;
    }

    /* ===== DOCUMENTATION / SLIDER ===== */
    .documentation {
      background: #e1f5fe;
      text-align: center;
      overflow-x: hidden;  /* 🔥 slider aman */
      overflow-y: visible;
    }

    .gallery-slider {
      display: flex;
      width: 100%;
      height: 500px;
      transition: transform 1s ease-in-out;
    }

    .gallery-slider img {
      min-width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* ===== FOOTER ===== */
    footer {
      background: #01579b;
      color: white;
      text-align: center;
      padding: 20px;
    }

    @media(max-width: 900px) {
      .cards { grid-template-columns: repeat(2, 1fr); }
    }

    @media(max-width: 600px) {
      .cards { grid-template-columns: 1fr; }
    }
  </style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<header>
  <h2>Explore Paradise</h2>
  <nav>
    <?php if($isLogin): ?>
      <a href="#home">Home</a>
      <a href="#destinasi">Destinasi</a>
    <?php endif; ?>
    <a href="#documentation">Documentation</a>

    <?php if($isLogin): ?>
      <a href="auth/logout.php">Logout</a>
    <?php else: ?>
      <a href="auth/login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>

<!-- ===== KONTEN LOGIN ===== -->
<?php if($isLogin): ?>

<section id="home" class="home">
  <div>
    <h2>Temukan Keindahan Indonesia</h2>
    <p>Wisata terbaik dari Sabang sampai Merauke</p>

    <div class="search-bar">
      <input type="text" id="searchInput" placeholder="Cari destinasi...">
      <button onclick="searchDestinasi()">Cari</button>
    </div>

    <p id="datetime"></p>
  </div>

  <img src="asset/tl.webp" width="450" alt="Explore Paradise">
</section>

<section id="destinasi">
  <h2>Destinasi</h2>

  <div class="cards">
    <!-- 8 CARD -->
    <div class="card" data-title="Pulau Dewata">
      <img src="asset/pulaudewata.jpg">
      <h4>Pulau Dewata</h4>
      <button onclick="lihatDetail(1)">Lihat Detail</button>
    </div>

    <div class="card" data-title="Gunung Bromo">
      <img src="asset/gunungbromo.jpg">
      <h4>Gunung Bromo</h4>
      <button onclick="lihatDetail(2)">Lihat Detail</button>
    </div>

    <div class="card" data-title="Raja Ampat">
      <img src="asset/rajaempat.jpg">
      <h4>Raja Ampat</h4>
      <button onclick="lihatDetail(3)">Lihat Detail</button>
    </div>

    <div class="card" data-title="Labuan Bajo">
      <img src="asset/labuanbajo.jpg">
      <h4>Labuan Bajo</h4>
      <button onclick="lihatDetail(4)">Lihat Detail</button>
    </div>

    <div class="card" data-title="Yogyakarta">
      <img src="asset/tugujogja.jpg">
      <h4>Yogyakarta</h4>
      <button onclick="lihatDetail(5)">Lihat Detail</button>
    </div>

    <div class="card" data-title="Bandung">
      <img src="asset/cafebandung.jpg">
      <h4>Bandung</h4>
      <button onclick="lihatDetail(6)">Lihat Detail</button>
    </div>

    <div class="card" data-title="Kota Tua Jakarta">
      <img src="asset/kotatua.jpg">
      <h4>Kota Tua Jakarta</h4>
      <button onclick="lihatDetail(7)">Lihat Detail</button>
    </div>

    <div class="card" data-title="Surabaya">
      <img src="asset/surabaya.webp">
      <h4>Surabaya</h4>
      <button onclick="lihatDetail(8)">Lihat Detail</button>
    </div>
  </div>
</section>

<?php endif; ?>

<!-- ===== DOCUMENTATION (SELALU TAMPIL) ===== -->
<section id="documentation" class="documentation">
  <h2>Documentation</h2>

  <div class="gallery-slider" id="slider">
    <img src="asset/gunungbromo.jpg">
    <img src="asset/rajaempat.jpg">
    <img src="asset/labuanbajo.jpg">
    <img src="asset/pulaudewata.jpg">
    <img src="asset/cafebandung.jpg">
    <img src="asset/kotatua.jpg">
    <img src="asset/tugujogja.jpg">
    <img src="asset/surabaya.webp">
    <img src="asset/pantaipink.webp">
    <img src="asset/toba.jpg">
  </div>
</section>

<footer>
  <p>&copy; 2026 Explore Paradise</p>
</footer>

<!-- ===== SCRIPT ===== -->
<script>
/* WAKTU */
function showDateTime() {
  const el = document.getElementById("datetime");
  if(el){
    const now = new Date();
    el.innerText = now.toLocaleDateString() + " " + now.toLocaleTimeString();
  }
}
setInterval(showDateTime, 1000);
showDateTime();

/* SEARCH */
function searchDestinasi(){
  const input = document.getElementById("searchInput").value.toLowerCase();
  document.querySelectorAll(".card").forEach(card => {
    card.style.display = card.dataset.title.toLowerCase().includes(input) ? "" : "none";
  });
}

/* DETAIL */
function lihatDetail(id){
  window.location.href = "detail.php?id=" + id;
}

/* SLIDER */
document.addEventListener("DOMContentLoaded", function () {
  const slider = document.getElementById("slider");
  if (!slider) return;

  let index = 0;
  const slides = slider.children;

  setInterval(() => {
    index = (index + 1) % slides.length;
    slider.style.transform = `translateX(-${index * 100}%)`;
  }, 3000);
});
</script>

</body>
</html>
