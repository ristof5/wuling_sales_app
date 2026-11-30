<?php

namespace App\Filament\Pages;

use App\Models\MasterUser;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\HasMaxWidth;
use Filament\Pages\Concerns\HasTopbar;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Exposed;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Validation\Rules\Password;

/**
 * @property-read Schema $form
 */
class ForcePasswordChange extends Page
{
    use HasMaxWidth;
    use HasTopbar;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected static ?string $slug = 'force-password-change';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'Ganti Password Awal';

    protected static string $layout = 'filament-panels::components.layout.simple';

    protected string $view = 'filament-panels::pages.simple';

    public static function canAccess(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof MasterUser && $user->requiresInitialPasswordChange();
    }

    #[Unexposed]
    public function mount(): void
    {
        $user = Filament::auth()->user();

        if (! $user instanceof MasterUser || ! $user->requiresInitialPasswordChange()) {
            $this->redirect(Filament::getUrl());

            return;
        }

        $this->form->fill();
    }

    #[Unexposed]
    public function hasLogo(): bool
    {
        return true;
    }

    #[Unexposed]
    public function getHeading(): string
    {
        return 'Wajib Ganti Password Awal';
    }

    #[Unexposed]
    public function getSubheading(): string
    {
        return 'Demi keamanan akun, silakan buat password baru sebelum mengakses panel admin.';
    }

    /**
     * @return array<string, mixed>
     */
    protected function getLayoutData(): array
    {
        return [
            'hasTopbar' => $this->hasTopbar(),
            'maxContentWidth' => $maxContentWidth = $this->getMaxWidth() ?? $this->getMaxContentWidth(),
            'maxWidth' => $maxContentWidth,
        ];
    }

    #[Unexposed]
    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    #[Unexposed]
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('password')
                    ->label('Password Baru')
                    ->password()
                    ->revealable(filament()->arePasswordsRevealable())
                    ->required()
                    ->rule(Password::default())
                    ->autocomplete('new-password')
                    ->same('passwordConfirmation'),
                TextInput::make('passwordConfirmation')
                    ->label('Konfirmasi Password Baru')
                    ->password()
                    ->revealable(filament()->arePasswordsRevealable())
                    ->required()
                    ->autocomplete('new-password')
                    ->dehydrated(false),
            ]);
    }

    #[Exposed]
    public function save(): void
    {
        $user = Filament::auth()->user();

        if (! $user instanceof MasterUser) {
            return;
        }

        $data = $this->form->getState();

        $user->forceFill([
            'password' => $data['password'],
            'flagInitialChangePassword' => 'NO',
            'dateLastChangePassword' => now(),
            'modifyDate' => now(),
            'modifyBy' => $user->r_userID,
        ])->save();

        if (request()->hasSession()) {
            request()->session()->put([
                'password_hash_'.Filament::getAuthGuard() => $user->password,
            ]);
        }

        Notification::make()
            ->title('Password berhasil diperbarui')
            ->success()
            ->send();

        $this->redirect(Filament::getUrl());
    }

    #[Unexposed]
    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    #[Unexposed]
    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make([
                    Action::make('save')
                        ->label('Simpan Password Baru')
                        ->submit('save'),
                ])
                    ->fullWidth()
                    ->key('form-actions'),
            ]);
    }
}
