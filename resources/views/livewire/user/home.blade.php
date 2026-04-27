<div class="elibrary-root">

{{-- ============ CUSTOM CSS ============ --}}
<style>
@import url('https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,700;0,9..144,900;1,9..144,400&family=DM+Sans:wght@300;400;500;600&display=swap');

:root {
  --bg-base: #0a0b10;
  --bg-card: #12141c;
  --bg-elevated: #1a1d28;
  --bg-glass: rgba(255,255,255,0.04);
  --border: rgba(255,255,255,0.07);
  --border-hover: rgba(255,255,255,0.15);
  /* DIUBAH KE UNGU */
  --accent: #a855f7;
  --accent-dim: rgba(168,85,247,0.15);
  --accent2: #c084fc;
  --accent2-dim: rgba(192,132,252,0.12);
  --text-primary: #f0f0f5;
  --text-secondary: #8b8fa8;
  --text-muted: #4b4f65;
  --gold: #f59e0b;
  --radius: 16px;
  --radius-sm: 10px;
}

.elibrary-root {
  background: var(--bg-base);
  font-family: 'DM Sans', sans-serif;
  color: var(--text-primary);
  min-height: 100vh;
  overflow-x: hidden;
}

/* ---- NOISE TEXTURE OVERLAY ---- */
.elibrary-root::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
  pointer-events: none;
  z-index: 0;
  opacity: 0.4;
}

/* ---- HERO ---- */
.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  overflow: hidden;
  padding: 6rem 2rem 4rem;
}

.hero-glow-1 {
  position: absolute;
  width: 600px; height: 600px;
  background: radial-gradient(circle, rgba(168,85,247,0.12) 0%, transparent 70%);
  top: -100px; left: -100px;
  pointer-events: none;
}

.hero-glow-2 {
  position: absolute;
  width: 500px; height: 500px;
  background: radial-gradient(circle, rgba(192,132,252,0.1) 0%, transparent 70%);
  bottom: -50px; right: 10%;
  pointer-events: none;
}

.hero-inner {
  max-width: 1280px;
  margin: 0 auto;
  width: 100%;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 4rem;
  align-items: center;
  position: relative;
  z-index: 1;
}

.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: var(--accent-dim);
  border: 1px solid rgba(168,85,247,0.25);
  color: var(--accent);
  font-size: 0.75rem;
  font-weight: 500;
  padding: 6px 14px;
  border-radius: 100px;
  margin-bottom: 1.5rem;
  letter-spacing: 0.03em;
}

.badge-dot {
  width: 6px; height: 6px;
  background: var(--accent);
  border-radius: 50%;
  animation: pulse-dot 2s infinite;
}

@keyframes pulse-dot {
  0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 0 0 rgba(168,85,247,0.4); }
  50% { opacity: 0.8; transform: scale(1.1); box-shadow: 0 0 0 5px rgba(168,85,247,0); }
}

.hero-title {
  font-family: 'Fraunces', serif;
  font-size: clamp(3rem, 5.5vw, 5.5rem);
  font-weight: 900;
  line-height: 1.0;
  letter-spacing: -0.03em;
  margin-bottom: 1.5rem;
}

/* TEKS "dunia" tetap warna aksen ungu, "membaca" warna accent2 */
.hero-title em {
  font-style: italic;
  font-weight: 300;
  color: var(--accent);
}

.hero-title .word-alt {
  color: var(--accent2);
}

.hero-desc {
  font-size: 1.05rem;
  color: var(--text-secondary);
  line-height: 1.75;
  max-width: 480px;
  margin-bottom: 2.5rem;
  font-weight: 300;
}

.hero-actions {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: var(--accent);
  color: #0a0b10;
  padding: 14px 28px;
  border-radius: 100px;
  font-weight: 600;
  font-size: 0.9rem;
  text-decoration: none;
  transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  box-shadow: 0 0 30px rgba(168,85,247,0.25);
}

.btn-primary:hover {
  transform: translateY(-2px) scale(1.03);
  box-shadow: 0 0 50px rgba(168,85,247,0.4);
}

.btn-secondary {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: var(--bg-glass);
  border: 1px solid var(--border-hover);
  color: var(--text-primary);
  padding: 14px 28px;
  border-radius: 100px;
  font-weight: 500;
  font-size: 0.9rem;
  text-decoration: none;
  transition: all 0.25s ease;
  backdrop-filter: blur(10px);
}

.btn-secondary:hover {
  background: rgba(255,255,255,0.08);
  border-color: rgba(255,255,255,0.25);
  transform: translateY(-2px);
}

/* ---- STATS ROW ---- */
.hero-stats {
  display: flex;
  gap: 2.5rem;
  margin-top: 3rem;
  padding-top: 2rem;
  border-top: 1px solid var(--border);
}

