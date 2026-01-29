<!DOCTYPE html>
<html lang="fr">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>mon dash</title>
</head>
<body>

<?php

include "config.php";

session_start();

if (!isset($_SESSION['id'])) {
    echo "Vous devez vous connecter d'abord";
    exit;
}
$user_id = $_SESSION['id'];
?>

<h1>Bienvenue <?php echo $_SESSION['email']; ?></h1>

<a href="deconnexion.php">Déconnexion</a>
<h2>Liste des clients</h2>

<?php

$q = $data->prepare("SELECT * FROM clients WHERE user_id = :user_id");
$q->execute([':user_id' => $user_id]);
$clients = $q->fetchAll();

if (count($clients) > 0) {
    echo "<table border='1'>";
    echo "<tr><th>Nom</th><th>Prénom</th><th>Tel</th><th>Email</th><th>Adresse</th><th>Actions</th></tr>";
    
    foreach($clients as $client) {
        echo "<tr>";
        echo "<td>" . $client['nom'] . "</td>";
        echo "<td>" . $client['prenom'] . "</td>";
        echo "<td>" . $client['tel'] . "</td>";
        echo "<td>" . $client['email'] . "</td>";
        echo "<td>" . $client['adresse'] . "</td>";
        echo "<td>";
        echo "<a href='modifier.php?id=" . $client['id'] . "'>Modifier</a> | ";
        echo "<a href='client.php?supprimer=" . $client['id'] . "'>Supprimer</a>";
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Aucun client";
}

?>

<br>

<h2>Créer un nouveau client</h2>
<form method="post" action="client.php">
    <input type="text" name="nom" placeholder="nom" required><br><br>
    <input type="text" name="prenom" placeholder="prenom" required><br><br>
    <input type="tel" name="tel" placeholder="tel" required><br><br>
    <input type="email" name="email" placeholder="email" required><br><br>
    <input type="text" name="adresse" placeholder="adresse" required><br><br>
    <input type="submit" name="creation_client" value="Ajouter client">
</form>

</body>
</html>