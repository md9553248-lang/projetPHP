<?php
require_once("connexion.php");

$selection = "SELECT * FROM etudiant";

$requete = mysqli_query($connexion, $selection);

while ($etudiant = mysqli_fetch_assoc($requete)) {

    echo $etudiant['id']."<br>";
    echo $etudiant['nom'] . "<br>";
    echo $etudiant['prenom'] . "<br>";
    echo $etudiant['age'] . "<br>";

    echo "----------------<br>";
}
?>