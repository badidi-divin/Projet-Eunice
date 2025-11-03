<?php
session_start();
require_once '../bdd/connexion.php';
require_once '../model/imprimer-etudiant.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Impression Étudiants</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
    @media print {
        body {
            -webkit-print-color-adjust: exact;
        }
        .no-print { display: none !important; }
        @page {
            size: A4;
            margin: 20mm;
        }
    }
</style>
</head>
<body class="bg-white text-gray-800">

<!-- HEADER -->
<div class="text-center mt-6">
    <h1 class="text-xl font-bold">INSTITUT SUPERIEUR PEDAGOGIQUE ET TECHNIQUE DE KINSHASA</h1>
    <h2 class="text-lg font-semibold mb-2">"ISPT-KIN"</h2>
    <img src="Images/16.gif" alt="Logo ISPT-KIN" class="mx-auto mb-4" width="70" height="80">
</div>

<!-- TABLEAU -->
<div class="container mx-auto px-4">
    <h3 class="text-blue-700 font-semibold mb-4 text-center text-lg">Liste des Étudiants</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 divide-y divide-gray-200">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium">#</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Matricule</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Nom Complet</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Option</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Promotion</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Téléphone</th>
                    <th class="px-4 py-2 text-left text-sm font-medium">Adresse Complète</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $i = 1; while ($et = $resultat->fetch()) { ?>
                <tr class="hover:bg-blue-50">
                    <td class="px-4 py-2 text-sm"><?= $i ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['matricule']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['nom']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['option']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['promotion']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['telephone']) ?></td>
                    <td class="px-4 py-2 text-sm"><?= htmlspecialchars($et['adresse']) ?></td>
                </tr>
                <?php $i++; } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- BOUTON IMPRIMER POUR TEST (NE SERA PAS IMPRIMÉ) -->
<div class="text-center mt-6 no-print">
    <button onclick="window.print()" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded">Imprimer</button>
</div>

<script>
    window.addEventListener('load', function() {
        window.print();
    });
</script>

</body>
</html>
