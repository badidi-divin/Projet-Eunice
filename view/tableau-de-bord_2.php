<?php
    include '../bdd/connexion.php';

// Compter les mémoires
$countQuery = $connexion->query("SELECT COUNT(*) AS total FROM memoire");
$total = $countQuery->fetch()['total'];

// Récupérer la liste des mémoires
$query = $connexion->query("SELECT * FROM memoire ORDER BY code DESC");
$memoires = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tableau de bord étudiant</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col font-sans">

  <!-- ===== HEADER ===== -->
  <header class="bg-white shadow-md py-4 px-6 flex justify-between items-center sticky top-0 z-50">
    <div class="flex items-center space-x-3">
     
      <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Tableau de bord étudiant</h1>
    </div>
    <div class="flex items-center space-x-4">
      <span class="text-gray-700 font-medium">ISPT-KIN</span>
      <a href="deconnexion.php"
         class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-semibold transition">
        Déconnexion
      </a>
    </div>
  </header>

  <!-- ===== CONTENU PRINCIPAL ===== -->
  <main class="flex-1 p-4 sm:p-6">
    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-md p-6">

      <!-- Statistiques -->
      <div class="flex flex-col sm:flex-row justify-between items-center mb-6">
        <div class="text-center sm:text-left">
          <h2 class="text-lg font-semibold text-gray-700">Bienvenue 👋</h2>
          <p class="text-gray-500 text-sm">Voici la liste des mémoires disponibles.</p>
        </div>

        <div class="bg-blue-100 border-l-4 border-blue-600 p-4 rounded-lg shadow-sm mt-3 sm:mt-0">
          <p class="text-sm text-blue-800 font-semibold">Total des mémoires</p>
          <p class="text-2xl font-bold text-blue-900 mt-1"><?= $total ?></p>
        </div>
      </div>

      <!-- Recherche multicritères -->
      <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg mb-6">
        <h3 class="text-gray-700 font-semibold mb-3">Recherche multicritères</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <input id="searchSujet" type="text" placeholder="Sujet..."
                 class="border border-gray-300 focus:ring-2 focus:ring-blue-400 rounded-md px-3 py-2 text-sm w-full">
          <input id="searchAuteur" type="text" placeholder="Auteur..."
                 class="border border-gray-300 focus:ring-2 focus:ring-blue-400 rounded-md px-3 py-2 text-sm w-full">
          <input id="searchOption" type="text" placeholder="Option..."
                 class="border border-gray-300 focus:ring-2 focus:ring-blue-400 rounded-md px-3 py-2 text-sm w-full">
        
        </div>
      </div>

      <!-- Tableau -->
      <div class="overflow-x-auto">
        <table id="tableMemoires" class="min-w-full border border-gray-200 text-sm text-left">
          <thead class="bg-gray-800 text-white">
            <tr>
              <th class="px-4 py-3">ID</th>
              <th class="px-4 py-3">Sujet</th>
              <th class="px-4 py-3">Auteur</th>
              <th class="px-4 py-3">Option</th>
              <th class="px-4 py-3">Année</th>
              <th class="px-4 py-3">Fichier</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($memoires as $m): ?>
            <tr class="hover:bg-gray-100 transition">
              <td class="border-t px-4 py-2"><?= htmlspecialchars($m['code']) ?></td>
              <td class="border-t px-4 py-2"><?= ($m['titre']) ?></td>
              <td class="border-t px-4 py-2"><?= htmlspecialchars($m['etudiant']) ?></td>
              <td class="border-t px-4 py-2"><?= htmlspecialchars($m['option']) ?></td>
              <td class="border-t px-4 py-2"><?= htmlspecialchars($m['annee']) ?></td>
              <td class="border-t px-4 py-2">
                        <a href="<?= htmlspecialchars($m['chemin']) ?>" target="_blank" class="text-blue-600 hover:underline"><?= htmlspecialchars($m['fichier']) ?></a>
                    </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="bg-gray-800 text-white text-center py-3 text-sm mt-6">
    © <?= date('Y') ?> Institut Supérieur Pédagogique et Technique de Kinshasa — Tous droits réservés.
  </footer>

  <script>
  // 🔍 Recherche multicritères simple
  document.querySelectorAll('#searchSujet, #searchAuteur, #searchOption, #searchEncadreur').forEach(input => {
    input.addEventListener('input', () => {
      const sujet = document.getElementById('searchSujet').value.toLowerCase();
      const auteur = document.getElementById('searchAuteur').value.toLowerCase();
      const option = document.getElementById('searchOption').value.toLowerCase();
      const encadreur = document.getElementById('searchEncadreur').value.toLowerCase();

      document.querySelectorAll('#tableMemoires tbody tr').forEach(row => {
        const cells = row.querySelectorAll('td');
        const match =
          cells[1].textContent.toLowerCase().includes(sujet) &&
          cells[2].textContent.toLowerCase().includes(auteur) &&
          cells[3].textContent.toLowerCase().includes(option) &&
          cells[4].textContent.toLowerCase().includes(encadreur);
        row.style.display = match ? '' : 'none';
      });
    });
  });
  </script>

</body>
</html>
