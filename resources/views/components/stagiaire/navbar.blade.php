{{--
    Composant : Topbar / Navbar stagiaire
    Usage : <x-stagiaire.navbar :pageTitle="'Mon titre'" />
--}}
@props(['pageTitle' => 'Tableau de bord'])

<header class="sp-topbar" style="
    background: #fff;
    border-bottom: 1px solid #e2e8f5;
    padding: .75rem 1.5rem;
    display: flex;
    align-items: center;
    gap: .85rem;
    position: sticky;
    top: 0;
    z-index: 1030;
    box-shadow: 0 2px 12px rgba(20,71,230,.05);
">

    {{-- ── Burger mobile ─────────────────────────────────────────── --}}
    <button class="btn d-lg-none p-1"
            onclick="openSidebar()"
            style="color:#334155;border:1px solid #e2e8f5;border-radius:10px;background:#f8fafc;width:38px;height:38px;display:inline-flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0"
            aria-label="Ouvrir le menu">
        <i class="bi bi-list"></i>
    </button>

    {{-- ── Titre de page (visible sur mobile et desktop) ─────────── --}}
    <div style="min-width:0">
        <h6 class="text-truncate" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:.98rem;color:#0f172a;margin:0;line-height:1.2">
            {{ $pageTitle }}
        </h6>
        <div class="d-none d-md-block" style="font-size:.72rem;color:#94a3b8;margin-top:1px">
            BamaStages &rsaquo; {{ $pageTitle }}
        </div>
    </div>

    {{-- ── Barre de recherche ─────────────────────────────────────── --}}
    <form action="{{ route('stagiaire.recherche') }}"
          method="GET"
          class="d-none d-md-flex align-items-center gap-2 flex-grow-1"
          style="max-width:440px;margin-left:1.5rem">
        <div style="position:relative;width:100%">
            <i class="bi bi-search"
               style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.85rem"></i>
            <input type="text"
                   name="q"
                   placeholder="Rechercher une offre de stage…"
                   value="{{ request('q') }}"
                   style="
                        width:100%;
                        padding: .5rem .85rem .5rem 2.4rem;
                        border: 1.5px solid #e2e8f5;
                        border-radius: 10px;
                        font-size: .875rem;
                        color: #334155;
                        outline: none;
                        background: #f6f8ff;
                        transition: border-color .2s;
                   "
                   onfocus="this.style.borderColor='#1447e6';this.style.background='#fff'"
                   onblur="this.style.borderColor='#e2e8f5';this.style.background='#f6f8ff'">
        </div>
    </form>

    {{-- ── Actions droite ─────────────────────────────────────────── --}}
    <div class="d-flex align-items-center gap-2 ms-auto">

        {{-- Notifications --}}
        <a href="{{ route('stagiaire.notifications') }}"
           class="nb-icon-btn position-relative"
           title="Notifications"
           aria-label="Notifications">
            <i class="bi bi-bell-fill"></i>
            <span class="nb-dot" aria-hidden="true"></span>
        </a>

        {{-- Messages --}}
        <a href="{{ route('stagiaire.messages') }}"
           class="nb-icon-btn position-relative"
           title="Messages"
           aria-label="Messages">
            <i class="bi bi-chat-dots-fill"></i>
            <span class="nb-dot" aria-hidden="true"></span>
        </a>

        {{-- Séparateur vertical --}}
        <div style="width:1px;height:28px;background:#e2e8f5;margin:0 .25rem"></div>

        {{-- Menu profil --}}
        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 py-1 px-2"
                    style="border:1.5px solid #e2e8f5;border-radius:12px;background:#f6f8ff;transition:border-color .2s"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    onmouseover="this.style.borderColor='#1447e6'"
                    onmouseout="this.style.borderColor='#e2e8f5'">
                {{-- Avatar --}}
                @php $navAv = Auth::user()?->avatarUrl(); @endphp
                @if($navAv)
                <div style="width:32px;height:32px;border-radius:50%;overflow:hidden;flex-shrink:0;background:#fff">
                    <img src="{{ $navAv }}" alt="{{ Auth::user()->name ?? 'Stagiaire' }}" style="width:100%;height:100%;object-fit:cover;display:block">
                </div>
                @else
                <div style="
                    width:32px;height:32px;
                    border-radius:50%;
                    background:linear-gradient(135deg,#1447e6,#60a5fa);
                    color:#fff;
                    font-weight:700;font-size:.78rem;
                    display:flex;align-items:center;justify-content:center;
                    flex-shrink:0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 2)) }}
                </div>
                @endif
                <span class="d-none d-sm-block"
                      style="font-size:.85rem;font-weight:600;color:#334155;max-width:110px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ Auth::user()->name ?? 'Stagiaire' }}
                </span>
                <i class="bi bi-chevron-down d-none d-sm-block" style="font-size:.65rem;color:#94a3b8"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0"
                style="border-radius:14px;padding:.5rem;min-width:200px;margin-top:.5rem;box-shadow:0 12px 40px rgba(15,23,42,.12)!important">
                {{-- Header dropdown --}}
                <li class="px-3 pt-1 pb-2" style="border-bottom:1px solid #f1f5f9">
                    <div style="font-weight:700;font-size:.88rem;color:#0f172a">{{ Auth::user()->name ?? 'Stagiaire' }}</div>
                    <div style="font-size:.75rem;color:#94a3b8">{{ Auth::user()->email ?? '' }}</div>
                </li>
                <li class="mt-1">
                    <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2"
                       href="{{ route('stagiaire.profil') }}"
                       style="font-size:.875rem">
                        <i class="bi bi-person-fill" style="color:#1447e6;width:18px;text-align:center"></i>
                        Mon profil
                    </a>
                </li>
                <li>
                    <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2"
                       href="{{ route('stagiaire.cv') }}"
                       style="font-size:.875rem">
                        <i class="bi bi-file-earmark-person-fill" style="color:#16a34a;width:18px;text-align:center"></i>
                        Mon CV
                    </a>
                </li>
                <li>
                    <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2"
                       href="{{ route('stagiaire.parametres') }}"
                       style="font-size:.875rem">
                        <i class="bi bi-gear-fill" style="color:#64748b;width:18px;text-align:center"></i>
                        Paramètres
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2"
                                style="font-size:.875rem;color:#ef4444">
                            <i class="bi bi-box-arrow-left" style="width:18px;text-align:center"></i>
                            Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</header>

<style>
.nb-icon-btn {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: #f6f8ff;
    border: 1.5px solid #e2e8f5;
    color: #64748b;
    font-size: 1rem;
    display: inline-flex; align-items: center; justify-content: center;
    text-decoration: none;
    transition: all .2s;
}
.nb-icon-btn:hover {
    background: #eff6ff;
    border-color: #1447e6;
    color: #1447e6;
}
.nb-dot {
    position: absolute;
    top: 6px; right: 6px;
    width: 8px; height: 8px;
    background: #ef4444;
    border-radius: 50%;
    border: 1.5px solid #fff;
}
@media (max-width: 767.98px) {
    .sp-topbar { padding: .6rem .85rem !important; gap: .6rem !important; }
}
</style>
