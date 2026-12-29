<?php

require_once("connexion.php");

if (isset($_POST['ajouter'])){
	$nom=$_POST['nom'];
	$prenom=$_POST['prenom'];
	$age=$_POST['age'];
}

$insertion="INSERT INTO etudiant(nom, prenom, age) VALUES('$nom', '$prenom', '$age')";

$requete=mysqli_query($connexion, $insertion);

if($requete){
	echo "<h1>Etudiant ajoute<h1>";
}
else{
	echo "Erreur".mysqli_error;
}

?>