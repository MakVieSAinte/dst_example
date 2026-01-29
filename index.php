<!DOCTYPE html>
<html lang="fr">
  <head>
    <title>gestion client</title>
    <meta charset="utf-8">
  </head>
  <body>
 
  <h1>S'inscrire</h1>
  <br>
  <form method="post" action="inscription.php">
    <input type="text" name="nom" placeholder="nom" required><br><br>
    <input type="email" name="email" placeholder="email" required><br><br>
    <input type="password" name="mdp" placeholder="Mot de passe" required><br><br>
    <input type="submit" name="envoi" value="Inscription">
  </form>

  <br>
  <hr>
 
  <h1>Se connecter</h1>
  <br>
  <form method="post" action="connexion.php">
    <input type="text" name="email" placeholder="email" required><br><br>
    <input type="password" name="mdp" placeholder="Mot de passe" required><br><br>
    <input type="submit" name="envoi_X" value="Connexion">
  </form>

  </body>
</html>