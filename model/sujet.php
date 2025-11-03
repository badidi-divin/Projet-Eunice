<?php 	
	  
			$req="SELECT * FROM sujet";
			$ps=$connexion->prepare($req);
			$ps->execute();