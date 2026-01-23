<?php

namespace App\Filament\Admin\Resources\Users;

use App\Filament\Admin\Resources\Users\Pages\CreateUser;
use App\Filament\Admin\Resources\Users\Pages\EditUser;
use App\Filament\Admin\Resources\Users\Pages\ListUsers;
use App\Filament\Admin\Resources\Users\Schemas\UserForm;
use App\Filament\Admin\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class UserResource extends Resource
{
    #--------------------------------------Customize Eloquent QUERY
    public static function getEloquentQuery(): Builder
    {
        return static::getModel()::query()->where('email_verified_at', '!=', null);
    }

    #--------------------------------------NAVIGATION
    protected static string | UnitEnum | null $navigationGroup = 'Administration';
    // protected static ?string $navigationLabel = 'customers';
    protected static bool $shouldRegisterNavigation = true;


    public static function getNavigationBadge(): ?string
    {
        return User::count();
    }

    #--------------------------------------LABELS
    protected static ?string $modelLabel = 'user';
    protected static ?string $pluralModelLabel = 'users';


    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-s-user-group';

    protected static ?string $recordTitleAttribute = 'name';

    #--------------------------------------FORM
    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    #--------------------------------------TABLE
    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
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
            'index' => ListUsers::route('/'),
            // 'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
