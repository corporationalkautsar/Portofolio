<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = [
            'Company Profile',
            'Web App',
            'E-Commerce',
        ];

        foreach ($categoryNames as $name) {
            Category::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            );
        }

        $categories = Category::query()->pluck('id', 'name');

        $projects = [
            [
                'title' => 'Odara',
                'category' => 'Company Profile',
                'stack' => 'HTML, CSS, JavaScript, Vue.js',
                'description' => 'A responsive company profile website for Odara with a bold visual identity, smooth interactions and a clear content structure.',
                'image' => '09',
                'year' => 2026,
                'featured' => true,
            ],
            [
                'title' => 'Libraria',
                'category' => 'Web App',
                'stack' => 'Vue.js, Laravel, PHP, JavaScript',
                'description' => 'A library web app for exploring and managing book collections, with a searchable catalog, borrowing flow and a clean admin area.',
                'image' => '10',
                'year' => 2026,
                'featured' => true,
            ],
            [
                'title' => 'Simple E-Commerce',
                'category' => 'E-Commerce',
                'stack' => 'Vue.js, Laravel, PHP',
                'description' => 'A small online store with a product catalog, cart flow and order handling.',
                'image' => '05',
                'year' => 2025,
                'featured' => false,
            ],
        ];

        $slugs = [];

        foreach ($projects as $project) {
            $slug = Str::slug($project['title']);
            $slugs[] = $slug;

            Project::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$project['category']],
                    'title' => $project['title'],
                    'description' => $project['description'],
                    'stack' => $project['stack'],
                    'thumbnail' => "images/placeholders/web-{$project['image']}.svg",
                    'project_image' => "images/placeholders/web-{$project['image']}.svg",
                    'project_url' => null,
                    'year' => $project['year'],
                    'featured' => $project['featured'],
                    'status' => 'published',
                ],
            );
        }

        Project::query()->whereNotIn('slug', $slugs)->delete();
        Category::query()->whereNotIn('name', $categoryNames)->delete();
    }
}
