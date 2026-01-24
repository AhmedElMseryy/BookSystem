<?php

namespace App\Filament\Admin\Resources\Categories\Pages;

use App\Filament\Admin\Resources\Categories\CategoryResource;
use App\Models\Category;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    #--------------------------------------------Mutators
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = Str::slug($data['name']);

        return $data;
    }

    #--------------------------------------------Handlers
    protected function handleRecordCreation(array $data): Model
    {
        $category = Category::create($data);
        Log::info('category created' . $category->name);

        return $category;
    }

    #--------------------------------------------Redirect
    protected function getRedirectUrl(): string
    {
        return CategoryResource::getUrl('index');
    }

    #--------------------------------------------Notification
    // protected function getCreatedNotificationTitle(): ?string
    // {
    //     return 'Category Created';
    // }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Category Created')
            ->body('Category ' . $this->record->name . ' has been created.')
            ->icon(Heroicon::AcademicCap);
    }

    #--------------------------------------------Create Another Button
    // protected static bool $canCreateAnother = false;

    #--------------------------------------------Preserve Data
    // protected function preserveFormDataWhenCreatingAnother(array $data): array
    // {
    //     return Arr::only($data, ['name']);
    // }



    #--------------------------------------------Lifecycle Hooks
    // protected function beforeFill(): void
    // {
    //     Log::info('before fill');
    // }

    // protected function afterFill(): void
    // {
    //     Log::info('after fill');
    // }

    // protected function beforeValidate(): void
    // {
    //     Log::info('before validate');
    // }

    // protected function afterValidate(): void
    // {
    //     Log::info('after validate');
    // }

    // protected function beforeCreate(): void
    // {
    //     Log::info('before create');
    // }

    // protected function afterCreate(): void
    // {
    //     Log::info('after create');
    // }
}