.stat-item .stat-num {
  font-family: 'Fraunces', serif;
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--text-primary);
  line-height: 1;
}

.stat-item .stat-num span {
  color: var(--accent);
}

.stat-item .stat-label {
  font-size: 0.75rem;
  color: var(--text-muted);
  margin-top: 4px;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}

/* ---- FLOATING BOOKS SCENE (WARNA BUKU TETAP ASLI, TIDAK DIUBAH) ---- */
.books-scene {
  position: relative;
  height: 520px;
  perspective: 1200px;
}

.floating-book {
  position: absolute;
  border-radius: 4px 12px 12px 4px;
  box-shadow: 
    -4px 0 8px rgba(0,0,0,0.5),
    0 20px 60px rgba(0,0,0,0.6),
    inset -3px 0 6px rgba(0,0,0,0.3);
  cursor: pointer;
  transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  transform-style: preserve-3d;
  will-change: transform;
}

.floating-book::before {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 6px;
  background: rgba(0,0,0,0.4);
  border-radius: 4px 0 0 4px;
}

.floating-book::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, transparent 60%);
  border-radius: inherit;
  pointer-events: none;
}

.floating-book:hover {
  transform: translateY(-20px) rotateY(-15deg) scale(1.05) !important;
  z-index: 10 !important;
  /* HOVER GLOW TETAP PAKAI UNGU */
  box-shadow: 
    -8px 0 16px rgba(0,0,0,0.6),
    0 40px 80px rgba(0,0,0,0.7),
    0 0 40px rgba(168,85,247,0.15);
}

