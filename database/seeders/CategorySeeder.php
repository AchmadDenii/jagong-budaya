<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bangunan Bersejarah',
                'slug' => 'bangunan-bersejarah',
                'description' => 'Dokumentasi bangunan dan tempat bersejarah di Kecamatan Taman.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Peristiwa Sejarah',
                'slug' => 'peristiwa-sejarah',
                'description' => 'Dokumentasi peristiwa sejarah yang berkaitan dengan wilayah Kecamatan Taman.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Tokoh Daerah',
                'slug' => 'tokoh-daerah',
                'description' => 'Dokumentasi tokoh yang memiliki keterkaitan dengan sejarah daerah.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sejarah Lokal Lainnya',
                'slug' => 'sejarah-lokal-lainnya',
                'description' => 'Dokumentasi sejarah lokal yang tidak termasuk kategori lainnya.',
                'sort_order' => 4,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['is_active' => true])
            );
        }
    }
}
