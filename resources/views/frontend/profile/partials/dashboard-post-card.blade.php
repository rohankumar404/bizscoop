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
            <p class="post-meta" style="font-size:10px;color:#888;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.05em;">
                {{ $post->published_at->format('M d, Y') }} &bull; By {{ $post->author->name ?? 'Admin' }}
            </p>
            <a href="{{ route('frontend.article.show', $post->slug) }}" class="post-title" style="display:block;font-size:15px;font-weight:800;color:#111;text-decoration:none;margin-bottom:5px;line-height:1.35;">
                {{ $post->translate()?->title }}
            </a>
            <p style="font-size:12px;color:#666;line-height:1.45;margin:0;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                {{ $post->translate()?->excerpt }}
            </p>
        </div>
        <div style="margin-top:10px;display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
            <a href="{{ route('frontend.article.show', $post->slug) }}" style="font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;color:#111;text-decoration:none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                Read Article →
            </a>
            <form action="{{ route('frontend.article.interactions.' . $actionType, $post->id) }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" style="background:none;border:none;padding:0;color:#b91c1c;font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:0.05em;cursor:pointer;display:flex;align-items:center;gap:4px;"
                        onmouseover="this.style.textDecoration='underline'"
                        onmouseout="this.style.textDecoration='none'">
                    ✕ Remove from list
                </button>
            </form>
        </div>
    </div>
</article>
