<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SUsuarios extends Seeder
{
    public function run()
    {
        $dta = [
            [    
                'apellidos' => 'Soncco Flores',
                'nombres'=> 'Joseph Emanuel',
                'nomusuario'=> 'admin',
                'claveacceso'=> password_hash('Admin789*', PASSWORD_DEFAULT),
                'nivelacceso'=> 'ADMIN',
                'avatar'=> null,
                'create_at'=> date('Y-m-d H:i:s'),
                'update_at'=> null
            ],
            [
                'apellidos' => 'Soncco Flores',
                'nombres'=> 'Joseph Emanuel',
                'nomusuario'=> 'joseph',
                'claveacceso'=> password_hash('User789*', PASSWORD_DEFAULT),
                'nivelacceso'=> 'USER',
                'avatar'=> null,
                'create_at'=> date('Y-m-d H:i:s'),
                'update_at'=> null
            ]
        ];

        $this->db->table('usuarios')->insertBatch($dta);
    }
}