/* WARNA BUKU TETAP ASLI (TIDAK DIUBAH KE UNGU) */
.book-1 { 
  width: 90px; height: 140px;
  background: linear-gradient(160deg, #1e3a5f, #0f2540);
  top: 60px; left: 40px;
  animation: float1 6s ease-in-out infinite;
  transform: rotateY(-10deg) rotateX(5deg);
  z-index: 5;
}

.book-2 { 
  width: 110px; height: 165px;
  background: linear-gradient(160deg, #4a1942, #2d0f28);
  top: 30px; left: 160px;
  animation: float2 7s ease-in-out infinite 0.5s;
  transform: rotateY(-8deg) rotateX(3deg);
  z-index: 6;
}

.book-3 {
  width: 85px; height: 130px;
  background: linear-gradient(160deg, #1a3a2a, #0d2118);
  top: 80px; left: 290px;
  animation: float3 5.5s ease-in-out infinite 1s;
  transform: rotateY(-12deg) rotateX(4deg);
  z-index: 4;
}

.book-4 {
  width: 120px; height: 180px;
  background: linear-gradient(160deg, #3d1f00, #1f0f00);
  top: 20px; left: 390px;
  animation: float1 8s ease-in-out infinite 1.5s;
  transform: rotateY(-9deg) rotateX(6deg);
  z-index: 7;
}

.book-5 {
  width: 95px; height: 150px;
  background: linear-gradient(160deg, #0f1f3d, #070f1f);
  top: 180px; left: 80px;
  animation: float2 6.5s ease-in-out infinite 2s;
  transform: rotateY(-11deg) rotateX(3deg);
  z-index: 3;
}

.book-6 {
  width: 100px; height: 155px;
  background: linear-gradient(160deg, #2d1f00, #1a1200);
  top: 200px; left: 200px;
  animation: float3 7.5s ease-in-out infinite 0.8s;
  transform: rotateY(-10deg) rotateX(5deg);
  z-index: 8;
}

.book-7 {
  width: 80px; height: 125px;
  background: linear-gradient(160deg, #1f0d2d, #0d061a);
  top: 220px; left: 320px;
  animation: float1 6s ease-in-out infinite 2.5s;
  transform: rotateY(-13deg) rotateX(4deg);
  z-index: 5;
}

.book-8 {
  width: 115px; height: 170px;
  background: linear-gradient(160deg, #1a2a1a, #0a150a);
  top: 190px; left: 420px;
  animation: float2 7s ease-in-out infinite 1.2s;
  transform: rotateY(-8deg) rotateX(6deg);
  z-index: 6;
}

.book-9 {
  width: 88px; height: 138px;
  background: linear-gradient(160deg, #2a1a00, #150d00);
  top: 340px; left: 120px;
  animation: float3 5.8s ease-in-out infinite 0.3s;
  transform: rotateY(-11deg) rotateX(3deg);
  z-index: 4;
}

.book-10 {
  width: 105px; height: 160px;
  background: linear-gradient(160deg, #001a3a, #000d1f);
  top: 350px; left: 260px;
  animation: float1 6.8s ease-in-out infinite 1.8s;
  transform: rotateY(-9deg) rotateX(5deg);
  z-index: 7;
}

.book-11 {
  width: 78px; height: 120px;
  background: linear-gradient(160deg, #3a0f1a, #1f070d);
  top: 360px; left: 380px;
  animation: float2 7.2s ease-in-out infinite 0.6s;
  transform: rotateY(-14deg) rotateX(4deg);
  z-index: 3;
}

/* Book cover art */
.book-cover-art {
  position: absolute;
  inset: 8px 8px 8px 12px;
  border-radius: 3px 8px 8px 3px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 8px;
  gap: 4px;
}

.book-cover-title {
  font-size: 0.55rem;
  font-weight: 700;
  color: rgba(255,255,255,0.8);
  text-align: center;
  line-height: 1.3;
  letter-spacing: 0.05em;
}

.book-cover-author {
  font-size: 0.45rem;
  color: rgba(255,255,255,0.4);
  text-align: center;
}

.book-cover-deco {
  width: 30px; height: 2px;
  background: rgba(255,255,255,0.2);
  border-radius: 2px;
  margin: 2px 0;
}

/* Shadow under books - GLOW UNGU TAPI TIDAK MERUBAH WARNA BUKU */
.book-shadow {
  position: absolute;
  bottom: 20px;
  left: 0; right: 0;
  height: 80px;
  background: radial-gradient(ellipse at center bottom, rgba(168,85,247,0.08) 0%, transparent 70%);
  pointer-events: none;
}

/* Orbiting particle - UNGU */
.orbit-ring {
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  width: 420px; height: 420px;
  border: 1px dashed rgba(255,255,255,0.04);
  border-radius: 50%;
  pointer-events: none;
  animation: spin 30s linear infinite;
}

.orbit-dot {
  position: absolute;
  width: 5px; height: 5px;
  background: var(--accent);
  border-radius: 50%;
  top: -2.5px; left: calc(50% - 2.5px);
  box-shadow: 0 0 8px var(--accent);
}

@keyframes spin { to { transform: translate(-50%, -50%) rotate(360deg); } }

@keyframes float1 {
  0%, 100% { transform: translateY(0px) rotateY(-10deg) rotateX(5deg); }
  50% { transform: translateY(-18px) rotateY(-10deg) rotateX(5deg); }
}
@keyframes float2 {
  0%, 100% { transform: translateY(0px) rotateY(-8deg) rotateX(3deg); }
  50% { transform: translateY(-24px) rotateY(-8deg) rotateX(3deg); }
}
@keyframes float3 {
  0%, 100% { transform: translateY(0px) rotateY(-12deg) rotateX(4deg); }
  50% { transform: translateY(-14px) rotateY(-12deg) rotateX(4deg); }
}

/* ---- SECTION BASE ---- */
.section-container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 2rem;
}

/* ---- SECTION LABEL (UNGU) ---- */
.section-label {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.7rem;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--accent);
  margin-bottom: 0.75rem;
}

.section-label::before {
  content: '';
  display: block;
  width: 16px; height: 2px;
  background: var(--accent);
  border-radius: 2px;
}

.section-title {
  font-family: 'Fraunces', serif;
  font-size: clamp(1.8rem, 3vw, 2.5rem);
  font-weight: 700;
  letter-spacing: -0.02em;
  line-height: 1.1;
  color: var(--text-primary);
}

.section-subtitle {
  font-size: 0.9rem;
  color: var(--text-secondary);
  margin-top: 0.5rem;
  font-weight: 300;
}

/* ---- DIVIDER ---- */
.divider-line {
  border: none;
  border-top: 1px solid var(--border);
  margin: 0;
}

/* ---- LATEST BOOKS ---- */
.books-section {
  padding: 5rem 0;
  position: relative;
  z-index: 1;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 2.5rem;
}

.see-all-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 0.8rem;
  font-weight: 500;
  color: var(--accent);
  text-decoration: none;
  transition: gap 0.2s ease;
  border: 1px solid rgba(168,85,247,0.2);
  padding: 6px 14px;
  border-radius: 100px;
}

.see-all-link:hover { gap: 10px; background: var(--accent-dim); }

/* Book grid cards */
.book-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 1.5rem;
}

@media (max-width: 1100px) { .book-grid { grid-template-columns: repeat(4, 1fr); } }
@media (max-width: 700px) { .book-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 480px) { .book-grid { grid-template-columns: repeat(2, 1fr); } }

.book-card {
  cursor: pointer;
  position: relative;
}

.book-card-cover {
  position: relative;
  aspect-ratio: 2/3;
  border-radius: var(--radius-sm);
  overflow: hidden;
  background: var(--bg-elevated);
  margin-bottom: 0.75rem;
  transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
  box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}

.book-card:hover .book-card-cover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 20px 48px rgba(0,0,0,0.6), 0 0 20px rgba(168,85,247,0.1);
}

.book-card-cover img {
  width: 100%; height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.book-card:hover .book-card-cover img { transform: scale(1.07); }

/* Cover placeholder */
.book-placeholder {
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 1rem;
  text-align: center;
}

.placeholder-inner {
  width: 100%; height: 100%;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.placeholder-lines {
  display: flex;
  flex-direction: column;
  gap: 4px;
  width: 70%;
}

.placeholder-line {
  height: 3px;
  background: rgba(255,255,255,0.12);
  border-radius: 2px;
}

.placeholder-line:nth-child(2) { width: 80%; }
.placeholder-line:nth-child(3) { width: 60%; }

.placeholder-title {
  font-size: 0.65rem;
  font-weight: 600;
  color: rgba(255,255,255,0.5);
  line-height: 1.4;
  text-align: center;
}

.book-badge {
  position: absolute;
  top: 8px;
  right: 8px;
  background: #f59e0b;
  color: #000;
  font-size: 0.6rem;
  font-weight: 700;
  padding: 3px 8px;
  border-radius: 100px;
  letter-spacing: 0.05em;
}

.book-card-title {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--text-primary);
  line-height: 1.3;
  margin-bottom: 2px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  transition: color 0.2s;
}

.book-card:hover .book-card-title { color: var(--accent); }

.book-card-author {
  font-size: 0.72rem;
  color: var(--text-muted);
}

.book-rating {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-top: 4px;
}

.star-icon { color: #f59e0b; font-size: 0.65rem; }

.rating-num {
  font-size: 0.7rem;
  color: var(--text-secondary);
  font-weight: 500;
}

/* ---- CATEGORIES (UNGU) ---- */
.categories-section {
  padding: 5rem 0;
  background: var(--bg-card);
  position: relative;
  overflow: hidden;
}

.categories-section::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--border-hover), transparent);
}

.categories-section::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--border-hover), transparent);
}

.category-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 1rem;
  margin-top: 2.5rem;
}

@media (max-width: 1100px) { .category-grid { grid-template-columns: repeat(4, 1fr); } }
@media (max-width: 700px) { .category-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 480px) { .category-grid { grid-template-columns: repeat(2, 1fr); } }

.category-card {
  background: var(--bg-elevated);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1.25rem 1rem;
  text-align: center;
  text-decoration: none;
  display: block;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.category-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at 50% 0%, rgba(168,85,247,0.08) 0%, transparent 70%);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.category-card:hover {
  border-color: rgba(168,85,247,0.3);
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(0,0,0,0.4);
}

.category-card:hover::before { opacity: 1; }

.cat-icon-wrap {
  width: 48px; height: 48px;
  margin: 0 auto 0.75rem;
  background: var(--accent-dim);
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.category-card:hover .cat-icon-wrap { transform: scale(1.15) rotate(-5deg); }

.cat-icon-wrap svg { color: var(--accent); }

.cat-name {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--text-primary);
}

.cat-count {
  font-size: 0.7rem;
  color: var(--text-muted);
  margin-top: 2px;
}

/* ---- POPULAR BOOKS (UNGU) ---- */
.popular-section {
  padding: 5rem 0;
  position: relative;
  z-index: 1;
}

.popular-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.25rem;
}

