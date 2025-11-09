<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Writer;

class WriterSeeder extends Seeder
{
    public function run(): void
    {
        Writer::create([
            'name' => 'Bia Mecca Annisa',
            'slug' => 'bia-mecca-annisa',
            'speciality' => 'Spesialis Data Science'
        ]);

        Writer::create([
            'name' => 'Abi Firmansyah',
            'slug' => 'abi-firmansyah',
            'speciality' => 'Spesialis Network Security'
        ]);
    }
}
