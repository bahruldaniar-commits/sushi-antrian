<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            ['Sushi', 'Nigiri dan maki segar buatan chef', [
                ['Salmon Nigiri', 'Dua potong nasi sushi dengan salmon segar', 32000],
                ['Maguro Nigiri', 'Dua potong tuna sirip kuning', 35000],
                ['California Roll', 'Kepiting, alpukat, timun, tobiko', 38000],
                ['Unagi Roll', 'Belut panggang saus kabayaki', 48000],
            ]],
            ['Sashimi', 'Irisan ikan mentah pilihan', [
                ['Salmon Sashimi', '5 iris salmon Norwegia', 55000],
                ['Moriawase', 'Aneka sashimi pilihan chef (9 iris)', 98000],
            ]],
            ['Ramen & Udon', 'Mi hangat berkuah', [
                ['Tonkotsu Ramen', 'Kuah kaldu kental, chashu, telur ajitama', 52000],
                ['Shoyu Ramen', 'Kuah kecap jernih, chashu, nori', 48000],
                ['Kitsune Udon', 'Udon dengan tahu goreng manis', 42000],
            ]],
            ['Minuman', 'Teh dan minuman dingin', [
                ['Ocha Panas', 'Teh hijau Jepang, isi ulang gratis', 8000],
                ['Matcha Latte', 'Matcha Uji dengan susu segar', 28000],
                ['Ramune', 'Soda Jepang klasik', 22000],
            ]],
        ];

        foreach ($menu as $i => [$name, $desc, $items]) {
            $category = MenuCategory::updateOrCreate(['name' => $name], ['description' => $desc, 'sort_order' => $i + 1]);
            foreach ($items as [$itemName, $itemDesc, $price]) {
                $category->items()->updateOrCreate(['name' => $itemName], ['description' => $itemDesc, 'price' => $price]);
            }
        }
    }
}
