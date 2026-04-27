<div class="nd-notif-wrap" x-data="{ open: false }" @click.away="open = false">
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Outfit:wght@400;500;600&display=swap');

/* ─── TOKENS (mirror dashboard) ─────────────────────── */
.nd-notif-wrap {
    --c-bg:      #060812;
    --c-surface: rgba(255,255,255,0.05);
    --c-surface-h: rgba(255,255,255,0.08);
    --c-border:  rgba(255,255,255,0.09);
    --c-border-h:rgba(255,255,255,0.2);
    --c-blue:    #4f8ef7;
    --c-violet:  #a78bfa;
    --c-teal:    #2dd4bf;
    --c-rose:    #fb7185;
    --c-amber:   #fbbf24;
    --c-text:    #e8eaf6;
    --c-muted:   #6b7280;
    --c-dim:     #374151;
    --blur:      blur(24px) saturate(180%);
    --trans:     all 0.3s cubic-bezier(0.34,1.4,0.64,1);
    font-family: 'Outfit', sans-serif;
    position: relative;
}

/* ─── BELL BUTTON ────────────────────────────────────── */
.nd-bell-btn {
    position: relative;
    width: 42px; height: 42px;
    border-radius: 14px;
    border: 1px solid var(--c-border);
    background: var(--c-surface);
    backdrop-filter: var(--blur);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: var(--trans);
    color: var(--c-muted);
}
.nd-bell-btn:hover {
    border-color: var(--c-border-h);
    background: var(--c-surface-h);
    color: var(--c-text);
    box-shadow: 0 0 20px rgba(79,142,247,0.15);
}
.nd-bell-btn.has-unread {
    border-color: rgba(79,142,247,0.3);
    color: var(--c-blue);
}
.nd-bell-btn svg { width: 18px; height: 18px; transition: transform 0.3s ease; }
.nd-bell-btn:hover svg { transform: rotate(-12deg) scale(1.1); }

/* ring animation when has unread */
.nd-bell-btn.has-unread svg {
    animation: nd-ring 2.5s ease-in-out infinite;
}
@keyframes nd-ring {
    0%,100% { transform: rotate(0deg); }
    10%      { transform: rotate(-14deg); }
    20%      { transform: rotate(12deg); }
    30%      { transform: rotate(-10deg); }
    40%      { transform: rotate(8deg); }
    50%      { transform: rotate(0deg); }
}

/* badge counter */
.nd-bell-count {
    position: absolute;
    top: -5px; right: -5px;
    min-width: 18px; height: 18px;
    background: linear-gradient(135deg, var(--c-rose), #f43f5e);
    border: 2px solid var(--c-bg);
    border-radius: 100px;
    font-size: 0.6rem; font-weight: 800;
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    padding: 0 4px;
    box-shadow: 0 0 12px rgba(251,113,133,0.5);
    animation: nd-pop 0.4s cubic-bezier(0.34,1.56,0.64,1);
}
@keyframes nd-pop { from { transform: scale(0); } to { transform: scale(1); } }

/* ─── DROPDOWN PANEL ─────────────────────────────────── */
.nd-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 360px;
    background: rgba(10,11,20,0.85);
    backdrop-filter: var(--blur);
    -webkit-backdrop-filter: var(--blur);
    border: 1px solid var(--c-border);
    border-radius: 24px;
    overflow: hidden;
    z-index: 9999;
    box-shadow: 0 24px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.04);
}

/* inner glow top */
.nd-dropdown::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(79,142,247,0.4), rgba(167,139,250,0.4), transparent);
    pointer-events: none;
}

/* ─── DROPDOWN HEADER ────────────────────────────────── */
.nd-drop-head {
    padding: 1rem 1.25rem 0.85rem;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid var(--c-border);
    background: rgba(255,255,255,0.02);
}
.nd-drop-title {
    display: flex; align-items: center; gap: 8px;
}
.nd-drop-title span {
    font-family: 'Syne', sans-serif;
    font-size: 0.82rem; font-weight: 700;
    color: var(--c-text); letter-spacing: 0.02em;
}
.nd-drop-title-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: linear-gradient(135deg, var(--c-blue), var(--c-violet));
    box-shadow: 0 0 8px rgba(79,142,247,0.6);
}
.nd-mark-all-btn {
    font-size: 0.7rem; font-weight: 700;
    color: var(--c-blue); background: rgba(79,142,247,0.08);
    border: 1px solid rgba(79,142,247,0.2);
    border-radius: 100px; padding: 0.25rem 0.75rem;
    cursor: pointer; transition: var(--trans);
    font-family: 'Outfit', sans-serif;
}
.nd-mark-all-btn:hover {
    background: rgba(79,142,247,0.18);
    border-color: rgba(79,142,247,0.4);
    box-shadow: 0 0 12px rgba(79,142,247,0.2);
}

