<?php

namespace App\Filament\Resources\ContactMessages;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use App\Support\PhoneNumber;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Messages du formulaire de contact : lecture seule (pas de création ni de modification).
 */
class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static string|UnitEnum|null $navigationGroup = 'Boutique';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'message';

    protected static ?string $pluralModelLabel = 'messages';

    protected static ?string $slug = 'messages';

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $unread = ContactMessage::unread()->count();

        return $unread > 0 ? (string) $unread : null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextEntry::make('name')
                    ->label('Nom'),
                TextEntry::make('phone')
                    ->label('Téléphone')
                    ->url(fn (ContactMessage $record): string => 'tel:'.preg_replace('/[^\d+]/', '', $record->phone)),
                TextEntry::make('message')
                    ->label('Message'),
                TextEntry::make('created_at')
                    ->label('Reçu le')
                    ->dateTime('d/m/Y à H:i'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->defaultSort('created_at', 'desc')
            ->columns([
                Stack::make([
                    TextColumn::make('name')
                        ->label('Nom')
                        ->weight(fn (ContactMessage $record): FontWeight => $record->isRead() ? FontWeight::Normal : FontWeight::Bold)
                        ->searchable(),
                    TextColumn::make('phone')
                        ->label('Téléphone')
                        ->color('gray')
                        ->searchable(),
                    TextColumn::make('message')
                        ->label('Message')
                        ->limit(80),
                    TextColumn::make('created_at')
                        ->label('Reçu')
                        ->since()
                        ->color('gray'),
                ]),
            ])
            ->filters([
                TernaryFilter::make('read')
                    ->label('Lus')
                    ->attribute('read_at')
                    ->nullable()
                    ->trueLabel('Lus')
                    ->falseLabel('Non lus'),
            ])
            ->emptyStateIcon(Heroicon::OutlinedInboxArrowDown)
            ->emptyStateHeading('Aucun message pour le moment')
            ->emptyStateDescription('Les messages envoyés depuis la page Contact du site arrivent ici.')
            ->recordActions([
                ViewAction::make()
                    ->label('Lire'),
                Action::make('replyOnWhatsapp')
                    ->label('Répondre sur WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('success')
                    ->url(fn (ContactMessage $record): ?string => ($number = PhoneNumber::forWhatsapp($record->phone)) ? 'https://wa.me/'.$number : null, shouldOpenInNewTab: true)
                    ->visible(fn (ContactMessage $record): bool => filled(PhoneNumber::forWhatsapp($record->phone))),
                Action::make('markAsRead')
                    ->label('Marquer comme lu')
                    ->icon(Heroicon::OutlinedCheck)
                    ->hidden(fn (ContactMessage $record): bool => $record->isRead())
                    ->action(fn (ContactMessage $record) => $record->markAsRead()),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markAsRead')
                        ->label('Marquer comme lus')
                        ->icon(Heroicon::OutlinedCheck)
                        ->action(fn (Collection $records) => $records->each->markAsRead())
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageContactMessages::route('/'),
        ];
    }
}
