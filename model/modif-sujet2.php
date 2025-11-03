<?php
include '../bdd/connexion.php';
// Postage des données à partir d'Ajax
$requser=$connexion->prepare("SELECT * FROM sujet WHERE id=?");
    $requser->execute(array($_GET['id']));
    $userinfo=$requser->fetch();

 if (isset($_POST['envoie'])) {
    $sujet=$_POST['sujet'];
    $etat=$_POST['etat'];
    $errors=array();
    // Vérification----
    if (empty($errors)) {
         $ps=$connexion->prepare("UPDATE sujet SET titre=?,etat=? WHERE id=?");
    //Pour bien recupere les données on crée un table de parametre
    $params=array($sujet,$etat,$_GET['id']);
    //Execution de la requête par leur paramètre en ordre 
    $ps->execute($params);

    ?>
            <script type="text/javascript">
                alert( "Modification effectuée avec succès");

                      window.open('./sujet_admin.php','_self')
            </script>
            <?php

            exit(); 
    }

}
   