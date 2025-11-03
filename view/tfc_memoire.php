<?php 
session_start();
require_once('../bdd/connexion.php');
require_once('../model/select-memoire.php');
require_once('../model/memoire.php');
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Bibliothèque Numérique - Mémoires</title>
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

    <!-- HEADER + BOUTONS -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-800">Mémoires</h1>
        <div class="flex gap-2">
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded flex items-center gap-2" onclick="$('#addMemoireModal').show()">
                <i class="fa fa-plus-square"></i> Ajouter
            </button>
        </div>
    </div>

    <!-- TABLEAU -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium">Code</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Sujet</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Étudiant</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Option</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Promotion</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Type</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Année Académique</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Fichier</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Opération</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php while ($et=$ps->fetch()){ ?>
                <tr class="hover:bg-blue-50">
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['code']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= ($et['titre']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['etudiant']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['option']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['promotion']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['type']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['annee']) ?></td>
                    <td class="px-4 py-2 text-sm">
                        <a href="<?= htmlspecialchars($et['chemin']) ?>" target="_blank" class="text-blue-600 hover:underline"><?= htmlspecialchars($et['fichier']) ?></a>
                    </td>
                    <td class="px-4 py-2 text-sm">
                        <button onclick="confirmDelete('<?= $et['code'] ?>')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                            Supprimer
                        </button>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</main>

<!-- MODAL AJOUT MEMOIRE -->
<div id="addMemoireModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-lg p-6 relative">
        <h2 class="text-xl font-bold mb-4">Ajouter Mémoire</h2>
        <button onclick="$('#addMemoireModal').hide()" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800">&times;</button>
        <form method="post" action="" enctype="multipart/form-data" class="space-y-3">
            <input type="text" name="code" placeholder="Code" class="w-full border px-3 py-2 rounded" required>
            <input type="text" name="titre" placeholder="Sujet" class="w-full border px-3 py-2 rounded" required>
            <input type="text" name="etudiant" placeholder="Étudiant" class="w-full border px-3 py-2 rounded" required>
            <select name="option" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Option --</option>
                <option value="Informatique de Gestion">Informatique de Gestion</option>
                <option value="Informatique Industriel">Informatique Industriel</option>
                <option value="Mecanique de Production">Mecanique de Production</option>
                <option value="Mecanique Agricole">Mecanique Agricole</option>
                <option value="Electro-Technique">Electro-Technique</option>
            </select>
            <select name="promotion" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Promotion --</option>
                <option value="LPTA1">LPTA1</option>
                <option value="LPTA2">LPTA2</option>
                <option value="LPTA3">LPTA3</option>
                <option value="LPTA4">LPTA4</option>
            </select>
            <input type="text" name="type" placeholder="Type de mémoire" class="w-full border px-3 py-2 rounded" required>
            <input type="text" name="annee" placeholder="Année académique (ex: 2021-2022)" class="w-full border px-3 py-2 rounded" required>
            <input type="file" name="fichier" class="w-full border px-3 py-2 rounded" required>
            <div class="flex justify-end gap-2 mt-4">
                <button type="submit" name="envoie" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Enregistrer</button>
                <button type="button" onclick="$('#addMemoireModal').hide()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Fermer</button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmDelete(code) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Cette action est irréversible !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../model/supprimer-memoire.php?id=" + code;
        }
    })
}
</script>

</body>
</html>
