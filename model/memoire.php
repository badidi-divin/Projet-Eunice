<?php
	
	if (isset($_POST['envoie'])) {
		$code=htmlspecialchars($_POST['code']);
		$titre=htmlspecialchars($_POST['titre']);
		$etudiant=htmlspecialchars($_POST['etudiant']);
		$option=htmlspecialchars($_POST['option']);
		$promotion=htmlspecialchars($_POST['promotion']);
		$type=htmlspecialchars($_POST['type']);
		$annee=htmlspecialchars($_POST['annee']);
		$file_name=$_FILES['fichier']['name'];

		$file_extension=strrchr($file_name, ".");

		$file_tmp_name=$_FILES['fichier']['tmp_name'];
		$file_dest='../Pdf/'.$file_name;
		$extensions_autorisees=array('.pdf', '.PDF');
				if (in_array($file_extension, $extensions_autorisees)) {
						if(move_uploaded_file($file_tmp_name, $file_dest)){
			//Création de l'objet prepare et envoie de la requête
	$ps=$connexion->prepare("INSERT INTO memoire(code,titre,etudiant,option,promotion,type,annee,fichier,chemin)VALUES(?,?,?,?,?,?,?,?,?)");
	//Pour bien recupere les données on crée un table de parametre
	$params=array($code,$titre,$etudiant,$option,$promotion,$type,$annee,$file_name,$file_dest);
	//Execution de la requête par leur paramètre en ordre 
	$ps->execute($params);
	// Pour recuperer l'id du user
	?>
			<script type="text/javascript">
				alert( "Enregistrement effectué avec succès");

                      window.open('./tfc_memoire.php','_self')
			</script>
			<?php

			exit();	
			}else{
				?>
				<script type="text/javascript">
					alert("Error","Une erreur est survenue lors de l'envoie du fichier","error")
					window.open('./tfc_memoire.php','_self')	
				</script>

				<?php
				
			}
		}else{
			?>
			<script type="text/javascript">
					alert("Error","Seuls les fichiers PDF sont autorisés","error")
					window.open('./tfc_memoire.php','_self')	
				</script>

			<?php
		}
	}
	
			
?>
