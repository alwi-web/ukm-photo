<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

describe('lupa password', function () {
    it('halaman login punya link lupa password', function () {
        $this->get('/login')
            ->assertSee('Lupa password?')
            ->assertSee(route('password.request'), false);

        $this->get('/lupa-password')->assertOk()->assertSee('Lupa Password');
    });

    it('mengirim link reset ke email yang terdaftar', function () {
        Notification::fake();
        $user = User::factory()->create(['email' => 'anggota@example.com']);

        $this->post(route('password.email'), ['email' => 'anggota@example.com'])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use ($user) {
            $mail = $n->toMail($user);

            return $mail->subject === 'Buat Password Baru — PhotoUP'
                && str_contains($mail->actionUrl, '/reset-password/'.$n->token);
        });
    });

    it('email tidak terdaftar mendapat pesan yang sama (tidak membocorkan daftar email)', function () {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'tidakada@example.com'])
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    });

    it('link reset bisa dipakai membuat password baru lalu login', function () {
        Notification::fake();
        $user = User::factory()->create(['email' => 'anggota@example.com']);
        $this->post(route('password.email'), ['email' => 'anggota@example.com']);

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->get(route('password.reset', ['token' => $token, 'email' => 'anggota@example.com']))
            ->assertOk()
            ->assertSee('Buat Password Baru');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'anggota@example.com',
            'password' => 'passwordbaru1',
            'password_confirmation' => 'passwordbaru1',
        ])->assertRedirect(route('login'));

        expect(Hash::check('passwordbaru1', $user->fresh()->password))->toBeTrue();
    });

    it('token salah ditolak', function () {
        $user = User::factory()->create(['email' => 'anggota@example.com']);

        $this->post(route('password.update'), [
            'token' => 'token-palsu',
            'email' => 'anggota@example.com',
            'password' => 'passwordbaru1',
            'password_confirmation' => 'passwordbaru1',
        ])->assertSessionHasErrors('email');

        expect(Hash::check('passwordbaru1', $user->fresh()->password))->toBeFalse();
    });
});
