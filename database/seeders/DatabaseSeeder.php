<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Test User',
            'login' => 'TestTest',
            'email' => 'test@example.com',
            'phone' => '+7(000)000-00-00',
            'password' => Hash::make('12345678'),
            'is_admin' => false,
        ]);

        User::create([
            'name' => 'Админ',
            'login' => 'Admin26',
            'email' => 'admin@example.com',
            'phone' => '+7(000)000-00-01',
            'password' => Hash::make('Demo20'),
            'is_admin' => true,
        ]);

        Room::create(['title' => 'Конференц-зал №1', 'type' => 'аудитория']);
        Room::create(['title' => 'Переговорная "Альфа"', 'type' => 'аудитория']);
        Room::create(['title' => 'Коворкинг "Открытое пространство"', 'type' => 'коворкинг']);
        Room::create(['title' => 'Коворкинг "Тихая зона"', 'type' => 'коворкинг']);
        Room::create(['title' => 'Кинозал "Премьер"', 'type' => 'кинозал']);
    }
}
