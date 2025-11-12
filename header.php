<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>BELEI — Portfolio</title>
  <link rel="stylesheet" href="assets/css/styles.css?v<?php echo time(); ?>" />
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
</head>
<body>
  <!-- global ajax loader -->
  <div class="page-loader" aria-hidden="true" id="pageLoader">
    <div class="dot"></div>
    <div class="dot"></div>
    <div class="dot"></div>
  </div>

  <!-- PDF Modal -->
  <div class="pdf-modal" id="pdfModal">
    <div class="pdf-modal-content">
      <div class="pdf-modal-header">
        <h3>Mon CV</h3>
        <button class="pdf-close-btn" onclick="closePdfModal()" aria-label="Fermer">✕</button>
      </div>
      <div class="pdf-modal-body">
        <iframe id="pdfIframe" src="" frameborder="0"></iframe>
      </div>
    </div>
  </div>

  <div class="hero">
    <nav aria-label="Main navigation">
  <div class="logo"><img src="image\logo.jpg" alt="logo.png"></div>
  <div class="nav-btn" role="button" tabindex="0" data-page="portfolio.php"><span>Home</span></div>
  <div class="nav-btn" role="button" tabindex="0" data-page="about.php"><span>About</span></div>
  <div class="nav-btn" role="button" tabindex="0" data-page="portfolio.php#skills"><span>Skills</span></div>
  <div class="nav-btn" role="button" tabindex="0" data-page="works.php"><span>Work</span></div>
  <div class="nav-btn" role="button" tabindex="0" data-page="contact.php"><span>Contact</span></div>
      <div class="nav-track">
        <div class="nav-dots">
          <div></div><div></div><div></div><div></div>
        </div>
        <div class="nav-indicator" id="navIndicator"></div>
      </div>
    </nav>
    <main id="app" class="hero-inner">
