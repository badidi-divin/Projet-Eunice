<?php 	
	  
			$req="SELECT * FROM memoire";
			$ps=$connexion->prepare($req);
			$ps->execute();