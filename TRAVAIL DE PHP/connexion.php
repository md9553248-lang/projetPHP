<?php
$serveur="localhost";
$username="root";
$password="";
$database="etude";

$connexion=mysqli_connect($serveur, $username, $password, $database);

if (!$connexion){
	die ("Erreur de connexion".mysqli_connect_error());
}

?>