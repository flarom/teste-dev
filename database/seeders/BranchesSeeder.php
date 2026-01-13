<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchesSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            ['name' => 'Erechim', 'latitude' => -27.6448, 'longitude' => -52.2850],
            ['name' => 'Paulo Bento', 'latitude' => -27.7024, 'longitude' => -52.4232],
            ['name' => 'Getúlio Vargas', 'latitude' => -27.8866, 'longitude' => -52.2296],
            ['name' => 'Estação', 'latitude' => -27.9132, 'longitude' => -52.2599],
            ['name' => 'Áurea', 'latitude' => -27.6939, 'longitude' => -52.0547],
        ];

        foreach ($branches as $branch) {
            Branch::create($branch);
        }
    }
}
