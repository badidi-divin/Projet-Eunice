<?php
include '../bdd/connexion.php';
// Postage des données à partir d'Ajax
extract($_POST);
if (isset($_POST['answer1Send']) && isset($_POST['answer2Send']) && isset($_POST['answer3Send']) && isset($_POST['answer4Send']) && isset($_POST['answer5Send']) && isset($_POST['answer6Send'])) {

    $ps=$connexion->prepare("INSERT INTO etudiant(matricule,nom,option,promotion,telephone,adresse)VALUES(?,?,?,?,?,?)");
    //Pour bien recupere les données on crée un table de parametre
    $params=array($_POST['answer1Send'],$_POST['answer2Send'],$_POST['answer3Send'],$_POST['answer4Send'],$_POST['answer5Send'],$_POST['answer6Send']);
    //Execution de la requête par leur paramètre en ordre 
    $ps->execute($params);
}
