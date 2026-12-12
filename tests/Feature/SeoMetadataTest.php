<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use App\Services\SeoService;
use App\View\Components\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_has_useful_metadata_when_settings_are_missing_or_blank(): void
    {
        Setting::updateOrCreate(
            ['key' => 'default_meta_title'],
            ['value' => '', 'group' => 'seo', 'type' => 'text'],
        );
        Setting::updateOrCreate(
            ['key' => 'default_meta_description'],
            ['value' => '', 'group' => 'seo', 'type' => 'text'],
        );

        $seo = app(SeoService::class)->forHomepage();

        $this->assertSame('BizScoop | GCC & MENA Business News, Finance & Insights', $seo['title']);
        $this->assertStringContainsString('business news', strtolower($seo['description']));
        $this->assertLessThanOrEqual(160, mb_strlen($seo['description']));
    }

    public function test_article_seo_uses_social_fields_and_rejects_similar_but_foreign_canonical_hosts(): void
    {
        Setting::updateOrCreate(
            ['key' => 'seo_canonical_base'],
            ['value' => 'https://bizscoopmena.com', 'group' => 'seo', 'type' => 'text'],
        );
        Cache::forget('seo_canonical_base');

        $author = User::factory()->create();
        $category = Category::create(['name' => ['en' => 'Technology'], 'slug' => 'technology']);
        $post = Post::create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'slug' => 'sample-story',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $post->translations()->create([
            'locale' => 'en',
            'title' => 'Sample headline',
            'excerpt' => 'Sample summary',
            'content' => 'Sample body',
        ]);
        $post->seoMeta()->create([
            'canonical_url' => 'https://bizscoopmena.com.attacker.example/article/sample-story',
            'og_title' => 'Social headline',
            'og_description' => 'Social summary',
        ]);

        $seo = app(SeoService::class)->forArticle($post->fresh());
        $schemaHtml = (new Schema('NewsArticle', ['post' => $post->fresh()]))->render()->render();

        $this->assertSame('https://bizscoopmena.com/article/sample-story', $seo['canonical']);
        $this->assertSame('Social headline', $seo['ogTitle']);
        $this->assertSame('Social summary', $seo['ogDescription']);
        $this->assertSame('article', $seo['ogType']);
        $this->assertStringContainsString('NewsArticle', $schemaHtml);
        $this->assertStringContainsString('datePublished', $schemaHtml);
        $this->assertStringContainsString('mainEntityOfPage', $schemaHtml);

        $post->translations()->update(['title' => '</script><script>alert(1)</script>']);
        $safeSchemaHtml = (new Schema('NewsArticle', ['post' => $post->fresh()]))->render()->render();
        $this->assertStringNotContainsString('</script><script>alert(1)</script>', $safeSchemaHtml);
        $this->assertStringContainsString('\\u003C', $safeSchemaHtml);
    }

    public function test_search_highlights_user_query_without_rendering_it_as_html(): void
    {
        $author = User::factory()->create();
        $category = Category::create(['name' => ['en' => 'Technology'], 'slug' => 'technology']);
        $post = Post::create([
            'author_id' => $author->id,
            'category_id' => $category->id,
            'slug' => 'search-safety-story',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $post->translations()->create([
            'locale' => 'en',
            'title' => 'Threat report: <img src=x onerror=alert(1)>',
            'excerpt' => 'A security update',
            'content' => 'A story body',
        ]);

        $response = $this->get('/search?q=' . urlencode('<img src=x onerror=alert(1)>'));

        $response->assertOk();
        $response->assertDontSee('<img src=x onerror=alert(1)>', false);
        $response->assertSee('&lt;img src=x onerror=alert(1)&gt;', false);
    }
}
