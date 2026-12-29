<?php
require_once("connexion.php");

if (isset($_POST['modifier'])) {

    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];

    $requete = "UPDATE etudiant
                SET nom='$nom', prenom='$prenom', age='$age'
                WHERE id='$id'";

    $resultat = mysqli_query($connexion, $requete);

    if ($resultat) {
        echo "Étudiant modifié avec succès !";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
}
?>