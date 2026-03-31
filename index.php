<?php
include 'config.php';

$profile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profile LIMIT 1"));
$skills = mysqli_query($conn, "SELECT * FROM skills");
$projects = mysqli_query($conn, "SELECT * FROM projects");
$certificates = mysqli_query($conn, "SELECT * FROM certificates");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Seki Portfolio</title>

<link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="#">
      <?php echo $profile['name']; ?>
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home"><i class="bi bi-house-fill"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about"><i class="bi bi-person-fill"></i> About Me</a></li>
        <li class="nav-item"><a class="nav-link" href="#certificates"><i class="bi bi-award-fill"></i> Certificates</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section id="home" class="hero-section">
  <div class="container d-flex justify-content-center">
    <div class="hero-card text-center">
      <h1 class="hero-title">
        Welcome To<br>My Portfolio
      </h1>
      <p class="hero-tagline"><?php echo $profile['role']; ?></p>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="about-section">
<div class="container">
<div class="row g-5">

  <div class="col-lg-5">
    <img src="<?php echo $profile['image']; ?>" class="identity-card mb-4">

    <div class="about-box">
      <h3 class="section-title">About Me</h3>
      <p><?php echo $profile['description']; ?></p>

      <h5 class="section-title">Contacts</h5>
      <p>Email : <?php echo $profile['email']; ?></p>
    </div>
  </div>

  <div class="col-lg-7">

    <div class="skills-box">
      <h3 class="section-title">Professional Skills</h3>

      <?php while ($skill = mysqli_fetch_assoc($skills)) { ?>
      <div class="mb-3">
        <span><?php echo $skill['name']; ?></span>
        <div class="progress">
          <div class="progress-bar" style="width: <?php echo $skill['level']; ?>%">
            <?php echo $skill['level']; ?>%
          </div>
        </div>
      </div>
      <?php } ?>

    </div>

    <div class="experience-box mt-4">
      <h3 class="section-title">Experience</h3>
      <ul class="experience-list">
        <li>2024 — Learn About Programming</li>
        <li>2024 — Programming Foundations (Self Learning & Mini Projects)</li>
        <li>2025 — Programming Experience (GitHub, Figma, VS Code)</li>
        <li>2025 — Capstone Project Developer (Database x OOP Website)</li>
        <li>2026 — HTML, CSS, Dart Development</li>
        <li>Organizational — Bendahara Umum OSIS SMAN 3 Samarinda</li>
      </ul>
    </div>

  </div>

</div>
</div>
</section>

<!-- CERTIFICATES -->
<section id="certificates" class="cert-section">
<div class="container text-center">

<div class="title-wrapper">
  <h2 class="section-label">Recent Projects</h2>
</div>

<div class="row g-4 mb-5">

<?php while ($project = mysqli_fetch_assoc($projects)) { ?>
<div class="col-12">
  <div class="cert-card">

    <div class="cert-img-wrapper">
      <img src="<?php echo $project['image']; ?>" class="cert-img">
    </div>

    <h6><?php echo $project['title']; ?></h6>
    <a href="<?php echo $project['image']; ?>" target="_blank" class="btn custom-btn">
      View Details
    </a>
  </div>
</div>
<?php } ?>

</div>

<div class="title-wrapper">
  <h2 class="section-label">Certificates</h2>
</div>

<div class="row g-4">

<?php while ($cert = mysqli_fetch_assoc($certificates)) { ?>
<div class="col-12">
  <div class="cert-card">

    <div class="cert-img-wrapper">
      <img src="<?php echo $cert['image']; ?>" class="cert-img">
    </div>

    <h6><?php echo $cert['title']; ?></h6>
    <a href="<?php echo $cert['image']; ?>" target="_blank" class="btn custom-btn">
      View Details
    </a>
  </div>
</div>
<?php } ?>

</div>

</div>
</section>

<footer class="text-center py-4 footer"> 
  © 2026 SKIDDOS
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>