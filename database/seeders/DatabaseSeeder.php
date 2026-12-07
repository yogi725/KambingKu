<?php

namespace Database\Seeders;

use App\Models\Kesehatan;
use App\Models\Pakan;
use App\Models\Penjualan;
use App\Models\Ternak;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@kambingku.id'],
            [
                'name' => 'Administrator KambingKu',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'nama_peternakan' => 'Pusat Monitoring KambingKu',
                'no_hp' => '089606925384',
                'alamat' => 'Jl. Pramuka, Bengkalis, Indonesia',
                'status_akun' => 'aktif',
            ]
        );

        User::updateOrCreate(
            ['email' => 'infokambingku@gmail.com'],
            [
                'name' => 'Admin KambingKu',
                'password' => Hash::make('kambingjaya'),
                'role' => 'admin',
                'nama_peternakan' => 'Pusat Monitoring KambingKu',
                'no_hp' => '089606925384',
                'alamat' => 'Jl. Pramuka, Bengkalis, Indonesia',
                'status_akun' => 'aktif',
            ]
        );

        // 2. Buat Akun Peternak Utama
        $peternak = User::updateOrCreate(
            ['email' => 'peternak@kambingku.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'peternak',
                'nama_peternakan' => 'Berkah Mandiri Farm',
                'no_hp' => '081298765432',
                'alamat' => 'Jl. Kaliurang Km 12, Sleman, D.I. Yogyakarta',
                'status_akun' => 'aktif',
            ]
        );

        // 3. Buat Peternak Tambahan untuk Admin View
        $peternak2 = User::updateOrCreate(
            ['email' => 'ahmad@barokahfarm.com'],
            [
                'name' => 'H. Ahmad Dahlan',
                'password' => Hash::make('password'),
                'role' => 'peternak',
                'nama_peternakan' => 'Barokah Jaya Goat Farm',
                'no_hp' => '081377889900',
                'alamat' => 'Bantul, D.I. Yogyakarta',
                'status_akun' => 'aktif',
            ]
        );

        // 4. Data Ternak untuk Peternak 1
        $t1 = Ternak::updateOrCreate(
            ['kode_ternak' => 'KB-001', 'user_id' => $peternak->id],
            [
                'nama' => 'Bima Perkasa',
                'jenis_ras' => 'Peranakan Etawa (PE)',
                'jenis_kelamin' => 'Jantan',
                'tanggal_lahir' => now()->subMonths(18)->format('Y-m-d'),
                'umur_bulan' => 18,
                'bobot_kg' => 48.50,
                'kandang_pen' => 'Pen A-1 (Pejantan)',
                'status' => 'Sehat',
                'catatan' => 'Calon pejantan unggul indukan Kaligesing.',
            ]
        );

        $t2 = Ternak::updateOrCreate(
            ['kode_ternak' => 'KB-002', 'user_id' => $peternak->id],
            [
                'nama' => 'Arjuna Boer',
                'jenis_ras' => 'Kambing Boer',
                'jenis_kelamin' => 'Jantan',
                'tanggal_lahir' => now()->subMonths(14)->format('Y-m-d'),
                'umur_bulan' => 14,
                'bobot_kg' => 52.00,
                'kandang_pen' => 'Pen A-2 (Penggemukan)',
                'status' => 'Sehat',
                'catatan' => 'Target siap jual Idul Adha bobot > 50kg.',
            ]
        );

        $t3 = Ternak::updateOrCreate(
            ['kode_ternak' => 'KB-003', 'user_id' => $peternak->id],
            [
                'nama' => 'Srikandi Ayu',
                'jenis_ras' => 'Peranakan Etawa (PE)',
                'jenis_kelamin' => 'Betina',
                'tanggal_lahir' => now()->subMonths(20)->format('Y-m-d'),
                'umur_bulan' => 20,
                'bobot_kg' => 42.00,
                'kandang_pen' => 'Pen B-1 (Indukan Bunting)',
                'status' => 'Bunting',
                'catatan' => 'Usia kebuntingan 3.5 bulan, perkiraan melahirkan bulan depan.',
            ]
        );

        $t4 = Ternak::updateOrCreate(
            ['kode_ternak' => 'KB-004', 'user_id' => $peternak->id],
            [
                'nama' => 'Gatotkaca',
                'jenis_ras' => 'Jawa Randu',
                'jenis_kelamin' => 'Jantan',
                'tanggal_lahir' => now()->subMonths(16)->format('Y-m-d'),
                'umur_bulan' => 16,
                'bobot_kg' => 38.50,
                'kandang_pen' => 'Pen A-3',
                'status' => 'Sehat',
                'catatan' => 'Pertambahan bobot harian stabil 160gr/hari.',
            ]
        );

        $t5 = Ternak::updateOrCreate(
            ['kode_ternak' => 'KB-005', 'user_id' => $peternak->id],
            [
                'nama' => 'Si Tanduk Kecil',
                'jenis_ras' => 'Kambing Kacang',
                'jenis_kelamin' => 'Jantan',
                'tanggal_lahir' => now()->subMonths(22)->format('Y-m-d'),
                'umur_bulan' => 22,
                'bobot_kg' => 31.00,
                'kandang_pen' => 'Pen Karantina',
                'status' => 'Karantina',
                'catatan' => 'Gejala scabies ringan di telinga, dalam pengobatan semprot.',
            ]
        );

        // 5. Data Kesehatan
        Kesehatan::create([
            'user_id' => $peternak->id,
            'ternak_id' => $t1->id,
            'tanggal' => now()->subDays(10)->format('Y-m-d'),
            'kategori' => 'Vaksinasi',
            'diagnosa' => 'Vaksinasi Rutin Antraks & SE',
            'obat_tindakan' => 'Vaksin Antraks 1 dosis IM',
            'status_kondisi' => 'Sehat',
            'biaya' => 45000,
            'catatan' => 'Kondisi ternak sangat bugar pasca vaksin.',
        ]);

        Kesehatan::create([
            'user_id' => $peternak->id,
            'ternak_id' => $t5->id,
            'tanggal' => now()->subDays(2)->format('Y-m-d'),
            'kategori' => 'Pengobatan',
            'diagnosa' => 'Scabies / Gudik Daun Telinga',
            'obat_tindakan' => 'Injeksi Ivermectin 1.2ml + Salep Belerang',
            'status_kondisi' => 'Karantina',
            'biaya' => 65000,
            'catatan' => 'Dipisahkan ke pen karantina selama 7 hari.',
        ]);

        Kesehatan::create([
            'user_id' => $peternak->id,
            'ternak_id' => $t3->id,
            'tanggal' => now()->subDays(15)->format('Y-m-d'),
            'kategori' => 'Vitamin',
            'diagnosa' => 'Pemberian Nutrisi Indukan Bunting',
            'obat_tindakan' => 'Injeksi B-Complex & ADE 3ml',
            'status_kondisi' => 'Sehat',
            'biaya' => 35000,
            'catatan' => 'Menjaga daya tahan induk dan janin cempe.',
        ]);

        // 6. Data Jadwal Pakan Harian
        Pakan::create([
            'user_id' => $peternak->id,
            'tanggal' => now()->format('Y-m-d'),
            'waktu_pakan' => 'Pagi',
            'jam_pemberian' => '07:00',
            'jenis_pakan' => 'Rumput Odot Segar Cincang',
            'kategori' => 'Hijauan Segar',
            'jumlah_kg' => 85.00,
            'tipe_transaksi' => 'Pemberian Pakan Harian',
            'status_pemberian' => 'Sudah Diberikan',
            'biaya' => 42500,
            'keterangan' => 'Pemberian pagi seluruh pen kandang A & B.',
        ]);

        Pakan::create([
            'user_id' => $peternak->id,
            'tanggal' => now()->format('Y-m-d'),
            'waktu_pakan' => 'Sore',
            'jam_pemberian' => '16:00',
            'jenis_pakan' => 'Konsentrat Starter & Finisher',
            'kategori' => 'Konsentrat',
            'jumlah_kg' => 18.50,
            'tipe_transaksi' => 'Pemberian Pakan Harian',
            'status_pemberian' => 'Terjadwal',
            'biaya' => 74000,
            'keterangan' => 'Ransum protein 16% untuk pen penggemukan & pejantan.',
        ]);

        Pakan::create([
            'user_id' => $peternak->id,
            'tanggal' => now()->subDays(3)->format('Y-m-d'),
            'jenis_pakan' => 'Konsentrat Komplit 50kg (Karung)',
            'kategori' => 'Konsentrat',
            'jumlah_kg' => 250.00,
            'tipe_transaksi' => 'Stok Masuk / Pembelian',
            'biaya' => 950000,
            'keterangan' => 'Beli 5 karung konsentrat pabrikan untuk cadangan 2 pekan.',
        ]);

        // 7. Data Penjualan
        Penjualan::create([
            'user_id' => $peternak->id,
            'ternak_id' => $t2->id,
            'tanggal_jual' => now()->subDays(5)->format('Y-m-d'),
            'kode_transaksi' => 'TRX-' . now()->format('Ym') . '-001',
            'nama_pembeli' => 'Ustadz Ridwan Al-Farizi',
            'no_hp_pembeli' => '081234567811',
            'kategori_jual' => 'Qurban',
            'bobot_kg' => 52.00,
            'harga_jual' => 4500000,
            'biaya_operasional' => 2800000,
            'laba_bersih' => 1700000,
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Titip peliharaan sampai H-2 Idul Adha, sudah lunas.',
        ]);

        Penjualan::create([
            'user_id' => $peternak->id,
            'ternak_id' => null,
            'tanggal_jual' => now()->subDays(12)->format('Y-m-d'),
            'kode_transaksi' => 'TRX-' . now()->format('Ym') . '-002',
            'nama_pembeli' => 'Ibu Siti Aminah',
            'no_hp_pembeli' => '087899887766',
            'kategori_jual' => 'Aqiqah',
            'bobot_kg' => 35.00,
            'harga_jual' => 2900000,
            'biaya_operasional' => 1900000,
            'laba_bersih' => 1000000,
            'status_pembayaran' => 'Lunas',
            'catatan' => 'Paket aqiqah siap potong & olah gulai.',
        ]);
    }
}
