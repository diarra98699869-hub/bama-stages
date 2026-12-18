{{-- Composant : Sidebar Entreprise — Usage : <x-entreprise2.sidebar /> --}}

<div id="ent-overlay"
     class="d-lg-none position-fixed top-0 start-0 w-100 h-100 ent-sb-overlay"
     onclick="closeEntSidebar()"></div>

<aside id="entSidebar" class="d-flex flex-column"
       style="width:270px;min-width:270px;background:#0d1b2a;height:100dvh;
              position:sticky;top:0;overflow:hidden;
              z-index:1055;transition:transform .3s cubic-bezier(.4,0,.2,1);flex-shrink:0">

    {{-- Logo --}}
    <div class="px-3 px-lg-4 py-3 py-lg-4 d-flex align-items-center justify-content-between flex-shrink-0"
         style="border-bottom:1px solid rgba(255,255,255,.08)">
        <a href="{{ route('entreprise.dashboard') }}"
           class="d-flex align-items-center gap-2 text-decoration-none">
            <img src="{{ asset('favicon.png') }}" 
                 alt="BamaStages" 
                 style="width:38px;height:38px;border-radius:10px;object-fit:cover;display:block;flex-shrink:0">
            <span style="font-family:'Poppins',sans-serif;font-weight:800;
                         font-size:1.1rem;color:#f1f5f9;letter-spacing:-.3px">
                Bama<span style="color:#4ade80">Stages</span>
            </span>
        </a>
        <button type="button" class="d-lg-none ent-sb-close" onclick="closeEntSidebar()" aria-label="Fermer le menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Mini profil --}}
    <div class="px-3 px-lg-4 py-3 d-flex align-items-center gap-3 flex-shrink-0"
         style="background:rgba(255,255,255,.03);border-bottom:1px solid rgba(255,255,255,.07)">
        @php $entLogo = Auth::user()?->partnerLogoUrl(); @endphp
        @if($entLogo)
        <div class="s-avatar-sm" style="background:#ffffff;padding:3px;border-radius:10px;overflow:hidden">
            <img src="{{ $entLogo }}" alt="{{ Auth::user()->name ?? 'Entreprise' }}" style="width:100%;height:100%;object-fit:contain">
        </div>
        @else
        <div class="s-avatar-sm" style="background:linear-gradient(135deg,#f97316,#fb923c)">
            {{ strtoupper(substr(Auth::user()->name ?? 'E', 0, 2)) }}
        </div>
        @endif
        <div style="min-width:0">
            <div style="font-weight:700;font-size:.88rem;color:#f1f5f9;
                        white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                {{ Auth::user()->name ?? 'Entreprise' }}
            </div>
            <div style="font-size:.73rem;color:#94a3b8">Espace Recruteur</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-grow-1 px-3 py-3 ent-sb-nav">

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
    <div class="px-3 py-3 flex-shrink-0 ent-sb-footer" style="border-top:1px solid rgba(255,255,255,.08)">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="s-nav-link w-100 text-start border-0"
                    style="background:rgba(239,68,68,.1);color:#f87171;font-weight:600">
                <i class="bi bi-box-arrow-left s-nav-icon"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>

</aside>

<style>
.ent-sb-overlay{display:none;z-index:1050;background:rgba(6,14,36,.62);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}
.ent-sb-close{width:36px;height:36px;border-radius:10px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);color:#e2e8f0;display:inline-flex;align-items:center;justify-content:center;font-size:1rem;cursor:pointer;flex-shrink:0}
.ent-sb-nav{overflow-y:auto;overflow-x:hidden;min-height:0;-webkit-overflow-scrolling:touch}
.ent-sb-footer{padding-bottom:max(.9rem, env(safe-area-inset-bottom, 0px))!important}
.s-nav-label{font-size:.68rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#64748b;padding:.4rem .6rem .3rem;margin-bottom:.15rem}
.s-nav-link{display:flex;align-items:center;gap:.75rem;padding:.65rem .85rem;min-height:44px;border-radius:11px;font-size:.88rem;font-weight:500;color:#cbd5e1;text-decoration:none;transition:all .2s ease;margin-bottom:3px;cursor:pointer}
.s-nav-link:hover{background:rgba(255,255,255,.07);color:#ffffff}
.s-nav-link.active{background:rgba(20,71,230,.28);color:#fff;font-weight:600;border-left:3px solid #3b82f6;padding-left:calc(.85rem - 3px)}
.s-nav-link.active .s-nav-icon{color:#60a5fa}
.s-nav-icon{font-size:1.05rem;width:22px;text-align:center;flex-shrink:0}
.s-badge{background:#ef4444;color:#fff;font-size:.65rem;font-weight:700;min-width:18px;height:18px;border-radius:99px;display:inline-flex;align-items:center;justify-content:center;padding:0 5px}
.s-avatar-sm{width:38px;height:38px;border-radius:50%;color:#fff;font-weight:700;font-size:.84rem;display:flex;align-items:center;justify-content:center;flex-shrink:0}
@media(max-width:991.98px){
    #entSidebar{position:fixed!important;top:0;left:0;width:min(295px,84vw)!important;min-width:0!important;height:100dvh!important;border-radius:0 20px 20px 0;transform:translateX(-105%);box-shadow:12px 0 40px rgba(0,0,0,.45);z-index:1055!important}
    #entSidebar.show{transform:translateX(0)!important}
    #ent-overlay.show{display:block!important}
}
</style>
