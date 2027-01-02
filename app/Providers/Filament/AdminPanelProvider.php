<?php

namespace App\Providers\Filament;

use App\Models\Setting;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Adorn Trading PLC')
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('2.75rem')
            ->favicon(asset('favicon.ico'))
            ->colors([
                'primary' => Color::hex('#f5a337'),
                'gray' => Color::hex('#042641'),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                function (): HtmlString {
                    $primary = '#042641';
                    $secondary = '#031b2e';
                    $surface = '#073357';
                    $accent = '#f5a337';

                    try {
                        $setting = Setting::first();
                        if ($setting) {
                            $primary = $setting->color_primary ?: $primary;
                            $secondary = $setting->color_secondary ?: $secondary;
                            $surface = $setting->color_surface ?: $surface;
                            $accent = $setting->color_accent ?: $accent;
                        }
                    } catch (\Throwable) {
                        // Fallback to defaults before migrations run.
                    }

                    return new HtmlString("
                        <style>
                            .fi-simple-layout,
                            .fi-layout {
                                background-color: {$primary} !important;
                            }
                            .fi-simple-main {
                                background-color: {$surface} !important;
                                border: 1px solid color-mix(in srgb, {$accent} 25%, transparent) !important;
                            }
                            .fi-sidebar {
                                background-color: {$secondary} !important;
                                border-color: rgba(255, 255, 255, 0.08) !important;
                            }
                            .fi-topbar {
                                background-color: color-mix(in srgb, {$primary} 95%, transparent) !important;
                                border-color: rgba(255, 255, 255, 0.08) !important;
                            }
                        </style>
                    ");
                }
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
