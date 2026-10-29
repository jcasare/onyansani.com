<?php

namespace App\Filament\Resources\Enquiries\Tables;

use App\Models\Enquiry;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class EnquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')
                    ->label('')
                    ->state(fn (Enquiry $record) => $record->read_at === null)
                    ->boolean()
                    ->trueIcon(Heroicon::Envelope)
                    ->falseIcon(Heroicon::EnvelopeOpen)
                    ->trueColor('primary')
                    ->falseColor('gray'),
                TextColumn::make('name')->searchable()->weight(fn (Enquiry $record) => $record->read_at ? null : 'bold'),
                TextColumn::make('email')->searchable(),
                TextColumn::make('product.name')->label('Product')->placeholder('General'),
                TextColumn::make('message')->limit(60),
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
            ])
            ->filters([
                TernaryFilter::make('read_at')->label('Read')->nullable(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->after(fn (Enquiry $record) => $record->read_at ?? $record->update(['read_at' => now()])),
                Action::make('toggleRead')
                    ->label(fn (Enquiry $record) => $record->read_at ? 'Mark unread' : 'Mark read')
                    ->icon(fn (Enquiry $record) => $record->read_at ? Heroicon::Envelope : Heroicon::EnvelopeOpen)
                    ->color('gray')
                    ->action(fn (Enquiry $record) => $record->update(['read_at' => $record->read_at ? null : now()])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
