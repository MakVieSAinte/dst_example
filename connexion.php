<?php

  include "config.php";

  session_start();

  if(isset($_POST['envoi_X'])){

  extract($_POST); 

  if(!empty($email) && !empty($mdp)) {

    $q = $data->prepare("SELECT * FROM users WHERE email = :email");

    $q -> execute([":email" => $email]);

    $res = $q->fetch();

    
    if($res != false) {

      $hashmdp = $res['mdp'];

      if(sha1($mdp) == $hashmdp) {

        $_SESSION['id'] = $res['id'];
        $_SESSION['email'] = $res['email'];

        echo " ** Connexion établie";

        header("Location: dasboard.php");

      }

      else {

        echo " ** Mot de passe est incorrect";

      }
    }

    else {

      echo " ** Le compte n'existe pas.";

    }
  }

  else {
    echo "Tous les champs ne sont pas remplis.";
  }
  
}

?>