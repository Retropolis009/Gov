<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * The twelve departments shown on the site.
     */
    public function run(): void
    {
        $categories = [
            ['Roads', 'roads', 'سڑکیں', '#16a34a'],
            ['Water & Sewerage', 'water-and-sewerage', 'پانی و سیوریج', '#0ea5e9'],
            ['Parks', 'parks', 'پارکس', '#22c55e'],
            ['Schools', 'schools', 'اسکول', '#f59e0b'],
            ['Education', 'education', 'تعلیم', '#f97316'],
            ['Health', 'health', 'صحت', '#ef4444'],
            ['Street Lights', 'mechanical-and-electrical', 'اسٹریٹ لائٹس', '#eab308'],
            ['Climate', 'climate-actions', 'ماحولیات', '#14b8a6'],
            ['Special Initiatives', 'special-initiatives', 'خصوصی اقدامات', '#8b5cf6'],
            ['Library', 'library', 'لائبریری', '#64748b'],
            ['Meetings & Visits', 'meetings-visits', 'ملاقاتیں و دورے', '#334155'],
            ['Mechanical & Electrical', 'mechanical-and-electrical-maintenance', 'مکینیکل و الیکٹریکل', '#a16207'],
        ];

        foreach ($categories as [$name, $slug, $nameUr, $accent]) {
            Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'name_ur' => $nameUr, 'accent' => $accent]
            );
        }
    }
}
