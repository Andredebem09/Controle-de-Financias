<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GastoResource\Pages;
use App\Models\Gasto;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class GastoResource extends Resource
{
    protected static ?string $model = Gasto::class;

    protected static ?string $navigationLabel = 'Meus Gastos';
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Hidden::make('user_id')
                ->default(fn () => Auth::id())
                ->required(),

            Forms\Components\TextInput::make('descricao')
                ->label('Descrição')
                ->required()
                ->maxLength(255)
                ->placeholder('Ex: Aluguel, supermercado, etc.'),

            Forms\Components\TextInput::make('valor')
                ->label('Valor')
                ->numeric()
                ->required()
                ->minValue(0)
                ->placeholder('0,00'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('descricao')->searchable()->label('Descrição'),
                Tables\Columns\TextColumn::make('valor')->money('BRL', true)->label('Valor'),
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
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->slideOver()
                    ->icon('heroicon-o-eye')
                    ->label('Visualizar')
                    ->extraModalFooterActions([

                         Tables\Actions\EditAction::make()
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
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGastos::route('/'),
            'create' => Pages\CreateGasto::route('/create'),
            'edit' => Pages\EditGasto::route('/{record}/edit'),
        ];
    }

      public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->where('user_id', Auth::id());
}
}
