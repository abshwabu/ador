<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate the XML sitemap for search engines.
     */
    public function index(): Response
    {
        $today = now()->startOfDay()->toAtomString();

        $urls = [
            ['loc' => route('home'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('products.index'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('solutions.index'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('portfolio.index'), 'lastmod' => $today, 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('about.index'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('process.index'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('team.index'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('showroom.index'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('contact.index'), 'lastmod' => $today, 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        $products = Product::where('is_active', true)->orderBy('sort_order')->get();
        foreach ($products as $product) {
            $urls[] = [
                'loc' => route('products.show', $product),
                'lastmod' => ($product->updated_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        $projects = Project::where('is_active', true)->orderBy('sort_order')->get();
        foreach ($projects as $project) {
            $urls[] = [
                'loc' => route('portfolio.show', $project->slug),
                'lastmod' => ($project->updated_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
