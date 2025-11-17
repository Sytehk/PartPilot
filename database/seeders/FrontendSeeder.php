<?php

namespace Database\Seeders;

use App\Models\Frontend;
use Illuminate\Database\Seeder;

class FrontendSeeder extends Seeder
{
    private string $template = 'basic';

    public function run(): void
    {
        $this->single('seo.data', [
            'seo_image'          => '1',
            'keywords'           => ['auto parts', 'car parts', 'vehicle accessories'],
            'description'        => 'PartPilot is an online store for auto parts and vehicle accessories.',
            'social_title'       => 'PartPilot',
            'social_description' => 'Find the right parts for your vehicle.',
            'image'              => null,
        ]);

        $this->single('cookie.data', [
            'short_desc'  => 'We use cookies to keep you signed in and to remember your cart.',
            'description' => '<p>We use cookies to keep you signed in, remember your cart and understand how the store is used. You can clear cookies at any time from your browser settings.</p>',
            'status'      => 1,
        ]);

        $this->single('maintenance.data', [
            'description' => '<p>We are doing some work on the store. Please check back soon.</p>',
            'image'       => null,
        ]);

        $sectionContent = [
            'popular_categories'  => ['tag' => 'Categories', 'title' => 'Shop by Category', 'button' => 'View All', 'button_url' => '/all-category'],
            'top_selling_product' => ['tag' => 'Best Sellers', 'title' => 'Top Selling Parts', 'button' => 'View All', 'button_url' => '/products'],
            'top_deals'           => ['tag' => 'Deals', 'title' => 'Top Deals', 'button' => 'View All', 'button_url' => '/all-deals'],
            'latest_product'      => ['tag' => 'New', 'title' => 'Latest Parts', 'button' => 'View All', 'button_url' => '/products'],
            'limited_stock'       => ['tag' => 'Hurry', 'title' => 'Limited Stock', 'button' => 'View All', 'button_url' => '/products'],
            'blog'                => ['tag' => 'Blog', 'title' => 'Tips and News', 'button' => 'View All', 'button_url' => '/blogs'],
            'brand'               => ['tag' => 'Brands', 'title' => 'Shop by Brand', 'page_tag' => 'Brands', 'page_title' => 'All Brands', 'button' => 'View All', 'button_url' => '/products/brands'],
            'testimonial'         => ['title' => 'What Our Customers Say', 'subtitle' => 'Reviews from drivers who shop with us.', 'review_text' => 'Customer rating', 'rating_number' => '4.8', 'rating' => '5'],
            'cta'                 => [
                'tag'                => 'Need a part?',
                'title'              => 'Find the right part for your vehicle',
                'description'        => 'Search by year, model and engine to see parts that fit.',
                'first_button_text'  => 'Shop Now',
                'first_button_url'   => '/products',
                'second_button_text' => 'Contact Us',
                'second_button_url'  => '/contact',
                'image'              => null,
            ],
            'video_feature'       => ['video_link' => '', 'image' => null],
            'special_offer'       => ['title' => 'Special Offers', 'subtitle' => 'Save on selected parts.', 'button_name' => 'Shop Now'],
            'login'               => ['title' => 'Welcome back', 'subtitle' => 'Sign in to your account', 'short_description' => 'Track your orders and save your addresses.', 'trusted_text' => 'Trusted by drivers', 'form_title' => 'Sign In', 'background_image' => null, 'user_image' => null],
            'register'            => ['title' => 'Create your account', 'subtitle' => 'Join PartPilot', 'short_description' => 'Check out faster and keep track of your orders.', 'trusted_text' => 'Trusted by drivers', 'form_title' => 'Sign Up', 'background_image' => null, 'user_image' => null],
            'footer'              => ['subscriber_title' => 'Stay in the loop', 'subscriber_desc' => 'Get news about new parts and deals.', 'short_description' => 'Auto parts and vehicle accessories delivered to your door.'],
            'about'               => ['title' => 'About PartPilot', 'subtitle' => 'Parts for every drive', 'review_text' => 'Customer rating', 'review_number' => '4.8', 'rating' => '5', 'brand_text' => 'Brands we carry', 'video_url' => '', 'description' => '<p>We help drivers find the right parts and accessories for their vehicles.</p>', 'image' => null, 'avatar_image' => null],
            'contact'             => [
                'title'           => 'Contact Us',
                'heading'         => 'Get in touch',
                'subheading'      => 'Questions about a part or an order? Send us a message.',
                'email_title'     => 'Email',
                'email_desc'      => 'We reply within one business day.',
                'email_address'   => 'support@example.com',
                'number_title'    => 'Phone',
                'number_desc'     => 'Monday to Friday, 9am to 5pm.',
                'number'          => '+1 000 000 0000',
                'address_title'   => 'Address',
                'address_desc'    => 'Visit our store.',
                'address'         => '123 Main Street',
                'google_map_link' => '',
            ],
            'page_banner'         => ['image' => null],
        ];

        foreach ($sectionContent as $section => $values) {
            $this->single($section . '.content', $values);
        }

        $this->elements('banner.element', [
            ['tag' => 'Auto Parts', 'heading' => 'Quality parts for every vehicle', 'highlight_position' => '2', 'short_description' => 'Brakes, filters, lights and more, ready to ship.', 'button_text' => 'Shop Now', 'click_url' => '/products', 'image' => null],
        ]);

        $this->elements('highlight.element', [
            ['icon' => '<i class="las la-truck"></i>', 'title' => 'Fast Delivery'],
            ['icon' => '<i class="las la-shield-alt"></i>', 'title' => 'Secure Payment'],
            ['icon' => '<i class="las la-undo"></i>', 'title' => 'Easy Returns'],
            ['icon' => '<i class="las la-headset"></i>', 'title' => 'Friendly Support'],
        ]);

        $this->policy('Privacy Policy', 'privacy-policy', '<p>We only collect the information needed to process your orders and run your account. We do not sell your personal information.</p>');
        $this->policy('Terms of Service', 'terms-of-service', '<p>By using this store you agree to provide accurate information when placing orders and to use the site lawfully.</p>');
    }

    private function single(string $dataKeys, array $values): void
    {
        Frontend::firstOrCreate(
            ['data_keys' => $dataKeys, 'tempname' => $this->template],
            ['data_values' => $values]
        );
    }

    private function elements(string $dataKeys, array $rows): void
    {
        if (Frontend::where('data_keys', $dataKeys)->where('tempname', $this->template)->exists()) {
            return;
        }

        foreach ($rows as $values) {
            Frontend::create([
                'data_keys'   => $dataKeys,
                'tempname'    => $this->template,
                'data_values' => $values,
            ]);
        }
    }

    private function policy(string $title, string $slug, string $details): void
    {
        Frontend::firstOrCreate(
            ['data_keys' => 'policy_pages.element', 'tempname' => $this->template, 'slug' => $slug],
            ['data_values' => ['title' => $title, 'details' => $details]]
        );
    }
}
