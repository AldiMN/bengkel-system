<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === USERS ===
        DB::table('users')->insert([
            [
                'name'       => 'Admin Bengkel',
                'username'   => 'admin',
                'email'      => 'admin@bengkelpro.com',
                'password'   => Hash::make('admin123'),
                'role'       => 'admin',
                'is_active'  => true,
                'no_hp'      => '0895359587972',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Mardian Giornata',
                'username'   => 'Mardian',
                'email'      => 'mardian@gmail.com',
                'password'   => Hash::make('mekanik123'),
                'role'       => 'mekanik',
                'is_active'  => true,
                'no_hp'      => '082345678901',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Agus Wijaya',
                'username'   => 'agus',
                'email'      => 'agus@bengkelpro.com',
                'password'   => Hash::make('mekanik123'),
                'role'       => 'mekanik',
                'is_active'  => true,
                'no_hp'      => '083456789012',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Andi Prasetyo',
                'username'   => 'andi',
                'email'      => 'andi@bengkelpro.com',
                'password'   => Hash::make('mekanik123'),
                'role'       => 'mekanik',
                'is_active'  => true,
                'no_hp'      => '084567890123',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // === KENDARAAN SAMPLE ===
        DB::table('kendaraan')->insert([
            ['nama_pemilik' => 'Pak Hendra',  'no_hp_pemilik' => '081111111111', 'no_polisi' => 'D 1234 ABC', 'jenis_motor' => 'Beat',    'merek' => 'Honda',    'tahun' => 2021, 'warna' => 'Hitam',  'created_at' => now(), 'updated_at' => now()],
            ['nama_pemilik' => 'Bu Sari',     'no_hp_pemilik' => '082222222222', 'no_polisi' => 'D 5678 XYZ', 'jenis_motor' => 'NMAX',    'merek' => 'Yamaha',   'tahun' => 2022, 'warna' => 'Biru',   'created_at' => now(), 'updated_at' => now()],
            ['nama_pemilik' => 'Pak Doni',    'no_hp_pemilik' => '083333333333', 'no_polisi' => 'B 9012 GHI', 'jenis_motor' => 'Vario 150','merek' => 'Honda',    'tahun' => 2020, 'warna' => 'Merah',  'created_at' => now(), 'updated_at' => now()],
            ['nama_pemilik' => 'Bu Rina',     'no_hp_pemilik' => '084444444444', 'no_polisi' => 'D 3456 JKL', 'jenis_motor' => 'Mio M3',  'merek' => 'Yamaha',   'tahun' => 2019, 'warna' => 'Putih',  'created_at' => now(), 'updated_at' => now()],
            ['nama_pemilik' => 'Pak Tono',    'no_hp_pemilik' => '085555555555', 'no_polisi' => 'T 7890 MNO', 'jenis_motor' => 'Supra X', 'merek' => 'Honda',    'tahun' => 2018, 'warna' => 'Hitam',  'created_at' => now(), 'updated_at' => now()],
            ['nama_pemilik' => 'Pak Rudi',    'no_hp_pemilik' => '086666666666', 'no_polisi' => 'D 2345 PQR', 'jenis_motor' => 'KLX 150', 'merek' => 'Kawasaki', 'tahun' => 2023, 'warna' => 'Hijau',  'created_at' => now(), 'updated_at' => now()],
        ]);

        // === SETTINGS DEFAULT ===
        DB::table('settings')->insert([
            ['key' => 'nama_bengkel',      'value' => 'MR_011 Motor',         'created_at' => now(), 'updated_at' => now()],
            ['key' => 'alamat',            'value' => 'Jl. Ibrahim Adjie No. 68',   'created_at' => now(), 'updated_at' => now()],
            ['key' => 'no_telp',           'value' => '022-1234567',              'created_at' => now(), 'updated_at' => now()],
            ['key' => 'modul_sparepart',   'value' => '1',                        'created_at' => now(), 'updated_at' => now()],
            ['key' => 'modul_mekanik',     'value' => '1',                        'created_at' => now(), 'updated_at' => now()],
            ['key' => 'persen_komisi',     'value' => '15',                       'created_at' => now(), 'updated_at' => now()],
        ]);

        // === JADWAL SERVIS SAMPLE ===
        $today = now()->toDateString();
        DB::table('jadwal_servis')->insert([
            ['kode_servis'=>'SRV-001','kendaraan_id'=>1,'mekanik_id'=>2,'tanggal_masuk'=>$today,'jam_masuk'=>'08:00','keluhan'=>'Ganti oli + tune up','status'=>'selesai',   'jenis_servis'=>'servis_rutin','biaya_jasa'=>75000, 'biaya_part'=>50000, 'total_biaya'=>125000,'sudah_bayar'=>true, 'created_at'=>now(),'updated_at'=>now()],
            ['kode_servis'=>'SRV-002','kendaraan_id'=>2,'mekanik_id'=>3,'tanggal_masuk'=>$today,'jam_masuk'=>'09:00','keluhan'=>'Rem blong, kampas aus','status'=>'on_progress','jenis_servis'=>'ganti_part', 'biaya_jasa'=>50000, 'biaya_part'=>120000,'total_biaya'=>170000,'sudah_bayar'=>false,'created_at'=>now(),'updated_at'=>now()],
            ['kode_servis'=>'SRV-003','kendaraan_id'=>3,'mekanik_id'=>4,'tanggal_masuk'=>$today,'jam_masuk'=>'09:30','keluhan'=>'Servis besar 20.000 km','status'=>'on_progress','jenis_servis'=>'servis_besar','biaya_jasa'=>150000,'biaya_part'=>200000,'total_biaya'=>350000,'sudah_bayar'=>false,'created_at'=>now(),'updated_at'=>now()],
            ['kode_servis'=>'SRV-004','kendaraan_id'=>4,'mekanik_id'=>null,'tanggal_masuk'=>$today,'jam_masuk'=>'10:00','keluhan'=>'Ganti ban tubeless',   'status'=>'menunggu',  'jenis_servis'=>'ganti_part', 'biaya_jasa'=>30000, 'biaya_part'=>250000,'total_biaya'=>280000,'sudah_bayar'=>false,'created_at'=>now(),'updated_at'=>now()],
            ['kode_servis'=>'SRV-005','kendaraan_id'=>5,'mekanik_id'=>2,'tanggal_masuk'=>$today,'jam_masuk'=>'10:30','keluhan'=>'Karburator kotor, mesin brebet','status'=>'on_progress','jenis_servis'=>'tune_up','biaya_jasa'=>100000,'biaya_part'=>50000,'total_biaya'=>150000,'sudah_bayar'=>false,'created_at'=>now(),'updated_at'=>now()],
            ['kode_servis'=>'SRV-006','kendaraan_id'=>6,'mekanik_id'=>null,'tanggal_masuk'=>$today,'jam_masuk'=>'11:00','keluhan'=>'Oli mesin bocor','status'=>'menunggu','jenis_servis'=>'lainnya','biaya_jasa'=>0,'biaya_part'=>0,'total_biaya'=>0,'sudah_bayar'=>false,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
