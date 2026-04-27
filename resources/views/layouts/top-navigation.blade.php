<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Outfit:wght@400;500;600&display=swap');

/* ─── NAV TOKENS ─────────────────────────────────────── */
.gn {
    --c-bg:      rgba(6,8,18,0.85);
    --c-border:  rgba(255,255,255,0.08);
    --c-border-h:rgba(255,255,255,0.16);
    --c-surface: rgba(255,255,255,0.04);
    --c-surface-h:rgba(255,255,255,0.08);
    --c-blue:    #4f8ef7;
    --c-violet:  #a78bfa;
    --c-rose:    #fb7185;
    --c-text:    #e8eaf6;
    --c-muted:   #6b7280;
    --blur:      blur(24px) saturate(180%);
    --trans:     all 0.28s cubic-bezier(0.34,1.4,0.64,1);
    --trans-f:   all 0.18s ease;
    font-family: 'Outfit', sans-serif;
}

/* ─── BASE NAV ───────────────────────────────────────── */
.gn {
    position: sticky; top: 0; z-index: 9999;
    background: var(--c-bg);
    backdrop-filter: var(--blur);
    -webkit-backdrop-filter: var(--blur);
    border-bottom: 1px solid var(--c-border);
    box-shadow: 0 4px 30px rgba(0,0,0,0.4);
}

/* gradient line top */
.gn::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent 0%, rgba(79,142,247,0.5) 30%, rgba(167,139,250,0.5) 70%, transparent 100%);
    pointer-events: none;
}

.gn-inner {
    max-width: 1320px; margin: 0 auto;
    padding: 0 1.5rem;
    display: flex; align-items: center; justify-content: space-between;
    height: 64px; gap: 1rem;
}