/* ─── NOTIFICATION LIST ──────────────────────────────── */
.nd-notif-list {
    max-height: 380px;
    overflow-y: auto;
}
.nd-notif-list::-webkit-scrollbar { width: 3px; }
.nd-notif-list::-webkit-scrollbar-track { background: transparent; }
.nd-notif-list::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

/* ─── SINGLE NOTIFICATION ────────────────────────────── */
.nd-notif-item {
    padding: 0.9rem 1.25rem;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    display: flex; gap: 0.85rem; align-items: flex-start;
    cursor: pointer; transition: background 0.2s ease;
    position: relative;
}
.nd-notif-item:last-child { border-bottom: none; }
.nd-notif-item:hover { background: rgba(255,255,255,0.04); }
.nd-notif-item.unread { background: rgba(79,142,247,0.04); }
.nd-notif-item.unread:hover { background: rgba(79,142,247,0.08); }

/* type icon */
.nd-notif-ico {
    width: 36px; height: 36px; flex-shrink: 0;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    border: 1px solid rgba(255,255,255,0.08);
}
.nd-notif-ico svg { width: 16px; height: 16px; }
.nd-ico-borrow { background: rgba(79,142,247,0.12); color: var(--c-blue); }
.nd-ico-return { background: rgba(45,212,191,0.12); color: var(--c-teal); }
.nd-ico-overdue { background: rgba(251,113,133,0.12); color: var(--c-rose); }
.nd-ico-info   { background: rgba(167,139,250,0.12); color: var(--c-violet); }
.nd-ico-system { background: rgba(251,191,36,0.12);  color: var(--c-amber); }

