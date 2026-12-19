@php
    $translation = $post->translate();
    $seo         = $post->seoMeta;
@endphp

<x-frontend-layout :seoData="$seoData">
    <x-schema type="NewsArticle" :data="['post' => $post]" />
    <x-schema type="BreadcrumbList" :data="['items' => [
        ['name' => 'Home', 'url' => app(\App\Services\SeoService::class)->homepageCanonical()],
        ['name' => $post->category->getTranslation('name', app()->getLocale()), 'url' => app(\App\Services\SeoService::class)->sectionCanonical($post->category->slug)],
        ['name' => $translation->title, 'url' => $seoData['canonical']],
    ]]" />
    {{-- Reading Progress Bar --}}
    <div style="position:fixed;top:0;left:0;width:100%;height:3px;z-index:9999;pointer-events:none;">
        <div id="readingProgress" style="height:100%;background:#000;width:0%;transition:width 0.1s ease;box-shadow:0 0 10px rgba(0,0,0,0.5);"></div>
    </div>

    <div class="wrap" style="padding-top:16px;padding-bottom:50px;">
        <style>
            .article-header-block {
                padding: 20px 28px 14px 28px;
                background: linear-gradient(to bottom, #fafafa, #fff);
            }
            .article-featured-media {
                width: 100%;
                height: clamp(220px, 44vh, 430px);
                overflow: hidden;
                position: relative;
                background: #f5f5f5;
            }
            .article-body-pad {
                padding: 28px 32px;
            }
            .article-footer-pad {
                padding: 0 32px 32px 32px;
            }
            .article-related-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
            }
            @media (max-width: 767px) {
                .article-header-block { padding: 16px 16px 12px 16px; }
                .article-body-pad { padding: 20px 16px; }
                .article-footer-pad { padding: 0 16px 24px 16px; }
                .article-related-grid { grid-template-columns: 1fr; }
            }
        </style>
        <div class="flex gap-8 home-main-layout">

            {{-- ─────────────── MAIN ARTICLE ─────────────── --}}
            <div class="home-main-column" style="flex:1;min-width:0;">
                <article style="background:#fff;box-shadow:0 10px 30px rgba(0,0,0,0.05);border-radius:8px;overflow:hidden;">
                    
                    {{-- Article Header (Compact & Engaging Above-the-Fold) --}}
                    <div class="article-header-block">
                        {{-- Breadcrumb --}}
                        <nav style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;color:#000;margin-bottom:10px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <a href="{{ route('frontend.home') }}" style="color:inherit;text-decoration:none;opacity:0.7;transition:opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">Home</a>
                            <span style="color:#ddd;">/</span>
                            <a href="{{ route('frontend.category.show', $post->category->slug) }}" style="color:inherit;text-decoration:none;opacity:0.7;transition:opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">
                                {{ $post->category->getTranslation('name', app()->getLocale()) }}
                            </a>
                            <span style="color:#ddd;">/</span>
                            <span aria-current="page" style="max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:0.55;">
                                {{ $translation->title }}
                            </span>
                        </nav>

                        <h1 style="font-family:'Merriweather',serif;font-size:clamp(24px,2.2vw,31px);font-weight:900;color:#111;line-height:1.2;margin:0 0 12px 0;letter-spacing:-0.025em;">
                            {{ $translation->title }}
                        </h1>

                        {{-- Unified Meta, Interactions & Share Bar --}}
                        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding-top:12px;border-top:1px solid #f0f0f0;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:36px;height:36px;border-radius:10px;background:#f0f0f0;overflow:hidden;flex-shrink:0;box-shadow:0 2px 6px rgba(0,0,0,0.06);">
                                    @if($post->author->hasMedia('avatar'))
                                        <img src="{{ $post->author->getFirstMediaUrl('avatar') }}" alt="{{ $post->author->name }}" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:900;color:#999;">
                                            {{ strtoupper(substr($post->author->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <p style="font-size:12px;font-weight:800;color:#111;margin:0;line-height:1.2;">{{ $post->author->name }}</p>
                                    <p style="font-size:11px;color:#777;margin:2px 0 0 0;display:flex;align-items:center;gap:6px;">
                                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                                        <span style="opacity:0.35;">|</span>
                                        <span style="display:flex;align-items:center;gap:3px;">
                                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                            {{ $post->reading_time ?? '3' }} min read
                                        </span>
                                    </p>
                                </div>
                            </div>

                            {{-- Right side: User Actions + Social Share --}}
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                                @auth
                                    @php
                                        $interaction = DB::table('post_user_interactions')
                                            ->where('user_id', auth()->id())
                                            ->where('post_id', $post->id)
                                            ->first();
                                        $isLiked = $interaction?->is_liked ?? false;
                                        $isFavorite = $interaction?->is_favorite ?? false;
                                        $isBookmarked = $interaction?->is_bookmarked ?? false;
                                    @endphp
                                    
                                    <div style="display:flex;flex-wrap:wrap;gap:6px;" 
                                         x-data="{ 
                                             liked: @json($isLiked), 
                                             favorite: @json($isFavorite), 
                                             bookmarked: @json($isBookmarked),
                                             async toggleAction(type) {
                                                 try {
                                                     const response = await fetch(`/article/{{ $post->id }}/interaction/${type}`, {
                                                         method: 'POST',
                                                         headers: {
                                                             'Content-Type': 'application/json',
                                                             'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                                         }
                                                     });
                                                     const data = await response.json();
                                                     if (type === 'like') this.liked = data.liked;
                                                     if (type === 'favorite') this.favorite = data.favorite;
                                                     if (type === 'bookmark') this.bookmarked = data.bookmarked;
                                                 } catch (e) {
                                                     console.error(e);
                                                 }
                                             }
                                         }">
                                        
                                        {{-- Like button --}}
                                        <button @click="toggleAction('like')" 
                                                class="btn-point flex items-center gap-1 px-2.5 py-1 border text-[10px] font-bold uppercase tracking-wider transition-all"
                                                :style="liked ? 'background:#ef4444;color:#fff;border-color:#ef4444;' : 'background:#fff;color:#ef4444;border-color:#fca5a5;'"
                                                style="cursor:pointer;border-radius:4px;outline:none;">
                                            <svg width="11" height="11" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                            </svg>
                                            <span x-text="liked ? 'Liked' : 'Like'"></span>
                                        </button>

                                        {{-- Favorite button --}}
                                        <button @click="toggleAction('favorite')" 
                                                class="btn-point flex items-center gap-1 px-2.5 py-1 border text-[10px] font-bold uppercase tracking-wider transition-all"
                                                :style="favorite ? 'background:#eab308;color:#fff;border-color:#eab308;' : 'background:#fff;color:#eab308;border-color:#fde047;'"
                                                style="cursor:pointer;border-radius:4px;outline:none;">
                                            <svg width="11" height="11" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                            </svg>
                                            <span x-text="favorite ? 'Favorite' : 'Favorite'"></span>
                                        </button>

                                        {{-- Read Later / Bookmark button --}}
                                        <button @click="toggleAction('bookmark')" 
                                                class="btn-point flex items-center gap-1 px-2.5 py-1 border text-[10px] font-bold uppercase tracking-wider transition-all"
                                                :style="bookmarked ? 'background:#2563eb;color:#fff;border-color:#2563eb;' : 'background:#fff;color:#2563eb;border-color:#93c5fd;'"
                                                style="cursor:pointer;border-radius:4px;outline:none;">
                                            <svg width="11" height="11" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M17 3H7c-1.1 0-1.99.9-1.99 2L5 21l7-3 7 3V5c0-1.1-.9-2-2-2z"/>
                                            </svg>
                                            <span x-text="bookmarked ? 'Saved' : 'Save'"></span>
                                        </button>
                                    </div>
                                @else
                                    <a href="{{ route('login') }}" style="display:inline-flex;align-items:center;gap:5px;font-size:10px;color:#555;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;padding:5px 10px;border:1px solid #e5e5e5;border-radius:4px;background:#fafafa;text-decoration:none;transition:all 0.2s;" onmouseover="this.style.borderColor='#000';this.style.color='#000'" onmouseout="this.style.borderColor='#e5e5e5';this.style.color='#555'">
                                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                                        <span>Sign in to save</span>
                                    </a>
                                @endauth

                                <div style="width:1px;height:20px;background:#e5e5e5;"></div>

                                {{-- Social Float --}}
                                <div style="display:flex;gap:6px;" x-data="{ copied: false }">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" rel="noopener"
                                       style="width:28px;height:28px;background:#111;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;text-decoration:none;border-radius:50%;transition:all 0.2s;"
                                       onmouseover="this.style.background='#3b5998';this.style.transform='translateY(-1px)'" onmouseout="this.style.background='#111';this.style.transform='translateY(0)'" title="Share on Facebook">f</a>
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}" target="_blank" rel="noopener"
                                       style="width:28px;height:28px;background:#111;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;text-decoration:none;border-radius:50%;transition:all 0.2s;"
                                       onmouseover="this.style.background='#1da1f2';this.style.transform='translateY(-1px)'" onmouseout="this.style.background='#111';this.style.transform='translateY(0)'" title="Share on X/Twitter">t</a>
                                    <button type="button" @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 1800)"
                                            style="width:28px;height:28px;background:#111;color:#fff;border:none;cursor:pointer;font-size:11px;border-radius:50%;display:flex;align-items:center;justify-content:center;transition:all 0.2s;" 
                                            onmouseover="this.style.background='#000';this.style.transform='translateY(-1px)'" onmouseout="this.style.background='#111';this.style.transform='translateY(0)'"
                                            :title="copied ? 'Copied!' : 'Copy link'">
                                        <span x-show="!copied">🔗</span>
                                        <span x-show="copied" style="font-size:10px;color:#4ade80;">✓</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Featured Image (Immediately Visible Above the Fold) --}}
                    @if($post->hasMedia('featured_image'))
                        @php $featuredMedia = $post->getFirstMedia('featured_image'); @endphp
                        <figure style="margin:0;">
                            <div class="article-featured-media">
                                <img src="{{ $featuredMedia->getUrl() }}"
                                     srcset="{{ $featuredMedia->getSrcset('webp') }}"
                                     sizes="(max-width: 800px) 100vw, 800px"
                                     width="{{ $featuredMedia->width }}"
                                     height="{{ $featuredMedia->height }}"
                                     fetchpriority="high" decoding="async"
                                     alt="{{ $featuredMedia->getCustomProperty('alt') ?: $translation->title }}"
                                     style="width:100%;height:100%;object-fit:cover;transition:transform 0.8s ease;"
                                     onmouseover="this.style.transform='scale(1.03)'" onmouseout="this.style.transform='scale(1)'">
                                <div style="position:absolute;inset:0;box-shadow:inset 0 -80px 80px -80px rgba(0,0,0,0.3);pointer-events:none;"></div>
                            </div>
                            @if($featuredMedia->getCustomProperty('caption'))
                                <figcaption style="font-size:11px;color:#777;padding:10px 28px;background:#fcfcfc;border-bottom:1px solid #f0f0f0;font-style:italic;display:flex;align-items:center;gap:6px;">
                                    <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>
                                    {{ $featuredMedia->getCustomProperty('caption') }}
                                </figcaption>
                            @endif
                        </figure>
                    @endif

                    {{-- Body Content --}}
                    <div class="article-body article-body-pad" style="font-size:18px;line-height:1.75;color:#222;max-width:800px;margin:0 auto;">
                        <style>
                            .article-body p { margin-bottom: 24px; }
                            .article-body h2 { font-family: 'Merriweather', serif; font-size: 28px; font-weight: 900; color: #111; margin: 40px 0 20px; line-height: 1.2; }
                            .article-body h3 { font-family: 'Merriweather', serif; font-size: 22px; font-weight: 900; color: #111; margin: 30px 0 15px; }
                            .article-body blockquote { border-left: 5px solid #000; padding: 5px 0 5px 25px; margin: 35px 0; font-style: italic; color: #444; font-size: 1.2em; line-height: 1.5; background: #fff8f8; }
                            .article-body img { width: 100%; height: auto; margin: 35px 0; border-radius: 4px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
                            .article-body ul { margin-bottom: 24px; padding-left: 20px; list-style: disc; }
                            .article-body li { margin-bottom: 8px; }
                        </style>
                        {!! $translation->content !!}
                    </div>

                    {{-- Tags & Share Bottom --}}
                    <div class="article-footer-pad">
                        @if($post->tags->count() > 0)
                            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:30px;">
                                @foreach($post->tags as $tag)
                                    <a href="#" style="padding:6px 14px;background:#fff;border:1px solid #eee;color:#777;font-size:11px;font-weight:800;text-transform:uppercase;text-decoration:none;border-radius:4px;transition:all 0.2s;" 
                                       onmouseover="this.style.borderColor='#000';this.style.color='#000';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'"
                                       onmouseout="this.style.borderColor='#eee';this.style.color='#777';this.style.boxShadow='none'">
                                        #{{ $tag->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        {{-- Author Bio Card --}}
                        <div style="background:#f9f9f9;border-radius:12px;padding:25px;display:flex;gap:20px;align-items:center;border:1px solid #f0f0f0;">
                            <div style="width:70px;height:70px;border-radius:50%;background:#ddd;overflow:hidden;flex-shrink:0;">
                                @if($post->author->hasMedia('avatar'))
                                    <img src="{{ $post->author->getFirstMediaUrl('avatar') }}" style="width:100%;height:100%;object-fit:cover;">
                                @endif
                            </div>
                            <div style="flex:1;">
                                <p style="font-size:10px;font-weight:900;text-transform:uppercase;color:#000;letter-spacing:0.1em;margin-bottom:4px;">Journalist</p>
                                <div style="font-size:18px;font-weight:900;color:#111;margin-bottom:6px;">{{ $post->author->name }}</div>
                                <p style="font-size:13px;color:#666;line-height:1.5;margin:0;">
                                    Expert contributor at Bizscoop specializing in global market analysis and high-integrity business journalism.
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Bottom Ad Slot --}}
                <div style="margin-top:30px; margin-bottom:20px; overflow:hidden; border-radius:8px;">
                    <x-ad-banner position="article_bottom" />
                </div>

                {{-- Related Stories (Attractive Grid) --}}
                @if($relatedPosts->count() > 0)
                    <div style="margin-top:50px;">
                        <div class="sec-head" style="margin-bottom:20px;"><h2 class="sec-title" style="font-size:20px;">You Might Also Like</h2></div>
                        <div class="article-related-grid">
                            @foreach($relatedPosts->take(3) as $related)
                                <div style="background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 5px 15px rgba(0,0,0,0.03);transition:transform 0.3s ease;"
                                     onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                    <a href="{{ route('frontend.article.show', $related->slug) }}" style="display:block;aspect-ratio:16/10;position:relative;background:#eee;text-decoration:none;">
                                        @if($related->hasMedia('featured_image'))
                                            <img src="{{ $related->getFirstMediaUrl('featured_image') }}" style="width:100%;height:100%;object-fit:cover;">
                                        @endif
                                        <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.4), transparent);"></div>
                                        <div style="position:absolute;bottom:12px;left:12px;right:12px;">
                                            <span style="display:inline-block;background:#000;color:#fff;font-size:8px;font-weight:900;text-transform:uppercase;padding:2px 6px;border-radius:2px;margin-bottom:6px;">
                                                {{ $related->category->getTranslation('name', 'en') }}
                                            </span>
                                            <h3 style="font-size:13px;font-weight:800;color:#fff;line-height:1.3;margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                                {{ $related->translate()->title }}
                                            </h3>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- ─────────────── SIDEBAR ─────────────── --}}
            <div class="home-sidebar" style="width:320px;flex-shrink:0;">
                <div class="sidebar-sticky" style="position:sticky;top:80px;display:flex;flex-direction:column;gap:20px;">

                    {{-- Ad Slot (Premium Card) --}}
                    <div style="background:#fff;padding:15px;border-radius:8px;box-shadow:0 4px 15px rgba(0,0,0,0.03);border:1px solid #f0f0f0;">
                        <p style="font-size:8px;font-weight:900;color:#ccc;text-align:center;text-transform:uppercase;margin-bottom:8px;">Advertisement</p>
                        <x-ad-banner position="article_sidebar" />
                    </div>

                    {{-- Trending (Numbering Style) --}}
                    <div style="background:#fff;padding:20px;border-radius:8px;box-shadow:0 4px 15px rgba(0,0,0,0.03);border:1px solid #f0f0f0;">
                        <div class="sec-head" style="margin-bottom:15px;"><h2 class="sec-title">Trending</h2></div>
                        <div style="display:flex;flex-direction:column;gap:12px;">
                            @foreach($sidebarTrendingArticles->take(5) as $i => $tp)
                                <div style="display:flex;gap:12px;align-items:flex-start;padding-bottom:12px;border-bottom:1px solid #f5f5f5;">
                                    <div style="font-size:28px;font-weight:900;color:#f0f0f0;line-height:1;min-width:32px;">{{ $i + 1 }}</div>
                                    <div style="flex:1;">
                                        <a href="{{ route('frontend.article.show', $tp->slug) }}" 
                                           style="font-size:13px;font-weight:800;color:#111;line-height:1.35;text-decoration:none;display:block;transition:color 0.2s;"
                                           onmouseover="this.style.color='#000'" onmouseout="this.style.color='#111'">{{ $tp->translate()->title }}</a>
                                        <p style="font-size:10px;color:#aaa;margin-top:4px;text-transform:uppercase;font-weight:700;">{{ $tp->published_at->format('M d, Y') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Newsletter (Premium Dark) --}}
                    <div style="background:#111;padding:25px;border-radius:8px;color:#fff;box-shadow:0 10px 30px rgba(0,0,0,0.1);position:relative;overflow:hidden;">
                        <div style="position:absolute;top:-20px;right:-20px;width:100px;height:100px;background:#000;border-radius:50%;opacity:0.1;filter:blur(40px);"></div>
                        <div style="font-size:11px;font-weight:900;text-transform:uppercase;letter-spacing:0.15em;border-top:2px solid #000;padding-top:8px;margin-bottom:12px;">
                            The Briefing
                        </div>
                        <h2 style="font-size:18px;font-weight:900;margin-bottom:8px;">Business in your inbox.</h2>
                        <p style="font-size:11px;color:#aaa;margin-bottom:20px;line-height:1.6;">Essential insights and top stories, delivered every morning.</p>
                        <form 
                            x-data="{
                                email: '',
                                loading: false,
                                sent: false,
                                message: '',
                                async submit() {
                                    if(!this.email) return;
                                    this.loading = true;
                                    this.message = '';
                                    try {
                                        const response = await fetch('{{ route('frontend.newsletter.subscribe') }}', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Accept': 'application/json'
                                            },
                                            body: JSON.stringify({ email: this.email })
                                        });
                                        const result = await response.json();
                                        this.message = result.message;
                                        if (response.ok) {
                                            this.sent = true;
                                            this.email = '';
                                        }
                                    } catch (e) {
                                        this.message = 'Something went wrong.';
                                    } finally {
                                        this.loading = false;
                                    }
                                }
                            }"
                            @submit.prevent="submit"
                            style="display:flex;flex-direction:column;gap:10px;"
                        >
                            <template x-if="!sent">
                                <div style="display:flex;flex-direction:column;gap:10px;">
                                    <input type="email" x-model="email" required placeholder="email@address.com" style="background:#222;border:1px solid #333;padding:12px;font-size:12px;color:#fff;outline:none;border-radius:4px;">
                                    <button type="submit" :disabled="loading" style="background:#000;color:#fff;font-size:11px;font-weight:900;text-transform:uppercase;padding:14px;border:none;cursor:pointer;border-radius:4px;transition:all 0.3s;display:flex;align-items:center;justify-content:center;gap:5px;" onmouseover="this.style.background='#333'" onmouseout="this.style.background='#000'">
                                        <svg x-show="loading" width="12" height="12" viewBox="0 0 24 24" style="animation: spin 1s linear infinite;"><path fill="currentColor" d="M12 4V2A10 10 0 0 0 2 12h2a8 8 0 0 1 8-8Z"/></svg>
                                        <span x-text="loading ? '...' : 'Join 50k+ Readers'"></span>
                                    </button>
                                    <template x-if="message">
                                        <span x-text="message" style="font-size:10px;font-weight:bold;color:#ff6b6b;margin-top:-5px;"></span>
                                    </template>
                                </div>
                            </template>
                            <template x-if="sent">
                                <div style="text-align:center;padding:15px;background:rgba(255,255,255,0.05);border-radius:4px;border:1px solid rgba(255,255,255,0.1);">
                                    <div style="font-size:24px;color:#4ade80;margin-bottom:5px;">✓</div>
                                    <p style="font-size:11px;font-weight:bold;color:#fff;margin:0;" x-text="message"></p>
                                </div>
                            </template>
                        </form>
                    </div>

                    {{-- Dynamic Poll --}}
                    <x-reader-poll />

                </div>
            </div>{{-- /sidebar --}}
        </div>
    </div>

    <script>
        window.onscroll = function() {
            var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            var scrolled = (winScroll / height) * 100;
            document.getElementById("readingProgress").style.width = scrolled + "%";
        };
    </script>
    
    @auth
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Record reading history after 2 seconds of reading
                setTimeout(() => {
                    fetch(`/article/{{ $post->id }}/interaction/history`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                }, 2000);
            });
        </script>
    @endauth
</x-frontend-layout>
