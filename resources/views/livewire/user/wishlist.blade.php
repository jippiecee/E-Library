<div class="wl-shell">
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Outfit:wght@300;400;500;600&display=swap');

/* ─── RESET & TOKENS ─────────────────────────────────── */
.wl-shell, .wl-shell * { box-sizing: border-box; margin: 0; padding: 0; }
.wl-shell {
    --c-bg:        #060812;
    --c-surface:   rgba(255,255,255,0.04);
    --c-surface-h: rgba(255,255,255,0.07);
    --c-border:    rgba(255,255,255,0.08);
    --c-border-h:  rgba(255,255,255,0.18);
    --c-blue:      #4f8ef7;
    --c-violet:    #a78bfa;
    --c-teal:      #2dd4bf;
    --c-rose:      #fb7185;
    --c-amber:     #fbbf24;
    --c-text:      #e8eaf6;
    --c-muted:     #6b7280;
    --c-dim:       #374151;
    --blur:        blur(20px) saturate(160%);
    --trans:       all 0.35s cubic-bezier(0.34, 1.4, 0.64, 1);
    --trans-fast:  all 0.2s ease;
    font-family: 'Outfit', sans-serif;
    background: var(--c-bg);
    color: var(--c-text);
    min-height: 100vh;
    overflow-x: hidden;
    position: relative;
}

