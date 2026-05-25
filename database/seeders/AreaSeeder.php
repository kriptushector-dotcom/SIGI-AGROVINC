<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;

class AreaSeeder extends Seeder
{
    public function run()
    {
        $areas = [
            'Dirección General',
            'Recursos Humanos',
            'Finanzas',
            'Producción',
            'Ventas',
            'Logística',
            'Sistemas',
            'Calidad'
        ];

        foreach ($areas as $area) {
            Area::create(['nombre' => $area]);
        }
    }
}