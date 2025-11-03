<?php 
session_start();
require_once('../bdd/connexion.php');
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de Bord - Bibliothèque Numérique</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-blue-50 min-h-screen flex">

    <!-- SIDEBAR -->
   <?php
        include 'menu.php';
   ?>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-1 p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-blue-800">Bibliothèque Numérique</h1>
            <div class="flex gap-2">
                <button onclick="openModal('completeModal')" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded flex items-center gap-2">
                    <i class="fa fa-plus-square"></i> Ajouter Étudiant
                </button>
                <a href="imprimer-etudiant.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center gap-2">
                    <i class="fa fa-print"></i> Imprimer
                </a>
            </div>
        </div>

        <!-- Liste des étudiants -->
        <div class="bg-white rounded-lg shadow p-4">
            <h2 class="text-lg font-semibold text-blue-700 mb-4"><i class="fa fa-users"></i> Liste des Étudiants</h2>
            <div id="displayDataTable" class="overflow-x-auto"></div>
        </div>
    </main>

    <!-- MODAL AJOUT ETUDIANT -->
    <div id="completeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg w-full max-w-lg p-6 relative">
            <h2 class="text-xl font-bold mb-4">Ajouter Étudiant</h2>
            <button onclick="closeModal('completeModal')" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
            <div class="space-y-3">
                <input type="text" id="matricule" placeholder="Matricule" class="w-full border px-3 py-2 rounded" required>
                <input type="text" id="nom" placeholder="Nom Complet" class="w-full border px-3 py-2 rounded" required>
                <select id="option" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Option --</option>
                    <option value="Informatique de Gestion">Informatique de Gestion</option>
                    <option value="Informatique Industriel">Informatique Industriel</option>
                    <option value="Mecanique de Production">Mecanique de Production</option>
                    <option value="Mecanique Agricole">Mecanique Agricole</option>
                    <option value="Electro-Technique">Electro-Technique</option>
                </select>
                <select id="promotion" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Promotion --</option>
                    <option value="LPTA1">LPTA1</option>
                    <option value="LPTA2">LPTA2</option>
                    <option value="LPTA3">LPTA3</option>
                    <option value="LPTA4">LPTA4</option>
                </select>
                <input type="number" id="telephone" placeholder="Téléphone" class="w-full border px-3 py-2 rounded" required>
                <input type="text" id="adresse" placeholder="Adresse Complète" class="w-full border px-3 py-2 rounded" required>
                <div class="flex justify-end gap-2 mt-4">
                    <button onclick="adduser()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Enregistrer</button>
                    <button onclick="closeModal('completeModal')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT ETUDIANT -->
    <div id="UpdateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg w-full max-w-lg p-6 relative">
            <h2 class="text-xl font-bold mb-4">Édition Étudiant</h2>
            <button onclick="closeModal('UpdateModal')" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
            <div class="space-y-3">
                <input type="hidden" id="hiddendata">
                <input type="text" id="matricule_edit" placeholder="Matricule" class="w-full border px-3 py-2 rounded" required>
                <input type="text" id="nom_edit" placeholder="Nom Complet" class="w-full border px-3 py-2 rounded" required>
                <select id="option_edit" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Option --</option>
                    <option value="Informatique de Gestion">Informatique de Gestion</option>
                    <option value="Informatique Industriel">Informatique Industriel</option>
                    <option value="Mecanique de Production">Mecanique de Production</option>
                    <option value="Mecanique Agricole">Mecanique Agricole</option>
                    <option value="Electro-Technique">Electro-Technique</option>
                </select>
                <select id="promotion_edit" class="w-full border px-3 py-2 rounded" required>
                    <option value="">-- Promotion --</option>
                    <option value="LPTA1">LPTA1</option>
                    <option value="LPTA2">LPTA2</option>
                    <option value="LPTA3">LPTA3</option>
                    <option value="LPTA4">LPTA4</option>
                </select>
                <input type="number" id="telephone_edit" placeholder="Téléphone" class="w-full border px-3 py-2 rounded" required>
                <input type="text" id="adresse_edit" placeholder="Adresse Complète" class="w-full border px-3 py-2 rounded" required>
                <div class="flex justify-end gap-2 mt-4">
                    <button onclick="updateDetails()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Modifier</button>
                    <button onclick="closeModal('UpdateModal')" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal(id){ document.getElementById(id).classList.remove('hidden'); document.getElementById(id).classList.add('flex'); }
        function closeModal(id){ document.getElementById(id).classList.remove('flex'); document.getElementById(id).classList.add('hidden'); }

        $(document).ready(function(){ displayData(); });

        function displayData(){
            $.post("../model/display-etudiant.php",{displaySend:true}, function(data){
                $('#displayDataTable').html(data);
            });
        }

        function adduser(){
            var data = {
                answer1Send: $('#matricule').val(),
                answer2Send: $('#nom').val(),
                answer3Send: $('#promotion').val(),
                answer4Send: $('#option').val(),
                answer5Send: $('#telephone').val(),
                answer6Send: $('#adresse').val()
            };
            $.post("../model/insert-etudiant.php", data, function(){
                Swal.fire('Succès','Étudiant ajouté avec succès','success');
                $('#matricule,#nom,#telephone,#adresse,#option,#promotion').val('');
                closeModal('completeModal');
                displayData();
            });
        }

        function DeleteUser(id){
            $.post("../model/delete-etudiant.php",{deletesend:id}, function(){
                Swal.fire('Supprimé','Étudiant supprimé avec succès','success');
                displayData();
            });
        }

        function GetDetails(id){
            $.post("../model/update-etudiant.php",{updateid:id}, function(data){
                var user = JSON.parse(data);
                $('#hiddendata').val(id);
                $('#matricule_edit').val(user.matricule);
                $('#nom_edit').val(user.nom);
                $('#option_edit').val(user.option);
                $('#promotion_edit').val(user.promotion);
                $('#telephone_edit').val(user.telephone);
                $('#adresse_edit').val(user.adresse);
                openModal('UpdateModal');
            });
        }

        function updateDetails(){
            var data = {
                matricule_edit: $('#matricule_edit').val(),
                nom_edit: $('#nom_edit').val(),
                option_edit: $('#option_edit').val(),
                promotion_edit: $('#promotion_edit').val(),
                telephone_edit: $('#telephone_edit').val(),
                adresse_edit: $('#adresse_edit').val(),
                hiddendata: $('#hiddendata').val()
            };
            $.post("../model/update-etudiant.php", data, function(){
                Swal.fire('Modifié','Étudiant modifié avec succès','success');
                closeModal('UpdateModal');
                displayData();
            });
        }
    </script>

</body>
</html>
