<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Men',
                'slug' => 'men',
                'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=600&h=800&fit=crop',
                'description' => 'Bold streetwear and athletic essentials for men.',
            ],
            [
                'name' => 'Women',
                'slug' => 'women',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&h=800&fit=crop',
                'description' => 'Confident styles designed for every move.',
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600&h=800&fit=crop',
                'description' => 'Finish the look with caps, bags, and more.',
            ],
            [
                'name' => 'New Arrivals',
                'slug' => 'new-arrivals',
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=800&fit=crop',
                'description' => 'Fresh drops — be the first to wear them.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        $categoryIds = Category::pluck('id', 'slug');

        $products = [
            [
                'category_slug' => 'men',
                'name' => 'Lightning Strike Hoodie',
                'slug' => 'lightning-strike-hoodie',
                'description' => 'Premium heavyweight hoodie with SPUNK lightning bolt embroidery. Soft fleece interior, oversized fit, and bold street-ready style.',
                'price' => 89.99,
                'compare_price' => 119.99,
                'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=800&h=1000&fit=crop',
                    'https://images.unsplash.com/photo-1578587018453-891b5971d309?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Neon Green', 'White'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_slug' => 'men',
                'name' => 'Be Confident Tee',
                'slug' => 'be-confident-tee',
                'description' => 'Classic crew neck tee with the SPUNK tagline. 100% organic cotton, relaxed fit.',
                'price' => 39.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'White'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => true,
                'is_new' => false,
            ],
            [
                'category_slug' => 'women',
                'name' => 'Power Crop Top',
                'slug' => 'power-crop-top',
                'description' => 'Athletic crop top with moisture-wicking fabric. Perfect for training or street style.',
                'price' => 34.99,
                'compare_price' => 44.99,
                'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Neon Green'],
                'sizes' => ['XS', 'S', 'M', 'L'],
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_slug' => 'women',
                'name' => 'Velocity Leggings',
                'slug' => 'velocity-leggings',
                'description' => 'High-waist performance leggings with SPUNK logo detail. Four-way stretch.',
                'price' => 59.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black'],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'is_featured' => false,
                'is_new' => true,
            ],
            [
                'category_slug' => 'men',
                'name' => 'Street Joggers',
                'slug' => 'street-joggers',
                'description' => 'Tapered joggers with zip pockets and reflective SPUNK branding.',
                'price' => 69.99,
                'compare_price' => 89.99,
                'image' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Charcoal'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => true,
                'is_new' => false,
            ],
            [
                'category_slug' => 'accessories',
                'name' => 'Bolt Snapback',
                'slug' => 'bolt-snapback',
                'description' => 'Structured snapback with embroidered lightning bolt. One size fits all.',
                'price' => 29.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Neon Green'],
                'sizes' => ['One Size'],
                'is_featured' => false,
                'is_new' => false,
            ],
            [
                'category_slug' => 'accessories',
                'name' => 'SPUNK Gym Bag',
                'slug' => 'spunk-gym-bag',
                'description' => 'Durable duffel bag with shoe compartment and water-resistant coating.',
                'price' => 49.99,
                'compare_price' => 64.99,
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black'],
                'sizes' => ['One Size'],
                'is_featured' => true,
                'is_new' => false,
            ],
            [
                'category_slug' => 'new-arrivals',
                'name' => 'Neon Windbreaker',
                'slug' => 'neon-windbreaker',
                'description' => 'Lightweight windbreaker with neon green accents. Packable design.',
                'price' => 99.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black/Neon Green'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_slug' => 'men',
                'name' => 'Bolt Track Jacket',
                'slug' => 'bolt-track-jacket',
                'description' => 'Retro track jacket with contrast stripes and SPUNK bolt logo on chest.',
                'price' => 79.99,
                'compare_price' => 99.99,
                'image' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'White'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_slug' => 'men',
                'name' => 'Essential Cargo Pants',
                'slug' => 'essential-cargo-pants',
                'description' => 'Relaxed-fit cargo pants with multiple pockets and adjustable ankle cuffs.',
                'price' => 74.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1473966968600-fa801b279a0a?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1473966968600-fa801b279a0a?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Olive'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => false,
                'is_new' => false,
            ],
            [
                'category_slug' => 'men',
                'name' => 'Oversized Logo Tee',
                'slug' => 'oversized-logo-tee',
                'description' => 'Boxy fit tee with large front SPUNK logo print. Heavyweight cotton.',
                'price' => 44.99,
                'compare_price' => 54.99,
                'image' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Neon Green', 'White'],
                'sizes' => ['M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_slug' => 'women',
                'name' => 'Flex Sports Bra',
                'slug' => 'flex-sports-bra',
                'description' => 'Medium-support sports bra with racerback design and sweat-wicking fabric.',
                'price' => 32.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Neon Green'],
                'sizes' => ['XS', 'S', 'M', 'L'],
                'is_featured' => false,
                'is_new' => true,
            ],
            [
                'category_slug' => 'women',
                'name' => 'Confidence Hoodie Dress',
                'slug' => 'confidence-hoodie-dress',
                'description' => 'Longline hoodie dress with kangaroo pocket. Cozy fleece, street-ready silhouette.',
                'price' => 64.99,
                'compare_price' => 79.99,
                'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Charcoal'],
                'sizes' => ['XS', 'S', 'M', 'L'],
                'is_featured' => true,
                'is_new' => false,
            ],
            [
                'category_slug' => 'women',
                'name' => 'Active Shorts',
                'slug' => 'active-shorts',
                'description' => 'Lightweight training shorts with built-in liner and zip pocket.',
                'price' => 29.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Neon Green'],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'is_featured' => false,
                'is_new' => false,
            ],
            [
                'category_slug' => 'accessories',
                'name' => 'Bolt Crew Socks (3-Pack)',
                'slug' => 'bolt-crew-socks-3-pack',
                'description' => 'Cushioned crew socks with SPUNK bolt logo. Three pairs per pack.',
                'price' => 19.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1586350977771-b3b0abd50c82?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1586350977771-b3b0abd50c82?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black/Neon Green'],
                'sizes' => ['One Size'],
                'is_featured' => false,
                'is_new' => true,
            ],
            [
                'category_slug' => 'accessories',
                'name' => 'SPUNK Water Bottle',
                'slug' => 'spunk-water-bottle',
                'description' => '750ml stainless steel bottle with leak-proof lid. Keeps drinks cold 24hrs.',
                'price' => 24.99,
                'compare_price' => 34.99,
                'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Neon Green'],
                'sizes' => ['One Size'],
                'is_featured' => false,
                'is_new' => false,
            ],
            [
                'category_slug' => 'new-arrivals',
                'name' => 'Reflective Running Vest',
                'slug' => 'reflective-running-vest',
                'description' => 'Lightweight running vest with 360° reflective details and phone pocket.',
                'price' => 54.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black/Neon Green'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_slug' => 'new-arrivals',
                'name' => 'Limited Edition Bolt Hoodie',
                'slug' => 'limited-edition-bolt-hoodie',
                'description' => 'Exclusive drop — all-over bolt print hoodie. Only available while stocks last.',
                'price' => 129.99,
                'compare_price' => 159.99,
                'image' => 'https://images.unsplash.com/photo-1509941943102-10c232535736?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1509941943102-10c232535736?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black'],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'is_featured' => true,
                'is_new' => true,
            ],
            [
                'category_slug' => 'men',
                'name' => 'Training Tank Top',
                'slug' => 'training-tank-top',
                'description' => 'Breathable mesh tank with dropped armholes. Ideal for gym and summer wear.',
                'price' => 27.99,
                'compare_price' => null,
                'image' => 'https://images.unsplash.com/photo-1562157873-818bc0726f68?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1562157873-818bc0726f68?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'White', 'Neon Green'],
                'sizes' => ['S', 'M', 'L', 'XL'],
                'is_featured' => false,
                'is_new' => false,
            ],
            [
                'category_slug' => 'women',
                'name' => 'Seamless Biker Shorts',
                'slug' => 'seamless-biker-shorts',
                'description' => 'Seamless biker shorts with high waistband. Squat-proof and buttery soft.',
                'price' => 42.99,
                'compare_price' => 52.99,
                'image' => 'https://images.unsplash.com/photo-1594381898411-8465977f4af4?w=800&h=1000&fit=crop',
                'images' => [
                    'https://images.unsplash.com/photo-1594381898411-8465977f4af4?w=800&h=1000&fit=crop',
                ],
                'colors' => ['Black', 'Charcoal', 'Neon Green'],
                'sizes' => ['XS', 'S', 'M', 'L'],
                'is_featured' => true,
                'is_new' => true,
            ],
        ];

        $articleCounter = 1;

        foreach ($products as $product) {
            $categorySlug = $product['category_slug'];
            unset($product['category_slug']);

            Product::updateOrCreate(
                ['slug' => $product['slug']],
                [
                    ...$product,
                    'category_id' => $categoryIds[$categorySlug],
                    'article_code' => 'SPK-'.str_pad((string) $articleCounter++, 5, '0', STR_PAD_LEFT),
                ],
            );
        }

        $banners = [
            [
                'type' => 'hero',
                'title' => 'NEW COLLECTION',
                'subtitle' => 'Be Confident. Be Bold. Be SPUNK.',
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600&h=700&fit=crop',
                'cta_text' => 'Shop Now',
                'link' => '/shop?category=new-arrivals',
                'sort_order' => 0,
            ],
            [
                'type' => 'hero',
                'title' => 'STREETWEAR ESSENTIALS',
                'subtitle' => 'Premium hoodies, tees & joggers',
                'image' => 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=1600&h=700&fit=crop',
                'cta_text' => 'Explore Men',
                'link' => '/shop?category=men',
                'sort_order' => 1,
            ],
            [
                'type' => 'hero',
                'title' => 'POWER YOUR STYLE',
                'subtitle' => 'Athletic wear for every move',
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1600&h=700&fit=crop',
                'cta_text' => 'Shop Women',
                'link' => '/shop?category=women',
                'sort_order' => 2,
            ],
            [
                'type' => 'promo',
                'title' => "Men's Collection",
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=800&h=500&fit=crop',
                'cta_text' => 'Shop Now',
                'link' => '/shop?category=men',
                'sort_order' => 0,
            ],
            [
                'type' => 'promo',
                'title' => "Women's Collection",
                'subtitle' => null,
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=800&h=500&fit=crop',
                'cta_text' => 'Shop Now',
                'link' => '/shop?category=women',
                'sort_order' => 1,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['type' => $banner['type'], 'title' => $banner['title']],
                $banner,
            );
        }
    }
}