/* ─── AMBIENT ────────────────────────────────────────── */
.wl-canvas { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
.wl-orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.22; animation: wl-drift 20s ease-in-out infinite alternate; }
.wl-orb-1 { width: 580px; height: 580px; background: radial-gradient(circle, #a78bfa 0%, transparent 70%); top: -180px; right: -120px; animation-duration: 21s; }
.wl-orb-2 { width: 480px; height: 480px; background: radial-gradient(circle, #4f8ef7 0%, transparent 70%); bottom: 10%; left: -140px; animation-duration: 17s; animation-delay: -7s; }
.wl-orb-3 { width: 360px; height: 360px; background: radial-gradient(circle, #fb7185 0%, transparent 70%); top: 40%; left: 45%; animation-duration: 26s; animation-delay: -13s; opacity: 0.12; }
@keyframes wl-drift {
    0%   { transform: translate(0,0) scale(1); }
    33%  { transform: translate(-35px,30px) scale(1.04); }
    66%  { transform: translate(20px,-40px) scale(0.96); }
    100% { transform: translate(-20px,15px) scale(1.02); }
}
.wl-stars {
    position: absolute; inset: 0;
    background-image:
        radial-gradient(1px 1px at 10%  8%,  rgba(255,255,255,0.45) 0%, transparent 100%),
        radial-gradient(1px 1px at 68%  6%,  rgba(255,255,255,0.3)  0%, transparent 100%),
        radial-gradient(1.5px 1.5px at 35% 20%, rgba(255,255,255,0.38) 0%, transparent 100%),
        radial-gradient(1px 1px at 82%  30%, rgba(255,255,255,0.32) 0%, transparent 100%),
        radial-gradient(1px 1px at 20%  55%, rgba(255,255,255,0.2)  0%, transparent 100%),
        radial-gradient(1.5px 1.5px at 55% 70%, rgba(255,255,255,0.28) 0%, transparent 100%),
        radial-gradient(1px 1px at  6%  80%, rgba(255,255,255,0.18) 0%, transparent 100%),
        radial-gradient(1px 1px at 78%  86%, rgba(255,255,255,0.24) 0%, transparent 100%);
    animation: wl-twinkle 9s ease-in-out infinite alternate;
}
@keyframes wl-twinkle { 0% { opacity: 0.5; } 50% { opacity: 0.9; } 100% { opacity: 0.55; } }
.wl-noise {
    position: fixed; inset: 0; pointer-events: none; z-index: 1; opacity: 0.025;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size: 256px;
}

/* ─── LAYOUT ─────────────────────────────────────────── */
.wl-page { position: relative; z-index: 2; max-width: 1320px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

/* ─── HEADER ─────────────────────────────────────────── */
.wl-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1.25rem; }
.wl-brand { display: flex; align-items: center; gap: 1rem; }
.wl-logo-ring {
    width: 48px; height: 48px; border-radius: 16px;
    background: linear-gradient(135deg, #a78bfa, #fb7185);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 0 24px rgba(167,139,250,0.4), 0 0 60px rgba(251,113,133,0.15);
    flex-shrink: 0;
}
.wl-logo-ring svg { width: 22px; height: 22px; color: #fff; }
.wl-brand-text h1 {
    font-family: 'Syne', sans-serif; font-size: 1.6rem; font-weight: 800;
    background: linear-gradient(90deg, #e8eaf6, #a78bfa, #fb7185);
    -webkit-background-clip: text; background-clip: text; color: transparent; line-height: 1;
}
.wl-brand-text p { font-size: 0.78rem; color: var(--c-muted); margin-top: 3px; }

.wl-header-right { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }
.wl-count-chip {
    display: flex; align-items: center; gap: 6px;
    padding: 0.45rem 1rem; border-radius: 100px;
    background: rgba(167,139,250,0.08); border: 1px solid rgba(167,139,250,0.2);
    backdrop-filter: blur(12px); font-size: 0.78rem; color: var(--c-violet); font-weight: 600;
}
.wl-count-chip svg { width: 13px; height: 13px; }
.wl-back-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 0.5rem 1.1rem; border-radius: 100px;
    background: var(--c-surface); border: 1px solid var(--c-border);
    color: var(--c-muted); font-size: 0.78rem; font-weight: 600;
    text-decoration: none; backdrop-filter: blur(12px); transition: var(--trans);
}
.wl-back-btn:hover { border-color: var(--c-border-h); color: var(--c-text); transform: translateX(-3px); }
.wl-back-btn svg { width: 14px; height: 14px; }

/* ─── SEARCH BAR ─────────────────────────────────────── */
.wl-searchbar { position: relative; margin-bottom: 2rem; }
.wl-searchbar-ico { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--c-muted); pointer-events: none; }
.wl-searchbar-ico svg { width: 16px; height: 16px; }
.wl-searchbar input {
    width: 100%; max-width: 420px;
    padding: 0.75rem 1rem 0.75rem 2.75rem;
    background: var(--c-surface); border: 1px solid var(--c-border);
    border-radius: 16px; color: var(--c-text); font-family: 'Outfit', sans-serif;
    font-size: 0.85rem; outline: none; backdrop-filter: blur(12px); transition: var(--trans-fast);
}
.wl-searchbar input::placeholder { color: var(--c-muted); }
.wl-searchbar input:focus { border-color: rgba(167,139,250,0.4); box-shadow: 0 0 0 3px rgba(167,139,250,0.08); }

/* ─── BOOK GRID ──────────────────────────────────────── */
.wl-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 1.25rem;
}

/* ─── BOOK CARD ──────────────────────────────────────── */
.wl-card {
    position: relative;
    background: var(--c-surface);
    border: 1px solid var(--c-border);
    border-radius: 20px;
    padding: 0.75rem;
    transition: var(--trans);
    overflow: hidden;
    cursor: pointer;
}
.wl-card::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 80% 60% at 50% 110%, rgba(167,139,250,0.08) 0%, transparent 70%);
    border-radius: inherit; opacity: 0; transition: opacity 0.35s ease; pointer-events: none;
}
.wl-card:hover {
    transform: translateY(-8px) scale(1.01);
    border-color: rgba(167,139,250,0.3);
    box-shadow: 0 20px 60px rgba(0,0,0,0.55), 0 0 0 1px rgba(167,139,250,0.1);
}
.wl-card:hover::before { opacity: 1; }

/* cover */
.wl-cover-link { display: block; aspect-ratio: 2/3; border-radius: 14px; overflow: hidden; background: rgba(255,255,255,0.04); margin-bottom: 0.75rem; border: 1px solid rgba(255,255,255,0.06); position: relative; }
.wl-cover-link img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.55s ease; }
.wl-card:hover .wl-cover-link img { transform: scale(1.07); }

/* shimmer overlay on hover */
.wl-cover-link::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.06) 0%, transparent 60%);
    opacity: 0; transition: opacity 0.35s ease;
}
.wl-card:hover .wl-cover-link::after { opacity: 1; }

/* placeholder */
.wl-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    text-align: center; padding: 0.75rem;
    font-size: 0.58rem; font-weight: 700; text-transform: uppercase;
    color: var(--c-dim); line-height: 1.5;
    background: linear-gradient(135deg, rgba(167,139,250,0.06), rgba(79,142,247,0.04));
}

