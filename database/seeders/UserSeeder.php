<?php

namespace Database\Seeders;

use App\Models\Municipio;
use App\Models\TipoPersona;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public const ADMIN_EMAIL = 'jorge.baronmo@cun.edu.co';
    public const ADMIN_PASSWORD = 'OnclickAdmin2026!';
    public const CLIENT_EMAIL = 'cliente@onclick.com';
    public const CLIENT_PASSWORD = 'OnclickUser2026!';

    /**
     * Crea el usuario Administrador inicial y un usuario cliente de prueba.
     */
    public function run(): void
    {
        $adminRoleId = TipoPersona::firstOrCreate(['tipo_persona' => User::ROLE_ADMINISTRADOR])->id;
        $userRoleId = TipoPersona::firstOrCreate(['tipo_persona' => User::ROLE_USUARIO])->id;
        $defaultMunicipioId = Municipio::query()->value('id');

        $admin = User::firstOrCreate(
            ['email' => self::ADMIN_EMAIL],
            [
                'name' => 'Jorge',
                'senombre' => 'Luis',
                'apellido' => 'Baron',
                'seapellido' => 'Moreno',
                'telefono' => '3150470211',
                'direccion' => 'Cra 26L # 106-48',
                'municipio_id' => $defaultMunicipioId,
                'tipo_persona_id' => $adminRoleId,
                'activo' => true,
                'password' => Hash::make(self::ADMIN_PASSWORD),
            ]
        );

        // Garantiza rol Administrador y clave conocida si el correo ya existía como Usuario.
        $admin->forceFill([
            'tipo_persona_id' => $adminRoleId,
            'activo' => true,
            'password' => Hash::make(self::ADMIN_PASSWORD),
        ])->save();

        User::firstOrCreate(
            ['email' => self::CLIENT_EMAIL],
            [
                'name' => 'Carlos',
                'senombre' => 'Andres',
                'apellido' => 'Gomez',
                'seapellido' => 'Ruiz',
                'telefono' => '3001234567',
                'direccion' => 'Calle 5 # 10-20',
                'municipio_id' => $defaultMunicipioId,
                'tipo_persona_id' => $userRoleId,
                'activo' => true,
                'password' => Hash::make(self::CLIENT_PASSWORD),
            ]
        );
    }
}
