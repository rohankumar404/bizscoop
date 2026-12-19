<x-frontend-layout>
    <x-seo title="User Dashboard | Bizscoop" />

    @php
        $user = auth()->user();
        $initialTab = ($errors->any() || session('status') === 'settings-updated') ? 'settings' : 'saved';
        $savedCount = $savedPosts->count();
        $favoriteCount = $favoritePosts->count();
        $likedCount = $likedPosts->count();
        $historyCount = $readHistory->count();
    @endphp

    <style>
        .dash-hero {
            background: linear-gradient(135deg, #fafafa 0%, #f3f3f3 100%);
            border-bottom: 1px solid #e5e5e5;
            padding: 32px 0;
        }
        .dash-hero-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }
        .dash-hero-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(105px, 1fr));
            gap: 12px;
            flex-shrink: 0;
        }
        .dash-stat-card {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 14px 16px;
            text-align: left;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            gap: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }
        .dash-stat-card:hover {
            border-color: #111;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
        }
        .dash-sidebar {
            width: 260px;
            flex-shrink: 0;
        }
        .dash-nav-card {
            background: #fff;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            padding: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        }
        .dash-tab-btn {
            width: 100%;
            text-align: left;
            border: 1px solid transparent;
            border-radius: 6px;
            padding: 12px 14px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .dash-tab-btn:hover {
            border-color: #d4d4d4;
        }
        .dash-tab-label {
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .dash-count-pill {
            font-size: 10px;
            font-weight: 800;
            min-width: 24px;
            text-align: center;
            padding: 2px 8px;
            border-radius: 999px;
        }
        @media (max-width: 1024px) {
            .dash-hero-grid {
                flex-direction: column;
                align-items: stretch;
                gap: 20px;
            }
            .dash-hero-stats {
                grid-template-columns: repeat(4, 1fr);
            }
            .dash-sidebar {
                width: 100%;
            }
            .dash-nav-card {
                flex-direction: row;
                flex-wrap: wrap;
            }
            .dash-tab-btn {
                width: auto;
                flex: 1 1 170px;
            }
        }
        @media (max-width: 640px) {
            .dash-hero { padding: 24px 0; }
            .dash-hero-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <div x-data="{ activeTab: '{{ $initialTab }}' }">
        {{-- ─────────────── ENGAGING WELCOME HEADER ─────────────── --}}
        <div class="dash-hero">
            <div class="wrap">
                <div class="dash-hero-grid">
                    {{-- Left: User Identity & Actions --}}
                    <div style="min-width:0;flex:1;">
                        <nav style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.15em;color:#555;margin-bottom:14px;display:flex;align-items:center;gap:8px;">
                            <a href="{{ route('frontend.home') }}" style="color:inherit;text-decoration:none;opacity:0.75;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.75'">Home</a>
                            <span style="color:#ccc;">/</span>
                            <span style="color:#111;">Dashboard</span>
                        </nav>

                        <div style="display:flex;align-items:center;gap:16px;">
                            <div style="width:58px;height:58px;border-radius:12px;background:#111;color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Merriweather',serif;font-size:24px;font-weight:900;flex-shrink:0;overflow:hidden;box-shadow:0 6px 16px rgba(0,0,0,0.12);">
                                @if($user->hasMedia('avatar'))
                                    <img src="{{ $user->getFirstMediaUrl('avatar') }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover;">
                                @else
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                @endif
                            </div>

                            <div style="min-width:0;">
                                <h1 style="font-family:'Merriweather',serif;font-size:clamp(24px,2.4vw,34px);font-weight:900;color:#111;margin:0;letter-spacing:-0.02em;line-height:1.15;">
                                    Welcome, {{ $user->name }}
                                </h1>
                                <div style="font-size:12px;color:#666;margin-top:6px;font-weight:600;display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                                    <span style="letter-spacing:0.02em;">{{ $user->email }}</span>
                                    @if($user->created_at)
                                        <span style="color:#ccc;">•</span>
                                        <span style="font-size:11px;color:#888;">Member since {{ $user->created_at->format('M Y') }}</span>
                                    @endif
                                    @if($user->google_id)
                                        <span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;font-size:9px;border-radius:999px;font-weight:800;text-transform:uppercase;letter-spacing:0.04em;">Linked with Google</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px;">
                            <a href="{{ route('frontend.home') }}"
                               style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:#111;color:#fff;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;border-radius:4px;text-decoration:none;transition:background 0.2s;"
                               onmouseover="this.style.background='#333'" onmouseout="this.style.background='#111'">
                                <span>Browse Latest Stories</span>
                                <span aria-hidden="true">→</span>
                            </a>
                            <button type="button" @click="activeTab = 'settings'"
                                    style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;background:#fff;color:#111;border:1px solid #d4d4d4;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;border-radius:4px;cursor:pointer;transition:all 0.2s;"
                                    onmouseover="this.style.borderColor='#111'" onmouseout="this.style.borderColor='#d4d4d4'">
                                <span>Account Settings</span>
                            </button>
                        </div>
                    </div>

                    {{-- Right: Interactive Activity Summary Cards --}}
                    <div class="dash-hero-stats">
                        <button type="button" @click="activeTab = 'saved'" class="dash-stat-card"
                                :style="activeTab === 'saved' ? 'border-color:#111;background:#111;color:#fff;' : 'background:#fff;color:#111;'">
                            <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
                                <span style="font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;opacity:0.7;">Saved</span>
                                <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24" :style="activeTab === 'saved' ? 'color:#93c5fd;' : 'color:#2563eb;'">
                                    <path d="M17 3H7c-1.1 0-1.99.9-1.99 2L5 21l7-3 7 3V5c0-1.1-.9-2-2-2z"/>
                                </svg>
                            </div>
                            <span style="font-family:'Merriweather',serif;font-size:24px;font-weight:900;line-height:1;">{{ $savedCount }}</span>
                            <span style="font-size:10px;opacity:0.65;font-weight:600;">Read Later</span>
                        </button>

                        <button type="button" @click="activeTab = 'favorites'" class="dash-stat-card"
                                :style="activeTab === 'favorites' ? 'border-color:#111;background:#111;color:#fff;' : 'background:#fff;color:#111;'">
                            <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
                                <span style="font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;opacity:0.7;">Favorites</span>
                                <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24" :style="activeTab === 'favorites' ? 'color:#fde047;' : 'color:#eab308;'">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                </svg>
                            </div>
                            <span style="font-family:'Merriweather',serif;font-size:24px;font-weight:900;line-height:1;">{{ $favoriteCount }}</span>
                            <span style="font-size:10px;opacity:0.65;font-weight:600;">Starred</span>
                        </button>

                        <button type="button" @click="activeTab = 'likes'" class="dash-stat-card"
                                :style="activeTab === 'likes' ? 'border-color:#111;background:#111;color:#fff;' : 'background:#fff;color:#111;'">
                            <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
                                <span style="font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;opacity:0.7;">Liked</span>
                                <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24" :style="activeTab === 'likes' ? 'color:#fca5a5;' : 'color:#ef4444;'">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            </div>
                            <span style="font-family:'Merriweather',serif;font-size:24px;font-weight:900;line-height:1;">{{ $likedCount }}</span>
                            <span style="font-size:10px;opacity:0.65;font-weight:600;">Appreciated</span>
                        </button>

                        <button type="button" @click="activeTab = 'history'" class="dash-stat-card"
                                :style="activeTab === 'history' ? 'border-color:#111;background:#111;color:#fff;' : 'background:#fff;color:#111;'">
                            <div style="display:flex;align-items:center;justify-content:space-between;width:100%;">
                                <span style="font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;opacity:0.7;">History</span>
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" :style="activeTab === 'history' ? 'color:#d4d4d4;' : 'color:#555;'">
                                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                                </svg>
                            </div>
                            <span style="font-family:'Merriweather',serif;font-size:24px;font-weight:900;line-height:1;">{{ $historyCount }}</span>
                            <span style="font-size:10px;opacity:0.65;font-weight:600;">Articles Read</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─────────────── MAIN DASHBOARD CONTENT ─────────────── --}}
        <div class="wrap" style="padding-top:32px;padding-bottom:70px;">
            <div class="flex gap-8 home-main-layout">

                {{-- Sidebar Tabs navigation --}}
                <aside class="dash-sidebar">
                    <div class="dash-nav-card">
                        <button type="button" @click="activeTab = 'saved'" class="dash-tab-btn"
                                :style="activeTab === 'saved' ? 'background:#111;color:#fff;border-color:#111;' : 'background:#f8f8f8;color:#333;border-color:#efefef;'">
                            <span class="dash-tab-label">
                                <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M17 3H7c-1.1 0-1.99.9-1.99 2L5 21l7-3 7 3V5c0-1.1-.9-2-2-2z"/></svg>
                                <span>Saved (Read Later)</span>
                            </span>
                            <span class="dash-count-pill"
                                  :style="activeTab === 'saved' ? 'background:rgba(255,255,255,0.2);color:#fff;' : 'background:#e5e5e5;color:#111;'">{{ $savedCount }}</span>
                        </button>

                        <button type="button" @click="activeTab = 'favorites'" class="dash-tab-btn"
                                :style="activeTab === 'favorites' ? 'background:#111;color:#fff;border-color:#111;' : 'background:#f8f8f8;color:#333;border-color:#efefef;'">
                            <span class="dash-tab-label">
                                <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                <span>Favorites</span>
                            </span>
                            <span class="dash-count-pill"
                                  :style="activeTab === 'favorites' ? 'background:rgba(255,255,255,0.2);color:#fff;' : 'background:#e5e5e5;color:#111;'">{{ $favoriteCount }}</span>
                        </button>

                        <button type="button" @click="activeTab = 'likes'" class="dash-tab-btn"
                                :style="activeTab === 'likes' ? 'background:#111;color:#fff;border-color:#111;' : 'background:#f8f8f8;color:#333;border-color:#efefef;'">
                            <span class="dash-tab-label">
                                <svg width="13" height="13" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                <span>Liked Articles</span>
                            </span>
                            <span class="dash-count-pill"
                                  :style="activeTab === 'likes' ? 'background:rgba(255,255,255,0.2);color:#fff;' : 'background:#e5e5e5;color:#111;'">{{ $likedCount }}</span>
                        </button>

                        <button type="button" @click="activeTab = 'history'" class="dash-tab-btn"
                                :style="activeTab === 'history' ? 'background:#111;color:#fff;border-color:#111;' : 'background:#f8f8f8;color:#333;border-color:#efefef;'">
                            <span class="dash-tab-label">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                <span>Reading History</span>
                            </span>
                            <span class="dash-count-pill"
                                  :style="activeTab === 'history' ? 'background:rgba(255,255,255,0.2);color:#fff;' : 'background:#e5e5e5;color:#111;'">{{ $historyCount }}</span>
                        </button>

                        <button type="button" @click="activeTab = 'settings'" class="dash-tab-btn"
                                :style="activeTab === 'settings' ? 'background:#111;color:#fff;border-color:#111;' : 'background:#f8f8f8;color:#333;border-color:#efefef;'">
                            <span class="dash-tab-label">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                <span>Account Settings</span>
                            </span>
                        </button>

                        <form method="POST" action="{{ route('logout') }}" style="margin-top:4px;padding-top:8px;border-top:1px solid #f0f0f0;">
                            @csrf
                            <button type="submit" class="dash-tab-btn"
                                    style="background:#fff;color:#b91c1c;border-color:#fee2e2;"
                                    onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='#fff'">
                                <span class="dash-tab-label">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    <span>Sign Out</span>
                                </span>
                            </button>
                        </form>
                    </div>
                </aside>

                {{-- Main Column Content Panels --}}
                <div class="home-main-column" style="flex:1;min-width:0;">

                    {{-- Session Alerts --}}
                    @if(session('status') === 'settings-updated')
                        <div style="background:#e6f4ea;color:#137333;padding:14px 18px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:24px;border-left:4px solid #137333;border-radius:4px;">
                            Profile changes saved successfully.
                        </div>
                    @endif

                    {{-- PANEL: Saved / Read Later --}}
                    <div x-show="activeTab === 'saved'">
                        <div style="display:flex;align-items:baseline;justify-content:space-between;border-bottom:2px solid #000;padding-bottom:10px;margin-bottom:22px;">
                            <h2 style="font-family:'Merriweather',serif;font-size:22px;font-weight:900;color:#000;margin:0;">
                                Read Later List
                            </h2>
                            <span style="font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:0.08em;">{{ $savedCount }} {{ Str::plural('article', $savedCount) }}</span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:14px;">
                            @forelse($savedPosts as $post)
                                @include('frontend.profile.partials.dashboard-post-card', ['post' => $post, 'actionType' => 'bookmark'])
                            @empty
                                @include('frontend.profile.partials.dashboard-empty', ['title' => 'No saved articles', 'message' => 'Articles you save for reading later will show up here.'])
                            @endforelse
                        </div>
                    </div>

                    {{-- PANEL: Favorites --}}
                    <div x-show="activeTab === 'favorites'" x-cloak>
                        <div style="display:flex;align-items:baseline;justify-content:space-between;border-bottom:2px solid #000;padding-bottom:10px;margin-bottom:22px;">
                            <h2 style="font-family:'Merriweather',serif;font-size:22px;font-weight:900;color:#000;margin:0;">
                                Favorite Articles
                            </h2>
                            <span style="font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:0.08em;">{{ $favoriteCount }} {{ Str::plural('article', $favoriteCount) }}</span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:14px;">
                            @forelse($favoritePosts as $post)
                                @include('frontend.profile.partials.dashboard-post-card', ['post' => $post, 'actionType' => 'favorite'])
                            @empty
                                @include('frontend.profile.partials.dashboard-empty', ['title' => 'No favorites selected', 'message' => 'Articles you mark as favorites will be listed here.'])
                            @endforelse
                        </div>
                    </div>

                    {{-- PANEL: Likes --}}
                    <div x-show="activeTab === 'likes'" x-cloak>
                        <div style="display:flex;align-items:baseline;justify-content:space-between;border-bottom:2px solid #000;padding-bottom:10px;margin-bottom:22px;">
                            <h2 style="font-family:'Merriweather',serif;font-size:22px;font-weight:900;color:#000;margin:0;">
                                Liked Articles
                            </h2>
                            <span style="font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:0.08em;">{{ $likedCount }} {{ Str::plural('article', $likedCount) }}</span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:14px;">
                            @forelse($likedPosts as $post)
                                @include('frontend.profile.partials.dashboard-post-card', ['post' => $post, 'actionType' => 'like'])
                            @empty
                                @include('frontend.profile.partials.dashboard-empty', ['title' => 'No liked articles', 'message' => 'Articles you like will appear here.'])
                            @endforelse
                        </div>
                    </div>

                    {{-- PANEL: Reading History --}}
                    <div x-show="activeTab === 'history'" x-cloak>
                        <div style="display:flex;align-items:baseline;justify-content:space-between;border-bottom:2px solid #000;padding-bottom:10px;margin-bottom:22px;">
                            <h2 style="font-family:'Merriweather',serif;font-size:22px;font-weight:900;color:#000;margin:0;">
                                Your Reading History
                            </h2>
                            <span style="font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:0.08em;">{{ $historyCount }} {{ Str::plural('article', $historyCount) }}</span>
                        </div>
                        <div style="display:flex;flex-direction:column;gap:14px;">
                            @forelse($readHistory as $post)
                                <article class="list-post" style="border:1px solid #eaeaea;padding:15px;background:#fff;display:flex;gap:18px;position:relative;border-radius:6px;margin-bottom:0;">
                                    <a href="{{ route('frontend.article.show', $post->slug) }}" class="list-post-img" style="width:150px;height:100px;position:relative;flex-shrink:0;overflow:hidden;border-radius:4px;">
                                        @if($post->hasMedia('featured_image'))
                                            <img src="{{ $post->getFirstMediaUrl('featured_image') }}" alt="{{ $post->translate()?->title }}" style="width:100%;height:100%;object-fit:cover;">
                                        @endif
                                        <div style="position:absolute;top:6px;left:6px;background:rgba(0,0,0,0.9);color:#fff;font-size:8px;font-weight:900;text-transform:uppercase;padding:2px 6px;border-radius:2px;letter-spacing:0.08em;">
                                            {{ $post->category->getTranslation('name', 'en') }}
                                        </div>
                                    </a>
                                    <div style="flex:1;min-width:0;display:flex;flex-direction:column;justify-content:space-between;">
                                        <div>
                                            <p class="post-meta" style="font-size:10px;color:#888;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.05em;">
                                                {{ $post->published_at->format('M d, Y') }} &bull; Viewed on {{ \Carbon\Carbon::parse($post->pivot->last_read_at)->format('M d, Y \a\t g:i A') }}
                                            </p>
                                            <a href="{{ route('frontend.article.show', $post->slug) }}" class="post-title" style="display:block;font-size:15px;font-weight:800;color:#111;text-decoration:none;margin-bottom:6px;line-height:1.35;">
                                                {{ $post->translate()?->title }}
                                            </a>
                                        </div>
                                        <div>
                                            <a href="{{ route('frontend.article.show', $post->slug) }}" style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.08em;color:#111;text-decoration:none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                                                Read Again →
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @empty
                                @include('frontend.profile.partials.dashboard-empty', ['title' => 'History empty', 'message' => 'Articles you read will automatically be recorded in your reading history.'])
                            @endforelse
                        </div>
                    </div>

                    {{-- PANEL: Settings --}}
                    <div x-show="activeTab === 'settings'" x-cloak>
                        <div style="display:flex;align-items:baseline;justify-content:space-between;border-bottom:2px solid #000;padding-bottom:10px;margin-bottom:22px;">
                            <h2 style="font-family:'Merriweather',serif;font-size:22px;font-weight:900;color:#000;margin:0;">
                                Account Settings
                            </h2>
                            <span style="font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:0.08em;">Profile & Security</span>
                        </div>

                        <form action="{{ route('frontend.profile.update') }}" method="POST" style="background:#fff;border:1px solid #eaeaea;padding:28px;max-width:600px;border-radius:8px;box-shadow:0 4px 16px rgba(0,0,0,0.03);">
                            @csrf
                            @method('PATCH')

                            <div style="margin-bottom:20px;">
                                <label style="display:block;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;color:#111;margin-bottom:8px;">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required 
                                       style="width:100%;border:1px solid #d4d4d4;border-radius:4px;padding:12px 14px;font-size:13px;outline:none;background:#fcfcfc;font-weight:600;">
                                @error('name')
                                    <span style="font-size:11px;color:#b91c1c;margin-top:4px;display:block;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div style="margin-bottom:20px;">
                                <label style="display:block;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;color:#666;margin-bottom:8px;">Email Address (Cannot Change)</label>
                                <input type="email" value="{{ $user->email }}" disabled 
                                       style="width:100%;border:1px solid #e5e5e5;border-radius:4px;padding:12px 14px;font-size:13px;outline:none;background:#f4f4f4;color:#777;cursor:not-allowed;">
                            </div>

                            @if(!$user->google_id)
                                <div style="border-top:1px solid #eee;margin-top:26px;padding-top:22px;margin-bottom:16px;">
                                    <h3 style="font-family:'Merriweather',serif;font-size:15px;font-weight:900;margin:0;">Update Password</h3>
                                </div>

                                <div style="margin-bottom:18px;">
                                    <label style="display:block;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;color:#111;margin-bottom:8px;">Current Password</label>
                                    <input type="password" name="current_password" 
                                           style="width:100%;border:1px solid #d4d4d4;border-radius:4px;padding:12px 14px;font-size:13px;outline:none;background:#fcfcfc;">
                                    @error('current_password')
                                        <span style="font-size:11px;color:#b91c1c;margin-top:4px;display:block;">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div style="margin-bottom:18px;">
                                    <label style="display:block;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;color:#111;margin-bottom:8px;">New Password</label>
                                    <input type="password" name="password" 
                                           style="width:100%;border:1px solid #d4d4d4;border-radius:4px;padding:12px 14px;font-size:13px;outline:none;background:#fcfcfc;">
                                    @error('password')
                                        <span style="font-size:11px;color:#b91c1c;margin-top:4px;display:block;">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div style="margin-bottom:24px;">
                                    <label style="display:block;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;color:#111;margin-bottom:8px;">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" 
                                           style="width:100%;border:1px solid #d4d4d4;border-radius:4px;padding:12px 14px;font-size:13px;outline:none;background:#fcfcfc;">
                                </div>
                            @endif

                            <button type="submit" 
                                    style="background:#111;color:#fff;border:none;border-radius:4px;padding:13px 26px;font-size:11px;font-weight:900;text-transform:uppercase;letter-spacing:0.1em;cursor:pointer;transition:background 0.2s;"
                                    onmouseover="this.style.background='#333'"
                                    onmouseout="this.style.background='#111'">
                                Save Settings
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>
