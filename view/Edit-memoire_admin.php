<?php
	session_start();
	require_once '../bdd/connexion.php';
    require_once '../model/modif-sujet2.php';
	?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Impression</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<style type="text/css">
		@page
		{
			size:A4;
			margin:0; 

		}
		#print-btn{
			display: none;
			visibility: none;
		}
		.margetop{
			margin-top: 60px;
		}
		.spacer{
			margin-top: 10px;
		}
		.space{
			margin-top: 70px;
		}
		.spac{
			margin-top: 80px;
		}
		.a{
			text-align:center;
			text-decoration: blink;
		}
	</style>
</head>
<body>
	<!--************************ Header ***********************************-->
	<!-- Navigation -->

		<div class="container col-12 space">
			<div class="panel panel-primary">
				<div class="panel-heading">
						EDITION SUJET
					</div>	
					<!-- Le corps du tableau où l'on mettra le contenu -->
					<div class="panel-body">
						<form action="" method="post">
							 <div class="form-group">
				                <label for="completeemail">Sujet:</label>
				                <input type="text" class="form-control" name="sujet"  required="required"  placeholder="Entrer le Sujet" value="<?= $userinfo['titre'];?>" />    
			            	</div>
			            	<div class="form-group">
				                <label for="completeemail">Etat:</label>
				                <select class="form-control" name="etat">
				                	<option value="valider">
				                		valider
				                	</option>
				                	<option value="Rejetter">
				                		Rejetter
				                	</option>

				                </select>   
			            	</div>
			            	<div class="form-group">
			            		<button type="submit" class="btn btn-success" name="envoie">Edition</button>
			            	</div>
		            	</form>
					</div>
				</div>	
			</div>
<!-- ***********footer Ends******************** -->
<!-- **********************Code Javascript*********************-->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
 
</body>
</html>
