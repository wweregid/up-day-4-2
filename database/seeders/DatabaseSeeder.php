<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Аудитория', 'Коворкинг', 'Кинозал'] as $name) {
            Room::firstOrCreate(['name' => $name]);
        }

        User::firstOrCreate(['login' => 'Admin26'], [
            'password' => 'Demo20',
            'full_name' => 'Администратор',
            'phone' => '+7(000)-000-00-00',
            'email' => 'admin@konferencii.rf',
            'is_admin' => true,
        ]);
    }
}
