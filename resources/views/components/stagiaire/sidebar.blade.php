{{--
    Composant : Sidebar stagiaire
    Usage : <x-stagiaire.sidebar />
--}}

{{-- Overlay mobile --}}
<div id="sidebarOverlay"
     class="d-lg-none position-fixed top-0 start-0 w-100 h-100 sp-sb-overlay"
     onclick="closeSidebar()">
</div>

<aside id="stagiaireSidebar"
       class="d-flex flex-column"
       style="
            width: 270px;
            min-width: 270px;
            background: #0d1b2a;
            height: 100dvh;
            position: sticky;
            top: 0;
            overflow: hidden;
            z-index: 1055;
            transition: transform .3s cubic-bezier(.4,0,.2,1);
            flex-shrink: 0;
       ">

    {{-- ── Logo ──────────────────────────────────────────────────── --}}
    <div class="px-3 px-lg-4 py-3 py-lg-4 d-flex align-items-center justify-content-between border-bottom flex-shrink-0"
         style="border-color:rgba(255,255,255,.08)!important">
        <a href="{{ route('stagiaire.dashboard') }}"
           class="d-flex align-items-center gap-2 text-decoration-none">
            <img src="{{ asset('favicon.png') }}" 
                 alt="BamaStages" 
                 style="width:38px;height:38px;border-radius:10px;object-fit:cover;display:block;flex-shrink:0">
            <span style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.1rem;color:#f1f5f9;letter-spacing:-.3px">
                Bama<span style="color:#4ade80">Stages</span>
            </span>
        </a>
        {{-- Fermer sidebar (mobile) --}}
        <button type="button"
                class="d-lg-none sp-sb-close"
                onclick="closeSidebar()"
                aria-label="Fermer le menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- ── Profil mini ────────────────────────────────────────────── --}}
    <div class="px-3 px-lg-4 py-3 d-flex align-items-center gap-3 flex-shrink-0"
         style="background:rgba(255,255,255,.03);border-bottom:1px solid rgba(255,255,255,.07)">
        @php $stagAv = Auth::user()?->avatarUrl(); @endphp
        @if($stagAv)
        <div class="s-avatar-sm" style="overflow:hidden;padding:0;background:#fff">
            <img src="{{ $stagAv }}" alt="{{ Auth::user()->name ?? 'Stagiaire' }}" style="width:100%;height:100%;object-fit:cover;display:block">
        </div>
        @else
        <div class="s-avatar-sm">
            {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 2)) }}
        </div>
        @endif
        <div style="min-width:0">
            <div style="font-weight:700;font-size:.88rem;color:#f1f5f9;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                {{ Auth::user()->name ?? 'Stagiaire' }}
            </div>
            <div style="font-size:.73rem;color:#94a3b8">Espace Stagiaire</div>
        </div>
    </div>

    {{-- ── Navigation ────────────────────────────────────────────── --}}
    <nav class="flex-grow-1 px-3 py-3 sp-sb-nav">

        {{-- PRINCIPAL --}}
        <div class="s-nav-label">Principal</div>

        @php
        $navItems = [
            ['route' => 'stagiaire.dashboard',     'icon' => 'bi-grid-1x2-fill',    'label' => 'Tableau de bord',     'badge' => null],
            ['route' => 'stagiaire.profil',         'icon' => 'bi-person-fill',       'label' => 'Mon profil',           'badge' => null],
            ['route' => 'stagiaire.cv',             'icon' => 'bi-file-earmark-person-fill', 'label' => 'Mon CV',         'badge' => null],
            ['route' => 'stagiaire.recherche',      'icon' => 'bi-search',            'label' => 'Rechercher un stage', 'badge' => null],
            ['route' => 'stagiaire.candidatures',   'icon' => 'bi-send-fill',         'label' => 'Mes candidatures',     'badge' => null],
            ['route' => 'stagiaire.sauvegardes',    'icon' => 'bi-bookmark-heart-fill','label' => 'Offres sauvegardées', 'badge' => null],
        ];
        @endphp

        @foreach($navItems as $item)
        @php $isActive = Route::currentRouteName() === $item['route']; @endphp
        <a href="{{ route($item['route']) }}"
           class="s-nav-link {{ $isActive ? 'active' : '' }}">
            <i class="bi {{ $item['icon'] }} s-nav-icon"></i>
            <span>{{ $item['label'] }}</span>
            @if($item['badge'])
                <span class="s-badge ms-auto">{{ $item['badge'] }}</span>
            @endif
        </a>
        @endforeach

        {{-- COMMUNICATION --}}
        <div class="s-nav-label mt-3">Communication</div>

        @php
        $unreadNotifications = Auth::user()->notifications()->where('read', false)->count();
        $unreadMessages = \App\Models\Message::where('receiver_id', Auth::id())->where('read', false)->count();
        
        $commItems = [
            ['route' => 'stagiaire.notifications', 'icon' => 'bi-bell-fill',    'label' => 'Notifications', 'badge' => $unreadNotifications > 0 ? $unreadNotifications : null],
            ['route' => 'stagiaire.messages',      'icon' => 'bi-chat-dots-fill','label' => 'Messages',      'badge' => $unreadMessages > 0 ? $unreadMessages : null],
        ];
        @endphp

        @foreach($commItems as $item)
        @php $isActive = Route::currentRouteName() === $item['route']; @endphp
        <a href="{{ route($item['route']) }}"
           class="s-nav-link {{ $isActive ? 'active' : '' }}">
            <i class="bi {{ $item['icon'] }} s-nav-icon"></i>
            <span>{{ $item['label'] }}</span>
            @if($item['badge'])
                <span class="s-badge ms-auto">{{ $item['badge'] }}</span>
            @endif
        </a>
        @endforeach

        {{-- COMPTE --}}
        <div class="s-nav-label mt-3">Compte</div>

        @php $isParamActive = Route::currentRouteName() === 'stagiaire.parametres'; @endphp
        <a href="{{ route('stagiaire.parametres') }}"
           class="s-nav-link {{ $isParamActive ? 'active' : '' }}">
            <i class="bi bi-gear-fill s-nav-icon"></i>
            <span>Paramètres</span>
        </a>

    </nav>

    {{-- ── Déconnexion ────────────────────────────────────────────── --}}
    <div class="px-3 py-3 flex-shrink-0 sp-sb-footer" style="border-top:1px solid rgba(255,255,255,.08)">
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
/* ── Sidebar tokens ───────────────────────── */
.sp-sb-overlay {
    display: none;
    z-index: 1050;
    background: rgba(6, 14, 36, .62);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}
