<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Storage;
use App\Services\SeoService;

class Schema extends Component
{
    public $type;
    public $data;

    public function __construct($type = 'Organization', $data = [])
    {
        $this->type = $type;
        $this->data = $data;
    }

    public function render(): View|Closure|string
    {
        $schema = match ($this->type) {
            'NewsArticle' => $this->newsArticleSchema(),
            'BreadcrumbList' => $this->breadcrumbSchema(),
            default => $this->organizationSchema(),
        };

        return view('components.schema', [
            'json' => json_encode(
                $schema,
                JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE
            ),
        ]);
    }

    protected function organizationSchema()
    {
        $sameAs = array_values(array_filter([
            setting('social_twitter'),
            setting('social_linkedin'),
            setting('social_instagram'),
        ]));

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => setting('site_name', 'BizScoop'),
            'url' => app(SeoService::class)->homepageCanonical(),
            'sameAs' => $sameAs,
        ];

        if (setting('site_logo')) {
            $schema['logo'] = url(Storage::url(setting('site_logo')));
        }

        return $schema;
    }

    protected function newsArticleSchema()
    {
        $post = $this->data['post'];
        $translation = $post->translate();
        $seoData = app(SeoService::class)->forArticle($post);
        $image = $post->getFirstMediaUrl('featured_image');

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $translation?->title ?? $post->slug,
            'publisher' => [
                '@type' => 'Organization',
                'name' => setting('site_name', 'BizScoop'),
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $seoData['canonical'],
            ],
        ];

        $description = $seoData['description'] ?: ($translation?->excerpt ?? '');
        if ($description !== '') {
            $schema['description'] = $description;
        }
        if ($image !== '') {
            $schema['image'] = [url($image)];
        }
        if ($post->published_at) {
            $schema['datePublished'] = $post->published_at->toIso8601String();
        }
        if ($post->updated_at) {
            $schema['dateModified'] = $post->updated_at->toIso8601String();
        }
        if ($post->author) {
            $schema['author'] = [
                '@type' => 'Person',
                'name' => $post->author->name,
            ];
        }
        if (setting('site_logo')) {
            $schema['publisher']['logo'] = [
                '@type' => 'ImageObject',
                'url' => url(Storage::url(setting('site_logo'))),
            ];
        }

        return $schema;
    }

    protected function breadcrumbSchema()
    {
        $items = $this->data['items'] ?? [];
        $listItems = [];

        foreach ($items as $index => $item) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url']
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems
        ];
    }
}
