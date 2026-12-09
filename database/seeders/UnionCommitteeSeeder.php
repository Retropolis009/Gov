<?php

namespace Database\Seeders;

use App\Models\UnionCommittee;
use Illuminate\Database\Seeder;

class UnionCommitteeSeeder extends Seeder
{
    /**
     * The eight union committees of Gulberg Town.
     */
    public function run(): void
    {
        $ucs = [
            [1, 'Shafiq Colony', 'شفیق کالونی', 'Asim Makhdomi', 'Sabir'],
            [2, 'Samanabad', 'سمن آباد', 'Faisal Sheikh', 'Zaheer Mustafa'],
            [3, 'Waterpump', 'واٹر پمپ', 'Mirza Afaq Baig', 'Noman ul Haq'],
            [4, 'Naseerabad', 'نصیر آباد', 'Azeemullah Hussaini', 'Owais Baig'],
            [5, 'Yaseenabad', 'یاسین آباد', 'Arif Munir', 'Mansoor Siddique'],
            [6, 'Azizabad', 'عزیز آباد', 'Khwaja Qamar', 'Muhammad Ilyas'],
            [7, 'Kareemabad · Hussainabad', 'کریم آباد', 'Zubair Wali', 'Ilyas Memon'],
            [8, 'Gulberg · Ayesha Manzil', 'گلبرگ', 'Farooq Naimatullah', 'Shallal Ahmed'],
        ];

        foreach ($ucs as [$no, $name, $nameUr, $chairman, $vice]) {
            UnionCommittee::updateOrCreate(
                ['uc_no' => $no],
                [
                    'name' => $name,
                    'slug' => 'uc-'.$no.'-'.\Illuminate\Support\Str::slug($name),
                    'name_ur' => $nameUr,
                    'chairman' => $chairman,
                    'vice_chairman' => $vice,
                ]
            );
        }
    }
}
