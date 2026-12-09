<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\UnionCommittee;
use App\Models\Update;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UpdateSeeder extends Seeder
{
    /**
     * Sample updates — titles and dates taken from the live site so the
     * archive looks the same out of the box.
     */
    public function run(): void
    {
        $rows = [
            ['Roads', '2026-12-03', 9, [6], 10,
                'بلاک 9: طیبہ مسجد سے یاسین آباد کمرشل تک روڈ کارپیٹنگ مکمل',
                'Road Carpeting from Taiba Masjid to Yaseenabad Commercial, Block 9',
                'A long-damaged road in Block 9 has been carpeted from Taiba Masjid to Yaseenabad Commercial.',
                'فیڈرل بی ایریا بلاک 9 میں شمیم اسکائی لائن، طیبہ مسجد سے مون جنرل اسٹور اور یاسین آباد کمرشل تک روڈ کارپیٹنگ کی گئی ہے۔'],
            ['Education', '2026-12-02', null, [], 1,
                'ڈاکٹر اے کیو خان ٹیک اسپیس: طلبہ اپنے سیکھنے کا تجربہ بیان کرتے ہیں',
                'Students Share Their Experience of A.Q. Khan Tech Space Sessions',
                'Government school students describe what they learned on the computers at the A.Q. Khan Tech Space.',
                'ڈاکٹر اے کیو خان ٹیک اسپیس میں سرکاری اسکول کے طلبہ نے کمپیوٹر اور ڈیجیٹل مہارت کے تجربات شیئر کیے۔'],
            ['Education', '2026-12-01', null, [], 3,
                'بیٹھک اسکول نیٹ ورک کی انتظامیہ کی ٹاؤن چیئرمین سے ملاقات',
                'Baithak School Network Management Meets the Town Chairman',
                'The Baithak School Network team called on the Town Chairman to discuss community schools.',
                'بیٹھک اسکول نیٹ ورک کی انتظامیہ کی ٹاؤن چیئرمین سے ملاقات ہوئی اور کمیونٹی اسکولوں پر تبادلہ خیال کیا گیا۔'],
            ['Water & Sewerage', '2026-11-30', 2, [7], 4,
                'بلاک 2: کراچی اکیڈمی اور دہلی کالج کے اطراف نالوں پر سلیب ڈالے جائیں گے',
                'Drain Slabs to Be Laid Around Karachi Academy and Delhi College, Block 2',
                'Concrete slabs will be placed over open drains near Karachi Academy and Delhi College.',
                'کراچی اکیڈمی اور دہلی کالج کے قریب نالوں پر سلیب ڈالنے کا کام شروع کیا جائے گا۔'],
            ['Street Lights', '2026-11-29', 17, [2], 3,
                'بلاک 17 کے پردہ پارک میں نئی لائٹس کی تنصیب مکمل',
                'New Lights Installed at Parda Park, Block 17',
                'New pole lights have been installed at Parda Park in Block 17.',
                'پردہ پارک بلاک 17 میں نئی لائٹس کی تنصیب مکمل کر لی گئی ہے۔'],
            ['Meetings & Visits', '2026-11-29', null, [], 1,
                'ٹاؤن چیئرمین کا نئے اسسٹنٹ کمشنر گلبرگ عمر اقبال کا خیر مقدم',
                'Town Chairman Welcomes New Assistant Commissioner Gulberg Umer Iqbal',
                'The Town Chairman welcomed the newly posted Assistant Commissioner Gulberg.',
                'ٹاؤن چیئرمین نے نئے اسسٹنٹ کمشنر گلبرگ عمر اقبال کا خیر مقدم کیا۔'],
            ['Roads', '2026-11-28', 17, [2], 1,
                'بلاک 17 کی تمام اہم شاہراہوں کی کارپیٹنگ مکمل',
                'All Main Roads in Block 17 Carpeted',
                'Carpeting of every main road in Block 17 has been completed.',
                'بلاک 17 کی تمام اہم شاہراہوں کی کارپیٹنگ مکمل ہو چکی ہے۔'],
            ['Street Lights', '2026-11-27', 14, [4], 1,
                'بلاک 14 کے فاطمہ پارک میں دہائیوں بعد روشنیاں بحال',
                'Lights Restored at Fatima Park, Block 14, After Decades',
                'Lighting at Fatima Park has been restored after many years of darkness.',
                'فاطمہ پارک بلاک 14 میں دہائیوں بعد روشنیاں بحال کر دی گئیں۔'],
            ['Special Initiatives', '2026-11-26', null, [], 5,
                'کراچی مارشل آرٹس سینٹر میں کھلاڑیوں کو بیلٹس اور میڈلز',
                'Belts and Medals Awarded to Athletes at Karachi Martial Arts Centre',
                'Athletes received belts and medals at the Karachi Martial Arts Centre.',
                'کراچی مارشل آرٹس سینٹر میں کھلاڑیوں کو بیلٹس اور میڈلز پیش کیے گئے۔'],
            ['Parks', '2026-11-26', 15, [3, 5, 6], 4,
                'بلاک 15: جمال منزل کے محلے میں عوامی کچہری',
                'Awami Kachehri Held in Jamal Manzil Neighbourhood, Block 15',
                'An open public hearing was held in Jamal Manzil to hear residents’ problems.',
                'جمال منزل کے محلے میں عوامی کچہری منعقد کی گئی اور عوام کے مسائل سنے گئے۔'],
            ['Roads', '2026-11-25', 10, [8], 5,
                'بلاک 10: سالوں بعد طویل سڑک کی کارپیٹنگ مکمل',
                'Long Block 10 Road Carpeted After Many Years',
                'A long stretch of road in Block 10 has been carpeted after years of neglect.',
                'بلاک 10 میں سالوں بعد طویل سڑک کی کارپیٹنگ مکمل کر لی گئی ہے۔'],
            ['Water & Sewerage', '2026-11-25', 3, [7], 1,
                'پوربندر کالونی بلاک 3 میں سیوریج کا مسئلہ حل',
                'Sewerage Problem Resolved in Porbandar Colony, Block 3',
                'The long-standing sewerage issue in Porbandar Colony has been fixed.',
                'پوربندر کالونی بلاک 3 میں سیوریج کا پرانا مسئلہ حل کر دیا گیا ہے۔'],
            ['Roads', '2026-11-24', 18, [2], 5,
                'بلاک 18: مظہر کلینک سے سمن آباد مسجد تک پیور بلاک کا کام',
                'Paver Blocks From Mazhar Clinic to Samanabad Masjid',
                'Paver block work is under way from Mazhar Clinic to Samanabad Masjid.',
                'مظہر کلینک سے سمن آباد مسجد تک پیور بلاکس لگائے جا رہے ہیں۔'],
            ['Health', '2026-11-22', 18, [2], 1,
                'سمن آباد بلاک 18: ایک بلاک، مکمل فلاحی ریاست',
                'Samanabad Block 18: One Block, a Complete Welfare State',
                'Samanabad now has a park, a health unit and restored schools in one block.',
                'سمن آباد بلاک 18 میں پارک، ہیلتھ یونٹ اور بحال شدہ اسکول ایک ساتھ موجود ہیں۔'],
            ['Special Initiatives', '2026-11-19', null, [], 3,
                'گلبرگ ٹاؤن کا انڈور بیڈمنٹن کورٹ تیار، افتتاح بہت جلد',
                'Gulberg Town’s Indoor Badminton Court Ready, Opening Soon',
                'The indoor badminton court at Gulberg Town is complete and will open shortly.',
                'گلبرگ ٹاؤن کا انڈور بیڈمنٹن کورٹ تیار ہے اور اس کا افتتاح بہت جلد ہوگا۔'],
        ];

        foreach ($rows as [$categoryName, $date, $block, $ucNos, $photoCount, $titleUr, $titleEn, $excerptEn, $excerptUr]) {
            $category = Category::where('name', $categoryName)->first()
                ?: Category::where('slug', Str::slug($categoryName))->first();

            if (! $category) {
                continue;
            }

            $update = Update::updateOrCreate(
                ['slug' => Str::slug($titleEn)],
                [
                    'title_ur' => $titleUr,
                    'title_en' => $titleEn,
                    'excerpt_en' => $excerptEn,
                    'excerpt_ur' => $excerptUr,
                    'body_ur' => $excerptUr."\n\n".$titleUr,
                    'body_en' => $excerptEn,
                    'category_id' => $category->id,
                    'block_no' => $block,
                    'photo_count' => $photoCount,
                    'status' => 'published',
                    'published_at' => $date,
                ]
            );

            $ids = UnionCommittee::whereIn('uc_no', $ucNos)->pluck('id');
            $update->unionCommittees()->sync($ids);
        }
    }
}
