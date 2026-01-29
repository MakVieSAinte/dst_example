<!DOCTYPE html>
<html lang="fr">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>modication client</title>
</head>
<body>

<?php

include "config.php";

session_start();

if (!isset($_SESSION['id'])) {
    echo "Vous devez vous connecter";
    exit;
}

$user_id = $_SESSION['id'];

if (!isset($_GET['id'])) {
    echo "Pas de client";
    exit;
}

$id = $_GET['id'];

$q = $data->prepare("SELECT * FROM clients WHERE id = :id AND user_id = :user_id");
$q->execute([':id' => $id, ':user_id' => $user_id]);
$client = $q->fetch();

if (!$client) {
    echo "Client pas trouvé";
    exit;
}

?>

<h2>Modifier le client</h2>

<form method="post" action="client.php">
    <input type="hidden" name="id" value="<?php echo $client['id']; ?>">
    <input type="text" name="nom" value="<?php echo $client['nom']; ?>" required><br><br>
    <input type="text" name="prenom" value="<?php echo $client['prenom']; ?>" required><br><br>
    <input type="tel" name="tel" value="<?php echo $client['tel']; ?>" required><br><br>
    <input type="email" name="email" value="<?php echo $client['email']; ?>" required><br><br>
    <input type="text" name="adresse" value="<?php echo $client['adresse']; ?>" required><br><br>
    <input type="submit" name="modifier_client" value="Modifier">
</form>

<br>
<a href="dasboard.php">Retour</a>

</body>
</html>
</form>

<br>
<a href="dasboard.php">Retour</a>

</body>
</html>
