<x-dashboard-layout>
<div class="flex h-screen bg-slate-900">
    <!-- Sidebar Navigation -->
    <div class="w-64 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 border-r border-slate-700 text-white flex flex-col shadow-xl">
        <div class="p-4 border-b border-slate-700 bg-gradient-to-r from-purple-600 via-purple-500 to-blue-600">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('logo.svg') }}" alt="BAMA STAGES" class="w-12 h-12 drop-shadow-lg">
                <div>
                    <span class="text-xl font-bold text-white block">BAMA</span>
                    <span class="text-xs font-semibold text-purple-100 tracking-widest">STAGES</span>
                </div>
            </div>
        </div>

        <div class="p-6">
            <p class="text-slate-300 text-sm font-semibold mb-6 uppercase tracking-wider">ENTREPRISE</p>
            <nav class="space-y-2">
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-gradient-to-r from-purple-600 to-purple-700 text-white hover:from-purple-700 hover:to-purple-800 transition-all duration-200 shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-4m0 0l4 4m-4-4v4m0-11l7-4"></path></svg>
                    <span>Tableau de bord</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-slate-200 hover:bg-slate-700 hover:text-white transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Publier une offre</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-slate-200 hover:bg-slate-700 hover:text-white transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span>Gestion des offres</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-200 hover:bg-purple-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 12H9m6 0a6 6 0 11-12 0 6 6 0 0112 0z"></path></svg>
                    <span>Candidatures reçues</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-200 hover:bg-purple-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Profil Entreprise</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-200 hover:bg-purple-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>Messages</span>
                    <span class="ml-auto bg-red-500 text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-200 hover:bg-purple-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Paramètres</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-lg text-purple-200 hover:bg-purple-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span>Déconnexion</span>
                </a>
            </nav>
        </div>

        <div class="mt-auto p-6 border-t border-slate-700">
            <div class="bg-gradient-to-br from-purple-600 via-purple-500 to-blue-600 rounded-lg p-4 text-center shadow-lg">
                <p class="text-sm font-bold mb-3 text-white">Bama Stages Pro</p>
                <p class="text-xs text-purple-100 mb-4">Boostez votre présence et attirez les meilleurs talents</p>
                <button class="w-full bg-white text-purple-600 font-bold py-2 rounded-lg hover:bg-slate-100 transition shadow-md">Passer au Pro</button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-auto">
        <!-- Top Bar -->
        <div class="bg-gradient-to-r from-slate-800 via-slate-800 to-slate-700 border-b border-slate-700 px-8 py-6 flex items-center justify-between sticky top-0 z-10 shadow-xl">
            <div>
                <h1 class="text-4xl font-black text-white">Bienvenue, Entreprise! 👋</h1>
                <p class="text-slate-300 text-sm mt-1">Voici un aperçu de votre activité sur Bama Stages</p>
            </div>
            <div class="flex items-center space-x-4">
                <button class="text-slate-300 hover:text-white relative transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>
                <button class="text-slate-300 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8a6 6 0 016-6h.01A6 6 0 0115 8v.01A6 6 0 019 14H8.99a6 6 0 01-6-6v-.01z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 20a6 6 0 016-6h.01A6 6 0 0115 20v.01A6 6 0 019 26H8.99a6 6 0 01-6-6v-.01z"></path></svg>
                </button>
                <div class="w-10 h-10 bg-gradient-to-br from-purple-600 to-blue-600 rounded-full flex items-center justify-center cursor-pointer hover:shadow-lg transition">
                    <span class="text-white font-bold">E</span>
                </div>
            </div>
        </div>

        <div class="p-8 bg-slate-900">
            <!-- Stats Cards -->
            <div class="grid grid-cols-4 gap-6 mb-8">
                <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 shadow-lg hover:shadow-xl hover:border-slate-600 transition duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-slate-300 text-sm mb-2 font-medium">Offres publiées</p>
                            <p class="text-4xl font-bold text-white">8</p>
                            <p class="text-green-400 text-xs font-semibold mt-2">+2 ce mois</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5.5m-9.5 0H3m2 0h5.5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 shadow-lg hover:shadow-xl hover:border-slate-600 transition duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-slate-300 text-sm mb-2 font-medium">Candidats reçus</p>
                            <p class="text-4xl font-bold text-white">156</p>
                            <p class="text-green-400 text-xs font-semibold mt-2">+24 ce mois</p>
                        </div>
                        <div class="bg-green-900 bg-opacity-30 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM6 20h12a6 6 0 00-6-6 6 6 0 00-6 6z"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 shadow-lg hover:shadow-xl hover:border-slate-600 transition duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-slate-300 text-sm mb-2 font-medium">Vues des offres</p>
                            <p class="text-4xl font-bold text-white">1,245</p>
                            <p class="text-green-400 text-xs font-semibold mt-2">+18% ce mois</p>
                        </div>
                        <div class="bg-blue-900 bg-opacity-30 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 shadow-lg hover:shadow-xl hover:border-slate-600 transition duration-300">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-slate-300 text-sm mb-2 font-medium">Taux de conversion</p>
                            <p class="text-4xl font-bold text-white">78%</p>
                            <p class="text-green-400 text-xs font-semibold mt-2">+12% ce mois</p>
                        </div>
                        <div class="bg-orange-900 bg-opacity-30 p-3 rounded-lg">
                            <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Section -->
            <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="col-span-2 bg-slate-800 rounded-lg p-6 border border-slate-700 shadow-lg">
                    <h2 class="text-lg font-bold text-white mb-4">Activité récente</h2>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4 pb-4 border-b border-slate-700">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-sm font-bold">N</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-white text-sm font-semibold">Nouvelle candidature pour Développe Web</p>
                                <p class="text-slate-400 text-xs">Il y a 10 min</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 pb-4 border-b border-slate-700">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-sm font-bold">M</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-white text-sm font-semibold">Mamadou Traoré a postulé pour Designer UI/UX</p>
                                <p class="text-slate-400 text-xs">Il y a 2h 23 min</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 pb-4 border-b border-slate-700">
                            <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-sm font-bold">V</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-white text-sm font-semibold">Votre offre Bigame Marketing a été vue 23 fois</p>
                                <p class="text-slate-400 text-xs">Il y a 3h</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-sm font-bold">A</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-white text-sm font-semibold">Alassane Diallo a postulé pour Développeur Web</p>
                                <p class="text-slate-400 text-xs">Il y a 4h</p>
                            </div>
                        </div>
                    </div>
                    <p class="text-slate-400 text-xs text-center mt-4">Voir toutes les activités</p>
                </div>

                <div class="bg-slate-800 rounded-lg p-6 border border-slate-700 shadow-lg">
                    <h2 class="text-lg font-bold text-white mb-6">Candidatures sur les 30 derniers jours</h2>
                    <div class="flex items-end justify-around h-40">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-20 bg-gradient-to-t from-purple-500 to-purple-600 rounded-sm"></div>
                            <span class="text-xs text-slate-400 mt-2">01 mai</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-28 bg-gradient-to-t from-purple-500 to-purple-600 rounded-sm"></div>
                            <span class="text-xs text-slate-400 mt-2">08 mai</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-24 bg-gradient-to-t from-purple-500 to-purple-600 rounded-sm"></div>
                            <span class="text-xs text-slate-400 mt-2">15 mai</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-32 bg-gradient-to-t from-purple-500 to-purple-600 rounded-sm"></div>
                            <span class="text-xs text-slate-400 mt-2">22 mai</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-16 bg-gradient-to-t from-purple-500 to-purple-600 rounded-sm"></div>
                            <span class="text-xs text-slate-400 mt-2">29 mai</span>
                        </div>
                    </div>
                    <div class="mt-6 pt-6 border-t border-slate-700">
                        <p class="text-white font-semibold text-lg">28</p>
                        <p class="text-slate-400 text-xs">Candidatures</p>
                    </div>
                </div>
            </div>

            <!-- Recent Offers Section -->
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-white">Offres récentes</h2>
                    <a href="#" class="text-purple-400 text-sm hover:text-purple-300 font-semibold">Voir toutes les offres</a>
                </div>
                <div class="grid grid-cols-4 gap-6">
                    <!-- Offer Card 1 -->
                    <div class="bg-slate-800 rounded-lg overflow-hidden border border-slate-700 shadow-lg hover:shadow-xl hover:border-slate-600 transition cursor-pointer">
                        <div class="bg-gradient-to-r from-purple-600 to-purple-500 p-4">
                            <h3 class="text-white font-semibold">Développeur Web</h3>
                            <p class="text-purple-100 text-xs">Publié le 20 mai 2024</p>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-4">
                                <span class="bg-green-900 bg-opacity-30 text-green-400 text-xs px-2 py-1 rounded font-semibold">Actifs</span>
                            </div>
                            <div class="space-y-2 text-sm text-slate-300">
                                <div class="flex items-center justify-between">
                                    <span>Candidatures</span>
                                    <span class="text-white font-semibold">45</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Vues</span>
                                    <span class="text-white font-semibold">320</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Taux clique</span>
                                    <span class="text-white font-semibold">68%</span>
                                </div>
                            </div>
                            <button class="w-full mt-4 bg-purple-600 text-white text-sm py-2 rounded hover:bg-purple-700 transition font-semibold">Voir les candidatures</button>
                        </div>
                    </div>

                    <!-- Offer Card 2 -->
                    <div class="bg-slate-800 rounded-lg overflow-hidden border border-slate-700 shadow-lg hover:shadow-xl hover:border-slate-600 transition cursor-pointer">
                        <div class="bg-gradient-to-r from-blue-600 to-blue-500 p-4">
                            <h3 class="text-white font-semibold">Designer UI/UX</h3>
                            <p class="text-blue-100 text-xs">Publié le 15 mai 2024</p>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-4">
                                <span class="bg-green-900 bg-opacity-30 text-green-400 text-xs px-2 py-1 rounded font-semibold">Actifs</span>
                            </div>
                            <div class="space-y-2 text-sm text-slate-300">
                                <div class="flex items-center justify-between">
                                    <span>Candidatures</span>
                                    <span class="text-white font-semibold">32</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Vues</span>
                                    <span class="text-white font-semibold">210</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Taux clique</span>
                                    <span class="text-white font-semibold">75%</span>
                                </div>
                            </div>
                            <button class="w-full mt-4 bg-blue-600 text-white text-sm py-2 rounded hover:bg-blue-700 transition font-semibold">Voir les candidatures</button>
                        </div>
                    </div>

                    <!-- Offer Card 3 -->
                    <div class="bg-slate-800 rounded-lg overflow-hidden border border-slate-700 shadow-lg hover:shadow-xl hover:border-slate-600 transition cursor-pointer">
                        <div class="bg-gradient-to-r from-yellow-600 to-yellow-500 p-4">
                            <h3 class="text-white font-semibold">Stagiaire Marketing</h3>
                            <p class="text-yellow-100 text-xs">Publié le 10 mai 2024</p>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-4">
                                <span class="bg-yellow-900 bg-opacity-30 text-yellow-400 text-xs px-2 py-1 rounded font-semibold">Expires</span>
                            </div>
                            <div class="space-y-2 text-sm text-slate-300">
                                <div class="flex items-center justify-between">
                                    <span>Candidatures</span>
                                    <span class="text-white font-semibold">28</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Vues</span>
                                    <span class="text-white font-semibold">180</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Taux clique</span>
                                    <span class="text-white font-semibold">60%</span>
                                </div>
                            </div>
                            <button class="w-full mt-4 bg-yellow-600 text-white text-sm py-2 rounded hover:bg-yellow-700 transition font-semibold">Voir les candidatures</button>
                        </div>
                    </div>

                    <!-- Offer Card 4 -->
                    <div class="bg-slate-800 rounded-lg overflow-hidden border border-slate-700 shadow-lg hover:shadow-xl hover:border-slate-600 transition cursor-pointer">
                        <div class="bg-gradient-to-r from-orange-600 to-orange-500 p-4">
                            <h3 class="text-white font-semibold">Assistant Commercial</h3>
                            <p class="text-orange-100 text-xs">Publié le 05 mai 2024</p>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-4">
                                <span class="bg-green-900 bg-opacity-30 text-green-400 text-xs px-2 py-1 rounded font-semibold">Actifs</span>
                            </div>
                            <div class="space-y-2 text-sm text-slate-300">
                                <div class="flex items-center justify-between">
                                    <span>Candidatures</span>
                                    <span class="text-white font-semibold">51</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Vues</span>
                                    <span class="text-white font-semibold">280</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span>Taux clique</span>
                                    <span class="text-white font-semibold">82%</span>
                                </div>
                            </div>
                            <button class="w-full mt-4 bg-orange-600 text-white text-sm py-2 rounded hover:bg-orange-700 transition font-semibold">Voir les candidatures</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom CTA Section -->
            <div class="grid grid-cols-4 gap-6 mt-8">
                <div class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-lg p-6 text-white text-center cursor-pointer hover:shadow-lg transition">
                    <div class="text-4xl font-bold mb-2">1</div>
                    <p class="font-semibold mb-2">Publier une offre</p>
                    <p class="text-sm text-purple-100">Créer et publier vos offres de stages en quelques clics.</p>
                </div>
                <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg p-6 text-white text-center cursor-pointer hover:shadow-lg transition">
                    <div class="text-4xl font-bold mb-2">2</div>
                    <p class="font-semibold mb-2">Gestion des offres</p>
                    <p class="text-sm text-blue-100">Gérez vos offres, améliorez votre performance et attirez plus de candidats.</p>
                </div>
                <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-lg p-6 text-white text-center cursor-pointer hover:shadow-lg transition">
                    <div class="text-4xl font-bold mb-2">3</div>
                    <p class="font-semibold mb-2">Candidatures reçues</p>
                    <p class="text-sm text-green-100">Consultez et évaluez les candidatures pour vos offres.</p>
                </div>
                <div class="bg-gradient-to-br from-orange-600 to-orange-700 rounded-lg p-6 text-white text-center cursor-pointer hover:shadow-lg transition">
                    <div class="text-4xl font-bold mb-2">4</div>
                    <p class="font-semibold mb-2">Profil Entreprise</p>
                    <p class="text-sm text-orange-100">Mettre à jour les informations de votre entreprise et branding.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