/* text */
.wl-book-title {
    font-size: 0.78rem; font-weight: 700; line-height: 1.3;
    margin-bottom: 2px; color: var(--c-text);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    transition: color 0.2s ease;
}
.wl-card:hover .wl-book-title { color: var(--c-violet); }
.wl-book-author { font-size: 0.68rem; color: var(--c-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

/* remove button */
.wl-remove-btn {
    position: absolute; top: 1rem; right: 1rem;
    width: 30px; height: 30px;
    background: rgba(251,113,133,0.9);
    border: none; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    opacity: 0; transform: scale(0.7) translateY(-4px);
    transition: all 0.3s cubic-bezier(0.34,1.56,0.64,1);
    backdrop-filter: blur(8px);
    box-shadow: 0 4px 15px rgba(251,113,133,0.3);
}
.wl-card:hover .wl-remove-btn { opacity: 1; transform: scale(1) translateY(0); }
.wl-remove-btn:hover { background: #f43f5e; transform: scale(1.12) !important; box-shadow: 0 6px 20px rgba(251,113,133,0.5); }
.wl-remove-btn svg { width: 13px; height: 13px; color: #fff; }

/* wishlist heart tag */
.wl-heart-tag {
    position: absolute; top: 1rem; left: 1rem;
    width: 26px; height: 26px; border-radius: 8px;
    background: rgba(251,113,133,0.15);
    border: 1px solid rgba(251,113,133,0.25);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transform: scale(0.7);
    transition: all 0.3s cubic-bezier(0.34,1.56,0.64,1) 0.05s;
}
.wl-card:hover .wl-heart-tag { opacity: 1; transform: scale(1); }
.wl-heart-tag svg { width: 12px; height: 12px; color: var(--c-rose); fill: var(--c-rose); }

/* ─── EMPTY STATE ────────────────────────────────────── */
.wl-empty {
    grid-column: 1 / -1;
    padding: 5rem 2rem; text-align: center;
}
.wl-empty-visual {
    position: relative; width: 100px; margin: 0 auto 2rem;
}
.wl-empty-ring {
    width: 100px; height: 100px; border-radius: 30px;
    background: rgba(255,255,255,0.03); border: 1px solid var(--c-border);
    display: flex; align-items: center; justify-content: center;
    position: relative; overflow: hidden;
}
.wl-empty-ring::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(ellipse at 50% 120%, rgba(167,139,250,0.15) 0%, transparent 70%);
}
.wl-empty-ring svg { width: 40px; height: 40px; color: var(--c-dim); position: relative; z-index: 1; }
.wl-empty-glow {
    position: absolute; inset: -20px;
    background: radial-gradient(circle, rgba(167,139,250,0.12) 0%, transparent 70%);
    animation: wl-pulse 3s ease-in-out infinite;
}
@keyframes wl-pulse { 0%,100% { opacity: 0.5; transform: scale(0.9); } 50% { opacity: 1; transform: scale(1.05); } }
.wl-empty h3 { font-family: 'Syne', sans-serif; font-size: 1.2rem; font-weight: 800; margin-bottom: 0.5rem; }
.wl-empty p { font-size: 0.83rem; color: var(--c-muted); max-width: 280px; margin: 0 auto 2rem; line-height: 1.6; }
.wl-explore-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 0.85rem 2.25rem; border-radius: 100px;
    background: linear-gradient(135deg, var(--c-violet), var(--c-rose));
    color: #fff; font-weight: 700; font-size: 0.88rem; text-decoration: none;
    box-shadow: 0 8px 30px rgba(167,139,250,0.35); transition: var(--trans);
}
.wl-explore-btn:hover { transform: translateY(-3px); box-shadow: 0 14px 40px rgba(167,139,250,0.5); }
.wl-explore-btn svg { width: 16px; height: 16px; }

/* ─── PAGINATION ─────────────────────────────────────── */
.wl-pagination { margin-top: 2.5rem; display: flex; justify-content: center; }

/* ─── FOOTER ─────────────────────────────────────────── */
.wl-footer { margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.05); text-align: center; font-size: 0.72rem; color: var(--c-dim); display: flex; align-items: center; justify-content: center; gap: 6px; }
.wl-footer svg { width: 14px; height: 14px; color: var(--c-violet); }

/* ─── FADE-UP ────────────────────────────────────────── */
.wl-fade { opacity: 0; transform: translateY(18px); animation: wl-up 0.55s cubic-bezier(0.34,1.2,0.64,1) forwards; }
@keyframes wl-up { to { opacity: 1; transform: translateY(0); } }

/* card stagger */
.wl-card { opacity: 0; transform: translateY(20px); animation: wl-up 0.5s cubic-bezier(0.34,1.2,0.64,1) forwards; }
.wl-card:nth-child(1)  { animation-delay: 0.06s; }
.wl-card:nth-child(2)  { animation-delay: 0.1s;  }
.wl-card:nth-child(3)  { animation-delay: 0.14s; }
.wl-card:nth-child(4)  { animation-delay: 0.18s; }
.wl-card:nth-child(5)  { animation-delay: 0.22s; }
.wl-card:nth-child(6)  { animation-delay: 0.26s; }
.wl-card:nth-child(7)  { animation-delay: 0.3s;  }
.wl-card:nth-child(8)  { animation-delay: 0.34s; }
.wl-card:nth-child(9)  { animation-delay: 0.38s; }
.wl-card:nth-child(10) { animation-delay: 0.42s; }
.wl-card:nth-child(11) { animation-delay: 0.46s; }
.wl-card:nth-child(12) { animation-delay: 0.5s;  }

/* ─── RESPONSIVE ─────────────────────────────────────── */
@media (max-width: 1200px) { .wl-grid { grid-template-columns: repeat(5,1fr); } }
@media (max-width: 980px)  { .wl-grid { grid-template-columns: repeat(4,1fr); } }
@media (max-width: 720px)  { .wl-grid { grid-template-columns: repeat(3,1fr); gap: 1rem; } .wl-page { padding: 1.25rem 1rem 3rem; } }
@media (max-width: 480px)  { .wl-grid { grid-template-columns: repeat(2,1fr); } }
</style>

{{-- AMBIENT --}}
<div class="wl-canvas">
    <div class="wl-stars"></div>
    <div class="wl-orb wl-orb-1"></div>
    <div class="wl-orb wl-orb-2"></div>
    <div class="wl-orb wl-orb-3"></div>
</div>
<div class="wl-noise"></div>

<div class="wl-page">

    {{-- HEADER --}}
    <header class="wl-header wl-fade" style="animation-delay:0.04s">
        <div class="wl-brand">
            <div class="wl-logo-ring">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <div class="wl-brand-text">
                <h1>Wishlist Saya</h1>
                <p>Buku yang kamu sukai dan ingin dibaca nanti</p>
            </div>
        </div>
        <div class="wl-header-right">
            @if($wishlists->total() > 0)
                <div class="wl-count-chip">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    {{ $wishlists->total() }} buku disimpan
                </div>
            @endif
            <a href="{{ route('dashboard') }}" class="wl-back-btn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Dashboard
            </a>
        </div>
    </header>

    {{-- SEARCH --}}
    @if($wishlists->total() > 0)
        <div class="wl-searchbar wl-fade" style="animation-delay:0.08s">
            <div class="wl-searchbar-ico"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div>
            <input type="text" wire:model.debounce.300ms="search" placeholder="Cari judul atau penulis di wishlist...">
        </div>
    @endif

    {{-- GRID --}}
    <div class="wl-grid">
        @forelse($wishlists as $wishlist)
            <div class="wl-card">

                {{-- heart badge (shows on hover) --}}
                <div class="wl-heart-tag">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>

                {{-- cover --}}
                <a href="{{ route('books.show', $wishlist->book->id) }}" class="wl-cover-link">
                    @if($wishlist->book->cover)
                        <img src="{{ asset('storage/' . $wishlist->book->cover) }}" alt="{{ $wishlist->book->judul }}">
                    @else
                        <div class="wl-placeholder">{{ $wishlist->book->judul }}</div>
                    @endif
                </a>

                {{-- info --}}
                <div class="wl-book-title" title="{{ $wishlist->book->judul }}">{{ $wishlist->book->judul }}</div>
                <div class="wl-book-author">{{ $wishlist->book->penulis }}</div>

                {{-- remove --}}
                <button wire:click="removeWishlist({{ $wishlist->id }})" class="wl-remove-btn" title="Hapus dari wishlist">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>

            </div>
        @empty
            <div class="wl-empty">
                <div class="wl-empty-visual">
                    <div class="wl-empty-glow"></div>
                    <div class="wl-empty-ring">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                </div>
                <h3>Wishlist masih kosong</h3>
                <p>Tap ikon hati di halaman buku untuk menyimpannya di sini dan baca nanti.</p>
                <a href="{{ route('allBooks') }}" class="wl-explore-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Jelajahi Katalog
                </a>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    @if($wishlists->hasPages())
        <div class="wl-pagination wl-fade" style="animation-delay:0.2s">
            {{ $wishlists->links() }}
        </div>
    @endif

    {{-- FOOTER --}}
    <div class="wl-footer wl-fade" style="animation-delay:0.24s">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
        Perpustakaan Digital — Temukan ketenangan dalam setiap halaman
    </div>

</div>{{-- /wl-page --}}

</div>{{-- /wl-shell — ONE root element ✓ --}}