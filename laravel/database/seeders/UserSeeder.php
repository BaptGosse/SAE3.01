<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['user_id' => 'USR001', 'user_password' => Hash::make('pass1'), 'user_name' => 'DORBEC', 'user_firstname' => 'Pierre', 'user_birth_date' => '1985-05-15', 'user_phone' => 601020304, 'user_email' => 'p.dorbec@unicaen.fr', 'user_medical_doc_path' => 'certif_001.pdf'],
            ['user_id' => 'USR002', 'user_password' => Hash::make('pass2'), 'user_name' => 'JORT', 'user_firstname' => 'Francoise', 'user_birth_date' => '1978-11-20', 'user_phone' => 611223344, 'user_email' => 'f.jort@vikazim.fr', 'user_medical_doc_path' => null],
            ['user_id' => 'USR003', 'user_password' => Hash::make('pass3'), 'user_name' => 'LECLERC', 'user_firstname' => 'Thomas', 'user_birth_date' => '2000-01-10', 'user_phone' => 788990011, 'user_email' => 't.leclerc@mail.com', 'user_medical_doc_path' => 'pps_t.pdf'],
            ['user_id' => 'USR004', 'user_password' => Hash::make('pass4'), 'user_name' => 'DUBOIS', 'user_firstname' => 'Julie', 'user_birth_date' => '1995-03-25', 'user_phone' => 655443322, 'user_email' => 'j.dubois@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR005', 'user_password' => Hash::make('pass5'), 'user_name' => 'MARTIN', 'user_firstname' => 'Lucas', 'user_birth_date' => '2012-06-12', 'user_phone' => 612345678, 'user_email' => 'l.martin@mail.com', 'user_medical_doc_path' => 'certif_l.pdf'],
            ['user_id' => 'USR006', 'user_password' => Hash::make('pass6'), 'user_name' => 'BERNARD', 'user_firstname' => 'Sophie', 'user_birth_date' => '1990-07-05', 'user_phone' => 622334455, 'user_email' => 's.bernard@mail.fr', 'user_medical_doc_path' => null],
            ['user_id' => 'USR007', 'user_password' => Hash::make('pass7'), 'user_name' => 'PETIT', 'user_firstname' => 'Antoine', 'user_birth_date' => '1982-12-12', 'user_phone' => 633445566, 'user_email' => 'a.petit@club.fr', 'user_medical_doc_path' => 'cert_ant.pdf'],
            ['user_id' => 'USR008', 'user_password' => Hash::make('pass8'), 'user_name' => 'THOMAS', 'user_firstname' => 'Emma', 'user_birth_date' => '2005-04-30', 'user_phone' => 644556677, 'user_email' => 'e.thomas@mail.com', 'user_medical_doc_path' => 'pps_emma.pdf'],
            ['user_id' => 'USR009', 'user_password' => Hash::make('pass9'), 'user_name' => 'ROBERT', 'user_firstname' => 'Nicolas', 'user_birth_date' => '1975-08-20', 'user_phone' => 655667788, 'user_email' => 'n.robert@club.fr', 'user_medical_doc_path' => null],
            ['user_id' => 'USR010', 'user_password' => Hash::make('pass10'), 'user_name' => 'RICHARD', 'user_firstname' => 'Chloé', 'user_birth_date' => '2014-02-14', 'user_phone' => 666778899, 'user_email' => 'c.richard@mail.com', 'user_medical_doc_path' => 'cert_chlo.pdf'],
            ['user_id' => 'USR011', 'user_password' => Hash::make('pass11'), 'user_name' => 'DURAND', 'user_firstname' => 'Maxime', 'user_birth_date' => '1998-11-03', 'user_phone' => 677889900, 'user_email' => 'm.durand@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR012', 'user_password' => Hash::make('pass12'), 'user_name' => 'MOREAU', 'user_firstname' => 'Camille', 'user_birth_date' => '2002-01-25', 'user_phone' => 688990011, 'user_email' => 'c.moreau@mail.com', 'user_medical_doc_path' => 'pps_cam.pdf'],
            ['user_id' => 'USR013', 'user_password' => Hash::make('pass13'), 'user_name' => 'SIMON', 'user_firstname' => 'Hugo', 'user_birth_date' => '2008-09-18', 'user_phone' => 699001122, 'user_email' => 'h.simon@mail.com', 'user_medical_doc_path' => 'cert_hugo.pdf'],
            ['user_id' => 'USR014', 'user_password' => Hash::make('pass14'), 'user_name' => 'LAURENT', 'user_firstname' => 'Léa', 'user_birth_date' => '1988-03-14', 'user_phone' => 611223355, 'user_email' => 'l.laurent@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR015', 'user_password' => Hash::make('pass15'), 'user_name' => 'LEFEBVRE', 'user_firstname' => 'Paul', 'user_birth_date' => '1993-06-30', 'user_phone' => 622334466, 'user_email' => 'p.lefebvre@mail.com', 'user_medical_doc_path' => 'pps_paul.pdf'],
            ['user_id' => 'USR016', 'user_password' => Hash::make('pass16'), 'user_name' => 'GARCIA', 'user_firstname' => 'Elena', 'user_birth_date' => '1980-09-10', 'user_phone' => 600112233, 'user_email' => 'e.garcia@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR017', 'user_password' => Hash::make('pass17'), 'user_name' => 'ROUX', 'user_firstname' => 'Damien', 'user_birth_date' => '1987-12-05', 'user_phone' => 611224455, 'user_email' => 'd.roux@club.fr', 'user_medical_doc_path' => 'cert_dam.pdf'],
            ['user_id' => 'USR018', 'user_password' => Hash::make('pass18'), 'user_name' => 'MORIN', 'user_firstname' => 'Alice', 'user_birth_date' => '2001-04-20', 'user_phone' => 622335566, 'user_email' => 'a.morin@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR019', 'user_password' => Hash::make('pass19'), 'user_name' => 'FOURNIER', 'user_firstname' => 'Théo', 'user_birth_date' => '2003-11-12', 'user_phone' => 633446677, 'user_email' => 't.fournier@mail.com', 'user_medical_doc_path' => 'pps_theo.pdf'],
            ['user_id' => 'USR020', 'user_password' => Hash::make('pass20'), 'user_name' => 'BONNET', 'user_firstname' => 'Manon', 'user_birth_date' => '2013-05-30', 'user_phone' => 644557788, 'user_email' => 'm.bonnet@mail.com', 'user_medical_doc_path' => 'cert_man.pdf'],
            ['user_id' => 'USR021', 'user_password' => Hash::make('pass21'), 'user_name' => 'MULLER', 'user_firstname' => 'Jean', 'user_birth_date' => '1970-02-28', 'user_phone' => 655668899, 'user_email' => 'j.muller@mail.fr', 'user_medical_doc_path' => null],
            ['user_id' => 'USR022', 'user_password' => Hash::make('pass22'), 'user_name' => 'LEFEVRE', 'user_firstname' => 'Clara', 'user_birth_date' => '1996-08-15', 'user_phone' => 666779900, 'user_email' => 'c.lefevre@mail.com', 'user_medical_doc_path' => 'pps_clara.pdf'],
            ['user_id' => 'USR023', 'user_password' => Hash::make('pass23'), 'user_name' => 'ANDRE', 'user_firstname' => 'Louis', 'user_birth_date' => '1999-01-05', 'user_phone' => 677880011, 'user_email' => 'l.andre@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR024', 'user_password' => Hash::make('pass24'), 'user_name' => 'GUERIN', 'user_firstname' => 'Inès', 'user_birth_date' => '2006-10-22', 'user_phone' => 688991122, 'user_email' => 'i.guerin@mail.com', 'user_medical_doc_path' => 'cert_ines.pdf'],
            ['user_id' => 'USR025', 'user_password' => Hash::make('pass25'), 'user_name' => 'BOYER', 'user_firstname' => 'Kevin', 'user_birth_date' => '1992-07-14', 'user_phone' => 699002233, 'user_email' => 'k.boyer@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR026', 'user_password' => Hash::make('pass26'), 'user_name' => 'LOPEZ', 'user_firstname' => 'Maria', 'user_birth_date' => '1984-03-18', 'user_phone' => 600113344, 'user_email' => 'm.lopez@mail.com', 'user_medical_doc_path' => 'pps_maria.pdf'],
            ['user_id' => 'USR027', 'user_password' => Hash::make('pass27'), 'user_name' => 'MARCHAND', 'user_firstname' => 'Axel', 'user_birth_date' => '1991-11-25', 'user_phone' => 611224466, 'user_email' => 'a.marchand@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR028', 'user_password' => Hash::make('pass28'), 'user_name' => 'SCHMITT', 'user_firstname' => 'Eva', 'user_birth_date' => '2004-06-08', 'user_phone' => 622335577, 'user_email' => 'e.schmitt@mail.com', 'user_medical_doc_path' => 'cert_eva.pdf'],
            ['user_id' => 'USR029', 'user_password' => Hash::make('pass29'), 'user_name' => 'VARGAS', 'user_firstname' => 'Diego', 'user_birth_date' => '1989-02-14', 'user_phone' => 633446688, 'user_email' => 'd.vargas@mail.com', 'user_medical_doc_path' => null],
            ['user_id' => 'USR030', 'user_password' => Hash::make('pass30'), 'user_name' => 'FERRER', 'user_firstname' => 'Sofia', 'user_birth_date' => '2015-08-12', 'user_phone' => 644557799, 'user_email' => 's.ferrer@mail.com', 'user_medical_doc_path' => 'cert_sof.pdf'],
            ['user_id' => 'USR_TEST', 'user_password' => Hash::make('test'), 'user_name' => 'MARCONFLIT', 'user_firstname' => 'Jean', 'user_birth_date' => '1995-01-01', 'user_phone' => 600000000, 'user_email' => 'test@conflit.fr', 'user_medical_doc_path' => null],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Attribuer les rôles aux utilisateurs
        $roleAssignments = [
            ['user_id' => 'USR001', 'role_ids' => [1, 4]],
            ['user_id' => 'USR002', 'role_ids' => [2, 3]],
            ['user_id' => 'USR007', 'role_ids' => [2]],
            ['user_id' => 'USR009', 'role_ids' => [3]],
            ['user_id' => 'USR017', 'role_ids' => [4]],
        ];

        foreach ($roleAssignments as $assignment) {
            $user = User::find($assignment['user_id']);
            $user->roles()->attach($assignment['role_ids']);
        }
    }
}
