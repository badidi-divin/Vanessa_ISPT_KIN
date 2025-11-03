<?php 
  session_start();
  require_once '../bdd/connexion.php';
  require_once '../model/authentification.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion | ISPT-KIN - Gestion des Salles</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="../includes/css/bootstrap.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to bottom right, #003366, #0059b3);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .login-container {
      background-color: #fff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 460px;
      text-align: center;
    }

    .login-title {
      font-size: 26px;
      font-weight: bold;
      margin-bottom: 25px;
      color: #003366;
      position: relative;
    }

    .login-title::after {
      content: '';
      display: block;
      width: 60px;
      height: 3px;
      background: #FFD700;
      margin: 10px auto 0;
      border-radius: 2px;
    }

    .form-label {
      font-weight: 600;
      text-align: left;
      display: block;
      margin-bottom: 5px;
      color: #003366;
    }

    .form-control {
      border-radius: 8px;
      border: 1px solid #ccc;
      padding: 10px;
      margin-bottom: 15px;
    }

    .btn-danger {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      background-color:rgb(0, 55, 255);
      color:rgba(255, 255, 255, 0.92);
      border: none;
      border-radius: 30px;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: blue;
    }

    .register-link {
      display: block;
      margin-top: 20px;
      color: yellow;
      font-weight: 500;
      text-decoration: none;
    }

    .register-link:hover {
      text-decoration: underline;
    }

    .error-message {
      color: red;
      margin-top: 15px;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-title">
    ISPT-KIN <br> Connexion - Gestion des Salles d'Examen
  </div>
  <form method="post" action="">
    <label class="form-label">Nom d'utilisateur</label>
    <input type="text" name="nom" placeholder="Ex: ispt2025-01" class="form-control" required>

    <label class="form-label">Mot de passe</label>
    <input type="password" name="password" placeholder="********" class="form-control" required>

    <button type="submit" class="btn btn-danger" name="formconnect">Se connecter</button>

    <a href="inscription.php">Créer un compte</a>
  </form>

  <?php if (isset($erreur)): ?>
    <div class="error-message"><?= $erreur ?></div>
  <?php endif; ?>
</div>

</body>
</html>
