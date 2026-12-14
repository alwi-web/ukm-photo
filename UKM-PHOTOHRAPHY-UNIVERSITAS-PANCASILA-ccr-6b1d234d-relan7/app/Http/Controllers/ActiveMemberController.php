<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationStatus;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\OrganizationProfile;
use App\Models\Registration;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Anggota yang sudah aktif membuat akun sendiri dengan kode dari Admin UKM.
 * Kode benar = akun Member langsung aktif, tanpa menunggu verifikasi.
 */
class ActiveMemberController extends Controller
{
    public function show(): View
    {
        return view('registration-active', [
            'open' => filled(OrganizationProfile::current()->member_code),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $profile = OrganizationProfile::current();

        $request->merge(['phone' => preg_replace('/[\s-]/', '', (string) $request->input('phone'))]);

        $data = $request->validate([
            'member_code' => ['required', 'string'],
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'npm' => ['required', 'regex:/^\d{6,20}$/', Rule::unique('users', 'npm')],
            'faculty' => ['required', Rule::in(config('ukm.faculties'))],
            'phone' => ['required', 'regex:/^(\+62|62|0)8\d{7,12}$/'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'member_code.required' => 'Kode anggota aktif wajib diisi.',
            'npm.regex' => 'NPM harus berupa 6–20 digit angka.',
            'npm.unique' => 'NPM ini sudah punya akun. Silakan login, atau pakai Lupa Password.',
            'phone.regex' => 'Nomor WhatsApp tidak valid (contoh: 081234567890).',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        if (! $profile->memberCodeMatches($data['member_code'])) {
            throw ValidationException::withMessages([
                'member_code' => blank($profile->member_code)
                    ? 'Pendaftaran anggota aktif sedang ditutup. Hubungi Admin UKM.'
                    : 'Kode anggota aktif salah. Minta kode terbaru ke Admin UKM.',
            ]);
        }

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'npm' => $data['npm'],
                'faculty' => $data['faculty'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => Role::Member,
                'status' => UserStatus::Active,
            ]);

            // kalau dulu pernah mengisi form calon anggota, tandai sudah diterima
            Registration::where('npm', $data['npm'])
                ->where('status', '!=', RegistrationStatus::Diterima)
                ->update(['status' => RegistrationStatus::Diterima, 'user_id' => $user->id]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->to(Filament::getPanel($user->role->panel())->getUrl());
    }
}
