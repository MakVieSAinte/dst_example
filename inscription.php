<?php 

  include "config.php";

  if(isset($_POST['envoi'])) {

  extract($_POST);

    if (!empty($nom) && !empty($email) && !empty($mdp)) {

      $hashmdp = sha1($mdp);

      $q = $data -> prepare("INSERT INTO users (nom,email,mdp) VALUES(:nom,:email,:mdp)");  

      $q -> execute ([':nom' => $nom, ':email' => $email, ':mdp' => $hashmdp]);

      echo " ** Inscription effectuée avec succés!";
      // header("Location: connexion?php");

    }
  
    else {
      echo "Tous les champs ne sont pas remplis.";
    }

} 

else {
    echo " ** Erreur";
}

?>