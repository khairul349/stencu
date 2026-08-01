<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\Meja;
use App\Models\BahanBaku;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        $boss = User::create([
            'name' => 'Stencu Boss',
            'email' => 'boss@stencu.com',
            'password' => Hash::make('password'),
            'role' => 'boss',
        ]);

        $assistant = User::create([
            'name' => 'Stencu Asisten',
            'email' => 'asisten@stencu.com',
            'password' => Hash::make('password'),
            'role' => 'assistant',
        ]);

        $cashier = User::create([
            'name' => 'Stencu Kasir',
            'email' => 'kasir@stencu.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);

        // 2. Seed Kategori Menu
        $kategori1 = KategoriMenu::create(['nama' => 'Coffee']);
        $kategori2 = KategoriMenu::create(['nama' => 'Non-Coffee']);

        // 3. Seed Menu
        $menuList = [
            [
                'kategori_id' => $kategori1->id,
                'nama' => 'Espresso',
                'harga' => 15000,
                'deskripsi' => 'Konsentrasi kopi murni yang pekat dan kuat.',
                'status' => 'tersedia',
            ],
            [
                'kategori_id' => $kategori1->id,
                'nama' => 'Kopi Susu Aren Stencu',
                'harga' => 22000,
                'deskripsi' => 'Espresso dengan susu segar dan gula aren khas Stencu.',
                'status' => 'tersedia',
            ],
            [
                'kategori_id' => $kategori1->id,
                'nama' => 'Americano',
                'harga' => 18000,
                'deskripsi' => 'Espresso dengan tambahan air panas, segar dan ringan.',
                'status' => 'tersedia',
            ],
            [
                'kategori_id' => $kategori1->id,
                'nama' => 'Cappuccino',
                'harga' => 24000,
                'deskripsi' => 'Kombinasi espresso, susu hangat, dan busa susu tebal.',
                'status' => 'tersedia',
            ],
            [
                'kategori_id' => $kategori2->id,
                'nama' => 'Ice Matcha Latte',
                'harga' => 25000,
                'deskripsi' => 'Bubuk matcha premium dipadu dengan susu segar dingin.',
                'status' => 'tersedia',
            ],
            [
                'kategori_id' => $kategori2->id,
                'nama' => 'Chocolate Lava',
                'harga' => 23000,
                'deskripsi' => 'Cokelat premium pekat yang disajikan dingin atau hangat.',
                'status' => 'tersedia',
            ],
        ];

        foreach ($menuList as $m) {
            Menu::create($m);
        }

        // 4. Seed Meja
        for ($i = 1; $i <= 10; $i++) {
            Meja::create([
                'nomor_meja' => 'Meja ' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'status' => 'tersedia',
            ]);
        }

        // 5. Seed Bahan Baku
        $bahanList = [
            ['nama' => 'Biji Kopi Espresso Blend', 'stok' => 15.5, 'satuan' => 'kg'],
            ['nama' => 'Susu UHT Fresh', 'stok' => 45, 'satuan' => 'liter'],
            ['nama' => 'Sirup Gula Aren', 'stok' => 12.0, 'satuan' => 'liter'],
            ['nama' => 'Chocolate Powder', 'stok' => 5.2, 'satuan' => 'kg'],
            ['nama' => 'Matcha Powder', 'stok' => 3.0, 'satuan' => 'kg'],
            ['nama' => 'Roti Tawar', 'stok' => 24, 'satuan' => 'pcs'],
            ['nama' => 'Telur Ayam', 'stok' => 150, 'satuan' => 'pcs'],
            ['nama' => 'Kentang Beku', 'stok' => 10.0, 'satuan' => 'kg'],
            ['nama' => 'Beras Pandan Wangi', 'stok' => 25.0, 'satuan' => 'kg'],
        ];

        foreach ($bahanList as $b) {
            BahanBaku::create($b);
        }

        // 6. Seed Mock Transactions for the past 30 days
        $menus = Menu::all();
        $mejas = Meja::all();

        // Create transaction records
        for ($dayOffset = 30; $dayOffset >= 0; $dayOffset--) {
            $date = Carbon::now()->subDays($dayOffset);
            // generate 2-6 transactions per day
            $numTx = rand(2, 6);
            if ($dayOffset == 0) {
                // Today: generate transactions
                $numTx = rand(5, 10);
            }

            for ($j = 0; $j < $numTx; $j++) {
                // random table
                $meja = $mejas->random();
                $custName = rand(0, 1) ? 'Pelanggan ' . rand(1, 100) : 'Anonim';
                $payment = rand(0, 1) ? 'tunai' : 'transfer';

                // random items
                $numItems = rand(1, 3);
                $selectedMenus = $menus->random($numItems);
                
                $total = 0;
                $details = [];

                foreach ($selectedMenus as $mItem) {
                    $qty = rand(1, 2);
                    $sub = $mItem->harga * $qty;
                    $total += $sub;

                    $details[] = [
                        'menu_id' => $mItem->id,
                        'nama_menu' => $mItem->nama,
                        'harga_satuan' => $mItem->harga,
                        'jumlah' => $qty,
                        'subtotal' => $sub,
                    ];
                }

                // create transaction
                $tx = Transaksi::create([
                    'user_id' => $cashier->id,
                    'nomor_meja' => $meja->nomor_meja,
                    'nama_pelanggan' => $custName,
                    'metode_pembayaran' => $payment,
                    'total_bayar' => $total,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                foreach ($details as $det) {
                    $det['transaksi_id'] = $tx->id;
                    $det['created_at'] = $date;
                    $det['updated_at'] = $date;
                    DetailTransaksi::create($det);
                }
            }
        }

        // 7. Seed Employees
        Employee::create([
            'nama_karyawan' => 'Agus Asisten',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1993-04-12',
            'alamat' => 'Jl. Kopi No. 2, Jakarta',
            'nomor_hp' => '081298765431',
            'jabatan' => 'assistant',
            'tanggal_masuk' => '2025-01-05',
            'gaji' => 5000000,
            'status' => 'aktif',
        ]);

        Employee::create([
            'nama_karyawan' => 'Budi Barista',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '1995-08-15',
            'alamat' => 'Jl. Kopi No. 5, Jakarta',
            'nomor_hp' => '081298765432',
            'jabatan' => 'barista',
            'tanggal_masuk' => '2025-01-10',
            'gaji' => 4500000,
            'status' => 'aktif',
        ]);

        Employee::create([
            'nama_karyawan' => 'Siti Kasir',
            'jenis_kelamin' => 'Perempuan',
            'tanggal_lahir' => '1998-11-20',
            'alamat' => 'Jl. Teh No. 12, Jakarta',
            'nomor_hp' => '081234567890',
            'jabatan' => 'cashier',
            'tanggal_masuk' => '2025-02-15',
            'gaji' => 3800000,
            'status' => 'aktif',
        ]);
    }
}
