<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void { $this->command?->warn('Para instalar datos ficticios y obtener credenciales aleatorias, use php artisan sipeip:demo.'); }
}
