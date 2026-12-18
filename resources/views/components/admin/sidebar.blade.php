{{-- Composant : Sidebar Admin Premium ─ <x-admin.sidebar /> --}}

{{-- Overlay mobile --}}
<div id="adm-overlay"
     onclick="closeAdminSidebar()"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);
            backdrop-filter:blur(4px);z-index:1039;transition:opacity .3s">
</div>

<aside id="adm-sidebar"
       style="width:248px;min-width:248px;
              background:var(--a-sidebar-bg);
              border-right:1px solid rgba(255,255,255,.06);
              height:100vh;
              position:sticky;top:0;
              display:flex;flex-direction:column;
              overflow:hidden;
              z-index:1040;
              transition:transform .3s cubic-bezier(.4,0,.2,1);
              flex-shrink:0;">

    {{-- ── Branding ──────────────────────────────────────────── --}}
    <div style="padding:1.1rem 1.25rem .9rem;
                border-bottom:1px solid rgba(255,255,255,.06);
                display:flex;align-items:center;justify-content:space-between;
                flex-shrink:0">

        <a href="{{ route('admin.dashboard') }}"
           style="display:flex;align-items:center;gap:.65rem;text-decoration:none;min-width:0">

            {{-- Logo mark --}}
            <img src="{{ asset('favicon.png') }}" 
                 alt="BamaStages" 
                 style="width:34px;height:34px;flex-shrink:0;border-radius:9px;
                        object-fit:contain;padding:2px;background:linear-gradient(135deg,#e11d48,#f43f5e);
                        box-shadow:0 4px 12px rgba(225,29,72,.4)">

            <div style="min-width:0">
                <div style="font-weight:800;font-size:.95rem;color:#f1f5f9;
                            letter-spacing:-.3px;line-height:1.15">
                    Bama<span style="color:#f43f5e">Stages</span>
                </div>
                <div style="font-size:.6rem;color:#475569;font-weight:600;
                            text-transform:uppercase;letter-spacing:.12em;line-height:1">
                    Console Admin
                </div>
            </div>
        </a>

        <button onclick="closeAdminSidebar()" class="show-mobile-only" aria-label="Fermer le menu"
                style="background:none;border:none;cursor:pointer;
                       color:#94a3b8;font-size:1.15rem;padding:6px 8px;
                       border-radius:8px;transition:color .2s"
                onmouseover="this.style.color='#f1f5f9'"
                onmouseout="this.style.color='#94a3b8'">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- ── Profil mini ────────────────────────────────────────── --}}
    <div style="padding:.75rem 1.25rem;border-bottom:1px solid rgba(255,255,255,.05);
                background:rgba(225,29,72,.05);display:flex;align-items:center;
                gap:.75rem;flex-shrink:0">

        <div style="width:32px;height:32px;border-radius:50%;flex-shrink:0;
                    background:linear-gradient(135deg,#e11d48,#f87171);
                    display:flex;align-items:center;justify-content:center;
                    font-size:.72rem;font-weight:800;color:#fff;
                    box-shadow:0 2px 8px rgba(225,29,72,.35)">
            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
        </div>

        <div style="min-width:0;flex:1">
            <div style="font-size:.8rem;font-weight:700;color:#f1f5f9;
                        white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                {{ Auth::user()->name ?? 'Administrateur' }}
            </div>
            <div style="display:flex;align-items:center;gap:.3rem;margin-top:1px">
                <span style="width:6px;height:6px;border-radius:50%;
                             background:#4ade80;display:inline-block;flex-shrink:0"></span>
                <span style="font-size:.65rem;font-weight:600;color:#e11d48;
                             text-transform:uppercase;letter-spacing:.08em">
                    @if(Auth::user()->isSuperAdmin())
                        Super Administrateur
                    @else
                        Modérateur
                    @endif
                </span>
            </div>
        </div>

    </div>

    {{-- ── Navigation ─────────────────────────────────────────── --}}
    <nav style="flex:1;padding:.75rem .65rem;overflow-y:auto;overflow-x:hidden;
                scrollbar-width:thin;scrollbar-color:#1e293b transparent">

        @php
        $cur = Route::currentRouteName();

        $menu = [
            'Vue d\'ensemble' => [
                ['admin.dashboard',    'bi-squares-fill',      'Tableau de bord', false],
                ['admin.statistiques', 'bi-graph-up-arrow',    'Statistiques',    false],
            ],
            'Gestion' => [
                ['admin.utilisateurs', 'bi-people-fill',       'Utilisateurs',    false],
                ['admin.offres',       'bi-briefcase-fill',    'Offres de stage', false],
                ['admin.candidatures', 'bi-send-fill',         'Candidatures',    false],
                ['admin.demandes',     'bi-shield-person-fill','Demandes admin',
                    Auth::user()->isSuperAdmin()
                        ? \App\Models\User::where('role_user','Admin')->where('admin_status','pending')->count()
                        : null
                ],
            ],
            'Opérations' => [
                ['admin.notifications','bi-bell-fill',         'Notifications',   true],
            ],
            'Système' => [
                ['admin.journal',      'bi-list-columns',      'Journal',         false],
                ['admin.parametres',   'bi-sliders',           'Paramètres',      false],
            ],
        ];
        @endphp

        @foreach($menu as $group => $items)
        <div style="margin-bottom:.25rem">
            <div style="font-size:.6rem;font-weight:700;text-transform:uppercase;
                        letter-spacing:.12em;color:#334155;
                        padding:.55rem .6rem .2rem;margin-bottom:.15rem">
                {{ $group }}
            </div>

            @foreach($items as [$route, $icon, $label, $hasBadge])
            {{-- Masquer admin.demandes aux non-Super-Admins --}}
            @if($route === 'admin.demandes' && !Auth::user()->isSuperAdmin())
                @continue
            @endif
            @php $active = $cur === $route; @endphp
            <a href="{{ route($route) }}"
               style="display:flex;align-items:center;gap:.65rem;
                      padding:.55rem .7rem;border-radius:9px;
                      font-size:.82rem;font-weight:{{ $active ? '700' : '500' }};
                      color:{{ $active ? '#fff' : '#64748b' }};
                      background:{{ $active ? 'linear-gradient(135deg,rgba(225,29,72,.22),rgba(244,63,94,.1))' : 'transparent' }};
                      border:{{ $active ? '1px solid rgba(225,29,72,.3)' : '1px solid transparent' }};
                      margin-bottom:1px;
                      transition:all .18s ease;
                      text-decoration:none"
               onmouseover="if(!{{ $active ? 'true' : 'false' }}){this.style.background='rgba(255,255,255,.05)';this.style.color='#e2e8f0'}"
               onmouseout="if(!{{ $active ? 'true' : 'false' }}){this.style.background='transparent';this.style.color='#64748b'}">

                <div style="width:28px;height:28px;border-radius:7px;flex-shrink:0;
                            display:flex;align-items:center;justify-content:center;
                            font-size:.85rem;
                            background:{{ $active ? 'rgba(225,29,72,.2)' : 'rgba(255,255,255,.04)' }};
                            color:{{ $active ? '#f87171' : '#475569' }}">
                    <i class="bi {{ $icon }}"></i>
                </div>

                <span style="flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                    {{ $label }}
                </span>

                @if($hasBadge)
                @php
                    $badgeVal = is_int($hasBadge) ? $hasBadge : \App\Models\Notification::count();
                @endphp
                @if($badgeVal > 0)
                <span style="background:#e11d48;color:#fff;font-size:.6rem;font-weight:800;
                             padding:.1rem .45rem;border-radius:99px;flex-shrink:0">
                    {{ $badgeVal }}
                </span>
                @endif
                @endif

                @if($active)
                <i class="bi bi-chevron-right" style="font-size:.6rem;color:#f87171;flex-shrink:0"></i>
                @endif

            </a>
            @endforeach
        </div>
        @endforeach

    </nav>

    {{-- ── Footer sidebar ─────────────────────────────────────── --}}
    <div style="padding:.65rem;border-top:1px solid rgba(255,255,255,.06);flex-shrink:0">

        {{-- Lien vers la plateforme --}}
        <a href="{{ url('/') }}" target="_blank"
           style="display:flex;align-items:center;gap:.6rem;padding:.5rem .7rem;
                  border-radius:9px;font-size:.78rem;font-weight:500;color:#475569;
                  transition:all .18s;text-decoration:none;margin-bottom:2px"
           onmouseover="this.style.background='rgba(255,255,255,.05)';this.style.color='#94a3b8'"
           onmouseout="this.style.background='transparent';this.style.color='#475569'">
            <i class="bi bi-box-arrow-up-right" style="font-size:.8rem"></i>
            <span>Voir la plateforme</span>
        </a>

        {{-- Déconnexion --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    style="width:100%;display:flex;align-items:center;gap:.6rem;
                           padding:.5rem .7rem;border-radius:9px;font-size:.82rem;
                           font-weight:500;color:#ef4444;background:none;border:none;
                           cursor:pointer;transition:all .18s;text-align:left;font-family:inherit"
                    onmouseover="this.style.background='rgba(239,68,68,.1)';this.style.color='#f87171'"
                    onmouseout="this.style.background='none';this.style.color='#ef4444'">
                <i class="bi bi-power" style="font-size:.9rem"></i>
                <span>Déconnexion</span>
            </button>
        </form>
    </div>

</aside>

<style>
.show-mobile-only{display:none!important}
@media(max-width:1023px){
    .show-mobile-only{display:inline-flex!important;align-items:center;justify-content:center}
    #adm-sidebar{
        position:fixed!important;top:0;left:0;
        transform:translateX(-100%);
        height:100dvh!important;
        width:min(280px, 84vw)!important;
        min-width:0!important;
        box-shadow:8px 0 40px rgba(0,0,0,.5);
    }
    #adm-sidebar.open{transform:translateX(0)!important}
    #adm-overlay.open{display:block!important}
}
</style>
