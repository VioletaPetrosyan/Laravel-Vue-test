<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = database_path('data/property-data.csv');

        if (! File::exists($path)) {
            $this->command->warn("CSV not found: {$path}");

            return;
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            return;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);

            return;
        }

        DB::table('properties')->truncate();

        $rows = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) >= 6) {
                $rows[] = [
                    'name' => trim($row[0], ' "'),
                    'price' => (int) preg_replace('/[^0-9]/', '', $row[1]),
                    'bedrooms' => (int) $row[2],
                    'bathrooms' => (int) $row[3],
                    'storeys' => (int) $row[4],
                    'garages' => (int) $row[5],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        fclose($handle);

        if (! empty($rows)) {
            DB::table('properties')->insert($rows);
        }
    }
}
