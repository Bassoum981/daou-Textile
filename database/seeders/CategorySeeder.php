<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Catégories du cahier des charges (§5). N'écrase pas les modifications faites dans l'admin.
     */
    public function run(): void
    {
        $categories = [
            'bazin-riche' => 'Bazin riche',
            'tissus-coton' => 'Tissus coton',
            'tissus-brodes' => 'Tissus brodés',
            'pret-a-porter' => 'Prêt-à-porter',
        ];

        $position = 0;

        foreach ($categories as $slug => $name) {
            Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'position' => $position++, 'is_active' => true],
            );
        }
    }
}
