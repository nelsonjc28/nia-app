<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Enlist;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $certificates = [
            ['id' => 1, 'course_id' => 12, 'user_id' => 30],
            ['id' => 2, 'course_id' => 17, 'user_id' => 16],
            ['id' => 4, 'course_id' => 12, 'user_id' => 34],
            ['id' => 5, 'course_id' => 12, 'user_id' => 40],
            ['id' => 6, 'course_id' => 12, 'user_id' => 35],
            ['id' => 7, 'course_id' => 12, 'user_id' => 35],
            ['id' => 8, 'course_id' => 12, 'user_id' => 42],
            ['id' => 9, 'course_id' => 12, 'user_id' => 39],
            ['id' => 10, 'course_id' => 12, 'user_id' => 38],
            ['id' => 11, 'course_id' => 48, 'user_id' => 35],
            ['id' => 12, 'course_id' => 23, 'user_id' => 18],
            ['id' => 13, 'course_id' => 46, 'user_id' => 14],
            ['id' => 14, 'course_id' => 12, 'user_id' => 5],
            ['id' => 15, 'course_id' => 45, 'user_id' => 29],
            ['id' => 16, 'course_id' => 26, 'user_id' => 29],
            ['id' => 17, 'course_id' => 12, 'user_id' => 29],
            ['id' => 18, 'course_id' => 12, 'user_id' => 50],
            ['id' => 19, 'course_id' => 22, 'user_id' => 35],
            ['id' => 20, 'course_id' => 52, 'user_id' => 14],
            ['id' => 21, 'course_id' => 12, 'user_id' => 52],
            ['id' => 22, 'course_id' => 12, 'user_id' => 17],
            ['id' => 23, 'course_id' => 26, 'user_id' => 26],
            ['id' => 24, 'course_id' => 48, 'user_id' => 17],
            ['id' => 25, 'course_id' => 22, 'user_id' => 17],
            ['id' => 26, 'course_id' => 12, 'user_id' => 56],
            ['id' => 27, 'course_id' => 12, 'user_id' => 58],
            ['id' => 28, 'course_id' => 17, 'user_id' => 17],
            ['id' => 29, 'course_id' => 12, 'user_id' => 55],
            ['id' => 30, 'course_id' => 43, 'user_id' => 35],
            ['id' => 31, 'course_id' => 47, 'user_id' => 35],
            ['id' => 32, 'course_id' => 23, 'user_id' => 35],
            ['id' => 33, 'course_id' => 21, 'user_id' => 35],
            ['id' => 34, 'course_id' => 26, 'user_id' => 35],
            ['id' => 35, 'course_id' => 23, 'user_id' => 17],
            ['id' => 36, 'course_id' => 21, 'user_id' => 17],
            ['id' => 37, 'course_id' => 12, 'user_id' => 67],
            ['id' => 38, 'course_id' => 12, 'user_id' => 66],
            ['id' => 39, 'course_id' => 12, 'user_id' => 75],
            ['id' => 40, 'course_id' => 26, 'user_id' => 50],
            ['id' => 41, 'course_id' => 47, 'user_id' => 65],
            ['id' => 42, 'course_id' => 17, 'user_id' => 65],
            ['id' => 43, 'course_id' => 47, 'user_id' => 68],
            ['id' => 44, 'course_id' => 12, 'user_id' => 86],
            ['id' => 45, 'course_id' => 12, 'user_id' => 97],
            ['id' => 46, 'course_id' => 12, 'user_id' => 90],
            ['id' => 47, 'course_id' => 15, 'user_id' => 90],
            ['id' => 48, 'course_id' => 12, 'user_id' => 74],
            ['id' => 49, 'course_id' => 15, 'user_id' => 68],
            ['id' => 50, 'course_id' => 12, 'user_id' => 68],
            ['id' => 51, 'course_id' => 12, 'user_id' => 56],
            ['id' => 52, 'course_id' => 12, 'user_id' => 101],
            ['id' => 53, 'course_id' => 12, 'user_id' => 103],
            ['id' => 54, 'course_id' => 15, 'user_id' => 100],
            ['id' => 55, 'course_id' => 19, 'user_id' => 100],
            ['id' => 56, 'course_id' => 15, 'user_id' => 80],
            ['id' => 57, 'course_id' => 47, 'user_id' => 35],
            ['id' => 58, 'course_id' => 15, 'user_id' => 101],
            ['id' => 59, 'course_id' => 19, 'user_id' => 101],
            ['id' => 60, 'course_id' => 19, 'user_id' => 17],
            ['id' => 61, 'course_id' => 19, 'user_id' => 121],
            ['id' => 62, 'course_id' => 19, 'user_id' => 121],
            ['id' => 63, 'course_id' => 26, 'user_id' => 39],
            ['id' => 64, 'course_id' => 12, 'user_id' => 122],
            ['id' => 65, 'course_id' => 19, 'user_id' => 122],
            ['id' => 66, 'course_id' => 19, 'user_id' => 80],
            ['id' => 67, 'course_id' => 12, 'user_id' => 108],
            ['id' => 68, 'course_id' => 15, 'user_id' => 123],
            ['id' => 69, 'course_id' => 43, 'user_id' => 17],
            ['id' => 70, 'course_id' => 12, 'user_id' => 128],
            ['id' => 71, 'course_id' => 15, 'user_id' => 128],
            ['id' => 72, 'course_id' => 12, 'user_id' => 80],
            ['id' => 73, 'course_id' => 48, 'user_id' => 114],
            ['id' => 74, 'course_id' => 22, 'user_id' => 114],
            ['id' => 75, 'course_id' => 12, 'user_id' => 116],
            ['id' => 76, 'course_id' => 23, 'user_id' => 114],
            ['id' => 77, 'course_id' => 21, 'user_id' => 114],
            ['id' => 78, 'course_id' => 47, 'user_id' => 114],
            ['id' => 79, 'course_id' => 62, 'user_id' => 87],
            ['id' => 80, 'course_id' => 42, 'user_id' => 81],
            ['id' => 81, 'course_id' => 19, 'user_id' => 128],
            ['id' => 82, 'course_id' => 47, 'user_id' => 122],
            ['id' => 83, 'course_id' => 66, 'user_id' => 87],
            ['id' => 84, 'course_id' => 15, 'user_id' => 133],
            ['id' => 85, 'course_id' => 12, 'user_id' => 133],
            ['id' => 86, 'course_id' => 15, 'user_id' => 133],
            ['id' => 87, 'course_id' => 15, 'user_id' => 133],
            ['id' => 88, 'course_id' => 12, 'user_id' => 133],
            ['id' => 89, 'course_id' => 12, 'user_id' => 133],
            ['id' => 90, 'course_id' => 12, 'user_id' => 133],
            ['id' => 91, 'course_id' => 12, 'user_id' => 133],
            ['id' => 92, 'course_id' => 19, 'user_id' => 133],
            ['id' => 93, 'course_id' => 15, 'user_id' => 133],
            ['id' => 94, 'course_id' => 19, 'user_id' => 133],
            ['id' => 95, 'course_id' => 43, 'user_id' => 75],
            ['id' => 96, 'course_id' => 26, 'user_id' => 93],
            ['id' => 97, 'course_id' => 19, 'user_id' => 114],
            ['id' => 98, 'course_id' => 12, 'user_id' => 107],
            ['id' => 99, 'course_id' => 26, 'user_id' => 55],
            ['id' => 100, 'course_id' => 19, 'user_id' => 148],
            ['id' => 101, 'course_id' => 19, 'user_id' => 148],
            ['id' => 102, 'course_id' => 12, 'user_id' => 130],
            ['id' => 103, 'course_id' => 15, 'user_id' => 50],
            ['id' => 104, 'course_id' => 77, 'user_id' => 102],
            ['id' => 105, 'course_id' => 42, 'user_id' => 67],
            ['id' => 106, 'course_id' => 42, 'user_id' => 67],
            ['id' => 107, 'course_id' => 43, 'user_id' => 101],
            ['id' => 108, 'course_id' => 47, 'user_id' => 52],
            ['id' => 109, 'course_id' => 91, 'user_id' => 45],
            ['id' => 110, 'course_id' => 12, 'user_id' => 165],
            ['id' => 111, 'course_id' => 26, 'user_id' => 103],
            ['id' => 112, 'course_id' => 12, 'user_id' => 111],
            ['id' => 113, 'course_id' => 12, 'user_id' => 174],
            ['id' => 114, 'course_id' => 45, 'user_id' => 103],
            ['id' => 115, 'course_id' => 80, 'user_id' => 116],
            ['id' => 116, 'course_id' => 19, 'user_id' => 116],
            ['id' => 117, 'course_id' => 15, 'user_id' => 116],
            ['id' => 118, 'course_id' => 26, 'user_id' => 116],
            ['id' => 119, 'course_id' => 15, 'user_id' => 174],
            ['id' => 120, 'course_id' => 26, 'user_id' => 75],
            ['id' => 121, 'course_id' => 12, 'user_id' => 91],
            ['id' => 122, 'course_id' => 83, 'user_id' => 81],
            ['id' => 123, 'course_id' => 80, 'user_id' => 81],
            ['id' => 124, 'course_id' => 87, 'user_id' => 81],
            ['id' => 125, 'course_id' => 82, 'user_id' => 81],
            ['id' => 126, 'course_id' => 82, 'user_id' => 146],
            ['id' => 127, 'course_id' => 85, 'user_id' => 81],
            ['id' => 128, 'course_id' => 83, 'user_id' => 67],
            ['id' => 129, 'course_id' => 83, 'user_id' => 67],
            ['id' => 130, 'course_id' => 80, 'user_id' => 21],
            ['id' => 131, 'course_id' => 12, 'user_id' => 175],
            ['id' => 132, 'course_id' => 83, 'user_id' => 21],
            ['id' => 133, 'course_id' => 12, 'user_id' => 188],
            ['id' => 134, 'course_id' => 85, 'user_id' => 67],

        ];

        foreach ($certificates as $item) {
            $findEnlist = Enlist::where('course_id', $item['course_id'])
                ->where('user_id', $item['user_id'])->first();

            if ($findEnlist != null) {
                try {
                    Certificate::create([
                        'id' => $item['id'],
                        'enlist_id' => $findEnlist->id,
                        'user_id' => $item['user_id'],
                        'course_id' => $item['course_id'],
                    ]);
                } catch (\Exception $e) {
                }
            }
        }
    }
}
