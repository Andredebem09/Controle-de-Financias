<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GanhosResource\Pages;
use App\Filament\Resources\GanhosResource\RelationManagers;
use App\Models\Ganhos;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class GanhosResource extends Resource
{
    protected static ?string $model = Ganhos::class;

protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Ganhos';
    protected static ?string $pluralLabel = 'Ganhos';
    protected static ?string $modelLabel = 'Ganho';
    protected static ?string $navigationGroup = 'Financeiro';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('user_id')
                    ->default(fn () => Auth::id()),

                Forms\Components\TextInput::make('descricao')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Salário, Mesada, Freelance'),

                Forms\Components\TextInput::make('valor')
                    ->required()
                    ->numeric()
                    ->prefix('R$'),

                Forms\Components\DatePicker::make('data')
                    ->required()
                    ->default(now()),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('descricao')
                    ->searchable(),

                Tables\Columns\TextColumn::make('valor')
                    ->money('BRL'),

                Tables\Columns\TextColumn::make('data')
                    ->date('d/m/Y'),

               Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->tooltip(fn($record) => $record->created_at->diffForHumans())
                    ->formatStateUsing(
                        fn($state) => Carbon::parse($state)
                            ->locale('pt_BR')
                            ->isoFormat('dddd, DD/MM/YYYY HH:mm')
                    )
                    ->sortable(),
            ])
            ->modifyQueryUsing(fn ($query) =>
                $query->where('user_id', Auth::id())
            )
            ->defaultSort('data', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->slideOver()
                    ->icon('heroicon-o-eye')
                    ->label('Visualizar')
                    ->extraModalFooterActions([
                        Tables\Actions\EditAction::make()
                            ->label('Editar')
                            ->color('info')
                            ->slideOver()
                            ->successNotification(null)
                            ->icon('heroicon-o-pencil-square')
                            ->after(function ($record, $livewire) {
                                $livewire->dispatch('refresh');

                                Notification::make()
                                    ->title('Conta atualizada')
                                    ->body("Informações do usuario {$record->name} foram editadas com sucesso.")
                                    ->icon('heroicon-o-user')
                                    ->success()
                                    ->send();

                                return redirect(static::getUrl('index'));
                            }),

                        Tables\Actions\DeleteAction::make()
                            ->label('Excluir')
                            ->icon('heroicon-o-trash')
                            ->requiresConfirmation()
                            ->modalHeading('Excluir Usuário')
                            ->modalDescription(fn($record) => "Tem certeza que deseja excluir {$record->name}?")
                            ->modalSubmitActionLabel('Sim, excluir')
                            ->successNotificationTitle(null)
                            ->after(function ($record, $livewire) {

                                Notification::make()
                                    ->title('Usuario exluido')
                                    ->body("A conta {$record->name} foi deletada dos nossos registros.")
                                    ->icon('heroicon-o-user')
                                    ->danger()
                                    ->send();

                                return redirect(static::getUrl('index'));
                            }),
                    ])
                        ]);
    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGanhos::route('/'),
            'create' => Pages\CreateGanhos::route('/create'),
            'edit' => Pages\EditGanhos::route('/{record}/edit'),
        ];
    }

      public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->where('user_id', Auth::id());
}
}
