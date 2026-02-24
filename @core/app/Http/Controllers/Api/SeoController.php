<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\SeoPage;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Get SEO for a single page by key (e.g. default, home, services, contact).
     */
    public function page($key)
    {
        $page = SeoPage::where('page_key', $key)->first();
        $data = $this->formatSeoPage($page, $key);
        return response()->json(array_merge(['success' => true], $data));
    }

    /**
     * Get all SEO pages (for layout default + per-page overrides).
     */
    public function pages()
    {
        $pages = SeoPage::all()->keyBy('page_key');
        $out = [];
        foreach (['default', 'home', 'services', 'contact'] as $key) {
            $page = $pages->get($key);
            $out[$key] = $this->formatSeoPage($page, $key);
        }
        return response()->json(['success' => true, 'seo_pages' => $out]);
    }

    private function formatSeoPage($page, $key)
    {
        $title = $page->meta_title ?? null;
        $description = $page->meta_description ?? null;
        $keywords = $page->meta_keywords ?? null;
        $noindex = $page ? (bool) $page->noindex : false;
        $ogImage = null;
        if ($page && !empty($page->og_image)) {
            $img = get_attachment_image_by_id($page->og_image);
            $ogImage = is_array($img) && !empty($img['img_url']) ? $img['img_url'] : null;
        }
        return [
            'page_key' => $key,
            'meta_title' => $title,
            'meta_description' => $description,
            'meta_keywords' => $keywords,
            'og_image' => $ogImage,
            'noindex' => $noindex,
        ];
    }
}
