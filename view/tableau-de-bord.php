<?php
session_start();
require_once '../bdd/connexion.php';

if(!$_SESSION['user']){
    header('Location:../index.php');
}

// Déconnexion
if(isset($_GET['logout']) && $_GET['logout'] == "yes"){
    session_destroy();
    header("location:../index.php");
}

// Totaux
$totalEtudiants = $connexion->query("SELECT COUNT(*) AS total FROM etudiant")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$totalMemoires  = $connexion->query("SELECT COUNT(*) AS total FROM memoire")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de Bord - Bibliothèque Numérique</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-blue-50 min-h-screen flex">

    <!-- SIDEBAR -->
    <?php
        include 'menu.php';
    ?>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-1 p-8">
        <h1 class="text-3xl font-bold text-blue-700 mb-8">Tableau de Bord</h1>

        <!-- Cartes des totaux -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            <!-- Total Étudiants -->
            <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                <div>
                    <h2 class="text-gray-500 font-semibold">Total des Étudiants</h2>
                    <p class="text-3xl font-bold text-blue-700 mt-2"><?= $totalEtudiants ?></p>
                </div>
                <div class="text-blue-100 text-6xl">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>

            <!-- Total Mémoires -->
            <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                <div>
                    <h2 class="text-gray-500 font-semibold">Total des Mémoires</h2>
                    <p class="text-3xl font-bold text-blue-700 mt-2"><?= $totalMemoires ?></p>
                </div>
                <div class="text-blue-100 text-6xl">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>

        <!-- Graphique -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-gray-700 font-semibold mb-4">Graphique des Totaux</h2>
            <canvas id="dashboardChart" class="w-full h-64"></canvas>
        </div>
    </main>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('dashboardChart').getContext('2d');
        const dashboardChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Étudiants', 'Mémoires'],
                datasets: [{
                    label: 'Total',
                    data: [<?= $totalEtudiants ?>, <?= $totalMemoires ?>],
                    backgroundColor: ['#1d4ed8', '#3b82f6'],
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>

</body>
</html>
