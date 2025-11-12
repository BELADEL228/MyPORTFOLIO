<?php include('header.php'); ?>

<?php
// Load configuration from config.php if it exists (NOT committed)
// Falls back to defaults if config.php not present
if(file_exists(__DIR__ . '/config.php')){
  include __DIR__ . '/config.php';
} else {
  // Defaults - these should be overridden in config.php
  $siteOwnerEmail = 'your-email@example.com';
  $smtpHost = 'smtp.example.com';
  $smtpPort = 587;
  $smtpUser = 'smtp-user@example.com';
  $smtpPass = 'password';
  $smtpSecure = 'tls';
  $fromName = 'Portfolio Contact';
}
?>

<section class="hero-inner" style="padding-top:40px;padding-bottom:40px;">
  <div style="max-width:900px;margin:0 auto;padding:20px;">
    <div class="greetings">Contactez-moi</div>
    <h2 class="title" style="font-size:32px;">Entrons en contact</h2>

    <?php
    $sent = false;
    $errors = [];

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
      $name = trim($_POST['name'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $message = trim($_POST['message'] ?? '');

      if($name === '') $errors[] = 'Le nom est requis.';
      if($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Une adresse e-mail valide est requise.';
      if($message === '') $errors[] = 'Le message ne peut pas être vide.';

      if(empty($errors)){
        // Préparer le message
        $subject = "Nouveau message depuis votre portfolio — {" . htmlspecialchars($name) . "}";
        $body = "Vous avez reçu un nouveau message depuis le formulaire de contact.\n\n";
        $body .= "Nom: " . $name . "\n";
        $body .= "Email: " . $email . "\n\n";
        $body .= "Message:\n" . $message . "\n";

        // Entêtes
        $headers = [];
        $headers[] = 'From: ' . $name . ' <' . $email . '>';
        $headers[] = 'Reply-To: ' . $email;
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-type: text/plain; charset=UTF-8';

        // Try PHPMailer (recommended) if installed via Composer, otherwise fallback to mail()
        $sentMail = false;
        $composerAutoload = __DIR__ . '/vendor/autoload.php';
        if(file_exists($composerAutoload)){
          // PHPMailer available
          require_once $composerAutoload;
          try{
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            // Server settings
            $mail->isSMTP();
            $mail->Host = $smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $smtpUser;
            $mail->Password = $smtpPass;
            $mail->SMTPSecure = $smtpSecure;
            $mail->Port = $smtpPort;

            // Recipients
            $mail->setFrom($smtpUser, $fromName ?? 'Portfolio Contact');
            $mail->addAddress($siteOwnerEmail);
            $mail->addReplyTo($email, $name);

            // Content
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
            $sentMail = true;
          }catch(\PHPMailer\PHPMailer\Exception $e){
            $sentMail = false;
            $errors[] = 'PHPMailer error: ' . $e->getMessage();
          }
        } else {
          // Fallback to PHP mail()
          try{
            $sentMail = mail($siteOwnerEmail, $subject, $body, implode("\r\n", $headers));
          }catch(Exception $e){
            $sentMail = false;
          }
        }

        if($sentMail){
          $sent = true;
        }else{
          if(empty($errors)){
            $errors[] = 'L\'envoi a échoué. Vérifiez la configuration mail du serveur (php.ini / SMTP) ou installez et configurez PHPMailer.';
          }
        }
      }
    }
    ?>

    <?php if($sent): ?>
      <div class="card" style="background:linear-gradient(180deg,#1b1b1b,#101010);padding:18px;margin-top:14px;">Merci <?php echo htmlspecialchars($name); ?> — votre message a bien été reçu.</div>
    <?php else: ?>

      <?php if(!empty($errors)): ?>
        <div class="card" style="background:rgba(255,80,80,0.08);border:1px solid rgba(255,80,80,0.12);padding:12px;margin:12px 0;color:#ffdede">
          <strong>Veuillez corriger :</strong>
          <ul>
            <?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="contact.php" style="margin-top:12px;display:grid;gap:12px;">
        <input type="text" name="name" placeholder="Votre nom" style="padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);background:rgba(255,255,255,0.02);color:inherit;">
        <input type="email" name="email" placeholder="Votre e-mail" style="padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);background:rgba(255,255,255,0.02);color:inherit;">
        <textarea name="message" placeholder="Votre message" rows="6" style="padding:10px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);background:rgba(255,255,255,0.02);color:inherit;"></textarea>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          <button type="submit" class="card" style="cursor:pointer;">Envoyer</button>
          <a href="portfolio.php" class="card" style="text-decoration:none;display:inline-flex;align-items:center;justify-content:center;">Retour</a>
        </div>
      </form>

    <?php endif; ?>

  </div>
</section>

<?php include('footer.php'); ?>