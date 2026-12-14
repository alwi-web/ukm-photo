<?php

use App\Enums\Role;
use App\Filament\Pages\Auth\EditProfile;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Livewire\livewire;

describe('foto profil', function () {
    it('setiap role bisa membuka halaman profil dengan isian foto', function (Role $role) {
        $user = loginAs($role);
        $panel = Filament::getPanel($role->panel());

        $this->get($panel->getProfileUrl())
            ->assertOk()
            ->assertSee('Foto Profil');
    })->with(Role::cases());

    it('user mengganti foto profilnya sendiri', function () {
        Storage::fake('public');
        $user = loginAs(Role::Member);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        livewire(EditProfile::class)
            ->fillForm(['photo' => UploadedFile::fake()->image('saya.jpg', 400, 400)])
            ->call('save')
            ->assertHasNoFormErrors();

        $photo = $user->fresh()->photo;
        expect($photo)->toStartWith('users/');
        Storage::disk('public')->assertExists($photo);
        expect($user->fresh()->getFilamentAvatarUrl())->toContain($photo);
    });

    it('foto lama dihapus saat diganti foto baru', function () {
        Storage::fake('public');
        Storage::disk('public')->put('users/lama.jpg', 'x');
        $user = loginAs(Role::Kurator, ['photo' => 'users/lama.jpg']);

        $user->update(['photo' => 'users/baru.jpg']);

        Storage::disk('public')->assertMissing('users/lama.jpg');
    });

    it('menolak file yang bukan gambar', function () {
        Storage::fake('public');
        loginAs(Role::Member);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        livewire(EditProfile::class)
            ->fillForm(['photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf')])
            ->call('save')
            ->assertHasFormErrors(['photo']);
    });
});
