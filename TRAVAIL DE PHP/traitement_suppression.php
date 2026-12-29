<?php

require_once("connexion.php");

if (isset($_POST['supprimer'])){
	$id= $_POST['id'];
	
	$suppression= "DELETE FROM etudiant WHERE id='$id'";
	$requete=mysqli_query($connexion, $suppression);
	
	if ($requete){
		echo "Etudiant supprime";
	}
	else{
		echo "Echec".mysqli_error;
	}
}

?>