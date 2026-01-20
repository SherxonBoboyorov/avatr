<?php

namespace App\Http\Controllers;

use App\Models\SeoMeta;
use Illuminate\Http\Request;

class SeoPageController extends Controller
{
    public function show(Request $request, ?string $any = null)
    {
        if (str_starts_with($request->path(), 'front/')) {
            $clean = preg_replace('#^front/#', '', $request->path());
            $clean = preg_replace('#/index\.html$#', '', $clean);
            return redirect('/' . trim($clean, '/') . '/', 301);
        }

        if (
            str_starts_with($request->path(), 'admin') ||
            str_starts_with($request->path(), 'storage')
        ) {
            abort(404);
        }

        $uriPath = parse_url($request->getRequestUri(), PHP_URL_PATH);
        $uriPath = rtrim($uriPath, '/');

        if ($uriPath === '') {
            $seoPath  = '/index.html';
            $htmlFile = public_path('front/index.html');
        } else {
            $seoPath  = $uriPath . '/index.html';
            $htmlFile = public_path('front' . $uriPath . '/index.html');
        }

        if (!file_exists($htmlFile)) {
            abort(404);
        }


        $seo = SeoMeta::where('page_path', $seoPath)
            ->where('is_active', true)
            ->first();

        $title       = $seo->title ?? 'Avatr';
        $description = $seo->description ?? '';
        $keywords    = $seo->keywords ?? '';
        $ogTitle     = $seo->og_title ?? $title;
        $ogDesc      = $seo->og_description ?? $description;
        $ogImage     = ($seo && $seo->og_image)
            ? asset('storage/' . $seo->og_image)
            : asset('front/img/avatr07/banner-07.webp');


        $html = file_get_contents($htmlFile);

        $html = preg_replace(
            '/<title>.*?<\/title>/is',
            '<title>' . e($title) . '</title>',
            $html
        );

        $html = preg_replace(
            '/<meta\s+name=["\']description["\'][^>]*>/i',
            '<meta name="description" content="' . e($description) . '">',
            $html
        );

        $html = preg_replace(
            '/<meta\s+name=["\']keywords["\'][^>]*>/i',
            '<meta name="keywords" content="' . e($keywords) . '">',
            $html
        );

        $html = preg_replace(
            '/<meta\s+property=["\']og:title["\'][^>]*>/i',
            '<meta property="og:title" content="' . e($ogTitle) . '">',
            $html
        );

        $html = preg_replace(
            '/<meta\s+property=["\']og:description["\'][^>]*>/i',
            '<meta property="og:description" content="' . e($ogDesc) . '">',
            $html
        );

        $html = preg_replace(
            '/<meta\s+property=["\']og:image["\'][^>]*>/i',
            '<meta property="og:image" content="' . e($ogImage) . '">',
            $html
        );

        // 1) avatr-06/index.html -> /avatr-06/
        $html = preg_replace('~href="([^"]+)/index\.html"~', 'href="/$1/"', $html);

        // 2) index.html -> /
        $html = preg_replace('~href="index\.html"~', 'href="/"', $html);


        $html = preg_replace('#(["\'])/img/#', '$1/front/img/', $html);

        $html = preg_replace('#(["\'])/assets/#', '$1/front/assets/', $html);

        return response($html, 200)
            ->header('Content-Type', 'text/html; charset=utf-8');
    }
}
