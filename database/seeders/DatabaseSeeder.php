<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\PdlInfo;
use App\Models\role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Jason Garab',
            'user_name' => 'superadmin',
            'password' => bcrypt('Admin123'),
        ]);

        role::create([
            'id' => 1,
            'role_name' => 'SUPER ADMINISTRATOR',
        ]);

        role::create([
            'id' => 2,
            'role_name' => 'ENCODER',
        ]);

        role::create([
            'id' => 3,
            'role_name' => 'MONITORING',
        ]);

        PdlInfo::create([
            'id' => '1',
            'reference' => 'N/A',
            'reporting_agency' => 'PROVINCIAL JAIL BRANCH I (MAMBURAO)',
            'address_ragency' => 'MAMBURAO OCCIDENTAL MINDORO',
            'prison_number' => 'PDL-003',
            'category' => 'AWAITING FINAL JUDGEMENT',
            'allias' => 'ISON',
            'present_address' => 'MAMBURAO OCCIDENTAL MINDORO',
            'permanent_address' => 'MAMBURAO OCCIDENTAL MINDORO',
            'sex' => 'MALE',
            'civil_status' => 'Married',
            'birthdate' => '1996-06-10',
            'birth_place' => 'MAMBURAO OCCIDENTAL MINDORO',
            'height' => '168',
            'weight' => '56',
            'build' => 'SLIM',
            'eye' => 'BLACK',
            'hair' => 'BLACK',
            'complexion' => 'FAIR',
            'nationality' => 'FILIPINO',
            'acr_number' => 'N/A',
            'religion' => 'CATHOLIC',
            'education' => 'COLLEGE GRADUATE',
            'occupation' => 'COMPUTER PROGRAMMER',
            'bertillion_marks' => 'N/A',
            'name_next_kin' => 'FELIZARDO GARAB',
            'relationship' => 'FATHER',
            'address_next_kin' => 'MAMBURAO OCCIDENTAL MINDORO',
            'firstname' => 'JASON',
            'lastname' => 'GARAB',
            'middlename' => 'PAGADUAN',
         ]);
    }
}
