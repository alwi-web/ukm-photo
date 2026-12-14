<?php

use App\Enums\UserStatus;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\RelationManagers\ParticipantsRelationManager;
use App\Models\Event;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

it('bisa menambahkan peserta ke acara tanpa error kolom ambigu', function () {
    $this->seed(DatabaseSeeder::class);
    $admin = User::where('email', 'admin@ukmfoto.test')->first();
    $event = Event::first();
    $user = User::where('status', UserStatus::Active)->whereNotIn('id', $event->participants()->pluck('users.id'))->first();
    $this->actingAs($admin);
    filament()->setCurrentPanel('admin');

    Livewire::test(ParticipantsRelationManager::class, ['ownerRecord' => $event, 'pageClass' => EditEvent::class])
        ->callTableAction('attach', data: ['recordId' => $user->id, 'status' => 'terdaftar'])
        ->assertHasNoTableActionErrors();

    expect($event->participants()->where('users.id', $user->id)->exists())->toBeTrue();
});
