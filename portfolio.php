<?php include('header.php'); ?>

<div class="hero-content-wrapper">
  <div class="hero-text">
    <div class="greetings fade-in">Salut, je suis</div>
    <div class="title fade-in">
      <div style="display:flex;flex-direction:column">
        <div style="display:flex;align-items:center;gap:12px">
          <h1 style="margin:0;font-size:48px;display:inline-flex;align-items:center;min-height:1.2em">BELEI <span class="typing" id="nameTyping"></span></h1>
          <div class="badge">DevOps</div>
        </div>
        <div class="subtitle">Ingénieur logiciel • DévOps • Créateur de projets</div>
      </div>
    </div>

    <div class="actions fade-in">
      <button onclick="openPdfModal()" class="card" style="cursor:pointer;">Voir mon CV</button>
      <div class="card"><a href="assets/fichiers/CV_Abel_Belei_Design.pdf" download>Télécharger</a></div>
      <div class="card"><a href="contact.php">Me contacter</a></div>
    </div>
  </div>
  <div class="hero-image">
    <img src="image/WhatsApp Image 2025-11-12 à 02.37.55_2d135a6f.jpg" alt="Profile photo">
  </div>
</div>
<section id="skills" style="margin-top:48px">
  <h2 style="margin-bottom:10px">Compétences</h2>
  <div class="skills-wrap">
    <div class="skills-buttons">
      <div class="skill-btn" data-skill="html" data-color="#e44d26">HTML</div>
      <div class="skill-btn" data-skill="css" data-color="#264de4">CSS</div>
      <div class="skill-btn" data-skill="js" data-color="#f0db4f">JavaScript</div>
      <div class="skill-btn" data-skill="php" data-color="#777bb4">PHP</div>
      <div class="skill-btn" data-skill="c" data-color="#3776ab">C</div>
      <div class="skill-btn" data-skill="java" data-color="#fbc02d">JAVA</div>
      <div class="skill-btn" data-skill="git" data-color="#f34f29">Git and GitHub</div>
      <div class="skill-btn" data-skill="docker" data-color="#2496ed">Docker</div>
      <div class="skill-btn" data-skill="kubernetes" data-color="#326de6">K8s</div>
    </div>

    <div class="skill-panel" id="skillPanel">
      <h3 id="skillTitle">Clique sur un skill</h3>
      <div id="skillDesc">Les détails du langage ou techno s'afficheront ici.</div>

      <div class="skill-info">
        <div>
          <div class="skill-label">Niveau / Description</div>
          <div id="skillLong">—</div>
        </div>
        <div>
          <div class="skill-label">Progression</div>
          <div class="progress"><i id="skillBar"></i></div>
          <div id="skillPercent">0%</div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>
