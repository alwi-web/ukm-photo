<?php

namespace App\Filament\Resources\Registrations\Pages;

use App\Enums\RegistrationStatus;
use App\Filament\Resources\Registrations\RegistrationResource;
use App\Models\OrganizationProfile;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Builder;

class ListRegistrations extends ListRecords
{
    protected static string $resource = RegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Anggota yang sudah aktif bisa membuat akun sendiri di /daftar memakai kode ini
            Action::make('memberCode')
                ->label('Kode Anggota Aktif')
                ->icon('heroicon-o-key')
                ->color('gray')
                ->modalHeading('Kode Anggota Aktif')
                ->modalDescription('Bagikan kode ini ke anggota yang sudah aktif (mis. di grup WhatsApp anggota). '
                    .'Dengan kode ini mereka bisa membuat akun sendiri di halaman Daftar, pilihan "Sudah anggota aktif", '
                    .'dan akunnya langsung aktif tanpa diverifikasi. Kosongkan untuk menutup pendaftaran anggota aktif.')
                ->fillForm(fn (): array => ['member_code' => OrganizationProfile::current()->member_code])
                ->schema([
                    TextInput::make('member_code')
                        ->label('Kode')
                        ->placeholder('Kosong = pendaftaran anggota aktif ditutup')
                        ->minLength(6)
                        ->maxLength(32)
                        ->alphaDash()
                        ->copyable()
                        ->suffixAction(
                            Action::make('generate')
                                ->icon('heroicon-o-arrow-path')
                                ->tooltip('Buat kode acak baru')
                                ->action(fn (Set $set) => $set('member_code', OrganizationProfile::generateMemberCode()))
                        )
                        ->helperText('Minimal 6 karakter: huruf, angka, tanda - atau _. Ganti kode jika sudah tersebar ke orang yang bukan anggota.'),
                ])
                ->modalSubmitActionLabel('Simpan Kode')
                ->action(function (array $data): void {
                    $code = filled($data['member_code']) ? strtoupper(trim($data['member_code'])) : null;
                    OrganizationProfile::current()->update(['member_code' => $code, 'updated_by' => auth()->id()]);

                    Notification::make()
                        ->title($code ? 'Kode anggota aktif disimpan' : 'Pendaftaran anggota aktif ditutup')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua'),
            ...collect(RegistrationStatus::cases())->mapWithKeys(fn (RegistrationStatus $status) => [
                $status->value => Tab::make($status->getLabel())
                    ->modifyQueryUsing(fn (Builder $query) => $query->where('status', $status)),
            ])->all(),
        ];
    }
}