/* ─── LOGO ───────────────────────────────────────────── */
.gn-logo {
    display: flex; align-items: center; gap: 10px;
    text-decoration: none; flex-shrink: 0;
    transition: var(--trans-f);
}
.gn-logo:hover { opacity: 0.85; }
.gn-logo-icon {
    width: 36px; height: 36px; border-radius: 11px;
    background: linear-gradient(135deg, var(--c-blue), var(--c-violet));
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 0 16px rgba(79,142,247,0.35);
    flex-shrink: 0;
}
.gn-logo-icon svg { width: 18px; height: 18px; color: #fff; }
.gn-logo-text {
    font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 800;
    background: linear-gradient(90deg, #e8eaf6, #a78bfa);
    -webkit-background-clip: text; background-clip: text; color: transparent;
}

/* ─── DESKTOP LINKS ──────────────────────────────────── */
.gn-links {
    display: flex; align-items: center; gap: 2px;
    flex: 1; margin-left: 1.5rem;
}

/* plain link */
.gn-link {
    padding: 0.45rem 0.9rem; border-radius: 10px;
    font-size: 0.85rem; font-weight: 500; color: var(--c-muted);
    text-decoration: none; transition: var(--trans-f);
    white-space: nowrap;
}
.gn-link:hover { color: var(--c-text); background: var(--c-surface); }
.gn-link.active { color: var(--c-text); background: var(--c-surface-h); }

/* ─── CUSTOM DROPDOWN ────────────────────────────────── */
.gn-dd { position: relative; }

.gn-dd-trigger {
    display: flex; align-items: center; gap: 5px;
    padding: 0.45rem 0.9rem; border-radius: 10px;
    font-size: 0.85rem; font-weight: 500; color: var(--c-muted);
    background: none; border: none; cursor: pointer;
    transition: var(--trans-f); white-space: nowrap;
    font-family: 'Outfit', sans-serif;
}
.gn-dd-trigger:hover { color: var(--c-text); background: var(--c-surface); }
.gn-dd-trigger.active { color: var(--c-text); background: var(--c-surface-h); }
.gn-dd-arrow {
    width: 14px; height: 14px; transition: transform 0.25s ease; color: var(--c-muted);
}
.gn-dd[data-open="true"] .gn-dd-arrow { transform: rotate(180deg); }

/* panel */
.gn-dd-panel {
    position: absolute; top: calc(100% + 8px); left: 0;
    min-width: 200px;
    background: rgba(8,10,20,0.92);
    backdrop-filter: blur(28px) saturate(180%);
    -webkit-backdrop-filter: blur(28px) saturate(180%);
    border: 1px solid var(--c-border);
    border-radius: 16px; overflow: hidden;
    box-shadow: 0 16px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.04);
    display: none;
    animation: gn-pop 0.2s cubic-bezier(0.34,1.56,0.64,1);
}
.gn-dd[data-open="true"] .gn-dd-panel { display: block; }
@keyframes gn-pop {
    from { opacity: 0; transform: translateY(-6px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* panel top glow */
.gn-dd-panel::before {
    content: ''; display: block; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(79,142,247,0.3), rgba(167,139,250,0.3), transparent);
}

/* section label */
.gn-dd-label {
    padding: 0.6rem 1rem 0.2rem;
    font-size: 0.62rem; font-weight: 700; letter-spacing: 0.1em;
    text-transform: uppercase; color: var(--c-muted);
}

/* item */
.gn-dd-item {
    display: flex; align-items: center; gap: 10px;
    padding: 0.65rem 1rem;
    font-size: 0.83rem; font-weight: 500; color: #b0b3c9;
    text-decoration: none; transition: var(--trans-f);
    border-bottom: 1px solid rgba(255,255,255,0.04);
}
.gn-dd-item:last-child { border-bottom: none; }
.gn-dd-item:hover { color: var(--c-text); background: rgba(255,255,255,0.05); padding-left: 1.25rem; }
.gn-dd-item svg { width: 14px; height: 14px; flex-shrink: 0; color: var(--c-muted); }
.gn-dd-item:hover svg { color: var(--c-blue); }

/* hr inside panel */
.gn-dd-sep { height: 1px; background: var(--c-border); margin: 4px 0; }

/* ─── RIGHT SIDE ─────────────────────────────────────── */
.gn-right { display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0; }

/* search */
.gn-search { position: relative; display: none; }
@media (min-width: 640px) { .gn-search { display: block; } }
.gn-search input {
    padding: 0.45rem 0.9rem 0.45rem 2.2rem;
    background: var(--c-surface); border: 1px solid var(--c-border);
    border-radius: 100px; color: var(--c-text);
    font-family: 'Outfit', sans-serif; font-size: 0.8rem;
    outline: none; width: 160px; transition: var(--trans-f);
}
.gn-search input::placeholder { color: var(--c-muted); }
.gn-search input:focus {
    width: 220px; border-color: rgba(79,142,247,0.4);
    background: var(--c-surface-h);
    box-shadow: 0 0 0 3px rgba(79,142,247,0.1);
}
.gn-search-ico { position: absolute; left: 9px; top: 50%; transform: translateY(-50%); color: var(--c-muted); pointer-events: none; }
.gn-search-ico svg { width: 14px; height: 14px; }

/* profile avatar */
.gn-profile { position: relative; }
.gn-avatar-btn {
    display: flex; align-items: center; gap: 8px;
    background: var(--c-surface); border: 1px solid var(--c-border);
    border-radius: 100px; padding: 4px 10px 4px 4px;
    cursor: pointer; transition: var(--trans-f);
}
.gn-avatar-btn:hover { border-color: var(--c-border-h); background: var(--c-surface-h); }
.gn-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    background: linear-gradient(135deg, var(--c-blue), var(--c-violet));
    display: flex; align-items: center; justify-content: center;
    font-family: 'Syne', sans-serif; font-weight: 700; font-size: 0.82rem; color: #fff;
    box-shadow: 0 0 12px rgba(79,142,247,0.3);
    flex-shrink: 0;
}
.gn-avatar-name { font-size: 0.8rem; font-weight: 600; color: var(--c-text); max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: none; }
@media (min-width: 768px) { .gn-avatar-name { display: block; } }
.gn-avatar-btn svg { width: 13px; height: 13px; color: var(--c-muted); flex-shrink: 0; transition: transform 0.25s ease; }
.gn-profile[data-open="true"] .gn-avatar-btn svg { transform: rotate(180deg); }

/* profile panel — right aligned */
.gn-profile-panel {
    position: absolute; top: calc(100% + 8px); right: 0;
    min-width: 200px;
    background: rgba(8,10,20,0.92);
    backdrop-filter: blur(28px) saturate(180%);
    -webkit-backdrop-filter: blur(28px) saturate(180%);
    border: 1px solid var(--c-border); border-radius: 16px; overflow: hidden;
    box-shadow: 0 16px 60px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.04);
    display: none;
    animation: gn-pop 0.2s cubic-bezier(0.34,1.56,0.64,1);
}
.gn-profile[data-open="true"] .gn-profile-panel { display: block; }
.gn-profile-panel::before {
    content: ''; display: block; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(167,139,250,0.4), transparent);
}
.gn-profile-head { padding: 0.85rem 1rem 0.6rem; }
.gn-profile-head strong { display: block; font-size: 0.85rem; font-weight: 700; color: var(--c-text); }
.gn-profile-head small { font-size: 0.72rem; color: var(--c-muted); }

