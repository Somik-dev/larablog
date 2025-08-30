<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Laravel',
            'PHP',
            'JavaScript',
            'React',
            'DevOps',
        ];

        foreach ($categories as $title) {
            DB::table('categories')->insert([
                'title' => $title,
                'slug' => Str::slug($title),
                'meta_title' => $title . ' Resources',
                'meta_desc' => 'All about ' . $title,
                'meta_keywords' => strtolower($title) . ', tutorials, tips',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

