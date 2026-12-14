<?php

use App\Enums\RegistrationStatus;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Filament\Resources\Registrations\Pages\ListRegistrations;
use App\Models\OrganizationProfile;
use App\Models\Registration;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Hash;

use function Pest\Livewire\livewire;

function activeMemberData(array $overrides = []): array
{
    return [
        'member_code' => 'PHOTOUP-ABC123',
        'name' => 'Rina Lestari',
        'npm' => '4121000456',
        'faculty' => 'Fakultas Teknik',
        'phone' => '081234567890',
        'email' => 'rina@example.com',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
        ...$overrides,
    ];
}

function setMemberCode(?string $code): void
{
    OrganizationProfile::current()->update(['member_code' => $code]);
}

describe('daftar akun anggota aktif', function () {
    it('halaman daftar punya pilihan calon anggota baru dan anggota aktif', function () {
        $this->get('/daftar')
            ->assertOk()
            ->assertSee('Calon anggota baru')
            ->assertSee('Sudah anggota aktif')
            ->assertSee(route('register.active'), false);

        $this->get('/daftar/anggota-aktif')
            ->assertOk()
            ->assertSee('Daftar Akun Anggota Aktif')
            ->assertSee('name="member_code"', false);
    });

    it('kode benar: akun member langsung aktif dan langsung masuk panel', function () {
        setMemberCode('PHOTOUP-ABC123');

        $this->post(route('register.active.store'), activeMemberData(['member_code' => ' photoup-abc123 ']))
            ->assertRedirect('/admin');

        $user = User::where('email', 'rina@example.com')->sole();
        expect($user->role)->toBe(Role::Member)
            ->and($user->status)->toBe(UserStatus::Active)
            ->and($user->npm)->toBe('4121000456')
            ->and(Hash::check('rahasia123', $user->password))->toBeTrue();
        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertOk();
    });

    it('kode salah: akun tidak dibuat', function () {
        setMemberCode('PHOTOUP-ABC123');

        $this->post(route('register.active.store'), activeMemberData(['member_code' => 'SALAH-999']))
            ->assertSessionHasErrors(['member_code' => 'Kode anggota aktif salah. Minta kode terbaru ke Admin UKM.']);

        expect(User::where('email', 'rina@example.com')->exists())->toBeFalse();
        $this->assertGuest();
    });

    it('jika admin belum membuat kode, pendaftaran anggota aktif ditutup', function () {
        setMemberCode(null);

        $this->get('/daftar/anggota-aktif')->assertSee('Pendaftaran anggota aktif sedang ditutup');
        $this->post(route('register.active.store'), activeMemberData(['member_code' => '']))
            ->assertSessionHasErrors('member_code');
        $this->post(route('register.active.store'), activeMemberData(['member_code' => 'APA-SAJA']))
            ->assertSessionHasErrors(['member_code' => 'Pendaftaran anggota aktif sedang ditutup. Hubungi Admin UKM.']);

        expect(User::where('email', 'rina@example.com')->exists())->toBeFalse();
    });

    it('menolak NPM atau email yang sudah punya akun', function () {
        setMemberCode('PHOTOUP-ABC123');
        User::factory()->create(['npm' => '4121000456', 'email' => 'lama@example.com']);
        User::factory()->create(['email' => 'rina@example.com']);

        $this->post(route('register.active.store'), activeMemberData())
            ->assertSessionHasErrors(['npm', 'email']);
    });

    it('pendaftaran calon anggota dengan NPM yang sama ikut ditandai diterima', function () {
        setMemberCode('PHOTOUP-ABC123');
        $registration = Registration::factory()->create(['npm' => '4121000456']);

        $this->post(route('register.active.store'), activeMemberData());

        $user = User::where('npm', '4121000456')->sole();
        expect($registration->fresh()->status)->toBe(RegistrationStatus::Diterima)
            ->and($registration->fresh()->user_id)->toBe($user->id);
    });

    it('kode tidak pernah tampil di halaman publik', function () {
        setMemberCode('PHOTOUP-RAHASIA');

        foreach (['/', '/profil', '/galeri', '/daftar', '/daftar/anggota-aktif', '/login'] as $url) {
            $this->get($url)->assertDontSee('PHOTOUP-RAHASIA');
        }
    });

    it('admin UKM membuat dan menutup kode anggota aktif', function () {
        loginAs(Role::AdminUkm);

        livewire(ListRegistrations::class)
            ->callAction('memberCode', data: ['member_code' => 'kode-baru-2026'])
            ->assertHasNoFormErrors();
        expect(OrganizationProfile::current()->member_code)->toBe('KODE-BARU-2026');

        livewire(ListRegistrations::class)
            ->callAction('memberCode', data: ['member_code' => '']);
        expect(OrganizationProfile::current()->member_code)->toBeNull();
    });

    it('kode acak yang dibuat sistem bisa dipakai mendaftar', function () {
        $code = OrganizationProfile::generateMemberCode();
        setMemberCode($code);

        expect($code)->toStartWith('PHOTOUP-')->toHaveLength(14);
        $this->post(route('register.active.store'), activeMemberData(['member_code' => $code]))
            ->assertRedirect('/admin');
    });
});
