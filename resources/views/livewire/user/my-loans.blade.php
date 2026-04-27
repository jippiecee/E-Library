<div class="ml-shell">
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Outfit:wght@300;400;500;600&display=swap');

/* ─── RESET & TOKENS ─────────────────────────────────── */
.ml-shell, .ml-shell * { box-sizing: border-box; margin: 0; padding: 0; }
.ml-shell {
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
    --c-green:     #4ade80;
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
.ml-canvas { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
.ml-orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.22; animation: ml-drift 20s ease-in-out infinite alternate; }
.ml-orb-1 { width: 600px; height: 600px; background: radial-gradient(circle, #4f8ef7 0%, transparent 70%); top: -200px; left: -150px; animation-duration: 22s; }
.ml-orb-2 { width: 480px; height: 480px; background: radial-gradient(circle, #a78bfa 0%, transparent 70%); top: 45%; right: -160px; animation-duration: 18s; animation-delay: -6s; }
.ml-orb-3 { width: 380px; height: 380px; background: radial-gradient(circle, #2dd4bf 0%, transparent 70%); bottom: -80px; left: 35%; animation-duration: 24s; animation-delay: -11s; }
@keyframes ml-drift {
    0%   { transform: translate(0,0) scale(1); }
    33%  { transform: translate(35px,-25px) scale(1.04); }
    66%  { transform: translate(-15px,45px) scale(0.96); }
    100% { transform: translate(25px,15px) scale(1.02); }
}
.ml-stars {
    position: absolute; inset: 0;
    background-image:
        radial-gradient(1px 1px at 12% 10%, rgba(255,255,255,0.45) 0%, transparent 100%),
        radial-gradient(1px 1px at 70%  7%, rgba(255,255,255,0.28) 0%, transparent 100%),
        radial-gradient(1.5px 1.5px at 38% 22%, rgba(255,255,255,0.38) 0%, transparent 100%),
        radial-gradient(1px 1px at 85% 33%, rgba(255,255,255,0.3) 0%, transparent 100%),
        radial-gradient(1px 1px at 22% 58%, rgba(255,255,255,0.22) 0%, transparent 100%),
        radial-gradient(1.5px 1.5px at 58% 72%, rgba(255,255,255,0.28) 0%, transparent 100%),
        radial-gradient(1px 1px at  8% 82%, rgba(255,255,255,0.18) 0%, transparent 100%),
        radial-gradient(1px 1px at 80% 88%, rgba(255,255,255,0.25) 0%, transparent 100%);
    animation: ml-twinkle 8s ease-in-out infinite alternate;
}
@keyframes ml-twinkle { 0% { opacity: 0.5; } 50% { opacity: 0.9; } 100% { opacity: 0.6; } }
.ml-noise {
    position: fixed; inset: 0; pointer-events: none; z-index: 1; opacity: 0.025;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size: 256px;
}

/* ─── LAYOUT ─────────────────────────────────────────── */
.ml-page { position: relative; z-index: 2; max-width: 1320px; margin: 0 auto; padding: 2.5rem 2rem 4rem; }

/* ─── HEADER ─────────────────────────────────────────── */
.ml-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1.25rem; }
.ml-brand { display: flex; align-items: center; gap: 1rem; }
.ml-logo-ring {
    width: 48px; height: 48px; border-radius: 16px;
    background: linear-gradient(135deg, #4f8ef7, #a78bfa);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 0 24px rgba(79,142,247,0.4), 0 0 60px rgba(167,139,250,0.15);
    flex-shrink: 0;
}
.ml-logo-ring svg { width: 24px; height: 24px; color: #fff; }
.ml-brand-text h1 { font-family: 'Syne', sans-serif; font-size: 1.6rem; font-weight: 800; background: linear-gradient(90deg, #e8eaf6, #a78bfa); -webkit-background-clip: text; background-clip: text; color: transparent; line-height: 1; }
.ml-brand-text p { font-size: 0.78rem; color: var(--c-muted); margin-top: 3px; }
.ml-back-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 0.5rem 1.1rem; border-radius: 100px;
    background: var(--c-surface); border: 1px solid var(--c-border);
    color: var(--c-muted); font-size: 0.78rem; font-weight: 600;
    text-decoration: none; backdrop-filter: blur(12px); transition: var(--trans);
}
.ml-back-btn:hover { border-color: var(--c-border-h); color: var(--c-text); transform: translateX(-3px); }
.ml-back-btn svg { width: 14px; height: 14px; }

/* ─── STATS ROW ──────────────────────────────────────── */
.ml-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 1rem; margin-bottom: 2rem; }
.ml-stat {
    padding: 1.3rem 1.4rem 1.2rem; border-radius: 24px;
    background: var(--c-surface); border: 1px solid var(--c-border);
    backdrop-filter: var(--blur); transition: var(--trans);
    position: relative; overflow: hidden; cursor: default;
}
.ml-stat::after { content: ''; position: absolute; inset: 0; background: var(--sg, transparent); border-radius: inherit; opacity: 0; transition: opacity 0.35s ease; pointer-events: none; }
.ml-stat:hover { transform: translateY(-5px); border-color: var(--sa, rgba(255,255,255,0.15)); }
.ml-stat:hover::after { opacity: 1; }
.ml-stat:hover .ml-stat-ico { transform: scale(1.12); }
.ml-stat-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
.ml-stat-ico { width: 42px; height: 42px; border-radius: 14px; display: flex; align-items: center; justify-content: center; transition: var(--trans); background: var(--sib, rgba(79,142,247,0.15)); }
.ml-stat-ico svg { width: 20px; height: 20px; }
.ml-stat-num { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; color: #fff; line-height: 1; }
.ml-stat-label { font-size: 0.8rem; font-weight: 500; color: var(--c-muted); }
.ml-stat-sub { font-size: 0.7rem; color: var(--c-dim); margin-top: 2px; }

.ml-s-blue  { --sa:rgba(79,142,247,0.35);  --sib:rgba(79,142,247,0.15);  --sg:radial-gradient(ellipse 80% 60% at 50% 120%, rgba(79,142,247,0.1) 0%, transparent 70%); }
.ml-s-amber { --sa:rgba(251,191,36,0.35);  --sib:rgba(251,191,36,0.12);  --sg:radial-gradient(ellipse 80% 60% at 50% 120%, rgba(251,191,36,0.1) 0%, transparent 70%); }
.ml-s-teal  { --sa:rgba(45,212,191,0.35);  --sib:rgba(45,212,191,0.12);  --sg:radial-gradient(ellipse 80% 60% at 50% 120%, rgba(45,212,191,0.1) 0%, transparent 70%); }
.ml-s-rose  { --sa:rgba(251,113,133,0.35); --sib:rgba(251,113,133,0.12); --sg:radial-gradient(ellipse 80% 60% at 50% 120%, rgba(251,113,133,0.1) 0%, transparent 70%); }

/* ─── TABS ───────────────────────────────────────────── */
.ml-tabs { display: flex; gap: 4px; padding: 4px; background: rgba(255,255,255,0.03); border: 1px solid var(--c-border); border-radius: 16px; margin-bottom: 1.5rem; backdrop-filter: blur(12px); width: fit-content; }
.ml-tab {
    padding: 0.55rem 1.4rem; border-radius: 12px; border: none;
    font-family: 'Outfit', sans-serif; font-size: 0.82rem; font-weight: 600;
    cursor: pointer; transition: var(--trans); color: var(--c-muted); background: transparent;
}
.ml-tab.active { background: linear-gradient(135deg, rgba(79,142,247,0.2), rgba(167,139,250,0.2)); color: var(--c-text); border: 1px solid rgba(79,142,247,0.3); box-shadow: 0 0 20px rgba(79,142,247,0.1); }
.ml-tab:hover:not(.active) { color: var(--c-text); background: rgba(255,255,255,0.04); }

/* ─── FILTER BAR ─────────────────────────────────────── */
.ml-filterbar { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap; }
.ml-search {
    flex: 1; min-width: 220px; position: relative;
}
.ml-search-ico { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--c-muted); pointer-events: none; }
.ml-search-ico svg { width: 15px; height: 15px; }
.ml-search input {
    width: 100%; padding: 0.6rem 0.9rem 0.6rem 2.4rem;
    background: var(--c-surface); border: 1px solid var(--c-border);
    border-radius: 14px; color: var(--c-text); font-family: 'Outfit', sans-serif;
    font-size: 0.83rem; outline: none; backdrop-filter: blur(12px); transition: var(--trans-fast);
}
.ml-search input::placeholder { color: var(--c-muted); }
.ml-search input:focus { border-color: rgba(79,142,247,0.4); box-shadow: 0 0 0 3px rgba(79,142,247,0.08); }
.ml-filter-chip {
    padding: 0.6rem 1.1rem; border-radius: 14px; border: 1px solid var(--c-border);
    background: var(--c-surface); color: var(--c-muted); font-size: 0.78rem; font-weight: 600;
    cursor: pointer; backdrop-filter: blur(12px); transition: var(--trans-fast); white-space: nowrap;
    font-family: 'Outfit', sans-serif;
}
.ml-filter-chip:hover, .ml-filter-chip.active { border-color: rgba(79,142,247,0.4); color: var(--c-blue); background: rgba(79,142,247,0.06); }

/* ─── LOANS GRID ─────────────────────────────────────── */
.ml-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.25rem; }

/* ─── LOAN CARD ──────────────────────────────────────── */
.ml-card {
    background: var(--c-surface); border: 1px solid var(--c-border);
    border-radius: 24px; backdrop-filter: var(--blur);
    overflow: hidden; transition: var(--trans); position: relative;
}
.ml-card:hover { transform: translateY(-5px); border-color: var(--c-border-h); box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
.ml-card.overdue { border-color: rgba(251,113,133,0.25); }
.ml-card.overdue:hover { border-color: rgba(251,113,133,0.45); }

/* top accent line */
.ml-card-accent { height: 3px; width: 100%; background: var(--card-accent, linear-gradient(90deg, var(--c-blue), var(--c-violet))); }

.ml-card-body { padding: 1.25rem; display: flex; gap: 1rem; }
.ml-cover {
    width: 72px; flex-shrink: 0; aspect-ratio: 2/3;
    border-radius: 12px; overflow: hidden;
    background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.07);
    position: relative;
}
.ml-cover img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.ml-card:hover .ml-cover img { transform: scale(1.06); }
.ml-cover-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; padding: 0.5rem; text-align: center; font-size: 0.58rem; font-weight: 700; text-transform: uppercase; color: var(--c-dim); line-height: 1.4; }

.ml-card-info { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 0.4rem; }
.ml-card-title { font-family: 'Syne', sans-serif; font-size: 0.9rem; font-weight: 700; line-height: 1.3; color: var(--c-text); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color 0.2s; }
.ml-card:hover .ml-card-title { color: var(--c-violet); }
.ml-card-author { font-size: 0.72rem; color: var(--c-muted); }

.ml-dates { display: flex; flex-direction: column; gap: 5px; margin-top: 4px; }
.ml-date-row { display: flex; align-items: center; gap: 6px; font-size: 0.72rem; color: var(--c-muted); }
.ml-date-row svg { width: 12px; height: 12px; flex-shrink: 0; }
.ml-date-row span { color: var(--c-text); font-weight: 500; }
.ml-date-row.late span { color: var(--c-rose); }

.ml-card-footer { padding: 0.9rem 1.25rem; border-top: 1px solid rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; background: rgba(255,255,255,0.02); }

/* ─── BADGES ─────────────────────────────────────────── */
.ml-badge { display: inline-flex; align-items: center; gap: 4px; padding: 0.22rem 0.7rem; border-radius: 100px; font-size: 0.68rem; font-weight: 700; flex-shrink: 0; }
.ml-badge svg { width: 9px; height: 9px; }
.ml-b-amber  { background: rgba(251,191,36,0.12);  color: #fbbf24; border: 1px solid rgba(251,191,36,0.25); }
.ml-b-teal   { background: rgba(45,212,191,0.12);  color: #2dd4bf; border: 1px solid rgba(45,212,191,0.25); }
.ml-b-rose   { background: rgba(251,113,133,0.15); color: #fb7185; border: 1px solid rgba(251,113,133,0.25); }
.ml-b-violet { background: rgba(167,139,250,0.12); color: #a78bfa; border: 1px solid rgba(167,139,250,0.25); }
.ml-b-green  { background: rgba(74,222,128,0.12);  color: #4ade80; border: 1px solid rgba(74,222,128,0.25); }

/* countdown pill */
.ml-countdown { font-size: 0.68rem; font-weight: 600; color: var(--c-muted); display: flex; align-items: center; gap: 4px; }
.ml-countdown svg { width: 11px; height: 11px; }
.ml-countdown.warn { color: var(--c-amber); }
.ml-countdown.late { color: var(--c-rose); }

/* detail link */
.ml-detail-btn {
    font-size: 0.72rem; font-weight: 700; color: var(--c-blue); text-decoration: none;
    display: flex; align-items: center; gap: 4px; transition: var(--trans-fast);
}
.ml-detail-btn svg { width: 13px; height: 13px; transition: transform 0.2s ease; }
.ml-detail-btn:hover { color: var(--c-violet); }
.ml-detail-btn:hover svg { transform: translateX(3px); }

/* overdue warning bar */
.ml-overdue-bar { background: rgba(251,113,133,0.08); border-top: 1px solid rgba(251,113,133,0.15); padding: 0.55rem 1.25rem; display: flex; align-items: center; gap: 6px; font-size: 0.72rem; font-weight: 600; color: var(--c-rose); }
.ml-overdue-bar svg { width: 13px; height: 13px; flex-shrink: 0; }

/* ─── EMPTY STATE ────────────────────────────────────── */
.ml-empty { grid-column: 1/-1; padding: 5rem 2rem; text-align: center; }
.ml-empty-ico { width: 72px; height: 72px; margin: 0 auto 1.5rem; background: rgba(255,255,255,0.04); border: 1px solid var(--c-border); border-radius: 24px; display: flex; align-items: center; justify-content: center; }
.ml-empty-ico svg { width: 32px; height: 32px; color: var(--c-dim); }
.ml-empty h3 { font-family: 'Syne', sans-serif; font-size: 1.1rem; font-weight: 800; margin-bottom: 0.5rem; }
.ml-empty p { font-size: 0.82rem; color: var(--c-muted); max-width: 260px; margin: 0 auto 1.5rem; line-height: 1.6; }
.ml-explore-btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 0.75rem 2rem; border-radius: 100px;
    background: linear-gradient(135deg, var(--c-blue), var(--c-violet));
    color: #fff; font-weight: 700; font-size: 0.85rem; text-decoration: none;
    box-shadow: 0 8px 30px rgba(79,142,247,0.3); transition: var(--trans);
}
.ml-explore-btn:hover { transform: translateY(-3px); box-shadow: 0 14px 40px rgba(79,142,247,0.45); }
.ml-explore-btn svg { width: 16px; height: 16px; }

/* ─── PAGINATION ─────────────────────────────────────── */
.ml-pagination { margin-top: 2.5rem; display: flex; justify-content: center; }

/* ─── FOOTER ─────────────────────────────────────────── */
.ml-footer { margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.05); text-align: center; font-size: 0.72rem; color: var(--c-dim); display: flex; align-items: center; justify-content: center; gap: 6px; }
.ml-footer svg { width: 14px; height: 14px; color: var(--c-blue); }

/* ─── FADE-UP ────────────────────────────────────────── */
.ml-fade { opacity: 0; transform: translateY(18px); animation: ml-fadeup 0.55s cubic-bezier(0.34,1.2,0.64,1) forwards; }
@keyframes ml-fadeup { to { opacity: 1; transform: translateY(0); } }

/* ─── RESPONSIVE ─────────────────────────────────────── */
@media (max-width: 1100px) { .ml-stats { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 700px)  { .ml-page { padding: 1.25rem 1rem 3rem; } .ml-grid { grid-template-columns: 1fr; } }
@media (max-width: 480px)  { .ml-stats { grid-template-columns: repeat(2,1fr); } }
</style>

{{-- AMBIENT --}}
<div class="ml-canvas">
    <div class="ml-stars"></div>
    <div class="ml-orb ml-orb-1"></div>
    <div class="ml-orb ml-orb-2"></div>
    <div class="ml-orb ml-orb-3"></div>
</div>
<div class="ml-noise"></div>

<div class="ml-page">

    {{-- HEADER --}}
    <header class="ml-header ml-fade" style="animation-delay:0.04s">
        <div class="ml-brand">
            <div class="ml-logo-ring">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div class="ml-brand-text">
                <h1>Peminjaman Saya</h1>
                <p>Riwayat & status seluruh buku yang kamu pinjam</p>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="ml-back-btn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Dashboard
        </a>
    </header>

    {{-- STATS --}}
    <div class="ml-stats ml-fade" style="animation-delay:0.08s">
        <div class="ml-stat ml-s-blue">
            <div class="ml-stat-row">
                <div class="ml-stat-ico"><svg fill="none" stroke="#4f8ef7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div>
                <div class="ml-stat-num">{{ $totalPeminjaman ?? $loans->total() }}</div>
            </div>
            <div class="ml-stat-label">Total Peminjaman</div>
            <div class="ml-stat-sub">sepanjang waktu</div>
        </div>
        <div class="ml-stat ml-s-amber">
            <div class="ml-stat-row">
                <div class="ml-stat-ico"><svg fill="none" stroke="#fbbf24" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <div class="ml-stat-num">{{ $totalAktif ?? 0 }}</div>
            </div>
            <div class="ml-stat-label">Sedang Dipinjam</div>
            <div class="ml-stat-sub">masa baca aktif</div>
        </div>
        <div class="ml-stat ml-s-teal">
            <div class="ml-stat-row">
                <div class="ml-stat-ico"><svg fill="none" stroke="#2dd4bf" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <div class="ml-stat-num">{{ $totalKembali ?? 0 }}</div>
            </div>
            <div class="ml-stat-label">Dikembalikan</div>
            <div class="ml-stat-sub">selesai & rapi</div>
        </div>
        <div class="ml-stat ml-s-rose">
            <div class="ml-stat-row">
                <div class="ml-stat-ico"><svg fill="none" stroke="#fb7185" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div>
                <div class="ml-stat-num" style="color:#fb7185">{{ $totalTerlambat ?? 0 }}</div>
            </div>
            <div class="ml-stat-label">Terlambat</div>
            <div class="ml-stat-sub" style="color:#fb718550">segera kembalikan</div>
        </div>
    </div>

    {{-- FILTER BAR --}}
    <div class="ml-filterbar ml-fade" style="animation-delay:0.12s">
        <div class="ml-search">
            <div class="ml-search-ico"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div>
            <input type="text" wire:model.debounce.300ms="search" placeholder="Cari judul atau penulis...">
        </div>
        <button wire:click="setFilter('semua')" class="ml-filter-chip {{ $filter === 'semua' ? 'active' : '' }}">Semua</button>
        <button wire:click="setFilter('dipinjam')" class="ml-filter-chip {{ $filter === 'dipinjam' ? 'active' : '' }}">Aktif</button>
        <button wire:click="setFilter('dikembalikan')" class="ml-filter-chip {{ $filter === 'dikembalikan' ? 'active' : '' }}">Kembali</button>
        <button wire:click="setFilter('terlambat')" class="ml-filter-chip {{ $filter === 'terlambat' ? 'active' : '' }}">Terlambat</button>
    </div>

    {{-- CARDS GRID --}}
    <div class="ml-grid ml-fade" style="animation-delay:0.16s">
        @forelse($loans as $loan)
            @php
                $isOverdue  = ($loan->status === 'dipinjam' && $loan->tanggal_kembali < now());
                $isActive   = $loan->status === 'dipinjam';
                $isDone     = $loan->status === 'dikembalikan';
                $daysLeft   = now()->diffInDays($loan->tanggal_kembali, false);
                $accentLine = $isOverdue ? 'linear-gradient(90deg,#fb7185,#f43f5e)'
                            : ($isActive  ? 'linear-gradient(90deg,#4f8ef7,#a78bfa)'
                            :               'linear-gradient(90deg,#2dd4bf,#4ade80)');
            @endphp

            <div class="ml-card {{ $isOverdue ? 'overdue' : '' }}">

                {{-- accent top bar --}}
                <div class="ml-card-accent" style="background:{{ $accentLine }}"></div>

                <div class="ml-card-body">
                    {{-- cover --}}
                    <div class="ml-cover">
                        @if($loan->book->cover ?? false)
                            <img src="{{ asset('storage/' . $loan->book->cover) }}" alt="{{ $loan->book->judul }}">
                        @else
                            <div class="ml-cover-placeholder">{{ $loan->book->judul ?? '—' }}</div>
                        @endif
                    </div>

                    {{-- info --}}
                    <div class="ml-card-info">
                        <div class="ml-card-title">{{ $loan->book->judul ?? 'Judul Buku' }}</div>
                        <div class="ml-card-author">{{ $loan->book->penulis ?? 'Penulis' }}</div>

                        <div class="ml-dates">
                            <div class="ml-date-row">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Pinjam: <span>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</span>
                            </div>
                            <div class="ml-date-row {{ $isOverdue ? 'late' : '' }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Kembali: <span>{{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- overdue warning --}}
                @if($isOverdue)
                    <div class="ml-overdue-bar">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Terlambat {{ abs($daysLeft) }} hari — segera kembalikan!
                    </div>
                @endif

                <div class="ml-card-footer">
                    {{-- status badge --}}
                    @if($isOverdue)
                        <span class="ml-badge ml-b-rose">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"/></svg>
                            Terlambat
                        </span>
                    @elseif($isActive)
                        <span class="ml-badge ml-b-amber">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"/></svg>
                            Dipinjam
                        </span>
                    @else
                        <span class="ml-badge ml-b-teal">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Dikembalikan
                        </span>
                    @endif

                    {{-- countdown / sisa hari --}}
                    @if($isActive && !$isOverdue)
                        <div class="ml-countdown {{ $daysLeft <= 3 ? 'warn' : '' }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $daysLeft > 0 ? 'Sisa '.$daysLeft.' hari' : 'Jatuh tempo hari ini' }}
                        </div>
                    @elseif($isDone)
                        <div class="ml-countdown">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                            Selesai
                        </div>
                    @endif

                    {{-- detail link --}}
                    <a href="{{ route('books.show', $loan->book->id) }}" class="ml-detail-btn">
                        Detail
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

            </div>
        @empty
            <div class="ml-empty">
                <div class="ml-empty-ico">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <h3>Belum ada peminjaman</h3>
                <p>Kamu belum pernah meminjam buku. Mulai perjalanan membacamu sekarang!</p>
                <a href="{{ route('allBooks') }}" class="ml-explore-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Jelajahi Katalog
                </a>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    @if($loans->hasPages())
        <div class="ml-pagination ml-fade" style="animation-delay:0.2s">
            {{ $loans->links() }}
        </div>
    @endif

    {{-- FOOTER --}}
    <div class="ml-footer ml-fade" style="animation-delay:0.24s">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        Perpustakaan Digital — Temukan ketenangan dalam setiap halaman
    </div>

</div>{{-- /ml-page --}}

</div>{{-- /ml-shell — ONE root element ✓ --}}