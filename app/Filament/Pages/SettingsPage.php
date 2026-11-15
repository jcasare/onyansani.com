<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\HasPreview;
use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;

/**
 * A page whose form is stored as one JSON row in the settings table.
 */
abstract class SettingsPage extends Page
{
    use HasPreview;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    abstract protected static function settingsKey(): string;

    /** The public page a preview opens on first. */
    protected static function previewPage(): string
    {
        return 'home';
    }

    protected function previewTarget(): array
    {
        return ['kind' => 'settings', 'group' => static::settingsKey(), 'page' => static::previewPage()];
    }

    public function mount(): void
    {
        // Defaults fill in fields added after the page was last saved.
        $this->form->fill(Setting::group(static::settingsKey()) + config('onyansani.'.static::settingsKey(), []));
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save changes')->submit('save')->keyBindings(['mod+s']),
                        $this->previewAction(),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        Setting::put(static::settingsKey(), $this->form->getState());

        Notification::make()->success()->title('Saved')->send();
    }
}
