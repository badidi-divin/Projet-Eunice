<?php 
    session_start();
    require_once('../bdd/connexion.php');
    require_once('../model/select-memoire.php');
    require_once('../model/memoire.php');
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Eunice</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- favicon
        ============================================ -->
    <!-- Google Fonts
        ============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Bootstrap CSS
        ============================================ -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- owl.carousel CSS
        ============================================ -->
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/owl.theme.css">
    <link rel="stylesheet" href="css/owl.transitions.css">
    <!-- animate CSS
        ============================================ -->
    <link rel="stylesheet" href="css/animate.css">
    <!-- normalize CSS
        ============================================ -->
    <link rel="stylesheet" href="css/normalize.css">
    <!-- meanmenu icon CSS
        ============================================ -->
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <!-- main CSS
        ============================================ -->
    <link rel="stylesheet" href="css/main.css">
    <!-- educate icon CSS
        ============================================ -->
    <link rel="stylesheet" href="css/educate-custon-icon.css">
    <!-- morrisjs CSS
        ============================================ -->
    <link rel="stylesheet" href="css/morrisjs/morris.css">
    <!-- mCustomScrollbar CSS
        ============================================ -->
    <link rel="stylesheet" href="css/scrollbar/jquery.mCustomScrollbar.min.css">
    <!-- metisMenu CSS
        ============================================ -->
    <link rel="stylesheet" href="css/metisMenu/metisMenu.min.css">
    <link rel="stylesheet" href="css/metisMenu/metisMenu-vertical.css">
    <!-- calendar CSS
        ============================================ -->
    <link rel="stylesheet" href="css/calendar/fullcalendar.min.css">
    <link rel="stylesheet" href="css/calendar/fullcalendar.print.min.css">
    <!-- x-editor CSS
        ============================================ -->
    <link rel="stylesheet" href="css/editor/select2.css">
    <link rel="stylesheet" href="css/editor/datetimepicker.css">
    <link rel="stylesheet" href="css/editor/bootstrap-editable.css">
    <link rel="stylesheet" href="css/editor/x-editor-style.css">
    <!-- normalize CSS
        ============================================ -->
    <link rel="stylesheet" href="css/data-table/bootstrap-table.css">
    <link rel="stylesheet" href="css/data-table/bootstrap-editable.css">
    <!-- style CSS
        ============================================ -->
    <link rel="stylesheet" href="style.css">
    <!-- style CSS
        ============================================ -->
    <link rel="stylesheet" href="css/custom.css">
    <!-- modals CSS
        ============================================ -->
    <link rel="stylesheet" href="css/modals.css">
    <!-- responsive CSS
        ============================================ -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- forms CSS
    ============================================ -->
    <link rel="stylesheet" href="css/form/all-type-forms.css">
     <!-- select2 CSS
        ============================================ -->
    <link rel="stylesheet" href="css/select2/select2.min.css">
    <!-- modernizr JS
        ============================================ -->
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    <!-- chosen CSS
        ============================================ -->
    <link rel="stylesheet" href="css/chosen/bootstrap-chosen.css">
     <!-- style Alert CSS
        ============================================ -->
    <link rel="stylesheet" href="css/alerts.css">
    
