<?php

namespace App\Filament\Pages;

use Filament\Forms;
use App\Models\User;
use App\Mail\MassEmail;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Mail;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class MassEmails extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $title = 'Enviar email masivo';

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'Comunicación';

    protected static string $view = 'filament.pages.mass-email';

    public $subject = '';
    public $message = '';

    protected function getFormSchema(): array
    {
        return [
            TextInput::make('subject')
                ->label('Asunto')
                ->required(),

            Textarea::make('message')
                ->label('Mensaje')
                ->required()
                ->rows(5),
        ];
    }

    public function sendEmails()
    {
        $this->form->validate();

        $users = User::where('receive_newsletter', true)->get();
        foreach ($users as $user) {
            Mail::to($user->email)->send(new MassEmail($this->subject, $this->message));
        }

        Notification::make()
            ->success()
            ->title('Éxito')
            ->body('Correos enviados correctamente.')
            ->send();
    }
}