@media (max-width: 900px) { .popular-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 600px) { .popular-grid { grid-template-columns: 1fr; } }

.popular-card {
  background: var(--bg-card);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 1rem;
  display: flex;
  gap: 1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.popular-card::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, transparent 60%, rgba(168,85,247,0.03));
  pointer-events: none;
}

.popular-card:hover {
  border-color: rgba(168,85,247,0.2);
  transform: translateY(-3px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.4);
}

.rank-badge {
  position: absolute;
  top: -1px; left: -1px;
  width: 28px; height: 28px;
  background: var(--gold);
  color: #000;
  font-size: 0.7rem;
  font-weight: 800;
  display: flex; align-items: center; justify-content: center;
  border-radius: var(--radius) 0 var(--radius-sm) 0;
  font-family: 'Fraunces', serif;
}

.rank-badge.rank-2 { background: #94a3b8; }
.rank-badge.rank-3 { background: #b45309; }

.popular-cover {
  width: 60px; height: 85px;
  border-radius: 6px;
  overflow: hidden;
  background: var(--bg-elevated);
  flex-shrink: 0;
  margin-top: 8px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.4);
}

.popular-cover img {
  width: 100%; height: 100%;
  object-fit: cover;
}

.popular-info { flex: 1; min-width: 0; padding-top: 8px; }

.popular-category {
  font-size: 0.65rem;
  color: var(--accent);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  margin-bottom: 4px;
}

.popular-title {
  font-size: 0.875rem;
  font-weight: 700;
  color: var(--text-primary);
  line-height: 1.3;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  transition: color 0.2s;
}

.popular-card:hover .popular-title { color: var(--accent); }

.popular-author {
  font-size: 0.72rem;
  color: var(--text-muted);
  margin-top: 2px;
}

.popular-meta {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 8px;
}

.borrow-count {
  font-size: 0.7rem;
  color: var(--text-muted);
  display: flex;
  align-items: center;
  gap: 4px;
}

/* ---- RECOMMENDED (TETAP PAKAI ACCENT2/INDIGO UNTUK VARIASI) ---- */
.recommended-section {
  padding: 5rem 0;
  background: var(--bg-card);
  position: relative;
}

.recommended-section::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--border-hover), transparent);
}

