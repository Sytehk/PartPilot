<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // Pages store the template view prefix, the same value activeTemplate() returns.
        $template = 'templates.basic.';

        $pages = [
            ['name' => 'Home', 'slug' => '/', 'secs' => [
                'search',
                'popular_categories',
                'feature',
                'top_selling_product',
                'top_deals',
                'cta',
                'latest_product',
                'limited_stock',
                'brand',
                'testimonial',
                'blog',
            ]],
            ['name' => 'Products', 'slug' => 'products', 'secs' => null],
            ['name' => 'Brands', 'slug' => 'brands', 'secs' => null],
            ['name' => 'Blog', 'slug' => 'blogs', 'secs' => null],
            ['name' => 'Contact', 'slug' => 'contact', 'secs' => null],
        ];

        foreach ($pages as $data) {
            Page::firstOrCreate(
                ['tempname' => $template, 'slug' => $data['slug']],
                [
                    'name'       => $data['name'],
                    'secs'       => $data['secs'] ? json_encode($data['secs']) : null,
                    'is_default' => 1,
                ]
            );
        }
    }
}
