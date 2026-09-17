{{-- Composant : Topbar Admin Premium ─ <x-admin.navbar :pageTitle="'...'" /> --}}
@props(['pageTitle' => 'Administration'])

<header style="background:var(--a-surface);
               border-bottom:1px solid var(--a-border);
               padding:.65rem 1.5rem;
               display:flex;align-items:center;gap:.75rem;
               position:sticky;top:0;z-index:1030;
               box-shadow:0 1px 0 var(--a-border);
               flex-shrink:0;
               min-height:56px">

    {{-- Burger mobile --}}
    <button onclick="openAdminSidebar()" class="hide-md adm-btn adm-btn-ghost adm-btn-icon"
            aria-label="Menu" style="font-size:1.1rem;flex-shrink:0">
        <i class="bi bi-list"></i>
    </button>

    {{-- Breadcrumb --}}
    <div class="hide-sm" style="display:flex;align-items:center;gap:.5rem;flex-shrink:0">
        <div style="width:6px;height:6px;border-radius:50%;
                    background:var(--a-red);flex-shrink:0"></div>
        <span style="font-size:.72rem;font-weight:600;letter-spacing:.06em;
                     text-transform:uppercase;color:var(--a-text-muted)">
            Admin
        </span>
        <i class="bi bi-chevron-right" style="font-size:.55rem;color:var(--a-border2)"></i>
        <span style="font-size:.82rem;font-weight:600;color:var(--a-text)">{{ $pageTitle }}</span>
    </div>

    {{-- Search global --}}
    <form action="{{ route('admin.utilisateurs') }}" method="GET"
          class="hide-sm"
          style="flex:1;max-width:360px;margin-left:auto;margin-right:auto">
        <div class="adm-search" style="position:relative">
            <i class="bi bi-search adm-search-ico"></i>
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Rechercher utilisateurs, offres…"
                   class="adm-input"
                   style="padding-left:2.1rem;font-size:.82rem;height:34px">
        </div>
    </form>

    {{-- Actions droite --}}
    <div style="display:flex;align-items:center;gap:.5rem;margin-left:auto;flex-shrink:0">

        {{-- Nouvel utilisateur --}}
        <a href="{{ route('admin.utilisateurs.create') }}"
           class="adm-btn adm-btn-primary hide-sm"
           style="font-size:.78rem;padding:.38rem .85rem;gap:.35rem">
            <i class="bi bi-plus" style="font-size:.9rem"></i>
            Ajouter
        </a>

        {{-- Notifications --}}
        <a href="{{ route('admin.notifications') }}"
           class="adm-btn adm-btn-ghost adm-btn-icon"
           style="position:relative"
           title="Notifications">
            <i class="bi bi-bell" style="font-size:.95rem"></i>
            <span style="position:absolute;top:5px;right:5px;
                         width:7px;height:7px;border-radius:50%;
                         background:#e11d48;border:1.5px solid var(--a-surface)"></span>
        </a>

        {{-- Dark mode toggle --}}
        <button onclick="toggleDark()"
                class="adm-btn adm-btn-ghost adm-btn-icon"
                title="Basculer le thème"
                aria-label="Thème clair/sombre">
            <i class="bi bi-moon" id="dm-icon" style="font-size:.9rem"></i>
        </button>

        {{-- Divider --}}
        <div style="width:1px;height:22px;background:var(--a-border);margin:0 .15rem"></div>

        {{-- Profil dropdown (BS5) --}}
        <div class="dropdown">
            <button data-bs-toggle="dropdown"
                    aria-expanded="false"
                    style="display:flex;align-items:center;gap:.55rem;
                           background:var(--a-surface2);
                           border:1px solid var(--a-border);
                           border-radius:var(--a-r);
                           padding:.35rem .65rem;
                           cursor:pointer;font-family:inherit;
                           transition:var(--a-t)"
                    onmouseover="this.style.borderColor='var(--a-red)'"
                    onmouseout="this.style.borderColor='var(--a-border)'">
                <div class="adm-avatar"
                     style="background:linear-gradient(135deg,#e11d48,#f87171);
                            width:26px;height:26px;font-size:.65rem">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                </div>
                <span class="hide-sm"
                      style="font-size:.8rem;font-weight:600;color:var(--a-text-mid);
                             max-width:100px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ Auth::user()->name ?? 'Admin' }}
                </span>
                <i class="bi bi-chevron-down hide-sm"
                   style="font-size:.55rem;color:var(--a-text-muted)"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end border-0"
                style="border-radius:var(--a-r-lg);padding:.5rem;
                       min-width:200px;margin-top:.5rem;
                       background:var(--a-surface);
                       border:1px solid var(--a-border)!important;
                       box-shadow:var(--a-shadow-xl)!important">

                {{-- Header --}}
                <li style="padding:.5rem .75rem .65rem;border-bottom:1px solid var(--a-border);margin-bottom:.35rem">
                    <div style="font-weight:700;font-size:.82rem;color:var(--a-text)">
                        {{ Auth::user()->name ?? 'Admin' }}
                    </div>
                    <div style="font-size:.7rem;color:var(--a-red);font-weight:600">
                        {{ Auth::user()->email ?? '' }}
                    </div>
                </li>

                @foreach([
                    [route('admin.parametres'), 'bi-sliders',     'Paramètres'],
                    [route('admin.journal'),    'bi-list-columns','Journal'],
                    [route('admin.statistiques'),'bi-graph-up-arrow','Statistiques'],
                ] as [$url, $icon, $label])
                <li>
                    <a href="{{ $url }}"
                       style="display:flex;align-items:center;gap:.6rem;
                              padding:.48rem .75rem;border-radius:var(--a-r-sm);
                              font-size:.82rem;font-weight:500;color:var(--a-text-mid);
                              text-decoration:none;transition:background .15s"
                       onmouseover="this.style.background='var(--a-surface2)';this.style.color='var(--a-text)'"
                       onmouseout="this.style.background='transparent';this.style.color='var(--a-text-mid)'">
                        <i class="bi {{ $icon }}" style="font-size:.85rem;width:16px;text-align:center;color:var(--a-text-muted)"></i>
                        {{ $label }}
                    </a>
                </li>
                @endforeach

                <li style="border-top:1px solid var(--a-border);margin-top:.35rem;padding-top:.35rem">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                style="display:flex;align-items:center;gap:.6rem;width:100%;
                                       padding:.48rem .75rem;border-radius:var(--a-r-sm);
                                       font-size:.82rem;font-weight:500;color:var(--a-red);
                                       background:none;border:none;cursor:pointer;
                                       font-family:inherit;transition:background .15s;text-align:left"
                                onmouseover="this.style.background='var(--a-red-lt)'"
                                onmouseout="this.style.background='none'">
                            <i class="bi bi-power" style="font-size:.85rem;width:16px;text-align:center"></i>
                            Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</header>

{{-- Bootstrap 5 chargé dans le layout principal --}}

<script>
/* Sync dark mode icon */
(function(){
    const icon = document.getElementById('dm-icon');
    if (!icon) return;
    const update = () => {
        const dark = document.getElementById('adm-html')?.dataset.theme === 'dark';
        icon.className = dark ? 'bi bi-sun' : 'bi bi-moon';
    };
    update();
    const orig = window.toggleDark;
    window.toggleDark = function() {
        orig && orig();
        update();
    };
})();
</script>
