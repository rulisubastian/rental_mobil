<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Car;
use App\Models\CarPhoto;
use App\Models\Driver;
use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (Admin & Customer)
        $userColumns = Schema::getColumnListing('users');

        $adminData = [
            'name' => 'Admin Rental',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ];
        if (in_array('phone', $userColumns)) $adminData['phone'] = '081234567890';
        if (in_array('address', $userColumns)) $adminData['address'] = 'Jl. Merdeka No. 10, Bandung';
        if (in_array('is_verified', $userColumns)) $adminData['is_verified'] = true;

        $admin = User::updateOrCreate(['email' => 'admin@rental.test'], $adminData);

        $cust1Data = [
            'name' => 'Budi Santoso',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ];
        if (in_array('phone', $userColumns)) $cust1Data['phone'] = '082198765432';
        if (in_array('address', $userColumns)) $cust1Data['address'] = 'Jl. Asia Afrika No. 45, Bandung';
        if (in_array('is_verified', $userColumns)) $cust1Data['is_verified'] = true;

        $customer1 = User::updateOrCreate(['email' => 'budi@gmail.com'], $cust1Data);

        $cust2Data = [
            'name' => 'Siti Aminah',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ];
        if (in_array('phone', $userColumns)) $cust2Data['phone'] = '085711223344';
        if (in_array('address', $userColumns)) $cust2Data['address'] = 'Jl. Dago Atas No. 12, Bandung';
        if (in_array('is_verified', $userColumns)) $cust2Data['is_verified'] = false;

        $customer2 = User::updateOrCreate(['email' => 'siti@gmail.com'], $cust2Data);

        // 2. Seed Categories (Kategori Mobil)
        $categories = [
            ['name' => 'MPV', 'description' => 'Multi Purpose Vehicle, kapasitas luas cocok untuk keluarga.'],
            ['name' => 'SUV', 'description' => 'Sport Utility Vehicle, tangguh untuk segala medan perjalanan.'],
            ['name' => 'City Car', 'description' => 'Mobil kompak yang lincah dan hemat bahan bakar di dalam kota.'],
            ['name' => 'Sedan', 'description' => 'Kenyamanan ekstra dan tampilan elegan untuk perjalanan bisnis.'],
        ];

        $catIds = [];
        foreach ($categories as $c) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($c['name'])],
                ['name' => $c['name'], 'description' => $c['description']]
            );
            $catIds[$c['name']] = $category->id;
        }

        // 3. Seed Brands (Merek Mobil)
        $brands = ['Toyota', 'Honda', 'Mitsubishi', 'Daihatsu', 'Hyundai'];
        $brandIds = [];
        foreach ($brands as $b) {
            $brand = Brand::updateOrCreate(
                ['slug' => Str::slug($b)],
                ['name' => $b]
            );
            $brandIds[$b] = $brand->id;
        }

        // 4. Seed Cars (Armada Mobil)
        $carsData = [
            [
                'category_id' => $catIds['MPV'],
                'brand_id' => $brandIds['Toyota'],
                'name' => 'Toyota Avanza Veloz 1.5 Q',
                'slug' => 'toyota-avanza-veloz-1-5-q',
                'plate_number' => 'D 1234 ABC',
                'year' => 2024,
                'transmission' => 'automatic',
                'seat_capacity' => 7,
                'price_per_day' => 450000,
                'driver_price_per_day' => 150000,
                'late_fee_per_hour' => 35000,
                'late_fee_per_day' => 450000,
                'status' => 'available',
                'description' => 'MPV keluarga nyaman, irit bahan bakar, AC double blower, cocok untuk dalam dan luar kota.',
                'facilities' => ['AC Double Blower', 'Bluetooth Audio', 'Apple CarPlay', 'Kamera Mundur', 'USB Charger'],
            ],
            [
                'category_id' => $catIds['City Car'],
                'brand_id' => $brandIds['Honda'],
                'name' => 'Honda Brio RS CVT',
                'slug' => 'honda-brio-rs-cvt',
                'plate_number' => 'D 5678 DEF',
                'year' => 2023,
                'transmission' => 'automatic',
                'seat_capacity' => 5,
                'price_per_day' => 320000,
                'driver_price_per_day' => 150000,
                'late_fee_per_hour' => 25000,
                'late_fee_per_day' => 320000,
                'status' => 'available',
                'description' => 'City car lincah untuk jalanan perkotaan yang padat, sangat hemat BBM.',
                'facilities' => ['AC Digital', 'Touchscreen Audio', 'Airbag', 'Sensor Parkir'],
            ],
            [
                'category_id' => $catIds['SUV'],
                'brand_id' => $brandIds['Mitsubishi'],
                'name' => 'Mitsubishi Pajero Sport Dakar',
                'slug' => 'mitsubishi-pajero-sport-dakar',
                'plate_number' => 'D 9012 GHI',
                'year' => 2023,
                'transmission' => 'automatic',
                'seat_capacity' => 7,
                'price_per_day' => 1100000,
                'driver_price_per_day' => 200000,
                'late_fee_per_hour' => 75000,
                'late_fee_per_day' => 1100000,
                'status' => 'available',
                'description' => 'SUV diesel bertenaga besar dengan sunroof dan interior kulit mewah.',
                'facilities' => ['Sunroof', 'Leather Seat', 'Cruise Control', 'Kamera 360', 'Dual Zone AC'],
            ],
            [
                'category_id' => $catIds['MPV'],
                'brand_id' => $brandIds['Toyota'],
                'name' => 'Toyota Kijang Innova Zenix Hybrid',
                'slug' => 'toyota-kijang-innova-zenix-hybrid',
                'plate_number' => 'D 3456 JKL',
                'year' => 2024,
                'transmission' => 'automatic',
                'seat_capacity' => 7,
                'price_per_day' => 850000,
                'driver_price_per_day' => 175000,
                'late_fee_per_hour' => 60000,
                'late_fee_per_day' => 850000,
                'status' => 'rented',
                'description' => 'Kabin luas dengan captain seat, suspensi empuk, sangat nyaman untuk perjalanan bisnis maupun keluarga.',
                'facilities' => ['Captain Seat', 'Panoramic Sunroof', 'Rear Seat Entertainment', 'Wireless Charger'],
            ],
            [
                'category_id' => $catIds['MPV'],
                'brand_id' => $brandIds['Daihatsu'],
                'name' => 'Daihatsu Xenia 1.3 R',
                'slug' => 'daihatsu-xenia-1-3-r',
                'plate_number' => 'D 7890 MNO',
                'year' => 2022,
                'transmission' => 'manual',
                'seat_capacity' => 7,
                'price_per_day' => 350000,
                'driver_price_per_day' => 150000,
                'late_fee_per_hour' => 30000,
                'late_fee_per_day' => 350000,
                'status' => 'available',
                'description' => 'Pilihan ekonomis untuk rombongan keluarga dengan bagasi lega.',
                'facilities' => ['AC Double Blower', 'Audio USB', 'Power Window'],
            ],
            [
                'category_id' => $catIds['SUV'],
                'brand_id' => $brandIds['Hyundai'],
                'name' => 'Hyundai Ioniq 5 Prime',
                'slug' => 'hyundai-ioniq-5-prime',
                'plate_number' => 'D 1122 PQR',
                'year' => 2024,
                'transmission' => 'automatic',
                'seat_capacity' => 5,
                'price_per_day' => 1300000,
                'driver_price_per_day' => 200000,
                'late_fee_per_hour' => 90000,
                'late_fee_per_day' => 1300000,
                'status' => 'maintenance',
                'description' => 'Mobil listrik futuristik, bebas ganjil genap, jarak tempuh hingga 450 km sekali isi daya.',
                'facilities' => ['Full Electric', 'Bose Sound System', 'V2L Adapter', 'Smart Cruise Control'],
            ],
        ];

        $createdCars = [];
        foreach ($carsData as $carItem) {
            // Pastikan facilities ter-encode jika model tidak menggunakan casts array
            $payload = $carItem;
            $payload['facilities'] = json_encode($carItem['facilities']);

            $car = Car::updateOrCreate(
                ['plate_number' => $carItem['plate_number']],
                $payload
            );
            $createdCars[] = $car;

            // Seed placeholder foto mobil agar tampilan katalog tidak error
            CarPhoto::updateOrCreate(
                ['car_id' => $car->id, 'sort_order' => 1],
                ['path' => 'cars/default-car.jpg']
            );
        }

        // 5. Seed Drivers (Sopir)
        $driver1 = Driver::updateOrCreate(
            ['license_number' => 'SIM-A-90123456'],
            [
                'name' => 'Asep Supriatna',
                'phone' => '081311112222',
                'daily_rate' => 150000,
                'status' => 'on_duty',
            ]
        );

        Driver::updateOrCreate(
            ['license_number' => 'SIM-A-90654321'],
            [
                'name' => 'Dedi Kurniawan',
                'phone' => '081333334444',
                'daily_rate' => 150000,
                'status' => 'available',
            ]
        );

        // 6. Seed Bookings (Transaksi & Ulasan)
        // Booking 1: Selesai + Sudah ada rating & ulasan
        Booking::updateOrCreate(
            [
                'user_id' => $customer1->id,
                'car_id' => $createdCars[0]->id,
                'start_date' => now()->subDays(10)->toDateString(),
            ],
            [
                'driver_id' => null,
                'end_date' => now()->subDays(8)->toDateString(),
                'pickup_at' => now()->subDays(10)->setTime(9, 0),
                'returned_at' => now()->subDays(8)->setTime(8, 30),
                'rental_option' => 'self_drive',
                'days' => 2,
                'daily_rate' => 450000,
                'driver_rate' => 0,
                'total_price' => 900000,
                'late_fee' => 0,
                'status' => 'completed',
                'ktp_path' => 'documents/sample-ktp.jpg',
                'sim_path' => 'documents/sample-sim.jpg',
                'payment_proof_path' => 'payments/sample-proof.jpg',
                'payment_status' => 'paid',
                'admin_notes' => 'Dokumen lengkap dan valid.',
                'return_condition' => 'Unit kembali bersih, BBM full, tanpa lecet.',
                'review_rating' => 5,
                'review_text' => 'Mobil sangat bersih, wangi, dan irit. Pelayanan admin sangat ramah!',
            ]
        );

        // Booking 2: Sedang berjalan (Dengan Sopir)
        Booking::updateOrCreate(
            [
                'user_id' => $customer1->id,
                'car_id' => $createdCars[3]->id,
                'start_date' => now()->subDay()->toDateString(),
            ],
            [
                'driver_id' => $driver1->id,
                'end_date' => now()->addDays(2)->toDateString(),
                'pickup_at' => now()->subDay()->setTime(8, 0),
                'returned_at' => null,
                'rental_option' => 'with_driver',
                'days' => 3,
                'daily_rate' => 850000,
                'driver_rate' => 175000,
                'total_price' => 3075000,
                'late_fee' => 0,
                'status' => 'ongoing',
                'ktp_path' => 'documents/sample-ktp.jpg',
                'sim_path' => 'documents/sample-sim.jpg',
                'payment_proof_path' => 'payments/sample-proof2.jpg',
                'payment_status' => 'paid',
                'admin_notes' => 'Penjemputan di Stasiun Bandung.',
            ]
        );

        // Booking 3: Menunggu verifikasi pembayaran dari admin
        Booking::updateOrCreate(
            [
                'user_id' => $customer2->id,
                'car_id' => $createdCars[1]->id,
                'start_date' => now()->addDays(2)->toDateString(),
            ],
            [
                'driver_id' => null,
                'end_date' => now()->addDays(4)->toDateString(),
                'rental_option' => 'self_drive',
                'days' => 2,
                'daily_rate' => 320000,
                'driver_rate' => 0,
                'total_price' => 640000,
                'late_fee' => 0,
                'status' => 'waiting_verification',
                'ktp_path' => 'documents/sample-ktp2.jpg',
                'sim_path' => 'documents/sample-sim2.jpg',
                'payment_proof_path' => 'payments/sample-proof3.jpg',
                'payment_status' => 'pending',
            ]
        );

        // 7. Seed Settings (Format Key-Value sesuai migration)
        $settings = [
            'company_name' => 'Nusantara Rent Car',
            'company_tagline' => 'Solusi Perjalanan Nyaman & Terpercaya',
            'whatsapp_number' => '6281234567890',
            'company_email' => 'info@nusantararent.test',
            'company_address' => 'Jl. Soekarno Hatta No. 120, Batununggal, Kota Bandung',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'PT Nusantara Rent Car',
            'terms_and_conditions' => "1. Penyewa lepas kunci wajib melampirkan KTP dan SIM A aktif.\n2. Keterlambatan pengembalian dikenakan denda per jam sesuai tarif unit.\n3. Bahan bakar dikembalikan sesuai posisi saat serah terima.",
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