.rec-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.25rem;
  margin-top: 2.5rem;
}

@media (max-width: 1000px) { .rec-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px) { .rec-grid { grid-template-columns: 1fr; } }

.rec-card {
  background: var(--bg-elevated);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 0.875rem;
  display: flex;
  gap: 0.875rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.rec-card:hover {
  border-color: rgba(192,132,252,0.3);
  transform: translateY(-3px);
  box-shadow: 0 8px 30px rgba(0,0,0,0.4);
}

.rec-cover {
  width: 52px; height: 75px;
  border-radius: 6px;
  overflow: hidden;
  background: var(--bg-card);
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(0,0,0,0.4);
}

.rec-cover img { width: 100%; height: 100%; object-fit: cover; }

.rec-info { flex: 1; min-width: 0; }

.rec-category {
  font-size: 0.62rem;
  color: var(--accent2);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.08em;
}

.rec-title {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--text-primary);
  line-height: 1.3;
  margin-top: 2px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.rec-author {
  font-size: 0.7rem;
  color: var(--text-muted);
  margin-top: 2px;
}

/* ---- CTA BANNER (UNGU) ---- */
.cta-section {
  padding: 5rem 0;
  position: relative;
  z-index: 1;
}

.cta-inner {
  background: linear-gradient(135deg, #1e1b4b 0%, #0a0b10 50%, #2e1065 100%);
  border: 1px solid var(--border-hover);
  border-radius: 24px;
  padding: 4rem 3rem;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.cta-inner::before {
  content: '';
  position: absolute;
  top: -100px; left: 50%;
  transform: translateX(-50%);
  width: 500px; height: 300px;
  background: radial-gradient(ellipse, rgba(168,85,247,0.12) 0%, transparent 70%);
  pointer-events: none;
}

.cta-tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--accent-dim);
  border: 1px solid rgba(168,85,247,0.2);
  color: var(--accent);
  font-size: 0.72rem;
  font-weight: 600;
  padding: 5px 12px;
  border-radius: 100px;
  margin-bottom: 1.25rem;
  letter-spacing: 0.06em;
  text-transform: uppercase;
}

.cta-title {
  font-family: 'Fraunces', serif;
  font-size: clamp(2rem, 4vw, 3.5rem);
  font-weight: 900;
  letter-spacing: -0.03em;
  margin-bottom: 1rem;
  line-height: 1.1;
}

.cta-title em { font-style: italic; font-weight: 300; color: var(--accent); }

.cta-desc {
  color: var(--text-secondary);
  font-size: 0.95rem;
  max-width: 440px;
  margin: 0 auto 2rem;
  font-weight: 300;
  line-height: 1.7;
}

.cta-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
}

/* ---- FOOTER (UNGU) ---- */
.site-footer {
  background: var(--bg-card);
  border-top: 1px solid var(--border);
  padding: 4rem 0 2rem;
}

.footer-grid {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 3rem;
  margin-bottom: 3rem;
}

@media (max-width: 800px) { .footer-grid { grid-template-columns: 1fr 1fr; } }
@media (max-width: 500px) { .footer-grid { grid-template-columns: 1fr; } }

.footer-brand .brand-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 1rem;
}

.brand-icon {
  width: 36px; height: 36px;
  background: linear-gradient(135deg, var(--accent), var(--accent2));
  border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 4px 12px rgba(168,85,247,0.3);
}

.brand-name {
  font-family: 'Fraunces', serif;
  font-size: 1.2rem;
  font-weight: 700;
  color: var(--text-primary);
  letter-spacing: -0.01em;
}

.footer-desc {
  font-size: 0.82rem;
  color: var(--text-muted);
  line-height: 1.7;
  max-width: 260px;
}

