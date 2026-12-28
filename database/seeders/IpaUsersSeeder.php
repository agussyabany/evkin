<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class IpaUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Password awal untuk akun demo. Ubah setelah proses seeding.
        $password = Hash::make('tirtakencana2026');

        $users = [
            ['name' => "AMIEN MA'RUF", 'email' => 'amien@bantuas.id', 'nipp' => '1983.2007.1.417', 'jabatan' => 2, 'ipa' => 8],
            ['name' => "AMIEN MA'RUF", 'email' => 'amien@kalhol.id', 'nipp' => '1983.2007.1.417', 'jabatan' => 2, 'ipa' => 15],
            ['name' => "AMIEN MA'RUF", 'email' => 'amien@palaran.id', 'nipp' => '1983.2007.1.417', 'jabatan' => 2, 'ipa' => 11],
            ['name' => "AMIEN MA'RUF", 'email' => 'amien@bukuan.id', 'nipp' => '1983.2007.1.417', 'jabatan' => 2, 'ipa' => 13],

            ['name' => 'ANWAR HANANI', 'email' => 'anwar@gudang.smd', 'nipp' => '1974.2000.1.335', 'jabatan' => 1, 'ipa' => 21],

            ['name' => 'BUDI SISWANTO', 'email' => 'budi@loabakung.id', 'nipp' => '1976.2011.1.467', 'jabatan' => 2, 'ipa' => 4],
            ['name' => 'BUDI SISWANTO', 'email' => 'budi@loakumbar.id', 'nipp' => '1976.2011.1.467', 'jabatan' => 2, 'ipa' => 19],
            ['name' => 'BUDI SISWANTO', 'email' => 'budi@bendang2.id', 'nipp' => '1976.2011.1.467', 'jabatan' => 2, 'ipa' => 6],

            ['name' => 'HAMDANI', 'email' => 'dani@ipacendana.id', 'nipp' => '1975.1997.1.290', 'jabatan' => 2, 'ipa' => 12],

            ['name' => 'ISTADI', 'email' => 'istadi@seberang.id', 'nipp' => '1973.1998.1.309', 'jabatan' => 2, 'ipa' => 9],
            ['name' => 'ISTADI', 'email' => 'istadi@lipan.id', 'nipp' => '1973.1998.1.309', 'jabatan' => 2, 'ipa' => 3],

            ['name' => "MUHAMMAD RAFI'I", 'email' => 'rafi@sempaja.id', 'nipp' => '1987.2007.1.427', 'jabatan' => 2, 'ipa' => 18],
            ['name' => "MUHAMMAD RAFI'I", 'email' => 'rafi@berambai.id', 'nipp' => '1987.2007.1.427', 'jabatan' => 2, 'ipa' => 20],
            ['name' => "MUHAMMAD RAFI'I", 'email' => 'rafi@bengkuring.id', 'nipp' => '1987.2007.1.427', 'jabatan' => 2, 'ipa' => 1],

            ['name' => 'MUHAMMAD TAJRI', 'email' => 'tajri@lingai.id', 'nipp' => '1977.2001.1.356', 'jabatan' => 2, 'ipa' => 5],
            ['name' => 'MUHAMMAD TAJRI', 'email' => 'tajri@pampang.id', 'nipp' => '1977.2001.1.356', 'jabatan' => 2, 'ipa' => 14],

            ['name' => 'SURYADI, S.E.', 'email' => 'suryadi@tirtakencana.id', 'nipp' => '1973.1994.1.236', 'jabatan' => 2, 'ipa' => 16],

            ['name' => 'TRI SUDARWANTO', 'email' => 'tri@pulauatas.id', 'nipp' => '1985.2007.1.420', 'jabatan' => 2, 'ipa' => 2],
            ['name' => 'TRI SUDARWANTO', 'email' => 'tri@makroman.id', 'nipp' => '1985.2007.1.420', 'jabatan' => 2, 'ipa' => 7],

            ['name' => 'ZAID MABRUR', 'email' => 'zaid@selili.id', 'nipp' => '1982.2000.2.354', 'jabatan' => 2, 'ipa' => 10],
            ['name' => 'ZAID MABRUR', 'email' => 'zaid@kapih.id', 'nipp' => '1982.2000.2.354', 'jabatan' => 2, 'ipa' => 17],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'nipp' => $data['nipp'],
                    'jabatan' => $data['jabatan'],
                    'ipa' => $data['ipa'],
                    'password' => $password,
                ]
            );

            $user->syncRoles(['ipa']);
        }
    }
}
