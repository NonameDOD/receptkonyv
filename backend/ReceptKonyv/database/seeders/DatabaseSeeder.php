<?php

namespace Database\Seeders;

use App\Models\Kategoria;
use App\Models\Recept;
use App\Models\User;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Kategoria::factory()->createMany([
            ['nev' => 'főétel'],
            ['nev' => 'leves'],
            ['nev' => 'édesség'],
            ['nev' => 'saláta'],
        ]);

        Recept::factory()->createMany([
            ['nev' => 'Steak burgonya', 'leiras' => 'hfaweui', 'kat_id' => 1, 'kep_eleresi_ut' => 'kep/ahsd.png'],
            ['nev' => 'Uborka saláta', 'leiras' => 'gersgre', 'kat_id' => 4, 'kep_eleresi_ut' => 'kep/oijfoij.png'],
            ['nev' => 'Húsleves', 'leiras' => 'sdfhsoihdfoishddihf', 'kat_id' => 2, 'kep_eleresi_ut' => 'kephuiertlhgsw.png'],
            ['nev' => 'Muffin', 'leiras' => 'vbchixglu', 'kat_id' => 3, 'kep_eleresi_ut' => 'kep/ irtghjlus.png'],
        ]);
    }
}
