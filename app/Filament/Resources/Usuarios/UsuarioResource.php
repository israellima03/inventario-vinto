<?php

namespace App\Filament\Resources\Usuarios;

use App\Enums\Rol;
use App\Filament\Resources\Usuarios\Pages\ManageUsuarios;
use App\Models\Ministerio;
use App\Models\User;
use App\Services\UsuarioService;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class UsuarioResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'usuario';

    protected static ?string $pluralModelLabel = 'usuarios';

    protected static ?string $slug = 'usuarios';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Sistema';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nombre completo')
                ->required()
                ->minLength(3)
                ->maxLength(120)
                ->regex('/^[\pL\s.\'-]+$/u')
                ->validationMessages(['regex' => 'El nombre solo puede tener letras.'])
                ->trim()
                ->dehydrateStateUsing(fn (?string $state): string => Str::squish($state ?? '')),
            TextInput::make('telefono')
                ->label('Teléfono')
                ->placeholder('Ej.: 70000000')
                ->tel()
                ->telRegex('/^\+?\d(?:[\s-]?\d){6,14}$/')
                ->validationMessages(['regex' => 'Escribe un teléfono válido, de 7 a 15 números.'])
                ->trim(),
            TextInput::make('email')
                ->label('Correo')
                ->email()
                ->required()
                ->maxLength(150)
                ->trim()
                // En minúsculas, para que no se repita como Ana@ y ana@
                ->mutateStateForValidationUsing(fn (?string $state): ?string => Str::lower($state))
                ->dehydrateStateUsing(fn (?string $state): ?string => Str::lower($state))
                ->unique(ignoreRecord: true)
                ->validationMessages(['unique' => 'Ya hay un usuario con ese correo.'])
                ->helperText('Con este correo entrará al sistema.'),
            TextInput::make('password')
                ->label('Contraseña')
                ->password()
                ->revealable()
                ->autocomplete('new-password')
                ->required(fn (string $operation): bool => $operation === 'create')
                ->minLength(8)
                ->maxLength(72)
                // Si se deja vacía al editar, se conserva la que tenía
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->helperText(fn (string $operation): string => $operation === 'create'
                    ? 'Mínimo 8 caracteres. La persona podrá cambiarla después.'
                    : 'Déjala vacía para no cambiarla.')
                ->hidden(fn (?User $record): bool => self::esMiUsuario($record)),
            Radio::make('rol')
                ->label('¿Qué puede hacer?')
                ->options(Rol::class)
                ->required()
                ->live()
                ->disabled(fn (?User $record): bool => self::esMiUsuario($record))
                ->columnSpanFull(),
            Select::make('ministerios')
                ->label('Ministerios a su cargo')
                ->multiple()
                ->options(fn (): array => Ministerio::orderBy('nombre')->pluck('nombre', 'id')->all())
                ->required()
                ->visible(fn (Get $get): bool => in_array($get('rol'), [Rol::Encargado, Rol::Encargado->value], true))
                ->columnSpanFull(),
            Toggle::make('activo')
                ->default(true)
                ->helperText('Un usuario inactivo no puede entrar al sistema.')
                ->disabled(fn (?User $record): bool => self::esMiUsuario($record)),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->description(fn (User $record): string => $record->email)
                    ->searchable(['name', 'email'])
                    ->sortable(),
                TextColumn::make('rol')
                    ->badge()
                    ->placeholder('Sin rol'),
                TextColumn::make('ministerios.nombre')
                    ->label('Ministerios')
                    ->placeholder('-')
                    ->wrap(),
                TextColumn::make('telefono')
                    ->label('Teléfono')
                    ->placeholder('-'),
                IconColumn::make('activo')
                    ->boolean(),
            ])
            ->defaultSort('name')
            ->searchPlaceholder('Nombre o correo')
            ->recordActions([
                EditAction::make()
                    ->mutateRecordDataUsing(fn (array $data, User $record): array => [
                        ...$data,
                        'rol' => $record->rol?->value,
                        'ministerios' => $record->ministerios->modelKeys(),
                    ])
                    ->using(fn (User $record, array $data): User => app(UsuarioService::class)->guardar($data, $record)),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['roles', 'ministerios']);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageUsuarios::route('/'),
        ];
    }

    private static function esMiUsuario(?User $usuario): bool
    {
        return $usuario?->is(auth()->user()) ?? false;
    }
}