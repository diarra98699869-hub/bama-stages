{{-- Composant : Sidebar Entreprise — Usage : <x-entreprise2.sidebar /> --}}

<div id="ent-overlay"
     class="d-lg-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
     style="z-index:1039;display:none!important"
     onclick="closeEntSidebar()"></div>

<aside id="entSidebar" class="d-flex flex-column"
       style="width:270px;min-width:270px;background:#0d1b2a;height:100vh;
              position:sticky;top:0;overflow-y:auto;overflow-x:hidden;
              z-index:1040;transition:transform .3s cubic-bezier(.4,0,.2,1);flex-shrink:0">

    {{-- Logo --}}
    <div class="px-4 py-4 d-flex align-items-center justify-content-between"
         style="border-bottom:1px solid rgba(255,255,255,.07)">
        <a href="{{ route('entreprise.dashboard') }}"
           class="d-flex align-items-center gap-2 text-decoration-none">
            <div style="width:38px;height:38px;background:#1447e6;border-radius:10px;
                        display:flex;align-items:center;justify-content:center;
                        font-family:'Poppins',sans-serif;font-weight:900;
                        font-size:1rem;color:#fff;flex-shrink:0">BS</div>
            <span style="font-family:'Poppins',sans-serif;font-weight:800;
                         font-size:1.1rem;color:#f1f5f9;letter-spacing:-.3px">
                Bama<span style="color:#4ade80">Stages</span>
            </span>
        </a>
        <button class="btn p-0 d-lg-none" onclick="closeEntSidebar()"
                style="color:#64748b;font-size:1.2rem;background:none;border:none">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Mini profil --}}
    <div class="px-4 py-3 d-flex align-items-center gap-3"
         style="background:rgba(255,255,255,.03);border-bottom:1px solid rgba(255,255,255,.06)">
        <div class="s-avatar-sm" style="background:linear-gradient(135deg,#f97316,#fb923c)">
            {{ strtoupper(substr(Auth::user()->name ?? 'E', 0, 2)) }}
        </div>
        <div style="min-width:0">
            <div style="font-weight:700;font-size:.88rem;color:#f1f5f9;
                        white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                {{ Auth::user()->name ?? 'Entreprise' }}
            </div>
            <div style="font-size:.72rem;color:#64748b">Espace Recruteur</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-grow-1 px-3 py-3">

        @php
        $current = Route::currentRouteName();
        $unreadNotifications = Auth::user()->notifications()->where('read', false)->count();
        $unreadMessages = \App\Models\Message::where('receiver_id', Auth::id())->where('read', false)->count();
        
        $menu = [
            'principal' => [
                ['entreprise.dashboard',     'bi-grid-1x2-fill',          'Tableau de bord',      null],
                ['entreprise.profil',        'bi-building-fill',           'Profil entreprise',    null],
                ['entreprise.offres.create', 'bi-plus-circle-fill',        'Publier une offre',    null],
                ['entreprise.offres',        'bi-briefcase-fill',          'Gérer les offres',     null],
                ['entreprise.candidatures',  'bi-people-fill',             'Candidatures reçues',  null],
                ['entreprise.stagiaires',    'bi-search',                  'Recherche stagiaires', null],
                ['entreprise.entretiens',    'bi-calendar-check-fill',     'Entretiens',           null],
            ],
            'communication' => [
                ['entreprise.notifications', 'bi-bell-fill',               'Notifications',        $unreadNotifications > 0 ? $unreadNotifications : null],
                ['entreprise.messages',      'bi-chat-dots-fill',          'Messages',             $unreadMessages > 0 ? $unreadMessages : null],
            ],
            'analyse' => [
                ['entreprise.statistiques',  'bi-bar-chart-line-fill',     'Statistiques',         null],
            ],
            'compte' => [
                ['entreprise.parametres',    'bi-gear-fill',               'Paramètres',           null],
            ],
        ];
        $labels = ['principal'=>'Principal','communication'=>'Communication','analyse'=>'Analyse','compte'=>'Compte'];
        @endphp

        @foreach($menu as $group => $items)
        <div class="s-nav-label {{ $loop->first ? '' : 'mt-3' }}">{{ $labels[$group] }}</div>
        @foreach($items as [$route, $icon, $label, $badge])
        @php $isActive = $current === $route; @endphp
        <a href="{{ route($route) }}" class="s-nav-link {{ $isActive ? 'active' : '' }}">
            <i class="bi {{ $icon }} s-nav-icon"></i>
            <span>{{ $label }}</span>
            @if($badge)
            <span class="s-badge ms-auto">{{ $badge }}</span>
            @endif
        </a>
        @endforeach
        @endforeach

    </nav>

    {{-- Déconnexion --}}
    <div class="px-3 py-3" style="border-top:1px solid rgba(255,255,255,.06)">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="s-nav-link w-100 text-start border-0"
                    style="background:none;color:#ef4444">
                <i class="bi bi-box-arrow-left s-nav-icon"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>

</aside>

<style>
.s-nav-label{font-size:.68rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#334155;padding:.4rem .6rem .3rem;margin-bottom:.15rem}
.s-nav-link{display:flex;align-items:center;gap:.75rem;padding:.6rem .85rem;border-radius:10px;font-size:.875rem;font-weight:500;color:#94a3b8;text-decoration:none;transition:all .2s ease;margin-bottom:2px;cursor:pointer}
.s-nav-link:hover{background:rgba(255,255,255,.06);color:#f1f5f9}
.s-nav-link.active{background:rgba(20,71,230,.25);color:#fff;font-weight:600;border-left:3px solid #1447e6;padding-left:calc(.85rem - 3px)}
.s-nav-link.active .s-nav-icon{color:#60a5fa}
.s-nav-icon{font-size:1rem;width:20px;text-align:center;flex-shrink:0}
.s-badge{background:#ef4444;color:#fff;font-size:.65rem;font-weight:700;min-width:18px;height:18px;border-radius:99px;display:inline-flex;align-items:center;justify-content:center;padding:0 5px}
.s-avatar-sm{width:36px;height:36px;border-radius:50%;color:#fff;font-weight:700;font-size:.82rem;display:flex;align-items:center;justify-content:center;flex-shrink:0}
@media(max-width:991.98px){
    #entSidebar{position:fixed!important;top:0;left:0;transform:translateX(-100%);height:100vh!important;box-shadow:4px 0 24px rgba(0,0,0,.4)}
    #entSidebar.show{transform:translateX(0)!important}
    #ent-overlay.show{display:block!important}
}
</style>