.footer-col h4 {
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--text-secondary);
  text-transform: uppercase;
  letter-spacing: 0.1em;
  margin-bottom: 1rem;
}

.footer-col ul { list-style: none; padding: 0; margin: 0; }

.footer-col li { margin-bottom: 0.6rem; }

.footer-col a {
  font-size: 0.82rem;
  color: var(--text-muted);
  text-decoration: none;
  transition: color 0.2s;
}

.footer-col a:hover { color: var(--accent); }

.footer-bottom {
  padding-top: 2rem;
  border-top: 1px solid var(--border);
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
}

.footer-bottom p {
  font-size: 0.75rem;
  color: var(--text-muted);
}

.footer-bottom a { color: var(--accent); text-decoration: none; }

/* ---- SCROLL REVEAL ---- */
.reveal {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 0.7s ease, transform 0.7s ease;
}

.reveal.visible {
  opacity: 1;
  transform: translateY(0);
}

/* ---- RESPONSIVE HERO ---- */
@media (max-width: 900px) {
  .hero-inner { grid-template-columns: 1fr; text-align: center; }
  .hero-desc { margin-left: auto; margin-right: auto; }
  .hero-actions { justify-content: center; }
  .hero-stats { justify-content: center; }
  .books-scene { height: 320px; margin-top: 3rem; }
  .floating-book { transform: scale(0.75); }
}

@media (max-width: 600px) {
  .hero { padding: 5rem 1.5rem 3rem; }
  .hero-title { font-size: 2.8rem; }
  .books-scene { display: none; }
}
</style>

{{-- ============ HERO ============ --}}
<section class="hero">
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>
  <div class="hero-inner">
    {{-- LEFT: Text --}}
    <div class="hero-content reveal">
      <div class="hero-badge">
        <span class="badge-dot"></span>
        Akses gratis · 5000+ koleksi buku
      </div>
      <h1 class="hero-title">
        Temukan <em>dunia</em><br>
        baru lewat<br>
        <span class="word-alt">membaca</span>
      </h1>
      <p class="hero-desc">
        Perpustakaan digital modern dengan ribuan koleksi terbaik. Pinjam, baca, dan kembangkan wawasanmu — kapan saja, di mana saja.
      </p>
      <div class="hero-actions">
        <a href="{{ route('register') }}" class="btn-primary">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
          </svg>
          Mulai membaca gratis
        </a>
        <a href="#koleksi" class="btn-secondary">
          Jelajahi koleksi
          <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </a>
      </div>
      <div class="hero-stats">
        <div class="stat-item">
          <div class="stat-num">50<span>+</span></div>
          <div class="stat-label">Koleksi Buku</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">5<span>+</span></div>
          <div class="stat-label">Pembaca Aktif</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">15</div>
          <div class="stat-label">Kategori</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">100<span>%</span></div>
          <div class="stat-label">Gratis</div>
        </div>
      </div>
    </div>

    {{-- RIGHT: Floating Books 3D (WARNA TETAP ASLI, TIDAK DIUBAH) --}}
    <div class="books-scene reveal" style="transition-delay: 0.2s">
      <div class="orbit-ring"><div class="orbit-dot"></div></div>
      <div class="book-shadow"></div>

      <div class="floating-book book-1">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">NOVEL FIKSI</div>
          <div class="book-cover-author">★ 4.8</div>
        </div>
      </div>
      <div class="floating-book book-2">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">SEJARAH DUNIA</div>
          <div class="book-cover-author">★ 4.6</div>
        </div>
      </div>
      <div class="floating-book book-3">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">TEKNOLOGI</div>
          <div class="book-cover-author">★ 4.9</div>
        </div>
      </div>
      <div class="floating-book book-4">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">BISNIS & STARTUP</div>
          <div class="book-cover-author">★ 4.7</div>
        </div>
      </div>
      <div class="floating-book book-5">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">PSIKOLOGI</div>
          <div class="book-cover-author">★ 4.5</div>
        </div>
      </div>
      <div class="floating-book book-6">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">FILSAFAT</div>
          <div class="book-cover-author">★ 4.9</div>
        </div>
      </div>
      <div class="floating-book book-7">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">KOMIK</div>
          <div class="book-cover-author">★ 4.8</div>
        </div>
      </div>
      <div class="floating-book book-8">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">SAINS</div>
          <div class="book-cover-author">★ 4.6</div>
        </div>
      </div>
      <div class="floating-book book-9">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">AGAMA</div>
          <div class="book-cover-author">★ 4.9</div>
        </div>
      </div>
      <div class="floating-book book-10">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">SASTRA</div>
          <div class="book-cover-author">★ 4.7</div>
        </div>
      </div>
      <div class="floating-book book-11">
        <div class="book-cover-art">
          <div class="book-cover-deco"></div>
          <div class="book-cover-title">MOTIVASI</div>
          <div class="book-cover-author">★ 4.8</div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ============ LATEST BOOKS ============ --}}
