<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\Promotion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories
        $categories = [
            'Gaming Mice' => 'https://cdn-icons-png.flaticon.com/512/3258/3258414.png',
            'Headphone'   => 'https://cdn-icons-png.flaticon.com/512/3003/3003264.png',
            'Keyboard'    => 'https://cdn-icons-png.flaticon.com/512/2888/2888636.png',
            'Stand'       => 'https://cdn-icons-png.flaticon.com/512/2951/2951151.png',
            'Accessories' => 'https://cdn-icons-png.flaticon.com/512/3067/3067451.png',
            'Microphone'  => 'https://cdn-icons-png.flaticon.com/512/1086/1086433.png',
            'Sticker Mouse' => 'https://cdn-icons-png.flaticon.com/512/1086/1086433.png',
        ]; 

        $catModels = [];
        foreach ($categories as $name => $icon) {
            $catModels[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon_url' => $icon]
            );
        }

        // 2. Tags
        $tags = ['RGB', 'Wireless', 'Mechanical', '7.1 Surround', 'USB-C', 'Pro'];
        $tagModels = [];
        foreach ($tags as $tag) {
            $tagModels[$tag] = Tag::updateOrCreate(
                ['slug' => Str::slug($tag)],
                ['name' => $tag]
            );
        }

        // 3. Products
        $productsData = [
            [
                'name' => 'Elite Pro Wireless Mouse',
                'category' => 'Gaming Mice',
                'image' => 'products-Images/Gemini_Generated_Image_9c4zrz9c4zrz9c4z.png',
                'price' => 89.00,
                'sale_price' => 75.00,
                'is_best_seller' => true,
                'is_new' => true,
                'description' => "Sensor: 26K DPI Optical\nConnectivity: 2.4GHz / BT / USB-C\nBattery: 80 Hours\nWeight: 63g",
                'tags' => ['Wireless', 'Pro']
            ],
            [
                'name' => 'Acoustic Pulse Headset',
                'category' => 'Headphone',
                'image' => 'products-Images/Gemini_Generated_Image_aiy4bpaiy4bpaiy4.png',
                'price' => 129.00,
                'sale_price' => 115.00,
                'is_best_seller' => true,
                'is_new' => false,
                'description' => "Drivers: 50mm Titanium\nSound: 7.1 Surround\nMic: Detachable Noise-Canceling\nCompatibility: PC, PS5, Xbox",
                'tags' => ['7.1 Surround', 'RGB']
            ],
            [
                'name' => 'MechaShift Mechanical Keyboard',
                'category' => 'Keyboard',
                'image' => 'products-Images/Gemini_Generated_Image_gqkkkagqkkkagqkk.png',
                'price' => 159.00,
                'sale_price' => null,
                'is_best_seller' => false,
                'is_new' => true,
                'description' => "Switches: Linear Red\nLayout: 75% Compact\nKeycaps: PBT Double-shot\nBacklight: Per-key RGB",
                'tags' => ['Mechanical', 'RGB', 'USB-C']
            ],
            [
                'name' => 'Titan Adjustable Laptop Stand',
                'category' => 'Stand',
                'image' => 'products-Images/Gemini_Generated_Image_hqcppwhqcppwhqcp.png',
                'price' => 45.00,
                'sale_price' => 39.00,
                'is_best_seller' => false,
                'is_new' => false,
                'description' => "Material: Aluminum Alloy\nLevels: 7 Adjustable Heights\nCooling: Open Air Design\nMax Load: 20kg",
                'tags' => ['Pro']
            ],
            [
                'name' => 'Nexus Pro Desk Mat',
                'category' => 'Accessories',
                'image' => 'products-Images/Gemini_Generated_Image_lqtl90lqtl90lqtl.png',
                'price' => 25.00,
                'sale_price' => null,
                'is_best_seller' => true,
                'is_new' => true,
                'description' => "Size: 900 x 400mm\nSurface: Speed-optimized Cloth\nBase: Non-slip Rubber\nEdges: Anti-fray Stitching",
                'tags' => ['Pro']
            ],
            [
                'name' => 'Studio Cast Condenser Mic',
                'category' => 'Microphone',
                'image' => 'products-Images/Gemini_Generated_Image_pcihrbpcihrbpcih.png',
                'price' => 199.00,
                'sale_price' => 179.00,
                'is_best_seller' => true,
                'is_new' => false,
                'description' => "Pattern: Cardioid\nSample Rate: 96kHz / 24-bit\nControls: Mute / Gain / Monitor\nMount: Integrated Shock Mount",
                'tags' => ['Pro', 'USB-C']
            ],
            [
                'name' => 'Rapid Strike RGB Mouse',
                'category' => 'Gaming Mice',
                'image' => 'products-Images/Gemini_Generated_Image_q767oaq767oaq767.png',
                'price' => 59.00,
                'sale_price' => 49.00,
                'is_best_seller' => false,
                'is_new' => true,
                'description' => "Sensor: 16K DPI PixArt\nButtons: 7 Programmable\nCable: Paracord-style\nLighting: Dynamic RGB zones",
                'tags' => ['RGB', 'Pro']
            ],
        ];

        foreach ($productsData as $data) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'category_id' => $catModels[$data['category']]->id,
                    'name' => $data['name'],
                    'price' => $data['price'],
                    'sale_price' => $data['sale_price'],
                    'image_url' => $data['image'],
                    'is_best_seller' => $data['is_best_seller'],
                    'is_new' => $data['is_new'],
                    'description' => $data['description'],
                    'is_active' => true,
                ]
            );

            if (isset($data['tags'])) {
                $product->tags()->sync(array_map(fn($t) => $tagModels[$t]->id, $data['tags']));
            }
        }

        // 4. Promotions
        Promotion::updateOrCreate(
            ['title' => 'Up to 30% Off Keyboards'],
            [
                'label' => 'Flash Sale',
                'description' => 'Premium mechanical keyboards on sale for a limited time.',
                'url' => route('products.index', ['category' => 'keyboard'], false),
                'is_active' => true,
            ]
        );

        Promotion::updateOrCreate(
            ['title' => 'Bundle & Save 15%'],
            [
                'label' => 'New Setup',
                'description' => 'Get a mouse, keyboard, and headset together for a massive discount.',
                'url' => route('products.index', [], false),
                'is_active' => true,
            ]
        );
    }
}
