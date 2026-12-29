<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Pages\Inicio;
use App\Http\Controllers\EtiquetaController;
use App\Http\Controllers\FotoController;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->profile(isSimple: false) 
            ->brandName('Inventario IDP Vinto')
            ->brandLogo(fn () => view('filament.logo'))
            ->brandLogoHeight('3rem')
            ->colors([
                'primary' => [
                    50 => 'oklch(0.970 0.015 275.6)',
                    100 => 'oklch(0.940 0.030 275.6)',
                    200 => 'oklch(0.880 0.060 275.6)',
                    300 => 'oklch(0.780 0.100 275.6)',
                    400 => 'oklch(0.620 0.150 275.6)',
                    500 => 'oklch(0.450 0.160 275.6)',
                    600 => 'oklch(0.316 0.145 275.6)',
                    700 => 'oklch(0.286 0.135 275.6)',
                    800 => 'oklch(0.256 0.115 275.6)',
                    900 => 'oklch(0.226 0.095 275.6)',
                    950 => 'oklch(0.196 0.075 275.6)',
                ],
                'danger' => '#C6061D',
                'warning' => '#FAD610',
            ])
            ->darkMode(false)
            ->globalSearch(false)
            ->userMenu(false)
            ->renderHook(
                PanelsRenderHook::TOPBAR_END,
                fn () => view('filament.usuario'),
            )
            ->renderHook(
                PanelsRenderHook::FOOTER,
                fn () => view('filament.pie'),
            )
            // La cámara para fotos se usa en varios formularios
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render("@vite('resources/js/camara.js')"),
            )
            // El lector de QR solo se carga en el Inicio
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render("@vite('resources/js/escaner.js')"),
                scopes: Inicio::class,
            )
            // Etiquetas y fotos: piden haber iniciado sesión
            ->authenticatedRoutes(function (): void {
                Route::get('/etiquetas/imprimir', [EtiquetaController::class, 'imprimir'])->name('etiquetas.imprimir');
                Route::get('/etiquetas/pdf', [EtiquetaController::class, 'pdf'])->name('etiquetas.pdf');
                Route::get('/fotos/{ruta}', FotoController::class)
                    ->where('ruta', '(bienes|lotes)/[A-Za-z0-9._-]+')
                    ->name('fotos.ver');
            })
            ->sidebarWidth('16rem')
            ->navigationGroups([
                'Inventario',
                'Operaciones',
                'Conteo',
                'Organización',
                'Sistema',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
