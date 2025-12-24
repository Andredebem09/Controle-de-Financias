<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandname('Financias Pessoais')
            ->login()
            ->sidebarCollapsibleOnDesktop(true)
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
              
            ])

             ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn(): string => <<<'HTML'
                <style>
                    .fi-sidebar {
                        background-color: #0f67d2ff !important;
                        color: #fff !important;
                        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                    }

                    .fi-sidebar-header,
                    aside header,
                    .fi-sidebar header {
                        background-color: #0f67d2ff !important;
                        border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
                        transition: all 0.3s ease;
                    }

                    .fi-sidebar * {
                        color: #fff !important;
                    }

                    .fi-sidebar-nav a {
                        color: #fff !important;
                        opacity: 0.9;
                        border-radius: 0.5rem;
                        padding: 0.55rem 0.75rem;
                        transition: all 0.2s ease;
                        background: transparent !important;
                        outline: none !important;
                    }

                    .fi-sidebar-nav a:hover {
                        opacity: 1;
                        background-color: rgba(255, 255, 255, 0.15) !important;
                        transform: translateX(3px);
                    }

                    .fi-sidebar-nav a[data-active="true"],
                    .fi-sidebar-nav a[aria-current="page"] {
                        background-color: rgba(255, 255, 255, 0.25) !important;
                        font-weight: 600;
                        transform: translateX(3px);
                        opacity: 1;
                    }

                    .fi-sidebar-nav a svg {
                        opacity: 0.9;
                        transition: opacity 0.2s;
                    }

                    .fi-sidebar-nav a:hover svg {
                        opacity: 1;
                    }

                    .fi-sidebar-nav a span {
                        transition: opacity 0.3s ease, transform 0.3s ease;
                    }

                    .fi-sidebar-collapse-button {
                        background-color: rgba(255, 255, 255, 0.15) !important;
                        border-radius: 0.5rem;
                        transition: all 0.2s ease;
                    }

                    .fi-sidebar-collapse-button:hover {
                        background-color: rgba(255, 255, 255, 0.25) !important;
                    }

                    .fi-sidebar-nav {
                        scrollbar-width: thin;
                        scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
                    }

                    .fi-sidebar-nav::-webkit-scrollbar {
                        width: 6px;
                    }

                    .fi-sidebar-nav::-webkit-scrollbar-thumb {
                        background: rgba(255, 255, 255, 0.3);
                        border-radius: 3px;
                    }

                    .fi-sidebar-nav::-webkit-scrollbar-thumb:hover {
                        background: rgba(255, 255, 255, 0.45);
                    }

                    @media (max-width: 1024px) {
                        .fi-sidebar {
                            padding-top: 0.5rem;
                        }

                        .fi-sidebar-nav a {
                            padding: 0.6rem 1rem;
                        }

                        [x-data*="sidebar"] {
                            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                        }
                    }

                    .fi-sidebar[data-collapsed="true"] {
                        transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                    }

                    .fi-sidebar[data-collapsed="true"] .fi-sidebar-nav a span {
                        opacity: 0;
                        transform: translateX(-10px);
                        transition: opacity 0.2s ease, transform 0.2s ease;
                    }

                    .fi-sidebar[data-collapsed="false"] .fi-sidebar-nav a span {
                        opacity: 1;
                        transform: translateX(0);
                        transition: opacity 0.3s ease 0.1s, transform 0.3s ease 0.1s;
                    }

                    .fi-sidebar[data-collapsed="true"] .fi-sidebar-nav a {
                        justify-content: center;
                        padding: 0.75rem;
                        transition: padding 0.3s ease, justify-content 0.3s ease;
                    }

                    .fi-sidebar[data-collapsed="false"] .fi-sidebar-nav a {
                        transition: padding 0.3s ease, justify-content 0.3s ease;
                    }

                    .fi-sidebar-header img,
                    .fi-sidebar-header svg {
                        transition: all 0.3s ease;
                    }

                    .fi-sidebar[data-collapsed="true"] .fi-sidebar-header img,
                    .fi-sidebar[data-collapsed="true"] .fi-sidebar-header svg {
                        transform: scale(0.8);
                    }

                    main {
                        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1), padding-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                    }
                </style>
                HTML,
            )

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
