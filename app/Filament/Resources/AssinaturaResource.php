<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AssinaturaResource\Pages;
use App\Filament\Resources\AssinaturaResource\RelationManagers;
use App\Models\Assinatura;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class AssinaturaResource extends Resource
{
    protected static ?string $model = Assinatura::class;
    protected static ?string $navigationLabel = 'Assinaturas';
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nome')
                ->label('Nome da Assinatura')
                ->required()
                ->maxLength(255),

                Forms\Components\Hidden::make('user_id')
                    ->default(fn () => Auth::id()),

            Forms\Components\TextInput::make('valor')
                ->label('Valor Mensal')
                ->numeric()
                ->required()
                ->minValue(0),

            Forms\Components\Toggle::make('ativa')
                ->label('Ativa')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nome')
                    ->label('Assinatura')
                    ->searchable(),

                Tables\Columns\TextColumn::make('valor')
                    ->label('Valor Mensal')
                    ->money('BRL', true),

                Tables\Columns\BooleanColumn::make('ativa')
                    ->label('Ativa'),
            ])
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
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListAssinaturas::route('/'),
            'create' => Pages\CreateAssinatura::route('/create'),
            'edit' => Pages\EditAssinatura::route('/{record}/edit'),
        ];
    }

      public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->where('user_id', Auth::id());
}
}