<section id="koleksi" class="books-section">
  <div class="section-container">
    <div class="section-header reveal">
      <div>
        <div class="section-label">Terbaru</div>
        <h2 class="section-title">Buku terbaru</h2>
        <p class="section-subtitle">Koleksi yang baru saja ditambahkan</p>
      </div>
      <a href="{{ route('allBooks') }}" class="see-all-link">
        Lihat semua
        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </a>
    </div>

    <div class="book-grid">
      @forelse ($latestBooks as $book)
      <div class="book-card reveal" onclick="window.location='{{ route('books.show', $book->id) }}'">
        <div class="book-card-cover">
          @if ($book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}">
          @else
            <div class="book-placeholder">
              <div class="placeholder-inner">
                <div class="placeholder-lines">
                  <div class="placeholder-line"></div>
                  <div class="placeholder-line"></div>
                  <div class="placeholder-line"></div>
                </div>
                <div class="placeholder-title">{{ $book->judul }}</div>
              </div>
            </div>
          @endif
          @if($book->stok > 0 && $book->stok <= 3)
            <span class="book-badge">Terbatas</span>
          @endif
        </div>
        <div class="book-card-title">{{ $book->judul }}</div>
        <div class="book-card-author">{{ $book->penulis }}</div>
        <div class="book-rating">
          <span class="star-icon">★</span>
          <span class="rating-num">{{ number_format($book->rating ?? 4.5, 1) }}</span>
        </div>
      </div>
      @empty
      <div style="grid-column:1/-1; text-align:center; padding:3rem; color:var(--text-muted);">
        Belum ada buku tersedia
      </div>
      @endforelse
    </div>
  </div>
</section>

{{-- ============ CATEGORIES ============ --}}
<section class="categories-section">
  <div class="section-container">
    <div class="reveal" style="text-align:center;">
      <div class="section-label" style="justify-content:center;">Genre</div>
      <h2 class="section-title">Jelajahi berdasarkan kategori</h2>
      <p class="section-subtitle">Temukan buku favoritmu dari berbagai genre</p>
    </div>

    <div class="category-grid">
      @foreach($categories as $category)
      <a href="{{ route('allBooks', ['kategori' => $category->slug]) }}" class="category-card reveal">
        <div class="cat-icon-wrap">
          @if($category->icon == 'fiksi')
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
          @elseif($category->icon == 'pendidikan')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
            </svg>
          @elseif($category->icon == 'teknologi')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
          @elseif($category->icon == 'bisnis')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
          @elseif($category->icon == 'komik')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
          @elseif($category->icon == 'religi')
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
          @else
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="20" height="20">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
            </svg>
          @endif
        </div>
        <p class="cat-name">{{ $category->nama }}</p>
        <p class="cat-count">{{ $category->books_count ?? 0 }} buku</p>
      </a>
      @endforeach
    </div>
  </div>
</section>

{{-- ============ POPULAR BOOKS ============ --}}
<section class="popular-section">
  <div class="section-container">
    <div class="section-header reveal">
      <div>
        <div class="section-label">Trending</div>
        <h2 class="section-title">Buku terfavorit</h2>
        <p class="section-subtitle">Paling banyak dipinjam bulan ini</p>
      </div>
    </div>

    <div class="popular-grid">
      @forelse ($popularBooks as $index => $book)
      <div class="popular-card reveal" onclick="window.location='{{ route('books.show', $book->id) }}'">
        <div class="rank-badge {{ $index === 1 ? 'rank-2' : ($index === 2 ? 'rank-3' : '') }}">
          {{ $index + 1 }}
        </div>
        <div class="popular-cover">
          @if ($book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}">
          @else
            <div style="width:100%;height:100%;background:var(--bg-base);display:flex;align-items:center;justify-content:center;padding:4px;">
              <span style="font-size:0.5rem;color:var(--text-muted);text-align:center;">{{ $book->judul }}</span>
            </div>
          @endif
        </div>
        <div class="popular-info">
          <div class="popular-category">{{ $book->kategori ?? 'Umum' }}</div>
          <div class="popular-title">{{ $book->judul }}</div>
          <div class="popular-author">{{ $book->penulis }}</div>
          <div class="popular-meta">
            <div class="book-rating">
              <span class="star-icon">★</span>
              <span class="rating-num">{{ number_format($book->rating ?? 4.5, 1) }}</span>
            </div>
            <div class="borrow-count">
              <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
              {{ $book->loans_count ?? 0 }}x dipinjam
            </div>
          </div>
        </div>
      </div>
      @empty
      <div style="grid-column:1/-1;text-align:center;padding:3rem;color:var(--text-muted);">Belum ada data</div>
      @endforelse
    </div>
  </div>
