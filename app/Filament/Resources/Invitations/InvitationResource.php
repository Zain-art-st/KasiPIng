<?php

namespace App\Filament\Resources\Invitations;

use App\Filament\Resources\Invitations\Pages\CreateInvitation;
use App\Filament\Resources\Invitations\Pages\EditInvitation;
use App\Filament\Resources\Invitations\Pages\ListInvitations;
use App\Filament\Resources\Invitations\Schemas\InvitationForm;
use App\Filament\Resources\Invitations\Tables\InvitationsTable;
use App\Models\Invitation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class InvitationResource extends Resource
{
    protected static ?string $model = Invitation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('Big Event RSVP');
    }

    public static function getNavigationLabel(): string
    {
        return __('Guest List');
    }

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return __('invitation');
    }

    public static function getPluralModelLabel(): string
    {
        return __('invitations');
    }

    public static function form(Schema $schema): Schema
{
    return InvitationForm::configure($schema);
}

public static function table(Table $table): Table
{
    return InvitationsTable::configure($table, standaloneOnly: true);
}

    public static function getRelations(): array
{
    return [
        \App\Filament\Resources\Invitations\RelationManagers\ContactsRelationManager::class,
    ];
}

    public static function getPages(): array
    {
        return [
            'index' => ListInvitations::route('/'),
            'create' => CreateInvitation::route('/create'),
            'edit' => EditInvitation::route('/{record}/edit'),
        ];
    }
}
