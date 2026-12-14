<?php

namespace App\Providers;

use App\Http\Responses\LogoutResponse;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\CreateRecord;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // keluar dari panel kembali ke halaman login website
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // hilangkan tombol "Buat & buat lainnya" di semua form tambah data
        CreateRecord::disableCreateAnother();
        CreateAction::configureUsing(fn (CreateAction $action) => $action->createAnother(false));

        // email lupa password dalam bahasa Indonesia
        ResetPassword::toMailUsing(fn (object $user, string $token): MailMessage => (new MailMessage)
            ->subject('Buat Password Baru — PhotoUP')
            ->greeting('Halo, '.$user->name.'!')
            ->line('Kami menerima permintaan untuk membuat password baru akun PhotoUP kamu.')
            ->action('Buat Password Baru', route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()]))
            ->line('Link ini berlaku 60 menit.')
            ->line('Kalau kamu tidak meminta ini, abaikan saja email ini. Password lamamu tetap berlaku.')
            ->salutation('Salam, Pengurus PhotoUP'));
    }
}
