<div style="background:#fff;border:1px dashed #d4d4d4;border-radius:8px;padding:56px 32px;text-align:center;">
    <h3 style="font-family:'Merriweather',serif;font-size:18px;font-weight:900;color:#222;margin:0 0 8px 0;">
        {{ $title }}
    </h3>
    <p style="color:#777;font-size:12px;max-width:340px;margin:0 auto 20px auto;line-height:1.6;">
        {{ $message }}
    </p>
    <a href="{{ route('frontend.home') }}" style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;background:#111;color:#fff;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:0.1em;border-radius:4px;text-decoration:none;">
        <span>Explore Articles</span>
        <span aria-hidden="true">→</span>
    </a>
</div>
