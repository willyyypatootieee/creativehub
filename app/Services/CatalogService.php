<?php

namespace App\Services;

class CatalogService
{
    public function findProduct(int $id): ?array
    {
        return $this->products()[$id] ?? null;
    }

    public function people(): array
    {
        return [
            [
                'name' => 'Studio Aksara',
                'role' => 'Desainer Merek',
                'location' => 'Jakarta',
                'rating' => '5.0',
                'skills' => 'Branding · Logo · Kemasan',
            ],
            [
                'name' => 'Karya Motion',
                'role' => 'Editor Video',
                'location' => 'Bandung',
                'rating' => '4.9',
                'skills' => 'Reels · Iklan · Motion',
            ],
            [
                'name' => 'Ruang Kata',
                'role' => 'Copywriter',
                'location' => 'Yogyakarta',
                'rating' => '5.0',
                'skills' => 'SEO · Landing page · Email',
            ],
            [
                'name' => 'Build With Arif',
                'role' => 'Pengembang Web',
                'location' => 'Surabaya',
                'rating' => '4.9',
                'skills' => 'WordPress · Laravel · UI',
            ],
        ];
    }

    public function products(): array
    {
        return [
            1 => [
                'name' => 'Modern Brand Identity Design',
                'description' => 'Logo dan brand kit profesional untuk bisnis yang ingin tampil lebih percaya diri.',
                'price' => 'Rp150.000',
                'amount' => 150000,
                'category' => 'Graphics & Design',
                'seller' => 'Studio Aksara',
                'seller_id' => 1,
                'rating' => '5.0',
                'reviews' => 84,
                'image' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=900&q=80',
            ],
            2 => [
                'name' => 'Cinematic Video Editing',
                'description' => 'Editing Reels, TikTok, dan video promosi dengan pacing yang engaging.',
                'price' => 'Rp200.000',
                'amount' => 200000,
                'category' => 'Video & Animation',
                'seller' => 'Karya Motion',
                'seller_id' => 2,
                'rating' => '4.9',
                'reviews' => 126,
                'image' => 'https://images.unsplash.com/photo-1536240478700-b869070f9279?auto=format&fit=crop&w=900&q=80',
            ],
            3 => [
                'name' => 'Custom Motion Graphics',
                'description' => 'Animasi explainer dan motion graphics untuk konten digital yang lebih hidup.',
                'price' => 'Rp250.000',
                'amount' => 250000,
                'category' => 'Video & Animation',
                'seller' => 'Motion Creator',
                'rating' => '4.9',
                'reviews' => 63,
                'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=900&q=80',
            ],
            4 => [
                'name' => 'Social Media Content Pack',
                'description' => 'Paket desain carousel dan post yang konsisten dengan identitas brand.',
                'price' => 'Rp100.000',
                'amount' => 100000,
                'category' => 'Social Media',
                'seller' => 'Nara Creative',
                'rating' => '4.8',
                'reviews' => 41,
                'image' => 'https://images.unsplash.com/photo-1611162616475-46b635cb6868?auto=format&fit=crop&w=900&q=80',
            ],
            5 => [
                'name' => 'SEO Website Copywriting',
                'description' => 'Copywriting landing page yang jelas, persuasive, dan search-friendly.',
                'price' => 'Rp175.000',
                'amount' => 175000,
                'category' => 'Writing & Translation',
                'seller' => 'Ruang Kata',
                'seller_id' => 3,
                'rating' => '5.0',
                'reviews' => 57,
                'image' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=900&q=80',
            ],
            6 => [
                'name' => 'WordPress Business Website',
                'description' => 'Website bisnis responsif, cepat, dan siap digunakan untuk mendapatkan klien.',
                'price' => 'Rp850.000',
                'amount' => 850000,
                'category' => 'Programming & Tech',
                'seller' => 'Build With Arif',
                'seller_id' => 4,
                'rating' => '4.9',
                'reviews' => 92,
                'image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=900&q=80',
            ],
            7 => [
                'name' => 'Product Photography Retouching',
                'description' => 'Retouch foto produk yang bersih untuk katalog, marketplace, dan iklan.',
                'price' => 'Rp125.000',
                'amount' => 125000,
                'category' => 'Photography',
                'seller' => 'Lensa Lokal',
                'rating' => '4.8',
                'reviews' => 38,
                'image' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=900&q=80',
            ],
            8 => [
                'name' => 'Instagram Growth Strategy',
                'description' => 'Audit akun dan content strategy 30 hari untuk membangun audience yang tepat.',
                'price' => 'Rp300.000',
                'amount' => 300000,
                'category' => 'Digital Marketing',
                'seller' => 'Growth Studio',
                'rating' => '4.9',
                'reviews' => 71,
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=900&q=80',
            ],
        ];
    }

    public function findUser(int $id): ?array
    {
        $users = [
            1 => [
                'name' => 'Studio Aksara',
                'role' => 'Desainer Merek',
                'description' => 'Menyediakan layanan desain identitas visual, logo, dan branding profesional untuk kebutuhan bisnis.',
                'location' => 'Jakarta, Indonesia',
                'rating' => '5.0',
                'reviews' => 84,
                'skills' => ['Branding', 'Logo Design', 'Packaging Design'],
            ],
            2 => [
                'name' => 'Karya Motion',
                'role' => 'Editor Video',
                'description' => 'Menyediakan layanan editing video kreatif untuk Reels, TikTok, iklan, dan kebutuhan konten digital.',
                'location' => 'Bandung, Indonesia',
                'rating' => '4.9',
                'reviews' => 126,
                'skills' => ['Video Editing', 'Motion Graphics', 'Content Creation'],
            ],
            3 => [
                'name' => 'Ruang Kata',
                'role' => 'Copywriter',
                'description' => 'Membantu bisnis membuat tulisan promosi, konten website, dan strategi komunikasi yang menarik.',
                'location' => 'Yogyakarta, Indonesia',
                'rating' => '5.0',
                'reviews' => 57,
                'skills' => ['SEO Writing', 'Copywriting', 'Content Writing'],
            ],
            4 => [
                'name' => 'Build With Arif',
                'role' => 'Pengembang Web',
                'description' => 'Menyediakan jasa pembuatan website bisnis yang responsif dan mudah digunakan.',
                'location' => 'Surabaya, Indonesia',
                'rating' => '4.9',
                'reviews' => 92,
                'skills' => ['Laravel', 'WordPress', 'Web Development'],
            ],
        ];

        return $users[$id] ?? null;
    }
}
