<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = fopen(database_path('./seeders/data/rows/users.csv'), 'r');
        $headers = fgetcsv($file);

        while (($row = fgetcsv($file)) !== false) {
            DB::table('users')->insert(array_combine($headers, $row));
        }
    }
}