</section>

{{-- ============ RECOMMENDED ============ --}}
<section class="recommended-section">
  <div class="section-container">
    <div class="section-header reveal">
      <div>
        <div class="section-label">Untuk kamu</div>
        <h2 class="section-title">Rekomendasi pilihan</h2>
        <p class="section-subtitle">Berdasarkan minat pembaca aktif</p>
      </div>
    </div>
    <div class="rec-grid">
      @forelse ($recommendedBooks as $book)
      <div class="rec-card reveal" onclick="window.location='{{ route('books.show', $book->id) }}'">
        <div class="rec-cover">
          @if ($book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}">
          @else
            <div style="width:100%;height:100%;background:var(--bg-base);display:flex;align-items:center;justify-content:center;padding:4px;">
              <span style="font-size:0.5rem;color:var(--text-muted);text-align:center;">{{ $book->judul }}</span>
            </div>
          @endif
        </div>
        <div class="rec-info">
          <div class="rec-category">{{ $book->kategori ?? 'Umum' }}</div>
          <div class="rec-title">{{ $book->judul }}</div>
          <div class="rec-author">{{ $book->penulis }}</div>
          <div class="book-rating" style="margin-top:6px;">
            <span class="star-icon">★</span>
            <span class="rating-num">{{ number_format($book->rating ?? 4.5, 1) }}</span>
          </div>
        </div>
      </div>
      @empty
      <div style="grid-column:1/-1;text-align:center;padding:3rem;color:var(--text-muted);">Belum ada rekomendasi</div>
      @endforelse
    </div>
  </div>
</section>

{{-- ============ CTA ============ --}}
<section class="cta-section">
  <div class="section-container">
    <div class="cta-inner reveal">
      <div class="cta-tag">✦ Mulai sekarang</div>
      <h2 class="cta-title">Siap memulai<br><em>petualangan</em> membaca?</h2>
      <p class="cta-desc">Bergabunglah dengan ribuan pembaca dan akses ribuan buku — sepenuhnya gratis, selamanya.</p>
      <div class="cta-actions">
        <a href="{{ route('register') }}" class="btn-primary">
          Daftar sekarang gratis
          <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </a>
        <a href="#koleksi" class="btn-secondary">Lihat koleksi buku</a>
      </div>
    </div>
  </div>
</section>

{{-- ============ FOOTER ============ --}}
<footer class="site-footer">
  <div class="section-container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand-logo">
          <div class="brand-icon">
            <svg width="18" height="18" fill="none" stroke="#0a0b10" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
          </div>
          <span class="brand-name">E-Library</span>
        </div>
        <p class="footer-desc">Perpustakaan digital modern untuk semua kalangan. Baca, pinjam, dan eksplorasi ribuan buku secara gratis.</p>
      </div>
      <div class="footer-col">
        <h4>Koleksi</h4>
        <ul>
          <li><a href="#">Buku terbaru</a></li>
          <li><a href="#">Buku terpopuler</a></li>
          <li><a href="#">Rekomendasi</a></li>
          <li><a href="#">Semua kategori</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Bantuan</h4>
        <ul>
          <li><a href="#">Cara meminjam</a></li>
          <li><a href="#">Panduan pengguna</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Kontak kami</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Legal</h4>
        <ul>
          <li><a href="#">Kebijakan privasi</a></li>
          <li><a href="#">Syarat & ketentuan</a></li>
          <li><a href="#">Hak cipta</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© {{ date('Y') }} E-Library. Hak cipta dilindungi.</p>
      <p>Dibuat dengan ❤️ untuk para pecinta buku</p>
    </div>
  </div>
</footer>

{{-- ============ SCROLL REVEAL JS ============ --}}
<script>
(function() {
  // Scroll reveal
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 60);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.08 });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Parallax books on mousemove
  const scene = document.querySelector('.books-scene');
  if (scene) {
    document.addEventListener('mousemove', (e) => {
      const { innerWidth: W, innerHeight: H } = window;
      const mx = (e.clientX / W - 0.5) * 2;
      const my = (e.clientY / H - 0.5) * 2;
      document.querySelectorAll('.floating-book').forEach((book, i) => {
        const depth = 0.3 + (i % 3) * 0.2;
        const ox = mx * 12 * depth;
        const oy = my * 8 * depth;
        book.style.transition = 'none';
        book.style.marginLeft = ox + 'px';
        book.style.marginTop = oy + 'px';
      });
    });
  }
})();
</script>

</div>