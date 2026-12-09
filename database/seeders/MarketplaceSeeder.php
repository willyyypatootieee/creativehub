<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketplaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            $this->command?->warn('Demo accounts are only seeded in local or testing environments.');

            return;
        }

        DB::transaction(function (): void {
            $buyer = $this->account('Pembeli Demo', 'buyer', 'buyer');
            $this->account('Admin Demo', 'admin', 'admin');
            $creators = [
                $this->account('Studio Aksara', 'freelancer', 'freelancer'),
                $this->account('Lensa Lokal', 'lensa', 'freelancer'),
                $this->account('Nara Visual', 'nara', 'freelancer'),
                $this->account('Ruang Rona', 'rona', 'freelancer'),
            ];

            $services = [
                ['Foto produk bersih untuk katalog dan marketplace', 'Edit Foto Produk', 150000],
                ['Komposit gambar dan visual kampanye yang kreatif', 'Manipulasi Gambar', 350000],
                ['Retouch potret natural untuk profil profesional', 'Retouch Potret', 175000],
                ['Restorasi dan pewarnaan foto keluarga lama', 'Restorasi Foto', 225000],
                ['Mockup kemasan realistis untuk presentasi brand', 'Mockup', 275000],
                ['Edit pencahayaan dan warna foto makanan', 'Edit Foto Produk', 125000],
                ['Manipulasi foto sinematik untuk poster dan sampul', 'Manipulasi Gambar', 450000],
                ['Retouch foto beauty dengan tekstur kulit natural', 'Retouch Potret', 200000],
                ['Modern Brand Identity Design', null, 150000],
                ['Instagram Growth Strategy', null, 300000],
            ];

            foreach ($services as $index => [$title, $specialty, $price]) {
                $creator = $creators[$index % count($creators)];
                $listing = Listing::firstOrCreate(['freelancer_id' => $creator->id, 'title' => $title], [
                    'description' => 'Detail pengerjaan disepakati berdasarkan brief. Paket mencakup satu hasil final dan satu putaran revisi.',
                    'category' => $specialty ? 'Image Editing' : ($index === 8 ? 'Graphics & Design' : 'Digital Marketing'),
                    'specialty' => $specialty,
                    'price' => $price,
                    'delivery_days' => 3 + ($index % 3),
                    'image_url' => '/images/marketplace/'.($index + 1).'.webp',
                    'status' => 'published',
                ]);

                $order = $this->order($buyer, $listing, 'KH-DEMO-REVIEW-'.($index + 1), 'completed', 'paid');
                $order->review()->firstOrCreate([], ['listing_id' => $listing->id, 'rating' => $index % 4 === 3 ? 4 : 5, 'body' => 'Hasil sesuai brief dan komunikasinya jelas.']);

                if ($index < 3) {
                    $statuses = [['in_progress', 'pending'], ['in_progress', 'paid'], ['disputed', 'paid']];
                    [$work, $payment] = $statuses[$index];
                    $demo = $this->order($buyer, $listing, 'KH-DEMO-'.($index + 1), $work, $payment);
                    if ($payment === 'paid') {
                        $demo->activities()->firstOrCreate(['type' => $work === 'disputed' ? 'dispute' : 'message'], [
                            'author_id' => $buyer->id,
                            'body' => $work === 'disputed' ? 'Saya perlu bantuan untuk meninjau pembatalan pesanan ini.' : 'Referensi warna ada di brief. Terima kasih!',
                        ]);
                    }
                }

                if ($index === 0) {
                    $this->order($buyer, $listing, 'KH-DEMO-AKTIF', 'in_progress', 'paid');
                }
            }
        });
    }

    private function account(string $name, string $address, string $role): User
    {
        return User::firstOrCreate(['email' => $address.'@kreatifhub.test'], ['name' => $name, 'role' => $role, 'password' => 'password']);
    }

    private function order(User $buyer, Listing $listing, string $number, string $work, string $payment): ServiceOrder
    {
        $fee = (int) round($listing->price * .10);

        return ServiceOrder::firstOrCreate(['order_number' => $number], [
            'buyer_id' => $buyer->id,
            'freelancer_id' => $listing->freelancer_id,
            'listing_id' => $listing->id,
            'catalog_product_id' => $listing->id,
            'service_name' => $listing->title,
            'service_description' => $listing->description,
            'delivery_days' => $listing->delivery_days,
            'buyer_notes' => 'Gunakan warna yang hangat dan hasil akhir yang natural.',
            'gross_amount' => $listing->price,
            'platform_fee' => $fee,
            'creator_amount' => $listing->price - $fee,
            'payment_status' => $payment,
            'paid_at' => $payment === 'paid' ? now() : null,
            'work_status' => $work,
        ]);
    }
}
