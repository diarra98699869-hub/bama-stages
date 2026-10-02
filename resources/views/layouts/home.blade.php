<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BamaStage - Plateforme de mise en relation Entreprises & Stagiaires</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center h-20">

                <!-- Logo -->
                <a href="/" class="flex items-center">

                    <img src="{{ asset('favicon.png') }}"
                         class="h-12 w-auto"
                         alt="BamaStages Logo">

                    <span class="ml-3 text-2xl font-bold text-blue-700">
                        BamaStage
                    </span>

                </a>

                <!-- Menus -->
                <div class="hidden md:flex space-x-8">

                    <a href="#" class="hover:text-blue-600">Accueil</a>

                    <a href="#apropos" class="hover:text-blue-600">
                        À propos
                    </a>

                    <a href="#services" class="hover:text-blue-600">
                        Nos services
                    </a>

                    <a href="#offres" class="hover:text-blue-600">
                        Offres
                    </a>

                    <a href="#contact" class="hover:text-blue-600">
                        Contact
                    </a>

                </div>

                <!-- Boutons -->
                <div class="space-x-3">

                    <a href="{{ route('login') }}"
                       class="px-5 py-2 rounded-lg border border-blue-600 text-blue-700 hover:bg-blue-50">
                        Se connecter
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-5 py-2 rounded-lg bg-blue-700 text-white hover:bg-blue-800">
                        S'inscrire
                    </a>

                </div>

            </div>

        </div>
    </nav>

    @yield('content')

</body>
</html>