/* auth buttons */
.gn-auth { display: flex; align-items: center; gap: 8px; }
.gn-login {
    padding: 0.45rem 1rem; border-radius: 100px;
    font-size: 0.8rem; font-weight: 600; color: var(--c-muted);
    text-decoration: none; background: var(--c-surface);
    border: 1px solid var(--c-border); transition: var(--trans-f);
}
.gn-login:hover { color: var(--c-text); border-color: var(--c-border-h); }
.gn-register {
    padding: 0.45rem 1.1rem; border-radius: 100px;
    font-size: 0.8rem; font-weight: 700; color: #fff; text-decoration: none;
    background: linear-gradient(135deg, var(--c-blue), var(--c-violet));
    box-shadow: 0 4px 15px rgba(79,142,247,0.25); transition: var(--trans);
}
.gn-register:hover { transform: translateY(-1px); box-shadow: 0 6px 22px rgba(79,142,247,0.4); }

/* ─── HAMBURGER ──────────────────────────────────────── */
.gn-ham {
    display: flex; align-items: center; justify-content: center;
    width: 38px; height: 38px; border-radius: 10px;
    background: var(--c-surface); border: 1px solid var(--c-border);
    cursor: pointer; transition: var(--trans-f); color: var(--c-muted);
}
.gn-ham:hover { border-color: var(--c-border-h); color: var(--c-text); }
.gn-ham svg { width: 18px; height: 18px; }
@media (min-width: 1024px) { .gn-ham { display: none; } }

/* ─── DESKTOP LINKS HIDDEN ON MOBILE ─────────────────── */
@media (max-width: 1023px) { .gn-links { display: none; } }

/* ─── MOBILE DRAWER ──────────────────────────────────── */
.gn-mobile {
    display: none; border-top: 1px solid var(--c-border);
    background: rgba(6,8,18,0.96); backdrop-filter: var(--blur);
    padding: 1rem 1.5rem 1.5rem;
}
.gn-mobile.open { display: block; animation: gn-slide 0.25s ease; }
@keyframes gn-slide { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }

.gn-mob-section { margin-bottom: 0.75rem; }
.gn-mob-label { font-size: 0.62rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--c-muted); padding: 0 0.5rem; margin-bottom: 4px; }
.gn-mob-link {
    display: flex; align-items: center; gap: 8px;
    padding: 0.6rem 0.75rem; border-radius: 10px;
    font-size: 0.85rem; font-weight: 500; color: #b0b3c9;
    text-decoration: none; transition: var(--trans-f);
}
.gn-mob-link:hover { color: var(--c-text); background: var(--c-surface); }
.gn-mob-link svg { width: 15px; height: 15px; color: var(--c-muted); }
.gn-mob-sep { height: 1px; background: var(--c-border); margin: 0.75rem 0; }

/* mobile auth buttons */
.gn-mob-auth { display: flex; gap: 8px; padding-top: 0.5rem; }
.gn-mob-auth a { flex: 1; text-align: center; padding: 0.65rem; border-radius: 12px; font-size: 0.85rem; font-weight: 700; text-decoration: none; transition: var(--trans-f); }
.gn-mob-login { background: var(--c-surface); border: 1px solid var(--c-border); color: var(--c-muted); }
.gn-mob-login:hover { color: var(--c-text); }
.gn-mob-register { background: linear-gradient(135deg, var(--c-blue), var(--c-violet)); color: #fff !important; box-shadow: 0 4px 15px rgba(79,142,247,0.3); }

/* mobile profile row */
.gn-mob-profile { display: flex; align-items: center; gap: 10px; padding: 0.75rem; background: var(--c-surface); border: 1px solid var(--c-border); border-radius: 14px; margin-bottom: 0.75rem; }
.gn-mob-av { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--c-blue), var(--c-violet)); display: flex; align-items: center; justify-content: center; font-family: 'Syne', sans-serif; font-weight: 700; color: #fff; flex-shrink: 0; }
.gn-mob-pname { font-size: 0.85rem; font-weight: 700; color: var(--c-text); }
.gn-mob-pemail { font-size: 0.72rem; color: var(--c-muted); }
.gn-mob-logout { color: var(--c-rose) !important; }
</style>

