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
            if ($row[1] == '')
                $row[1] = null;

            // Contains the image name, will be something like 'to-the-nines.jpg'
            $name = array_last(explode('/', $row[3]));

            // If the path has an image extension, copy it to storage otherwise create a directory using the path 
            if (str_contains($row[3], '.jpg'))
                copy(database_path("seeders/data/images/" . $name), storage_path('app/public/' . $row[3]));
            else
                Storage::disk('public')->makeDirectory($row[3]);

            DB::table('items')->insert(array_combine($headers, $row));
        }
    }
}