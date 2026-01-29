<?php 

  include "config.php";

  session_start();

  if (!isset($_SESSION['id'])) {
      echo "Vous devez vous connecter";
      exit;
  }
  $user_id = $_SESSION['id'];

  if(isset($_POST['creation_client'])) {

  extract($_POST);

    if (!empty($nom) && !empty($prenom) && !empty($tel) && !empty($email) && !empty($adresse)) {

      $q = $data -> prepare("INSERT INTO clients (user_id,nom,prenom,tel,email,adresse) VALUES(:user_id,:nom,:prenom,:tel,:email,:adresse)");  

      $q -> execute ([
        ':user_id' => $user_id,
        ':nom' => $nom, 
        ':prenom' => $prenom, 
        ':tel' => $tel,
        ':email' => $email,
        ':adresse' => $adresse
       ]);

      echo " ** Client crée avec succés!";
      header("Location: dasboard.php");

    }
  
    else {
      echo "Tous les champs ne sont pas remplis.";
    }

} 

else {
    echo " ** Erreur";
}

// 
if(isset($_POST['modifier_client'])) {
  extract($_POST);
  
  $id = $_POST['id'];
  
  $q = $data->prepare("UPDATE clients SET nom=:nom, prenom=:prenom, tel=:tel, email=:email, adresse=:adresse WHERE id=:id AND user_id=:user_id");
  
  $q->execute([
    ':id' => $id,
    ':nom' => $nom,
    ':prenom' => $prenom,
    ':tel' => $tel,
    ':email' => $email,
    ':adresse' => $adresse,
    ':user_id' => $user_id
  ]);
  
  echo "Client modifié";
  header("Location: dasboard.php");
}

// 
if(isset($_GET['supprimer'])) {
  $id = $_GET['supprimer'];
  
  $q = $data->prepare("DELETE FROM clients WHERE id=:id AND user_id=:user_id");
  $q->execute([':id' => $id, ':user_id' => $user_id]);
  header("Location: dasboard.php");
}

?>