.sp-sb-close {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: rgba(255,255,255,.08);
    border: 1px solid rgba(255,255,255,.12);
    color: #e2e8f0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    cursor: pointer;
    flex-shrink: 0;
}
.sp-sb-nav {
    overflow-y: auto;
    overflow-x: hidden;
    min-height: 0;
    -webkit-overflow-scrolling: touch;
}
.sp-sb-footer {
    padding-bottom: max(.9rem, env(safe-area-inset-bottom, 0px)) !important;
}
.s-nav-label {
    font-size: .68rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: #64748b;
    padding: .4rem .6rem .3rem;
    margin-bottom: .15rem;
}
.s-nav-link {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .65rem .85rem;
    min-height: 44px;
    border-radius: 11px;
    font-size: .88rem;
    font-weight: 500;
    color: #cbd5e1;
    text-decoration: none;
    transition: all .2s ease;
    margin-bottom: 3px;
    cursor: pointer;
}
.s-nav-link:hover {
    background: rgba(255,255,255,.07);
    color: #ffffff;
}
.s-nav-link.active {
    background: rgba(20,71,230,.28);
    color: #fff;
    font-weight: 600;
    border-left: 3px solid #3b82f6;
    padding-left: calc(.85rem - 3px);
}
.s-nav-link.active .s-nav-icon { color: #60a5fa; }
.s-nav-icon {
    font-size: 1.05rem;
    width: 22px;
    text-align: center;
    flex-shrink: 0;
}
.s-badge {
    background: #ef4444;
    color: #fff;
    font-size: .65rem;
    font-weight: 700;
    min-width: 18px;
    height: 18px;
    border-radius: 99px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 5px;
}
.s-avatar-sm {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1447e6, #60a5fa);
    color: #fff;
    font-weight: 700;
    font-size: .84rem;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

/* Mobile : sidebar hors-canvas ultra-responsive */
@media (max-width: 991.98px) {
    #stagiaireSidebar {
        position: fixed !important;
        top: 0; left: 0;
        width: min(295px, 84vw) !important;
        min-width: 0 !important;
        height: 100dvh !important;
        border-radius: 0 20px 20px 0;
        transform: translateX(-105%);
        box-shadow: 12px 0 40px rgba(0,0,0,.45);
        z-index: 1055 !important;
    }
    #stagiaireSidebar.show {
        transform: translateX(0) !important;
    }
    #sidebarOverlay.show {
        display: block !important;
    }
}
</style>
