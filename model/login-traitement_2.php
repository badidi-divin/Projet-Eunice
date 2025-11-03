<?php 
session_start();

require_once('../bdd/connexion.php');

$json = array('error'=> true);
$User=htmlspecialchars(trim($_GET['User']));


 $verif=$connexion->prepare("SELECT * FROM etudiant WHERE matricule=?");
 $verif->execute(array($User)); 

$compte=$verif->rowCount();
$af_user=$verif->fetch();

	if(!$compte==0)
	{
        $json['message'] = "OK";
        $_SESSION['id']=$af_user['id'];
        $_SESSION['user']=$af_user['matricule'];
        $_SESSION['nom']=$af_user['nom'];
		
        $json['user']=$af_user['matricule'];
	}
	else{
		$json['error']= false;
		$json['message']="Cette utilisateur n'existe pas dans la base de donnée.";
	}


echo json_encode($json);	
?>