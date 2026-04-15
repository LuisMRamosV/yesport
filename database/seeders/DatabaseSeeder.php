<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ajuste;
use App\Models\Categoria;
use App\Models\Producto;
use app\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role as ModelsRole;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        //Crear roles por defecto
        ModelsRole::create(['name' => 'SUPER ADMINISTRADOR']);
        ModelsRole::create(['name' => 'ADMINISTRADOR']);
        ModelsRole::create(['name' => 'CLIENTE']);
        ModelsRole::create(['name' => 'USUARIO']);  

        //Crear usuario administrador por defecto
        User::create([
            'name' => 'Kaiser',
            'email' => 'admin@admin.com',
            'password' => bcrypt('123456789'),
            
        ])->assignRole('SUPER ADMINISTRADOR');


        //Ajustes de sistema por defecto
        Ajuste::create([
            'nombre' => 'Yesport',
            'descripcion' => 'Sistema de gestión',
            'sucursal' => 'Matriz',
            'direccion' => 'Calle Falsa 123',
            'telefonos' => '0999999999',
            'logo' => 'logos/P7XUULnAuZNnLUYWbXZYVlWo3qM0PUjgHzgxJXgA.png',
            'logo_login' => 'logos_login/xEmbvIYBanK27dvPKjx1mCp0f7zTB1gqnxSVaLEr.jpg',
            'email' => 'ye@sport.com',
            'divisa' => 'COL',
            'pagina_web' => 'https://www.luro.biz',
        ]);

        Categoria::factory(3)->create();
              
        Producto::factory(25)->create();

    }
}
