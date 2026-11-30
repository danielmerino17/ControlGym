<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        Cliente::firstOrCreate(
            ['correo' => 'carlos@gym.com'],
            [
                'nombre' => 'Carlos',
                'apellido_paterno' => 'Pérez',
                'apellido_materno' => 'Gómez',
                'telefono' => '5512345678',
                'fecha_registro' => Carbon::now(),
                'activo' => true,
            ]
        );

        Cliente::firstOrCreate(
            ['correo' => 'maria@gym.com'],
            [
                'nombre' => 'María',
                'apellido_paterno' => 'López',
                'apellido_materno' => 'Martínez',
                'telefono' => '5587654321',
                'fecha_registro' => Carbon::now(),
                'activo' => true,
            ]
        );

        Cliente::firstOrCreate(
            ['correo' => 'daniel@gym.com'],
            [
                'nombre' => 'Eduardo Daniel',
                'apellido_paterno' => 'Merino',
                'apellido_materno' => 'Mena',
                'telefono' => '5511223344',
                'fecha_registro' => Carbon::now(),
                'activo' => true,
            ]
        );
    }
}