</head>
<body>
    <?php
    require_once('include/sidebar_2.php');
   ?>
    <div class="all-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="logo-pro">
                        <a href="#"></a>

                    </div>
                </div>
            </div>
        </div>
        <div class="header-advance-area" >
            <?php
                require_once 'include/connexion.php';
            ?>
            <!-- Mobile Menu end -->
        </div>
        <div class="header-advance-area">
         <div class="data-table-area mg-b-15" style="margin-left: 19px !important; font-size: 10px;">
            <div class="container-fluid" style="padding-top:60px;">
                <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="breadcome-list single-page-breadcome" style="margin-bottom: -6px !important;">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="breadcome-heading">
                                    <h3>Travaux de Defenses</h3>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                            <div class="modal-area-button">
                        <!--a class="Primary mg-b-10" href="#" data-toggle="modal" data-target="#PrimaryModalblbgpro"><i class="fa fa-print"></i> Lancer une impression</a-->               
                    </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                         <div class="main-sparkline13-hd" style="border-radius: 5px; padding: 9px 4px 1px 9px;background-color:#141F29;">
                         <h1 style="color:white;font-size: 16px !important;letter-spacing: 0.2em"><i class="fa fa-product-hunt"></i> LISTE DES TRAVAUX DEFENDUS<span class="table-project-n"></span>
                                </div>
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                                        data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" class="table table-striped">
                                        <thead class="gradient-ohhappiness" style="font-weight:bold;font-size:10px;">
                                            <tr>
                                                <th>CODE</th><th>SUJET</th><th>ETUDIANT</th><th>OPTION</th><th>PROMOTION</th><th>TYPE</th><th>ANNEE ACADEMIQUE</th><th>FICHIER</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($et=$ps->fetch()){?>
                                            <tr>
                                                <td><?php  echo($et['code'])?></td>
                                                <td><?php  echo($et['titre']) ?></td>
                                                <td><?php  echo($et['etudiant'])?></td>
                                                <td><?php  echo($et['option'])?></td>
                                                <td><?php  echo($et['promotion'])?></td>
                                                <td><?php  echo($et['type'])?></td>
                                                <td><?php  echo($et['annee'])?></a></td>
                                                <td><a href="<?php  echo($et['chemin'])?>" target="_blank"><?php  echo($et['fichier'])?></a></td>
                                                        </tr>   
                                                <?php } ?>  
                                        </tbody>
                                            
                                    </table>
                                                                                                  
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Fin -->
  <!-- Modal -->
<div class="modal fade" id="completeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="exampleModalLabel">Ajout Travail</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="completename">Code:</label>
                <input type="text" class="form-control" name="code"  required="required"  placeholder="Entrer le code"/>
            </div>
            <div class="form-group">
                <label for="completeemail">Sujet:</label>
                <input type="text" class="form-control" name="titre"  required="required"  placeholder="Entrer le Sujet"/>    
              </div>
            <div class="form-group">
                <label for="completemobile">Etudiant:</label>
                <input type="text" class="form-control" name="etudiant" placeholder="Etudiant" required="required"/>
            </div>
            <div class="form-group">
                <label for="completeemail">Option:</label>
                    <select class="form-control" name="option" autocomplete="off" required="required">
                        <option value="Informatique de Gestion">
                            Informatique de Gestion
                        </option>
                        <option value="Informatique Industriel">
                            Informatique Industriel
                        </option>
                        <option value="Mecanique de Production">
                            Mecanique de Production
                        </option>
                        <option value="Mecanique Agricole">
                            Mecanique Agricole
                        </option>
                        <option value="Electro-Technique">
                            Electro-Technique
                        </option>
                    </select>
              </div>
              <div class="form-group">
                <label for="completeemail">Promotion:</label>
                    <select class="form-control" name="promotion" autocomplete="off" required="required">
                        <option value="LPTA1">
                            LPTA1
                        </option>
                        <option value="LPTA2">
                            LPTA2
                        </option>
                        <option value="LPTA3">
                            LPTA3
                        </option>
                        <option value="LPTA4">
                            LPTA4
                        </option>
                    </select>
              </div>
              <div class="form-group">
                <label for="completeemail">Travail defendus pour l'obtention du diplôme de:</label>
                    <input type="text" class="form-control" name="type" placeholder="memoire" required="required"/>
              </div>
            <div class="form-group">
                <label for="completemobile">Année Academique:</label>
                <input type="text" class="form-control" name="annee" placeholder="2021-2022" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Fichier:</label>
                <input type="file" class="form-control" name="fichier" required="required" />
            </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success" name="envoie">Enregistrer</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Fermer</button>
      </div>
    </form>
    </div>
  </div>
</div>
<!-- Fin  Modal -->
<!-- JS -->

    <!-- data table JS data table JS
        ============================================ -->


<!-- Fin  Modal -->
<?php require_once('footer2.php'); ?>
<script src="js/app/produit-process.js"></script>
<script src="js/data-table/bootstrap-table.js"></script>
<script src="js/data-table/tableExport.js"></script>
<script src="js/data-table/data-table-active.js"></script>
<script src="js/data-table/bootstrap-table-editable.js"></script>
<script src="js/data-table/bootstrap-editable.js"></script>
<script src="js/data-table/bootstrap-table-resizable.js"></script>
<script src="js/data-table/colResizable-1.5.source.js"></script>
<script src="js/data-table/bootstrap-table-export.js"></script>
<script src="js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="js/scrollbar/mCustomScrollbar-active.js"></script>
</body>
</html>