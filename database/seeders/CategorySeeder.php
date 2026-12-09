<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Company Profile',
            'Web App',
            'E-Commerce',
        ];

        foreach ($names as $name) {
            Category::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            );
        }

        Category::query()->whereDoesntHave('projects')->whereNotIn('name', $names)->delete();
    }
}
