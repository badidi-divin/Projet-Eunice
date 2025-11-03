<?php 
include '../bdd/connexion.php';

if (isset($_POST['displaySend'])) {

    // Table HTML avec Tailwind
    $table = '<div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold">#</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Matricule</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Nom Complet</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Option</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Promotion</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Téléphone</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Adresse</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">';

    $requete = "SELECT * FROM etudiant ORDER BY id DESC";                  
    $resultat = $connexion->query($requete);
    $number = 1;

    while ($et = $resultat->fetch()){
        $id = $et['id'];
        $matricule = htmlspecialchars($et['matricule']);
        $nom = htmlspecialchars($et['nom']);
        $option = htmlspecialchars($et['option']);
        $promotion = htmlspecialchars($et['promotion']);
        $telephone = htmlspecialchars($et['telephone']);
        $adresse = htmlspecialchars($et['adresse']);

        $table .= '<tr class="hover:bg-blue-50">
            <td class="px-4 py-2 text-sm">'.$number.'</td>
            <td class="px-4 py-2 text-sm">'.$matricule.'</td>
            <td class="px-4 py-2 text-sm">'.$nom.'</td>
            <td class="px-4 py-2 text-sm">'.$option.'</td>
            <td class="px-4 py-2 text-sm">'.$promotion.'</td>
            <td class="px-4 py-2 text-sm">'.$telephone.'</td>
            <td class="px-4 py-2 text-sm">'.$adresse.'</td>
            <td class="px-4 py-2 text-sm flex gap-2">
                <button onclick="GetDetails('.$id.')" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded flex items-center gap-1">
                    <i class="fas fa-edit"></i> Modifier
                </button>
                <button onclick="DeleteUser('.$id.')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded flex items-center gap-1">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </td>
        </tr>';
        $number++;
    }

    $table .= '</tbody></table></div>';

    echo $table;
}
?>