/* text content */
.nd-notif-body { flex: 1; min-width: 0; }
.nd-notif-msg {
    font-size: 0.8rem; color: var(--c-text); line-height: 1.45;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.nd-notif-item.unread .nd-notif-msg { font-weight: 500; }
.nd-notif-time { font-size: 0.68rem; color: var(--c-muted); margin-top: 4px; display: flex; align-items: center; gap: 4px; }
.nd-notif-time svg { width: 10px; height: 10px; }

/* unread dot */
.nd-unread-dot {
    width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; margin-top: 5px;
    background: linear-gradient(135deg, var(--c-blue), var(--c-violet));
    box-shadow: 0 0 8px rgba(79,142,247,0.5);
}

/* ─── EMPTY STATE ────────────────────────────────────── */
.nd-notif-empty { padding: 2.5rem 1.25rem; text-align: center; }
.nd-notif-empty-ico {
    width: 52px; height: 52px; margin: 0 auto 1rem;
    background: rgba(255,255,255,0.04); border: 1px solid var(--c-border);
    border-radius: 18px; display: flex; align-items: center; justify-content: center;
}
.nd-notif-empty-ico svg { width: 24px; height: 24px; color: var(--c-dim); }
.nd-notif-empty h4 { font-family: 'Syne', sans-serif; font-size: 0.88rem; font-weight: 700; margin-bottom: 4px; }
.nd-notif-empty p { font-size: 0.75rem; color: var(--c-muted); line-height: 1.5; }

/* ─── DROPDOWN FOOTER ────────────────────────────────── */
.nd-drop-foot {
    padding: 0.75rem 1.25rem;
    border-top: 1px solid var(--c-border);
    background: rgba(255,255,255,0.02);
    display: flex; align-items: center; justify-content: center;
}
.nd-view-all {
    font-size: 0.75rem; font-weight: 700;
    color: var(--c-muted); text-decoration: none;
    display: flex; align-items: center; gap: 5px;
    transition: var(--trans);
    text-transform: uppercase; letter-spacing: 0.06em;
}
.nd-view-all svg { width: 13px; height: 13px; transition: transform 0.2s ease; }
.nd-view-all:hover { color: var(--c-blue); }
.nd-view-all:hover svg { transform: translateX(3px); }

/* ─── SEPARATOR ──────────────────────────────────────── */
.nd-sep-label {
    padding: 0.4rem 1.25rem;
    font-size: 0.62rem; font-weight: 700;
    color: var(--c-dim); text-transform: uppercase; letter-spacing: 0.1em;
    background: rgba(255,255,255,0.015);
    border-bottom: 1px solid rgba(255,255,255,0.04);
}
</style>

{{-- ─── BELL TRIGGER ─────────────────────────────── --}}
<button @click="open = !open"
        class="nd-bell-btn {{ $this->unreadCount > 0 ? 'has-unread' : '' }}"
        :class="{ 'has-unread': {{ $this->unreadCount > 0 ? 'true' : 'false' }} }">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
    </svg>
    @if($this->unreadCount > 0)
        <span class="nd-bell-count">{{ $this->unreadCount > 99 ? '99+' : $this->unreadCount }}</span>
    @endif
</button>

{{-- ─── DROPDOWN PANEL ───────────────────────────── --}}
<div x-show="open"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 scale-95 translate-y-1"
     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-95 translate-y-1"
     class="nd-dropdown"
     style="display:none">

    {{-- head --}}
    <div class="nd-drop-head">
        <div class="nd-drop-title">
            <div class="nd-drop-title-dot"></div>
            <span>Notifikasi</span>
            @if($this->unreadCount > 0)
                <span style="font-size:0.68rem;color:var(--c-muted);font-weight:500">({{ $this->unreadCount }} baru)</span>
            @endif
        </div>
        @if($this->unreadCount > 0)
            <button wire:click="markAllAsRead" class="nd-mark-all-btn">Tandai semua</button>
        @endif
    </div>

    {{-- list --}}
    <div class="nd-notif-list">
        @forelse($this->notifications as $index => $notification)

            {{-- separator: "Baru" sebelum yg pertama unread, "Sebelumnya" sebelum yg pertama read --}}
            @if($index === 0 && $notification->unread())
                <div class="nd-sep-label">Baru</div>
            @elseif($index > 0 && !$notification->unread() && $notifications[$index-1]->unread())
                <div class="nd-sep-label">Sebelumnya</div>
            @endif

            <div class="nd-notif-item {{ $notification->unread() ? 'unread' : '' }}"
                 wire:click="markAsRead('{{ $notification->id }}')">

                {{-- icon by type --}}
                <div class="nd-notif-ico
                    @php
                        $t = $notification->data['type'] ?? 'info';
                        echo match($t) {
                            'borrow'  => 'nd-ico-borrow',
                            'return'  => 'nd-ico-return',
                            'overdue' => 'nd-ico-overdue',
                            'system'  => 'nd-ico-system',
                            default   => 'nd-ico-info',
                        };
                    @endphp">
                    @php $t = $notification->data['type'] ?? 'info'; @endphp
                    @if($t === 'borrow')
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/></svg>
                    @elseif($t === 'return')
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @elseif($t === 'overdue')
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    @elseif($t === 'system')
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    @else
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endif
                </div>

                {{-- body --}}
                <div class="nd-notif-body">
                    <div class="nd-notif-msg">{{ $notification->data['message'] }}</div>
                    <div class="nd-notif-time">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2"/></svg>
                        {{ $notification->created_at->diffForHumans() }}
                    </div>
                </div>

                {{-- unread dot --}}
                @if($notification->unread())
                    <div class="nd-unread-dot"></div>
                @endif

            </div>
        @empty
            <div class="nd-notif-empty">
                <div class="nd-notif-empty-ico">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <h4>Semua bersih ✦</h4>
                <p>Tidak ada notifikasi baru untukmu saat ini.</p>
            </div>
        @endforelse
    </div>

    {{-- footer --}}
    <div class="nd-drop-foot">
        <a href="#" class="nd-view-all">
            Lihat semua notifikasi
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

</div>{{-- /nd-dropdown --}}

</div>{{-- /nd-notif-wrap — ONE root element ✓ --}}