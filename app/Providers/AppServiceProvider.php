<?php

namespace App\Providers;

use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::share('resolveImage', function (?string $path, string $fallback = ''): string {
            if (! $path) {
                return $fallback ? asset($fallback) : '';
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
                return $path;
            }

            if (str_starts_with($path, 'images/')) {
                return asset($path);
            }

            // If file was saved to private storage, mirror it to public storage
            $publicFile = storage_path('app/public/'.$path);
            $privateFile = storage_path('app/private/'.$path);
            if (! file_exists($publicFile) && file_exists($privateFile)) {
                @mkdir(dirname($publicFile), 0755, true);
                @copy($privateFile, $publicFile);
            }

            // If file exists in public/images/, return it directly
            if (! file_exists($publicFile) && file_exists(public_path('images/'.$path))) {
                return asset('images/'.$path);
            }

            // If file still does not exist on disk, use fallback if provided
            if (! file_exists($publicFile) && $fallback) {
                return asset($fallback);
            }

            return asset('storage/'.$path);
        });

        View::composer('*', function ($view): void {
            if (! $view->offsetExists('settings')) {
                $view->with('settings', Setting::instance());
            }
        });

        View::composer(['layouts.app', 'partials.footer'], function ($view): void {
            $request = request();

            if (! $request->attributes->has('adorn_shared_nav')) {
                $request->attributes->set('adorn_shared_nav', [
                    'navProducts' => Product::where('is_active', true)->orderBy('sort_order')->get(),
                    'navServices' => Service::where('is_active', true)->orderBy('sort_order')->get(),
                    'navProjects' => Project::where('is_active', true)->orderBy('sort_order')->take(6)->get(),
                    'navGalleryItems' => GalleryItem::where('is_active', true)->orderBy('sort_order')->get(),
                ]);
            }

            $view->with($request->attributes->get('adorn_shared_nav'));
        });
    }
}
