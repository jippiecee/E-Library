<div class="nd-shell">
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Outfit:wght@300;400;500;600&display=swap');

/* ─── RESET & TOKENS ─────────────────────────────────── */
.nd-shell, .nd-shell * { box-sizing: border-box; margin: 0; padding: 0; }
.nd-shell {
    --c-bg:          #060812;
    --c-surface:     rgba(255,255,255,0.04);
    --c-surface-h:   rgba(255,255,255,0.07);
    --c-border:      rgba(255,255,255,0.08);
    --c-border-h:    rgba(255,255,255,0.18);
    --c-blue:        #4f8ef7;
    --c-violet:      #a78bfa;
    --c-teal:        #2dd4bf;
    --c-rose:        #fb7185;
    --c-amber:       #fbbf24;
    --c-text:        #e8eaf6;
    --c-muted:       #6b7280;
    --c-dim:         #374151;
    --blur:          blur(20px) saturate(160%);
    --blur-lg:       blur(40px) saturate(180%);
    --r-sm:          14px;
    --r-md:          20px;
    --r-lg:          28px;
    --r-xl:          36px;
    --trans:         all 0.35s cubic-bezier(0.34, 1.4, 0.64, 1);
    --trans-fast:    all 0.2s ease;
    font-family: 'Outfit', sans-serif;
    background: var(--c-bg);
    color: var(--c-text);
    min-height: 100vh;
    overflow-x: hidden;
    position: relative;
}

