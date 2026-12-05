<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@abuyazan.local'],
            [
                'name' => 'مدير مطعم أبو يزن',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'cashier@abuyazan.local'],
            [
                'name' => 'كاشير مطعم أبو يزن',
                'password' => Hash::make('password'),
                'role' => 'cashier',
            ]
        );

        // حذف الكوكاكولا نهائياً بأي صيغة للاسم أو الـ slug
        Product::whereIn('slug', ['coca-cola', 'coca', 'cocacola'])
            ->orWhere('name', 'like', '%كوكا%')
            ->orWhere('name', 'like', '%coca%')
            ->delete();

        $categoriesData = [
            [
                'name' => 'السندوتشات',
                'slug' => 'sandwiches',
                'description' => 'سندوتشات طازجة بخيارات سوري صغير ووجبة سوري وسندوتش فرنساوي',
                'image' => 'images/menu/falafel.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'الشاورما والبرجر والمخصوص',
                'slug' => 'shawarma-burger-specialties',
                'description' => 'شاورما بمقاسات متعددة، برجر ستريبس، وماريا',
                'image' => 'images/menu/shawerma.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'الفطائر',
                'slug' => 'pies',
                'description' => 'فطائر محضرة بعناية بمقاسات متعددة',
                'image' => 'images/menu/honey.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'الإضافات والمشروبات',
                'slug' => 'sides-drinks',
                'description' => 'إضافات ومشروبات باردة وعصائر طازجة',
                'image' => 'images/menu/orangejuice.jpg',
                'is_active' => true,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $sandwichVariants = [
            ['name' => 'سوري صغير', 'offset' => 0],
            ['name' => 'وجبة سوري', 'offset' => 5],
            ['name' => 'سندوتش فرنساوي', 'offset' => 10],
        ];

        $sandwiches = [
            [
                'name' => 'فلافل',
                'slug' => 'falafel',
                'small_price' => 25.00,
                'image' => 'images/menu/falafel.jpg',
            ],
            [
                'name' => 'ساندوتش بطاطس',
                'slug' => 'patatis-sandwich',
                'small_price' => 20.00,
                'image' => 'images/menu/patatis.jpg',
            ],
            [
                'name' => 'فلافل على بطاطس',
                'slug' => 'falafel-on-patatis',
                'small_price' => 30.00,
                'image' => 'images/menu/falafelalapataes.jpg',
            ],
            [
                'name' => 'عربي بانيه',
                'slug' => 'arabic-pane',
                'small_price' => 40.00,
                'image' => 'images/menu/banii.jpg',
            ],
        ];

        foreach ($sandwiches as $item) {
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories['sandwiches']->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'description' => null,
                    'image' => $item['image'],
                    'base_price' => null,
                    'is_available' => true,
                ]
            );

            foreach ($sandwichVariants as $variant) {
                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'name' => $variant['name'],
                    ],
                    [
                        'price' => number_format($item['small_price'] + $variant['offset'], 2, '.', ''),
                        'is_available' => true,
                    ]
                );
            }
        }

        $shawarma = Product::updateOrCreate(
            ['slug' => 'shawarma'],
            [
                'category_id' => $categories['shawarma-burger-specialties']->id,
                'name' => 'شاورما',
                'slug' => 'shawarma',
                'description' => null,
                'image' => 'images/menu/shawerma.jpg',
                'base_price' => null,
                'is_available' => true,
            ]
        );

        $shawarmaSizes = [
            ['name' => 'صغير', 'price' => 65.00],
            ['name' => 'وسط', 'price' => 80.00],
            ['name' => 'كبير', 'price' => 95.00],
        ];

        foreach ($shawarmaSizes as $size) {
            ProductVariant::updateOrCreate(
                [
                    'product_id' => $shawarma->id,
                    'name' => $size['name'],
                ],
                [
                    'price' => number_format($size['price'], 2, '.', ''),
                    'is_available' => true,
                ]
            );
        }

        Product::updateOrCreate(
            ['slug' => 'strips-burger'],
            [
                'category_id' => $categories['shawarma-burger-specialties']->id,
                'name' => 'برجر ستريبس',
                'slug' => 'strips-burger',
                'description' => null,
                'image' => 'images/menu/burger.jpg',
                'base_price' => 120.00,
                'is_available' => true,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'maria'],
            [
                'category_id' => $categories['shawarma-burger-specialties']->id,
                'name' => 'ماريا',
                'slug' => 'maria',
                'description' => null,
                'image' => 'images/menu/maria.png',
                'base_price' => 145.00,
                'is_available' => true,
            ]
        );

        $honeyPie = Product::updateOrCreate(
            ['slug' => 'honey-pie'],
            [
                'category_id' => $categories['pies']->id,
                'name' => 'فطيرة عسل',
                'slug' => 'honey-pie',
                'description' => null,
                'image' => 'images/menu/honey.jpg',
                'base_price' => null,
                'is_available' => true,
            ]
        );

        $honeyPieSizes = [
            ['name' => 'صغير', 'price' => 20.00],
            ['name' => 'وسط', 'price' => 40.00],
            ['name' => 'كبير', 'price' => 60.00],
        ];

        foreach ($honeyPieSizes as $size) {
            ProductVariant::updateOrCreate(
                [
                    'product_id' => $honeyPie->id,
                    'name' => $size['name'],
                ],
                [
                    'price' => number_format($size['price'], 2, '.', ''),
                    'is_available' => true,
                ]
            );
        }

        $sidesAndDrinks = [
            [
                'name' => 'كولسلو',
                'slug' => 'coleslaw',
                'price' => 30.00,
                'image' => 'images/menu/calslo.png',
            ],
            [
                'name' => 'بيبسي',
                'slug' => 'pepsi',
                'price' => 20.00,
                'image' => 'images/menu/pepsi.png',
            ],
            [
                'name' => 'عصير برتقال فريش',
                'slug' => 'fresh-orange-juice',
                'price' => 50.00,
                'image' => 'images/menu/orangejuice.png',
            ],
        ];

        foreach ($sidesAndDrinks as $item) {
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories['sides-drinks']->id,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'description' => null,
                    'image' => $item['image'],
                    'base_price' => number_format($item['price'], 2, '.', ''),
                    'is_available' => true,
                ]
            );
        }
    }
}