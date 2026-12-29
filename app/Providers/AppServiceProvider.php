<?php

namespace App\Providers;

use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Support\View\Components\ModalComponent;
use Illuminate\Support\ServiceProvider;
use App\Models\Ambiente;
use App\Models\Categoria;
use App\Models\Ministerio;
use App\Policies\OrganizacionPolicy;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Ambientes, ministerios y categorías comparten la misma regla
        foreach ([Ambiente::class, Ministerio::class, Categoria::class] as $modelo) {
            Gate::policy($modelo, OrganizacionPolicy::class);
        }

        // Un clic fuera del cuadro no lo cierra: así no se pierde lo escrito
        ModalComponent::closedByClickingAway(false);

        // El título con la X y los botones quedan siempre a la vista
        CreateAction::configureUsing(fn (CreateAction $action) => $action->stickyModalHeader()->stickyModalFooter());
        EditAction::configureUsing(fn (EditAction $action) => $action->stickyModalHeader()->stickyModalFooter());
    }
}
