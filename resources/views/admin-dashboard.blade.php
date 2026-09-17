<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-gray-900 dark:text-gray-100 leading-tight">Tableau de bord Administrateur</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Vue premium pour gérer les utilisateurs, offres et candidatures.</p>
            </div>
            <div class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20">ADMIN PREMIUM</div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <section class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-3xl border border-gray-200/70 bg-white/90 p-6 shadow-xl shadow-slate-200/40 backdrop-blur-xl dark:border-slate-700/70 dark:bg-slate-900/80 dark:shadow-slate-900/20">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Utilisateurs</p>
                    <p class="mt-4 text-4xl font-semibold text-slate-900 dark:text-slate-100">{{ number_format($totalUsers) }}</p>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Total des comptes</p>
                </article>

                <article class="rounded-3xl border border-gray-200/70 bg-white/90 p-6 shadow-xl shadow-slate-200/40 backdrop-blur-xl dark:border-slate-700/70 dark:bg-slate-900/80 dark:shadow-slate-900/20">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-fuchsia-600">Entreprises</p>
                    <p class="mt-4 text-4xl font-semibold text-slate-900 dark:text-slate-100">{{ number_format($totalEntreprises) }}</p>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Comptes recruteurs</p>
                </article>

                <article class="rounded-3xl border border-gray-200/70 bg-white/90 p-6 shadow-xl shadow-slate-200/40 backdrop-blur-xl dark:border-slate-700/70 dark:bg-slate-900/80 dark:shadow-slate-900/20">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-600">Stagiaires</p>
                    <p class="mt-4 text-4xl font-semibold text-slate-900 dark:text-slate-100">{{ number_format($totalStagiaires) }}</p>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Recherchent un stage</p>
                </article>

                <article class="rounded-3xl border border-gray-200/70 bg-white/90 p-6 shadow-xl shadow-slate-200/40 backdrop-blur-xl dark:border-slate-700/70 dark:bg-slate-900/80 dark:shadow-slate-900/20">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-600">Offres</p>
                    <p class="mt-4 text-4xl font-semibold text-slate-900 dark:text-slate-100">{{ number_format($totalOffres) }}</p>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Stages publiés</p>
                </article>
            </section>

            <section class="grid gap-6 xl:grid-cols-3">
                <div class="space-y-6 xl:col-span-2">
                    <div class="rounded-3xl border border-gray-200/70 bg-white/90 p-6 shadow-xl shadow-slate-200/40 dark:border-slate-700/70 dark:bg-slate-900/80 dark:shadow-slate-900/20">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Offres récentes</h3>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Les dernières offres publiées par les recruteurs.</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ number_format($latestOffres->count()) }}</span>
                        </div>
                        <div class="mt-6 space-y-4">
                            @forelse($latestOffres as $offre)
                                <div class="rounded-2xl border border-gray-200/80 bg-slate-50 p-4 dark:border-slate-700/80 dark:bg-slate-950/70">
                                    <div class="flex items-center justify-between gap-4">
                                        <div>
                                            <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $offre->titre_offre }}</p>
                                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $offre->created_at->format('d/m/Y') }}</p>
                                        </div>
                                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-200">{{ $offre->affiche_path ? 'Affiche' : 'Texte' }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500 dark:text-slate-400">Aucune offre disponible pour le moment.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-3xl border border-gray-200/70 bg-white/90 p-6 shadow-xl shadow-slate-200/40 dark:border-slate-700/70 dark:bg-slate-900/80 dark:shadow-slate-900/20">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Nouvel utilisateur</h3>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Les derniers inscrits.</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ number_format($latestUsers->count()) }}</span>
                        </div>
                        <div class="mt-6 space-y-4">
                            @forelse($latestUsers as $latestUser)
                                <div class="rounded-2xl border border-gray-200/80 bg-slate-50 p-4 dark:border-slate-700/80 dark:bg-slate-950/70">
                                    <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $latestUser->name }}</p>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $latestUser->email }} • {{ $latestUser->role_user }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500 dark:text-slate-400">Aucun nouvel utilisateur pour l'instant.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-gray-200/70 bg-white/90 p-6 shadow-xl shadow-slate-200/40 dark:border-slate-700/70 dark:bg-slate-900/80 dark:shadow-slate-900/20">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Candidatures</h3>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Volume total des demandes.</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-200">{{ number_format($totalCandidatures) }}</span>
                    </div>
                    <div class="mt-6 rounded-3xl bg-slate-950/5 p-4 text-sm text-slate-500 dark:bg-slate-800/70 dark:text-slate-300">
                        <p>Suivez les nouvelles candidatures et les offres populaires depuis ce tableau.</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
