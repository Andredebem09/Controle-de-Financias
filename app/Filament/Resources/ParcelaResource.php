<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParcelaResource\Pages;
use App\Filament\Resources\ParcelaResource\RelationManagers;
use App\Models\Parcela;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class ParcelaResource extends Resource
{
    protected static ?string $model = Parcela::class;
    protected static ?string $navigationLabel = 'Parcelas';
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nome')
                ->label('Nome da Compra')
                ->required()
                ->maxLength(255),

                Forms\Components\Hidden::make('user_id')
                ->default(fn () => Auth::id())
                ->required(),

            Forms\Components\TextInput::make('valor_total')
                ->label('Valor Total')
                ->numeric()
                ->required()
                ->minValue(0),

            Forms\Components\TextInput::make('quantidade')
                ->label('Número de Parcelas')
                ->numeric()
                ->required()
                ->minValue(1),

            Forms\Components\DatePicker::make('vencimento')
                ->label('Vencimento da 1ª Parcela')
                ->required(),

            Forms\Components\Toggle::make('pago')
                ->label('Pago')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nome')->label('Compra'),
                Tables\Columns\TextColumn::make('valor_total')->money('BRL')->label('Valor Total'),
                Tables\Columns\TextColumn::make('quantidade')->label('Parcelas'),
                Tables\Columns\TextColumn::make('vencimento')->date('d/m/Y')->label('1ª Parcela'),
                Tables\Columns\BooleanColumn::make('pago')->label('Pago'),
                Tables\Columns\TextColumn::make('valor_total')->label('Valor por Parcela')
                    ->getStateUsing(fn ($record) => 'R$ ' . number_format($record->valorPorParcela(), 2, ',', '.')),
            ])
            ->filters([])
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
            ])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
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
            'index' => Pages\ListParcelas::route('/'),
            'create' => Pages\CreateParcela::route('/create'),
            'edit' => Pages\EditParcela::route('/{record}/edit'),
        ];
    }

      public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->where('user_id', Auth::id());
}
}