/* ─── AMBIENT BACKGROUND ────────────────────────────── */
.nd-canvas {
    position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden;
}
.nd-orb {
    position: absolute; border-radius: 50%;
    filter: blur(80px); opacity: 0.25;
    animation: orb-drift 20s ease-in-out infinite alternate;
}
.nd-orb-1 {
    width: 600px; height: 600px;
    background: radial-gradient(circle, #4f8ef7 0%, transparent 70%);
    top: -200px; left: -150px;
    animation-duration: 22s;
}
.nd-orb-2 {
    width: 500px; height: 500px;
    background: radial-gradient(circle, #a78bfa 0%, transparent 70%);
    top: 40%; right: -180px;
    animation-duration: 18s; animation-delay: -5s;
}
.nd-orb-3 {
    width: 400px; height: 400px;
    background: radial-gradient(circle, #2dd4bf 0%, transparent 70%);
    bottom: -100px; left: 30%;
    animation-duration: 25s; animation-delay: -10s;
}
@keyframes orb-drift {
    0%   { transform: translate(0,0) scale(1); }
    33%  { transform: translate(40px,-30px) scale(1.05); }
    66%  { transform: translate(-20px,50px) scale(0.95); }
    100% { transform: translate(30px,20px) scale(1.02); }
}
.nd-stars {
    position: absolute; inset: 0;
    background-image:
        radial-gradient(1px 1px at 15%  12%, rgba(255,255,255,0.5) 0%, transparent 100%),
        radial-gradient(1px 1px at 72%  8%,  rgba(255,255,255,0.3) 0%, transparent 100%),
        radial-gradient(1.5px 1.5px at 40% 25%, rgba(255,255,255,0.4) 0%, transparent 100%),
        radial-gradient(1px 1px at 88%  35%, rgba(255,255,255,0.35) 0%, transparent 100%),
        radial-gradient(1px 1px at 25%  60%, rgba(255,255,255,0.25) 0%, transparent 100%),
        radial-gradient(1.5px 1.5px at 60% 75%, rgba(255,255,255,0.3) 0%, transparent 100%),
        radial-gradient(1px 1px at 10%  85%, rgba(255,255,255,0.2) 0%, transparent 100%),
        radial-gradient(1px 1px at 82%  90%, rgba(255,255,255,0.28) 0%, transparent 100%);
    animation: star-twinkle 8s ease-in-out infinite alternate;
}
@keyframes star-twinkle {
    0%   { opacity: 0.5; }
    50%  { opacity: 0.9; }
    100% { opacity: 0.6; }
}
.nd-noise {
    position: fixed; inset: 0; pointer-events: none; z-index: 1; opacity: 0.025;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size: 256px;
}

/* ─── LAYOUT ─────────────────────────────────────────── */
.nd-page {
    position: relative; z-index: 2;
    max-width: 1320px; margin: 0 auto;
    padding: 2.5rem 2rem 4rem;
}

/* ─── GLASS CARD ─────────────────────────────────────── */
.nd-glass {
    background: var(--c-surface);
    backdrop-filter: var(--blur);
    -webkit-backdrop-filter: var(--blur);
    border: 1px solid var(--c-border);
    border-radius: var(--r-lg);
    transition: var(--trans);
}
.nd-glass:hover {
    background: var(--c-surface-h);
    border-color: var(--c-border-h);
    box-shadow: 0 0 0 1px rgba(255,255,255,0.05), 0 24px 60px rgba(0,0,0,0.5);
}

/* ─── HEADER ─────────────────────────────────────────── */
.nd-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 2.5rem; flex-wrap: wrap; gap: 1.25rem;
}
.nd-brand { display: flex; align-items: center; gap: 1rem; }
.nd-logo-ring {
    width: 48px; height: 48px; border-radius: 16px;
    background: linear-gradient(135deg, #4f8ef7, #a78bfa);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 0 24px rgba(79,142,247,0.45), 0 0 60px rgba(167,139,250,0.2);
    flex-shrink: 0;
}
.nd-logo-ring svg { width: 24px; height: 24px; color: #fff; }
.nd-brand-text h1 {
    font-family: 'Syne', sans-serif; font-size: 1.6rem; font-weight: 800;
    background: linear-gradient(90deg, #e8eaf6, #a78bfa);
    -webkit-background-clip: text; background-clip: text; color: transparent; line-height: 1;
}
.nd-brand-text p { font-size: 0.78rem; color: var(--c-muted); margin-top: 3px; }
.nd-brand-text p span { color: #e8eaf6; font-weight: 500; }
.nd-topright { display: flex; align-items: center; gap: 0.75rem; }
.nd-time-chip {
    padding: 0.45rem 1rem;
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
    border-radius: 100px; font-size: 0.72rem; color: var(--c-muted);
    backdrop-filter: blur(12px); display: flex; align-items: center; gap: 6px;
}
.nd-avatar {
    width: 42px; height: 42px; border-radius: 14px;
    background: linear-gradient(135deg, var(--c-blue), var(--c-violet));
    display: flex; align-items: center; justify-content: center;
    font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem; color: #fff;
    box-shadow: 0 0 20px rgba(79,142,247,0.3); cursor: pointer; transition: var(--trans);
}
.nd-avatar:hover { transform: scale(1.08); box-shadow: 0 0 30px rgba(79,142,247,0.5); }

/* ─── HERO ───────────────────────────────────────────── */
.nd-hero {
    position: relative; overflow: hidden; border-radius: var(--r-xl);
    padding: 2.5rem 2.5rem; margin-bottom: 2rem;
    background: linear-gradient(135deg, rgba(79,142,247,0.15) 0%, rgba(167,139,250,0.12) 50%, rgba(45,212,191,0.08) 100%);
    border: 1px solid rgba(79,142,247,0.25); backdrop-filter: var(--blur);
}
.nd-hero::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(ellipse 60% 80% at 80% 50%, rgba(167,139,250,0.15) 0%, transparent 70%);
    pointer-events: none;
}
.nd-hero-grid { display: flex; align-items: center; justify-content: space-between; gap: 2rem; position: relative; z-index: 1; flex-wrap: wrap; }
.nd-hero-left h2 { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; line-height: 1.15; color: #fff; margin-bottom: 0.6rem; }
.nd-hero-left h2 em { font-style: normal; color: var(--c-violet); }
.nd-hero-left p { font-size: 0.9rem; color: rgba(232,234,246,0.65); max-width: 420px; line-height: 1.6; }
.nd-hero-badge {
    flex-shrink: 0; text-align: center;
    background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15);
    border-radius: var(--r-lg); padding: 1.25rem 2rem; backdrop-filter: blur(20px); min-width: 140px;
}
.nd-hero-badge-label { font-size: 0.68rem; color: rgba(167,139,250,0.8); text-transform: uppercase; letter-spacing: 0.1em; font-weight: 600; }
.nd-hero-badge-num { font-family: 'Syne', sans-serif; font-size: 3.5rem; font-weight: 800; color: #fff; line-height: 1; margin: 0.2rem 0; text-shadow: 0 0 40px rgba(167,139,250,0.6); }
.nd-hero-badge-sub { font-size: 0.7rem; color: rgba(167,139,250,0.65); }

/* ─── STATS ──────────────────────────────────────────── */
.nd-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 1rem; margin-bottom: 2rem; }
.nd-stat {
    padding: 1.4rem 1.4rem 1.25rem; border-radius: var(--r-lg);
    background: var(--c-surface); border: 1px solid var(--c-border);
    backdrop-filter: var(--blur); transition: var(--trans); cursor: default; position: relative; overflow: hidden;
}
.nd-stat::after {
    content: ''; position: absolute; inset: 0; background: var(--stat-glow, transparent);
    border-radius: inherit; opacity: 0; transition: opacity 0.35s ease; pointer-events: none;
}
.nd-stat:hover { transform: translateY(-5px); border-color: var(--stat-accent, rgba(255,255,255,0.15)); }
.nd-stat:hover::after { opacity: 1; }
.nd-stat:hover .nd-stat-icon { transform: scale(1.12); }
.nd-stat-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
.nd-stat-icon { width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; transition: var(--trans); background: var(--stat-icon-bg, rgba(79,142,247,0.15)); }
.nd-stat-icon svg { width: 22px; height: 22px; }
.nd-stat-num { font-family: 'Syne', sans-serif; font-size: 2.2rem; font-weight: 800; color: #fff; text-align: right; line-height: 1; }
.nd-stat-label { font-size: 0.8rem; font-weight: 500; color: var(--c-muted); }
.nd-stat-sub { font-size: 0.7rem; color: var(--c-dim); margin-top: 3px; }
.nd-stat-blue  { --stat-accent:rgba(79,142,247,0.35);  --stat-icon-bg:rgba(79,142,247,0.15);  --stat-glow:radial-gradient(ellipse 80% 60% at 50% 120%, rgba(79,142,247,0.1) 0%, transparent 70%); }
.nd-stat-amber { --stat-accent:rgba(251,191,36,0.35);  --stat-icon-bg:rgba(251,191,36,0.12);  --stat-glow:radial-gradient(ellipse 80% 60% at 50% 120%, rgba(251,191,36,0.1) 0%, transparent 70%); }
.nd-stat-teal  { --stat-accent:rgba(45,212,191,0.35);  --stat-icon-bg:rgba(45,212,191,0.12);  --stat-glow:radial-gradient(ellipse 80% 60% at 50% 120%, rgba(45,212,191,0.1) 0%, transparent 70%); }
.nd-stat-rose  { --stat-accent:rgba(251,113,133,0.35); --stat-icon-bg:rgba(251,113,133,0.12); --stat-glow:radial-gradient(ellipse 80% 60% at 50% 120%, rgba(251,113,133,0.1) 0%, transparent 70%); }

/* ─── QUICK ACTIONS ──────────────────────────────────── */
.nd-actions { display: grid; grid-template-columns: repeat(3,1fr); gap: 1rem; margin-bottom: 2rem; }
.nd-action {
    display: flex; align-items: center; gap: 1rem; padding: 1.1rem 1.25rem;
    background: var(--c-surface); border: 1px solid var(--c-border); border-radius: var(--r-md);
    backdrop-filter: var(--blur); text-decoration: none; color: var(--c-text);
    transition: var(--trans); position: relative; overflow: hidden;
}
.nd-action::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
    border-radius: 0 3px 3px 0; background: var(--action-accent, var(--c-blue));
    transform: scaleY(0); transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1); transform-origin: bottom;
}
.nd-action:hover { transform: translateX(4px); border-color: var(--c-border-h); background: var(--c-surface-h); }
.nd-action:hover::before { transform: scaleY(1); }
.nd-action:hover .nd-action-arrow { transform: translateX(4px); opacity: 1; }
.nd-action-ico { width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: var(--action-ico-bg, rgba(79,142,247,0.15)); }
.nd-action-ico svg { width: 18px; height: 18px; }
.nd-action-body { flex: 1; min-width: 0; }
.nd-action-body strong { display: block; font-size: 0.88rem; font-weight: 600; }
.nd-action-body span { font-size: 0.72rem; color: var(--c-muted); }
.nd-action-arrow { color: var(--c-muted); opacity: 0.4; transition: var(--trans-fast); }
.nd-action-arrow svg { width: 16px; height: 16px; }

/* ─── TWO-COL ────────────────────────────────────────── */
.nd-twocol { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.25rem; }

/* ─── PANEL ──────────────────────────────────────────── */
.nd-panel { background: var(--c-surface); border: 1px solid var(--c-border); border-radius: var(--r-lg); backdrop-filter: var(--blur); overflow: hidden; display: flex; flex-direction: column; }
.nd-panel-head { display: flex; align-items: center; justify-content: space-between; padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--c-border); background: rgba(255,255,255,0.02); flex-shrink: 0; }
.nd-panel-head-left { display: flex; align-items: center; gap: 0.75rem; }
.nd-panel-icon { width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.nd-panel-icon svg { width: 17px; height: 17px; }
.nd-panel-title { font-family: 'Syne', sans-serif; font-size: 0.92rem; font-weight: 700; }
.nd-panel-badge { font-size: 0.68rem; font-weight: 600; color: var(--c-muted); background: rgba(255,255,255,0.05); border: 1px solid var(--c-border); padding: 0.2rem 0.6rem; border-radius: 100px; }
.nd-panel-body { overflow-y: auto; flex: 1; }
.nd-panel-body::-webkit-scrollbar { width: 3px; }
.nd-panel-body::-webkit-scrollbar-track { background: transparent; }
.nd-panel-body::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
.nd-panel-footer { padding: 0.85rem 1.5rem; border-top: 1px solid var(--c-border); background: rgba(255,255,255,0.02); flex-shrink: 0; }
.nd-panel-footer a { font-size: 0.8rem; font-weight: 600; color: var(--c-blue); text-decoration: none; display: flex; align-items: center; gap: 5px; transition: gap 0.2s ease; }
.nd-panel-footer a:hover { gap: 9px; }
.nd-panel-footer a svg { width: 14px; height: 14px; }

/* ─── LOAN ITEM ──────────────────────────────────────── */
.nd-loan-item { padding: 1.1rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.2s ease; }
.nd-loan-item:last-child { border-bottom: none; }
.nd-loan-item:hover { background: rgba(255,255,255,0.03); }
.nd-loan-item.overdue { background: rgba(251,113,133,0.05); }
.nd-loan-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.6rem; }
.nd-loan-info strong { display: block; font-size: 0.875rem; font-weight: 600; color: #e8eaf6; line-height: 1.3; }
.nd-loan-info small { font-size: 0.72rem; color: var(--c-muted); }
.nd-loan-dates { display: flex; gap: 1rem; flex-wrap: wrap; }
.nd-loan-date { display: flex; align-items: center; gap: 5px; font-size: 0.72rem; color: var(--c-muted); }
.nd-loan-date svg { width: 12px; height: 12px; }

/* ─── BADGES ─────────────────────────────────────────── */
.nd-badge { display: inline-flex; align-items: center; gap: 4px; padding: 0.2rem 0.6rem; border-radius: 100px; font-size: 0.68rem; font-weight: 700; flex-shrink: 0; }
.nd-badge-rose   { background: rgba(251,113,133,0.15); color: #fb7185; border: 1px solid rgba(251,113,133,0.2); }
.nd-badge-amber  { background: rgba(251,191,36,0.12);  color: #fbbf24; border: 1px solid rgba(251,191,36,0.2); }
.nd-badge-teal   { background: rgba(45,212,191,0.12);  color: #2dd4bf; border: 1px solid rgba(45,212,191,0.2); }
.nd-badge-violet { background: rgba(167,139,250,0.12); color: #a78bfa; border: 1px solid rgba(167,139,250,0.2); }
.nd-badge svg    { width: 10px; height: 10px; }

/* ─── RECO ITEM ──────────────────────────────────────── */
.nd-reco-item { padding: 1.1rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.04); display: flex; align-items: center; gap: 1rem; transition: background 0.2s ease; }
.nd-reco-item:last-child { border-bottom: none; }
.nd-reco-item:hover { background: rgba(255,255,255,0.03); }
.nd-reco-info { flex: 1; min-width: 0; }
.nd-reco-info strong { display: block; font-size: 0.875rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nd-reco-info small { font-size: 0.72rem; color: var(--c-muted); }
.nd-reco-meta { display: flex; align-items: center; gap: 0.5rem; margin-top: 4px; }
.nd-reco-btn { flex-shrink: 0; padding: 0.4rem 1rem; background: linear-gradient(135deg, var(--c-blue), var(--c-violet)); border: none; border-radius: 100px; font-size: 0.72rem; font-weight: 700; color: #fff; cursor: pointer; transition: var(--trans); box-shadow: 0 4px 15px rgba(79,142,247,0.2); }
.nd-reco-btn:hover { transform: scale(1.06); box-shadow: 0 6px 20px rgba(79,142,247,0.4); }
.nd-reco-btn:disabled { opacity: 0.4; cursor: not-allowed; transform: none; }

/* ─── TABLE ──────────────────────────────────────────── */
.nd-table-wrap { overflow-x: auto; }
.nd-table-wrap::-webkit-scrollbar { height: 3px; }
.nd-table-wrap::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 10px; }
.nd-table { width: 100%; border-collapse: collapse; }
.nd-table thead tr { border-bottom: 1px solid var(--c-border); background: rgba(255,255,255,0.02); }
.nd-table th { padding: 0.75rem 1.25rem; text-align: left; font-size: 0.68rem; font-weight: 700; color: var(--c-muted); text-transform: uppercase; letter-spacing: 0.08em; white-space: nowrap; }
.nd-table td { padding: 1rem 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 0.82rem; }
.nd-table tbody tr { transition: background 0.2s ease; }
.nd-table tbody tr:last-child td { border-bottom: none; }
.nd-table tbody tr:hover td { background: rgba(255,255,255,0.025); }
.nd-table tbody tr.overdue td:first-child { border-left: 2px solid var(--c-rose); }
.nd-td-book strong { display: block; font-weight: 600; color: #e8eaf6; }
.nd-td-book small  { font-size: 0.7rem; color: var(--c-muted); }
.nd-td-date { color: var(--c-muted); white-space: nowrap; }
.nd-td-date.late { color: var(--c-rose); font-weight: 600; }

/* ─── EMPTY STATES ───────────────────────────────────── */
.nd-empty { padding: 3.5rem 2rem; text-align: center; }
.nd-empty-icon { width: 60px; height: 60px; margin: 0 auto 1.25rem; background: rgba(255,255,255,0.04); border: 1px solid var(--c-border); border-radius: 20px; display: flex; align-items: center; justify-content: center; }
.nd-empty-icon svg { width: 26px; height: 26px; color: var(--c-dim); }
.nd-empty h4 { font-family: 'Syne', sans-serif; font-size: 0.95rem; font-weight: 700; margin-bottom: 0.4rem; }
.nd-empty p { font-size: 0.78rem; color: var(--c-muted); max-width: 240px; margin: 0 auto 1rem; line-height: 1.5; }
.nd-empty a { display: inline-flex; align-items: center; gap: 5px; font-size: 0.8rem; font-weight: 700; color: var(--c-blue); text-decoration: none; transition: gap 0.2s ease; }
.nd-empty a:hover { gap: 9px; }
.nd-empty a svg { width: 14px; height: 14px; }

/* ─── FOOTER ─────────────────────────────────────────── */
.nd-footer { margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.05); text-align: center; font-size: 0.72rem; color: var(--c-dim); display: flex; align-items: center; justify-content: center; gap: 6px; }
.nd-footer svg { width: 14px; height: 14px; color: var(--c-blue); }

/* ─── ENTRANCE ANIMATIONS ────────────────────────────── */
.nd-fade-up { opacity: 0; transform: translateY(20px); animation: fade-up 0.6s cubic-bezier(0.34,1.2,0.64,1) forwards; }
@keyframes fade-up { to { opacity: 1; transform: translateY(0); } }

/* ─── RESPONSIVE ─────────────────────────────────────── */
@media (max-width: 1100px) { .nd-stats { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 860px)  { .nd-twocol { grid-template-columns: 1fr; } .nd-actions { grid-template-columns: 1fr; } }
@media (max-width: 640px)  { .nd-page { padding: 1.25rem 1rem 3rem; } .nd-hero { padding: 1.5rem; } .nd-hero-left h2 { font-size: 1.5rem; } .nd-hero-badge-num { font-size: 2.5rem; } }
</style>

{{-- AMBIENT --}}
<div class="nd-canvas">
    <div class="nd-stars"></div>
    <div class="nd-orb nd-orb-1"></div>
    <div class="nd-orb nd-orb-2"></div>
    <div class="nd-orb nd-orb-3"></div>
</div>
<div class="nd-noise"></div>

<div class="nd-page">

    {{-- HEADER --}}
    <header class="nd-header nd-fade-up" style="animation-delay:0.04s">
        <div class="nd-brand">
            <div class="nd-logo-ring">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            </div>
            <div class="nd-brand-text">
                <h1>Dashboard</h1>
                <p>Selamat datang, <span>{{ auth()->user()->name ?? 'Pembaca' }}</span> ✦</p>
            </div>
        </div>
        <div class="nd-topright">
            <div class="nd-time-chip">
                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"/></svg>
                <span id="nd-clock">--:--</span>
            </div>
            <div class="nd-avatar">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</div>
        </div>
    </header>

    {{-- HERO --}}
    <div class="nd-hero nd-fade-up" style="animation-delay:0.08s">
        <div class="nd-hero-grid">
            <div class="nd-hero-left">
                <h2>Halo, <em>{{ auth()->user()->name ?? 'Pembaca Malam' }}</em> 🌙</h2>
                <p>Temukan ketenangan dalam setiap halaman. Baca, belajar, dan berimajinasi malam ini.</p>
            </div>
            <div class="nd-hero-badge">
                <div class="nd-hero-badge-label">Sedang Dipinjam</div>
                <div class="nd-hero-badge-num">{{ $bukuDipinjam ?? 3 }}</div>
                <div class="nd-hero-badge-sub">buku aktif</div>
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="nd-stats nd-fade-up" style="animation-delay:0.12s">
        <div class="nd-stat nd-stat-blue">
            <div class="nd-stat-top">
                <div class="nd-stat-icon"><svg fill="none" stroke="#4f8ef7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div>
                <div class="nd-stat-num">{{ $totalPeminjaman ?? 24 }}</div>
            </div>
            <div class="nd-stat-label">Total Peminjaman</div>
            <div class="nd-stat-sub">sepanjang waktu</div>
        </div>
        <div class="nd-stat nd-stat-amber">
            <div class="nd-stat-top">
                <div class="nd-stat-icon"><svg fill="none" stroke="#fbbf24" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <div class="nd-stat-num">{{ $bukuDipinjam ?? 3 }}</div>
            </div>
            <div class="nd-stat-label">Sedang Dipinjam</div>
            <div class="nd-stat-sub">masa baca aktif</div>
        </div>
        <div class="nd-stat nd-stat-teal">
            <div class="nd-stat-top">
                <div class="nd-stat-icon"><svg fill="none" stroke="#2dd4bf" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <div class="nd-stat-num">{{ $bukuDikembalikan ?? 18 }}</div>
            </div>
            <div class="nd-stat-label">Dikembalikan</div>
            <div class="nd-stat-sub">selesai & rapi</div>
        </div>
        <div class="nd-stat nd-stat-rose">
            <div class="nd-stat-top">
                <div class="nd-stat-icon"><svg fill="none" stroke="#fb7185" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></div>
                <div class="nd-stat-num" style="color:#fb7185">{{ $bukuTerlambat ?? 1 }}</div>
            </div>
            <div class="nd-stat-label">Terlambat</div>
            <div class="nd-stat-sub" style="color:#fb718560">segera kembalikan</div>
        </div>
    </div>

    {{-- QUICK ACTIONS --}}
    <div class="nd-actions nd-fade-up" style="animation-delay:0.16s">
        <a href="{{ route('books') }}" class="nd-action" style="--action-accent:var(--c-blue);--action-ico-bg:rgba(79,142,247,0.12)">
            <div class="nd-action-ico"><svg fill="none" stroke="#4f8ef7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></div>
            <div class="nd-action-body"><strong>Cari Buku</strong><span>Jelajahi koleksi & favorit</span></div>
            <div class="nd-action-arrow"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></div>
        </a>
        <a href="{{ route('my-loans') }}" class="nd-action" style="--action-accent:var(--c-violet);--action-ico-bg:rgba(167,139,250,0.12)">
            <div class="nd-action-ico"><svg fill="none" stroke="#a78bfa" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <div class="nd-action-body"><strong>Peminjaman Saya</strong><span>Riwayat & status buku</span></div>
            <div class="nd-action-arrow"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></div>
        </a>
        <a href="{{ route('profile') }}" class="nd-action" style="--action-accent:var(--c-teal);--action-ico-bg:rgba(45,212,191,0.12)">
            <div class="nd-action-ico"><svg fill="none" stroke="#2dd4bf" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
            <div class="nd-action-body"><strong>Profil Saya</strong><span>Kelola akun & preferensi</span></div>
            <div class="nd-action-arrow"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></div>
        </a>
    </div>

    {{-- TWO-COL --}}
    <div class="nd-twocol nd-fade-up" style="animation-delay:0.2s">

        {{-- Sedang Dipinjam --}}
        <div class="nd-panel">
            <div class="nd-panel-head">
                <div class="nd-panel-head-left">
                    <div class="nd-panel-icon" style="background:rgba(251,191,36,0.12)"><svg fill="none" stroke="#fbbf24" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/></svg></div>
                    <span class="nd-panel-title">Sedang Dipinjam</span>
                </div>
                <span class="nd-panel-badge">{{ $activeLoans->count() ?? 0 }} buku</span>
            </div>
            <div class="nd-panel-body" style="max-height:340px">
                @forelse($activeLoans ?? [] as $loan)
                    @php $isOverdue = $loan->tanggal_kembali < now(); $daysLeft = now()->diffInDays($loan->tanggal_kembali, false); @endphp
                    <div class="nd-loan-item {{ $isOverdue ? 'overdue' : '' }}">
                        <div class="nd-loan-top">
                            <div class="nd-loan-info">
                                <strong>{{ $loan->book->judul ?? 'Bumi Manusia' }}</strong>
                                <small>{{ $loan->book->penulis ?? 'Pramoedya Ananta Toer' }}</small>
                            </div>
                            @if($isOverdue)
                                <span class="nd-badge nd-badge-rose"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"/></svg>Terlambat</span>
                            @elseif($daysLeft <= 3 && $daysLeft > 0)
                                <span class="nd-badge nd-badge-amber"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/></svg>{{ $daysLeft }}h lagi</span>
                            @endif
                        </div>
                        <div class="nd-loan-dates">
                            <div class="nd-loan-date"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>Pinjam: {{ $loan->tanggal_pinjam->format('d/m/Y') }}</div>
                            <div class="nd-loan-date" style="{{ $isOverdue ? 'color:#fb7185' : '' }}"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581"/></svg>Kembali: {{ $loan->tanggal_kembali->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="nd-empty">
                        <div class="nd-empty-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13"/></svg></div>
                        <h4>Tidak ada pinjaman aktif</h4>
                        <p>Belum ada buku yang sedang dipinjam saat ini.</p>
                        <a href="{{ route('books') }}">Cari buku <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a>
                    </div>
                @endforelse
            </div>
            @if(($activeLoans->count() ?? 0) > 0)
                <div class="nd-panel-footer"><a href="{{ route('my-loans') }}">Lihat semua <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a></div>
            @endif
        </div>

        {{-- Rekomendasi --}}
        <div class="nd-panel">
            <div class="nd-panel-head">
                <div class="nd-panel-head-left">
                    <div class="nd-panel-icon" style="background:rgba(167,139,250,0.12)"><svg fill="none" stroke="#a78bfa" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg></div>
                    <span class="nd-panel-title">Rekomendasi Untuk Anda</span>
                </div>
            </div>
            <div class="nd-panel-body" style="max-height:340px">
                @forelse($recommendedBooks ?? [] as $book)
                    <div class="nd-reco-item">
                        <div class="nd-reco-info">
                            <strong>{{ $book->judul ?? 'Laskar Pelangi' }}</strong>
                            <small>{{ $book->penulis ?? 'Andrea Hirata' }}</small>
                            <div class="nd-reco-meta">
                                @if($book->kategori ?? false)<span class="nd-badge nd-badge-violet" style="font-size:0.62rem">{{ $book->kategori }}</span>@endif
                                <span style="font-size:0.68rem;color:var(--c-muted)">Stok: {{ $book->stok ?? 5 }}</span>
                            </div>
                        </div>
                        <button class="nd-reco-btn" {{ ($book->stok ?? 1) <= 0 ? 'disabled' : '' }}>{{ ($book->stok ?? 1) > 0 ? 'Pinjam' : 'Habis' }}</button>
                    </div>
                @empty
                    <div class="nd-empty">
                        <div class="nd-empty-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674"/></svg></div>
                        <h4>Belum ada rekomendasi</h4>
                        <p>Pinjam buku untuk mendapatkan saran personal.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>{{-- /twocol --}}

    {{-- HISTORY TABLE --}}
    <div class="nd-panel nd-fade-up" style="animation-delay:0.24s">
        <div class="nd-panel-head">
            <div class="nd-panel-head-left">
                <div class="nd-panel-icon" style="background:rgba(255,255,255,0.05)"><svg fill="none" stroke="var(--c-muted)" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg></div>
                <span class="nd-panel-title">Riwayat Peminjaman</span>
            </div>
            <span class="nd-panel-badge">5 terakhir</span>
        </div>
        <div class="nd-table-wrap">
            <table class="nd-table">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Penulis</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatPeminjaman ?? [] as $loan)
                        @php $isOverdue = ($loan->status == 'dipinjam' && $loan->tanggal_kembali < now()); @endphp
                        <tr class="{{ $isOverdue ? 'overdue' : '' }}">
                            <td class="nd-td-book"><strong>{{ $loan->book->judul ?? 'Negeri 5 Menara' }}</strong><small>{{ $loan->book->penulis ?? 'A. Fuadi' }}</small></td>
                            <td class="nd-td-date">{{ $loan->book->penulis ?? 'A. Fuadi' }}</td>
                            <td class="nd-td-date">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td class="nd-td-date {{ $isOverdue ? 'late' : '' }}">{{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y') }}</td>
                            <td>
                                @if($loan->status == 'dipinjam')
                                    <span class="nd-badge {{ $isOverdue ? 'nd-badge-rose' : 'nd-badge-amber' }}"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="10" height="10"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"/></svg>{{ $isOverdue ? 'Terlambat' : 'Dipinjam' }}</span>
                                @else
                                    <span class="nd-badge nd-badge-teal"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="10" height="10"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Kembali</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">
                            <div class="nd-empty">
                                <div class="nd-empty-icon"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg></div>
                                <h4>Belum ada riwayat</h4>
                                <p>Pinjam buku pertamamu dan mulai perjalanan membaca.</p>
                                <a href="{{ route('books') }}">Mulai sekarang <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a>
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(($riwayatPeminjaman->count() ?? 0) > 0)
            <div class="nd-panel-footer"><a href="{{ route('my-loans') }}">Lihat semua riwayat <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a></div>
        @endif
    </div>

    {{-- FOOTER --}}
    <div class="nd-footer nd-fade-up" style="animation-delay:0.28s">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        Perpustakaan Digital — Temukan ketenangan dalam setiap halaman
    </div>

</div>{{-- /nd-page --}}

<script>
(function(){
    function tick(){
        var el = document.getElementById('nd-clock');
        if(!el) return;
        var n = new Date();
        var pad = function(x){ return String(x).padStart(2,'0'); };
        el.textContent = pad(n.getHours())+':'+pad(n.getMinutes())+':'+pad(n.getSeconds())+' WIB';
    }
    tick(); setInterval(tick, 1000);
})();
</script>

</div>{{-- /nd-shell — ONE root element ✓ --}}