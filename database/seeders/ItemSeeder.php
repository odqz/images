<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = fopen(database_path('./seeders/data/items.csv'), 'r');
        $headers = fgetcsv($file);

        while (($row = fgetcsv($file)) !== false) {
            if ($row[1] == '') {
                $row[1] = null;
                $userPath = "user_{$row[3][strlen($row[3]) - 1]}/";
                $row[3] = '';
            }

            $splitPath = explode('/', $row[3]);
            $name = $splitPath[count($splitPath) - 1];

            if (!str_contains($row[3], '.jpg'))
                Storage::disk('public')->makeDirectory($userPath . $row[3]);
            else
                copy(database_path("seeders/data/images/" . $name), storage_path('app/public/' . $userPath . $row[3]));

            DB::table('items')->insert(array_combine($headers, $row));
        }
    }
}
