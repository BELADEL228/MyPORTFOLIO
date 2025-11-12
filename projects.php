<?php include('header.php'); ?>

<section class="hero-inner" style="padding-top:40px;padding-bottom:40px;">
  <div style="max-width:1100px;margin:0 auto;padding:20px;">
    <div class="greetings">Projets</div>
    <h2 class="title" style="font-size:32px;">Détails des projets</h2>

    <article id="projet-a" style="margin-top:18px;">
      <h3>KifaBANK</h3>
      <p>Contexte : il a été observé qu'il n'existe pas encore de banque numerique en ligne au TOGO.<br/> Le projet KifaBANK vise à combler cette lacune en offrant une plateforme bancaire complète et sécurisée.
    il fonctionne sur un modèle de microservices, ce qui permet une scalabilité et une flexibilité accrues. Chaque service est indépendant et peut être déployé séparément, ce qui facilite les mises à jour et l'ajout de nouvelles fonctionnalités.
  ces microservices sont conteneurisés avec Docker et orchestrés avec Kubernetes, garantissant une gestion efficace des ressources et une résilience accrue.</p>
      <ul>
        <li>Stack : React , JAVA, Spring Boot</li>
        <li>Rôle : Mise en place de l'architecture microservices, développement des APIs
          
        </li>
      </ul>
    </article>

    <article id="projet-b" style="margin-top:18px;">
      <h3>Projet B — Migration vers Kubernetes</h3>
      <p>Contexte : containerisation et orchestration d'une suite de microservices.</p>
      <ul>
        <li>Stack : Docker, Kubernetes, Helm</li>
        <li>Rôle : Création des manifests, déploiement et monitoring</li>
      </ul>
    </article>

    <article id="projet-c" style="margin-top:18px;">
      <h3>Projet C — Frontend interactif</h3>
      <p>Contexte : création d'une interface utilisateur réactive.</p>
      <ul>
        <li>Stack : JavaScript, CSS, petites libs</li>
        <li>Rôle : Intégration design, animations, accessibilité</li>
      </ul>
    </article>

    <div style="margin-top:22px;">
      <a href="works.php" class="card">Voir les case studies</a>
      <a href="portfolio.php" class="card" style="margin-left:12px;">Retour</a>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>