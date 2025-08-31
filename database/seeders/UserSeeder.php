<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'), // clave segura
            'telefono' => '111111111',
            'rol' => 'admin',
        ]);

        */// Usuario docente

         // Usuario alumno
         /*
        User::create([
            'name' => 'Alumno Ejemplo 1',
            'email' => 'alu1@admin.com',
            'password' => Hash::make('alumno123'), // clave segura
            'telefono' => '111111111',
            'rol' => 'alumno',
        ]);

        // Usuario alumno
        User::create([
            'name' => 'Alumno Ejemplo 2',
            'email' => 'alu2@admin.com',
            'password' => Hash::make('alumno123'), // clave segura
            'telefono' => '111111111',
            'rol' => 'alumno',
        ]);


        // Usuario alumno
        User::create([
            'name' => 'Alumno Ejemplo 3',
            'email' => 'alu3@admin.com',
            'password' => Hash::make('alumno123'), // clave segura
            'telefono' => '111111111',
            'rol' => 'alumno',
        ]);


        // Usuario alumno
        User::create([
            'name' => 'Alumno Ejemplo 4',
            'email' => 'alu4@admin.com',
            'password' => Hash::make('alumno123'), // clave segura
            'telefono' => '111111111',
            'rol' => 'alumno',
        ]);

        // Usuario alumno
        User::create([
            'name' => 'Alumno Ejemplo 5',
            'email' => 'alu5@admin.com',
            'password' => Hash::make('alumno123'), // clave segura
            'telefono' => '111111111',
            'rol' => 'alumno',
        ]);*/

        // Usuario profesor
        User::create([
            'name' => 'Profesor',
            'email' => 'aguirre@admin.com',
            'password' => Hash::make('profesor123'), // clave segura
            'telefono' => '222222222',
            'rol' => 'docente',
        ]);


      
    }
}