<nav class="gn" x-data="{ open: false }">

    {{-- gradient accent line handled by ::before in CSS --}}

    <div class="gn-inner">

        {{-- ── LOGO ──────────────────────────────────── --}}
        <a href="{{ route('home') }}" class="gn-logo">
            <div class="gn-logo-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <span class="gn-logo-text">E-Library</span>
        </a>

        {{-- ── DESKTOP LINKS ─────────────────────────── --}}
        <div class="gn-links">

            {{-- Home --}}
            <a href="{{ route('home') }}" class="gn-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>

            {{-- Katalog dropdown --}}
            <div class="gn-dd" id="dd-katalog">
                <button class="gn-dd-trigger" onclick="toggleDD('dd-katalog')">
                    Katalog
                    <svg class="gn-dd-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="gn-dd-panel">
                    <a href="{{ route('allBooks') }}" class="gn-dd-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Semua Buku
                    </a>
                    <a href="{{ route('allBooks', ['sort' => 'latest']) }}" class="gn-dd-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Buku Terbaru
                    </a>
                    <a href="{{ route('allBooks', ['sort' => 'popular']) }}" class="gn-dd-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                        Buku Populer
                    </a>
                </div>
            </div>

            {{-- Kategori dropdown --}}
            <div class="gn-dd" id="dd-kategori">
                <button class="gn-dd-trigger" onclick="toggleDD('dd-kategori')">
                    Kategori
                    <svg class="gn-dd-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="gn-dd-panel" style="min-width:180px">
                    <a href="{{ route('allBooks', ['kategori' => 'Novel']) }}"      class="gn-dd-item">📖 Novel</a>
                    <a href="{{ route('allBooks', ['kategori' => 'Sejarah']) }}"    class="gn-dd-item">🏛️ Sejarah</a>
                    <a href="{{ route('allBooks', ['kategori' => 'Teknologi']) }}"  class="gn-dd-item">💻 Teknologi</a>
                    <a href="{{ route('allBooks', ['kategori' => 'Pendidikan']) }}" class="gn-dd-item">🎓 Pendidikan</a>
                    <a href="{{ route('allBooks', ['kategori' => 'Biografi']) }}"   class="gn-dd-item">👤 Biografi</a>
                    <a href="{{ route('allBooks', ['kategori' => 'Komik']) }}"      class="gn-dd-item">💬 Komik</a>
                </div>
            </div>

            {{-- Dashboard dropdown (auth only) --}}
            @auth
            <div class="gn-dd" id="dd-dashboard">
                <button class="gn-dd-trigger {{ request()->routeIs('dashboard','my-loans','wishlist') ? 'active' : '' }}" onclick="toggleDD('dd-dashboard')">
                    Dashboard
                    <svg class="gn-dd-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="gn-dd-panel">
                    <a href="{{ route('dashboard') }}" class="gn-dd-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Ringkasan
                    </a>
                    <a href="{{ route('my-loans') }}" class="gn-dd-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/></svg>
                        Buku Dipinjam
                    </a>
                    <a href="{{ route('wishlist') }}" class="gn-dd-item">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        Wishlist
                    </a>
                </div>
            </div>
            @endauth

            {{-- Bantuan --}}
            <a href="{{ route('help') }}" class="gn-link {{ request()->routeIs('help') ? 'active' : '' }}">Bantuan</a>

        </div>

        {{-- ── RIGHT ─────────────────────────────────── --}}
        <div class="gn-right">

            {{-- Search --}}
            <div class="gn-search">
                <form action="{{ route('allBooks') }}" method="GET">
                    <div class="gn-search-ico">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" placeholder="Cari buku...">
                </form>
            </div>

            {{-- Notifikasi --}}
            @auth
                <livewire:user.notification-dropdown />
            @endauth

            {{-- Profile / Auth --}}
            @auth
                <div class="gn-profile" id="gn-profile">
                    <button class="gn-avatar-btn" onclick="toggleDD('gn-profile')">
                        <div class="gn-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
                        <span class="gn-avatar-name">{{ Auth::user()->name }}</span>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="gn-profile-panel">
                        <div class="gn-profile-head">
                            <strong>{{ Auth::user()->name }}</strong>
                            <small>{{ Auth::user()->email }}</small>
                        </div>
                        <div class="gn-dd-sep"></div>
                        <a href="{{ route('profile') }}" class="gn-dd-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profil Saya
                        </a>
                        <div class="gn-dd-sep"></div>
                        <a href="{{ route('logout') }}" class="gn-dd-item" style="color:var(--c-rose)"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
                    </div>
                </div>
            @else
                <div class="gn-auth">
                    <a href="{{ route('login') }}"    class="gn-login">Masuk</a>
                    <a href="{{ route('register') }}" class="gn-register">Daftar</a>
                </div>
            @endauth

            {{-- Hamburger --}}
            <button class="gn-ham" @click="open = !open" aria-label="Menu">
                <svg x-show="!open" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open"  fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

        </div>
    </div>

    {{-- ── MOBILE DRAWER ──────────────────────────── --}}
    <div class="gn-mobile" :class="{ open: open }">

        {{-- Profile row (auth) --}}
        @auth
        <div class="gn-mob-profile">
            <div class="gn-mob-av">{{ substr(Auth::user()->name, 0, 1) }}</div>
            <div>
                <div class="gn-mob-pname">{{ Auth::user()->name }}</div>
                <div class="gn-mob-pemail">{{ Auth::user()->email }}</div>
            </div>
        </div>
        @endauth

        {{-- Nav links --}}
        <div class="gn-mob-section">
            <a href="{{ route('home') }}" class="gn-mob-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Home
            </a>
            <a href="{{ route('help') }}" class="gn-mob-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Bantuan
            </a>
        </div>

        <div class="gn-mob-sep"></div>

        <div class="gn-mob-section">
            <div class="gn-mob-label">Katalog</div>
            <a href="{{ route('allBooks') }}"                              class="gn-mob-link">📚 Semua Buku</a>
            <a href="{{ route('allBooks', ['sort' => 'latest']) }}"        class="gn-mob-link">🕐 Terbaru</a>
            <a href="{{ route('allBooks', ['sort' => 'popular']) }}"       class="gn-mob-link">🔥 Populer</a>
        </div>

        <div class="gn-mob-sep"></div>

        <div class="gn-mob-section">
            <div class="gn-mob-label">Kategori</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:4px">
                <a href="{{ route('allBooks', ['kategori' => 'Novel']) }}"      class="gn-mob-link">📖 Novel</a>
                <a href="{{ route('allBooks', ['kategori' => 'Sejarah']) }}"    class="gn-mob-link">🏛️ Sejarah</a>
                <a href="{{ route('allBooks', ['kategori' => 'Teknologi']) }}"  class="gn-mob-link">💻 Teknologi</a>
                <a href="{{ route('allBooks', ['kategori' => 'Pendidikan']) }}" class="gn-mob-link">🎓 Pendidikan</a>
                <a href="{{ route('allBooks', ['kategori' => 'Biografi']) }}"   class="gn-mob-link">👤 Biografi</a>
                <a href="{{ route('allBooks', ['kategori' => 'Komik']) }}"      class="gn-mob-link">💬 Komik</a>
            </div>
        </div>

        @auth
        <div class="gn-mob-sep"></div>
        <div class="gn-mob-section">
            <div class="gn-mob-label">Dashboard</div>
            <a href="{{ route('dashboard') }}" class="gn-mob-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Ringkasan
            </a>
            <a href="{{ route('my-loans') }}" class="gn-mob-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13"/></svg>
                Buku Dipinjam
            </a>
            <a href="{{ route('wishlist') }}" class="gn-mob-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                Wishlist
            </a>
        </div>
        <div class="gn-mob-sep"></div>
        <div class="gn-mob-section">
            <a href="{{ route('profile') }}" class="gn-mob-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Profil Saya
            </a>
            <a href="{{ route('logout') }}" class="gn-mob-link gn-mob-logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Logout
            </a>
        </div>
        @else
        <div class="gn-mob-auth">
            <a href="{{ route('login') }}"    class="gn-mob-auth gn-mob-login">Masuk</a>
            <a href="{{ route('register') }}" class="gn-mob-auth gn-mob-register">Daftar</a>
        </div>
        @endauth

    </div>

</nav>

<script>
// lightweight dropdown toggle — no Alpine needed for desktop
function toggleDD(id) {
    var el = document.getElementById(id);
    var isOpen = el.getAttribute('data-open') === 'true';
    // close all
    document.querySelectorAll('.gn-dd, .gn-profile').forEach(function(d) {
        d.setAttribute('data-open', 'false');
    });
    if (!isOpen) el.setAttribute('data-open', 'true');
}
// close on outside click
document.addEventListener('click', function(e) {
    if (!e.target.closest('.gn-dd') && !e.target.closest('.gn-profile')) {
        document.querySelectorAll('.gn-dd, .gn-profile').forEach(function(d) {
            d.setAttribute('data-open', 'false');
        });
    }
});
</script>