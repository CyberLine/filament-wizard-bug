<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class WizardTestPage extends Page
{
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make($this->getWizardSteps())
                    ->startOnStep(1)
                    ->skippable(false)
                    ->submitAction(
                        Action::make('submitWizard')
                            ->action('submitWizard'),
                    ),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make([
                    EmbeddedSchema::make('form'),
                ]),
            ]);
    }

    protected function getWizardSteps(): array
    {
        return [
            Step::make('step 1')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->minLength(2)
                        ->maxLength(120),
                    TextInput::make('nickname')
                        ->maxLength(40),
                ]),
            Step::make('step 2')
                ->schema([
                    TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email_confirmation')
                        ->email()
                        ->required()
                        ->same('email'),
                ]),
            Step::make('step 3')
                ->schema([
                    TextInput::make('phone')
                        ->tel()
                        ->maxLength(40),
                    Textarea::make('notes')
                        ->maxLength(500)
                        ->rows(4),
                    Checkbox::make('terms')
                        ->accepted()
                        ->required(),
                ]),
        ];
    }

    public function submitWizard(): void
    {
        $this->form->getState();
        $this->form->fill();
    }
}
