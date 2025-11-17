<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Optional sample catalog for local testing. Not run by DatabaseSeeder.
 * Run it with: php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $brand = Brand::firstOrCreate(['slug' => 'roadline'], ['name' => 'Roadline']);

        $category = Category::firstOrCreate(['slug' => 'brakes'], [
            'name'           => 'Brakes',
            'description'    => 'Brake pads, discs and parts.',
            'show_in_navbar' => 1,
            'is_popular'     => 1,
        ]);

        $products = [
            ['name' => 'Front Brake Pad Set', 'regular_price' => 49.99, 'sale_price' => 39.99],
            ['name' => 'Rear Brake Disc', 'regular_price' => 79.00, 'sale_price' => 0],
        ];

        foreach ($products as $data) {
            if (Product::where('name', $data['name'])->exists()) {
                continue;
            }

            $product = Product::create($data + [
                'product_type'      => 'simple',
                'short_description' => 'A reliable replacement part for everyday driving.',
                'description'       => '<p>A reliable replacement part for everyday driving. Check fitment for your vehicle before ordering.</p>',
                'brand_id'          => $brand->id,
                'is_featured'       => 1,
                'show_deals'        => 1,
                'vehicle_year'      => '2020',
                'vehicle_model'     => 'Sedan',
                'tax_status'        => 'tax_free',
                'inventory_type'    => 0,
                'specifications'    => ['key' => ['Position'], 'value' => ['Front']],
                'status'            => 1,
            ]);

            $product->categories()->sync([$category->id]);
        }
    }
}
