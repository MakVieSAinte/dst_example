<?php
$host = 'localhost';
$db_name = 'gestions_contacts';
$user = 'root';
$password = 'root';

try {
    $data = new PDO("mysql:host=$host;dbname=$db_name;charset=UTF8", $user, $password);
    $data->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    die();
}
?>
 