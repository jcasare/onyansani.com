<?php

namespace App\Filament\Resources\Media\Tables;

use App\Models\Media;
use App\Support\Media as MediaUrl;
use App\Support\MediaLibrary;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class MediaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->contentGrid(['sm' => 2, 'md' => 3, 'xl' => 5])
            ->paginated([20, 40, 80])
            ->recordUrl(fn (Media $record) => route('filament.admin.resources.media.edit', $record))
            ->columns([
                Stack::make([
                    ImageColumn::make('path')
                        ->label('')
                        ->disk('public')
                        ->imageHeight('11rem')
                        ->extraImgAttributes(['class' => 'w-full object-cover rounded-lg', 'loading' => 'lazy', 'style' => 'width:100%;object-fit:cover']),
                    TextColumn::make('name')->weight('medium')->searchable(['name', 'alt', 'caption', 'path'])->limit(40),
                    TextColumn::make('meta')
                        ->state(fn (Media $record) => collect([$record->folder(), $record->dimensions(), $record->humanSize()])->filter()->implode(' · '))
                        ->color('gray')
                        ->size('xs'),
                    TextColumn::make('alt')
                        ->state(fn (Media $record) => $record->alt ? null : 'No alt text')
                        ->badge()
                        ->color('warning'),
                ])->space(2),
            ])
            ->filters([
                SelectFilter::make('folder')
                    ->options(fn () => Media::pluck('path')->map(fn ($path) => str_contains($path, '/') ? strtok($path, '/') : 'library')->unique()->sort()->mapWithKeys(fn ($f) => [$f => ucfirst($f)])->all())
                    ->query(fn (Builder $query, array $data) => $query->when($data['value'] ?? null, fn ($q, $folder) => $q->where('path', 'like', $folder.'/%'))),
                Filter::make('missing_alt')->label('Missing alt text')->query(fn (Builder $query) => $query->whereNull('alt')->orWhere('alt', '')),
            ])
            ->recordActions([
                EditAction::make()->label('Details'),
                Action::make('open')
                    ->label('Open')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Media $record) => MediaUrl::url($record->path), shouldOpenInNewTab: true),
                static::deleteAction(DeleteAction::make()),
            ])
            ->toolbarActions([
                BulkAction::make('delete')
                    ->label('Delete selected')
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription('Files that are still used on the site are skipped.')
                    ->visible(fn () => auth()->user()?->isAdmin())
                    ->action(function (Collection $records) {
                        [$used, $free] = $records->partition(fn (Media $media) => MediaLibrary::usages($media->path)->isNotEmpty());

                        $free->each(fn (Media $media) => MediaLibrary::delete($media));

                        Notification::make()
                            ->success()
                            ->title("Deleted {$free->count()} ".str('file')->plural($free->count()))
                            ->body($used->isNotEmpty() ? "Skipped {$used->count()} still in use: ".$used->pluck('name')->implode(', ') : null)
                            ->send();
                    })
                    ->deselectRecordsAfterCompletion(),
            ]);
    }

    /**
     * Deleting removes the file itself, so refuse while the site still shows it.
     */
    public static function deleteAction(DeleteAction $action): DeleteAction
    {
        return $action
            ->modalDescription(fn (Media $record) => ($usages = MediaLibrary::usages($record->path))->isNotEmpty()
                ? 'This file is used in: '.$usages->implode(', ').'. Replace it there first.'
                : 'The file will be removed permanently.')
            ->before(function (DeleteAction $action, Media $record) {
                if (MediaLibrary::usages($record->path)->isNotEmpty()) {
                    Notification::make()->danger()->title('Still in use')->body('Remove it from the pages listed first.')->send();
                    $action->cancel();
                }
            })
            ->using(fn (Media $record) => MediaLibrary::delete($record));
    }
}
