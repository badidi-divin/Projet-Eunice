<!doctype html>
<html lang="fr">
<head>
    <?php require_once('header.php'); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Back-Office - Authentification Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-50 to-red-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-md mx-4 animate-fade-in">
        <!-- En-tête -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-extrabold text-red-700 mb-2">Portail Administratif</h2>
            <p class="text-gray-600 text-sm">Authentification du Back-Office</p>
        </div>

        <!-- Image -->
        <div class="flex justify-center mb-6">
            <img src="Images/16.gif" alt="Chargement" class="w-16 h-16">
        </div>

        <!-- Formulaire -->
        <form method="POST" action="" class="space-y-4">
            <div>
                <label for="NomUt" class="block text-gray-700 font-medium mb-1">Nom d'utilisateur</label>
                <input 
                    type="text" 
                    id="NomUt" 
                    name="User"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none bg-red-50 text-gray-800 placeholder-gray-400"
                    placeholder="Ex: admin2023"
                    autocomplete="off"
                >
            </div>

            <div>
                <label for="Pwd" class="block text-gray-700 font-medium mb-1">Mot de passe</label>
                <input 
                    type="password" 
                    id="Pwd" 
                    name="Pwd"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none bg-red-50 text-gray-800 placeholder-gray-400"
                    placeholder="••••••••"
                    autocomplete="off"
                >
            </div>

            <div class="pt-2">
                <button 
                    type="submit" 
                    id="cnx"
                    class="w-full bg-red-700 text-white py-2 rounded-lg font-semibold hover:bg-red-800 transition transform hover:scale-[1.02]"
                >
                    Se connecter
                </button>
            </div>
        </form>
        <div class="text-center mt-6">
            <a href="index.php" class="inline-block px-4 py-2 border border-blue-600 text-blue-700 rounded-lg font-medium hover:bg-blue-600 hover:text-white transition">
                Accéder au Front-Office
            </a>
        </div>

        <!-- Message d’erreur -->
        <div class="hidden mt-4 bg-red-100 border-l-4 border-red-600 text-red-700 p-3 rounded-lg" id="errorBox">
            <p class="font-medium">Erreur :</p>
            <p class="text-sm" id="errorMessage">Identifiants incorrects.</p>
        </div>

        <!-- Pied de page -->
        <div class="text-center mt-8 border-t pt-4">
            <p class="text-gray-500 text-sm">&copy; 2023 - Tous droits réservés</p>
        </div>
    </div>

    <?php require_once('footer.php'); ?>
    <script src="js/app/login.js"></script>
</body>
</html>
