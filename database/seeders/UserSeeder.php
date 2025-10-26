<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        User::factory()->create([
            'name'          => 'Pedro',
            'last_name'     => 'Perez',
            'email'         => 'zajrj3@gmail.com',
            'document'      => '11111111',
            'document_type' => 'V',
            'phone_number'  => '0414-4568570',
            'gender'        =>'M',
            'birth_date'    =>'02/07/02',
            'password'      => Hash::make('developer'),
            'ubication'    => 'Caracas',
        ],);

           User::factory()->create([
            'name'          => 'Pedro',
            'last_name'     => 'Perez',
            'email'         => 'pedroperez2@gmail.com',
            'document'      => '11111112',
            'document_type' => 'V',
            'phone_number'         => '0414-4568579',
            'gender'           =>'M',
            'birth_date'    =>'02/07/02',
            'password'      => Hash::make('password123'),
            'ubication'    => 'Valencia',
        ],);

            User::factory()->create([
            'name'          => 'Pedro',
            'last_name'     => 'Perez',
            'email'         => 'pedroperez3@gmail.com',
            'document'      => '11111113',
            'document_type' => 'V',
            'phone_number'         => '0414-4568578',
            'gender'           =>'M',
            'birth_date'    =>'02/07/02',
            'password'      => Hash::make('password123'),
            'ubication'    => 'Maracay',
        ],);

            User::factory()->create([
            'name'          => 'Pedro',
            'last_name'     => 'Perez',
            'email'         => 'edfer_code@proton.me',
            'document'      => '11111114',
            'document_type' => 'V',
            'phone_number'         => '0414-4568577',
            'gender'           =>'M',
            'birth_date'    =>'02/07/02',
            'password'      => Hash::make('developer'),
            'ubication'    => 'Barquisimeto',
        ],);


        $adminUsers = [
            [
                'name'      => 'Dervis',
                'last_name' => 'Martinez',
                'document'  => '30601247',
                'email'     => 'dmartinez@radioamerica.com.ve',
                'password'  => Hash::make('developer'),
                'role'      => 'admin',
            ],
            [
                'name'      => 'Zain',
                'last_name' => 'Rondon',
                'document'  => '30601248',
                'email'     => 'zajrj3@gmail.com',
                'password'  => Hash::make('developer'),
                'role'      => 'admin',
            ],
            [
                'name'      => 'Edwin',
                'last_name' => 'Machado',
                'document'  => '30532641',
                'email'     => 'edfer_code@proton.me',
                'password'  => Hash::make('developer'),
                'role'      => 'admin',
            ],
        ];

        foreach ($adminUsers as $user) {
            Admin::create($user);
        }
    }
}
