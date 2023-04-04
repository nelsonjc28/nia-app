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
            ['id' => 14, 'course_id' => 12, 'user_id' => 2],
            ['id' => 20, 'course_id' => 52, 'user_id' => 3],
            ['id' => 13, 'course_id' => 46, 'user_id' => 3],
            ['id' => 2, 'course_id' => 17, 'user_id' => 5],
            ['id' => 25, 'course_id' => 22, 'user_id' => 6],
            ['id' => 24, 'course_id' => 48, 'user_id' => 6],
            ['id' => 22, 'course_id' => 12, 'user_id' => 6],
            ['id' => 28, 'course_id' => 17, 'user_id' => 6],
            ['id' => 35, 'course_id' => 23, 'user_id' => 6],
            ['id' => 69, 'course_id' => 43, 'user_id' => 6],
            ['id' => 60, 'course_id' => 19, 'user_id' => 6],
            ['id' => 36, 'course_id' => 21, 'user_id' => 6],
            ['id' => 12, 'course_id' => 23, 'user_id' => 7],
            ['id' => 23, 'course_id' => 26, 'user_id' => 14],
            ['id' => 17, 'course_id' => 12, 'user_id' => 16],
            ['id' => 16, 'course_id' => 26, 'user_id' => 16],
            ['id' => 15, 'course_id' => 45, 'user_id' => 16],
            ['id' => 1, 'course_id' => 12, 'user_id' => 17],
            ['id' => 4, 'course_id' => 12, 'user_id' => 21],
            ['id' => 57, 'course_id' => 47, 'user_id' => 22],
            ['id' => 30, 'course_id' => 43, 'user_id' => 22],
            ['id' => 31, 'course_id' => 47, 'user_id' => 22],
            ['id' => 32, 'course_id' => 23, 'user_id' => 22],
            ['id' => 33, 'course_id' => 21, 'user_id' => 22],
            ['id' => 34, 'course_id' => 26, 'user_id' => 22],
            ['id' => 7, 'course_id' => 12, 'user_id' => 22],
            ['id' => 6, 'course_id' => 12, 'user_id' => 22],
            ['id' => 19, 'course_id' => 22, 'user_id' => 22],
            ['id' => 11, 'course_id' => 48, 'user_id' => 22],
            ['id' => 10, 'course_id' => 12, 'user_id' => 25],
            ['id' => 63, 'course_id' => 26, 'user_id' => 26],
            ['id' => 9, 'course_id' => 12, 'user_id' => 26],
            ['id' => 5, 'course_id' => 12, 'user_id' => 27],
            ['id' => 8, 'course_id' => 12, 'user_id' => 28],
            ['id' => 109, 'course_id' => 91, 'user_id' => 31],
            ['id' => 40, 'course_id' => 26, 'user_id' => 36],
            ['id' => 103, 'course_id' => 15, 'user_id' => 36],
            ['id' => 18, 'course_id' => 12, 'user_id' => 36],
            ['id' => 21, 'course_id' => 12, 'user_id' => 38],
            ['id' => 108, 'course_id' => 47, 'user_id' => 38],
            ['id' => 29, 'course_id' => 12, 'user_id' => 41],
            ['id' => 99, 'course_id' => 26, 'user_id' => 41],
            ['id' => 26, 'course_id' => 12, 'user_id' => 42],
            ['id' => 51, 'course_id' => 12, 'user_id' => 42],
            ['id' => 27, 'course_id' => 12, 'user_id' => 44],
            ['id' => 41, 'course_id' => 47, 'user_id' => 62],
            ['id' => 42, 'course_id' => 17, 'user_id' => 62],
            ['id' => 38, 'course_id' => 12, 'user_id' => 63],
            ['id' => 105, 'course_id' => 42, 'user_id' => 64],
            ['id' => 37, 'course_id' => 12, 'user_id' => 64],
            ['id' => 106, 'course_id' => 42, 'user_id' => 64],
            ['id' => 43, 'course_id' => 47, 'user_id' => 50],
            ['id' => 50, 'course_id' => 12, 'user_id' => 50],
            ['id' => 49, 'course_id' => 15, 'user_id' => 50],
            ['id' => 48, 'course_id' => 12, 'user_id' => 56],
            ['id' => 120, 'course_id' => 26, 'user_id' => 57],
            ['id' => 95, 'course_id' => 43, 'user_id' => 57],
            ['id' => 39, 'course_id' => 12, 'user_id' => 57],
            ['id' => 66, 'course_id' => 19, 'user_id' => 77],
            ['id' => 72, 'course_id' => 12, 'user_id' => 77],
            ['id' => 56, 'course_id' => 15, 'user_id' => 77],
            ['id' => 80, 'course_id' => 42, 'user_id' => 78],
            ['id' => 44, 'course_id' => 12, 'user_id' => 83],
            ['id' => 79, 'course_id' => 62, 'user_id' => 84],
            ['id' => 83, 'course_id' => 66, 'user_id' => 84],
            ['id' => 47, 'course_id' => 15, 'user_id' => 87],
            ['id' => 46, 'course_id' => 12, 'user_id' => 87],
            ['id' => 96, 'course_id' => 26, 'user_id' => 90],
            ['id' => 45, 'course_id' => 12, 'user_id' => 94],
            ['id' => 54, 'course_id' => 15, 'user_id' => 97],
            ['id' => 55, 'course_id' => 19, 'user_id' => 97],
            ['id' => 107, 'course_id' => 43, 'user_id' => 98],
            ['id' => 58, 'course_id' => 15, 'user_id' => 98],
            ['id' => 52, 'course_id' => 12, 'user_id' => 98],
            ['id' => 59, 'course_id' => 19, 'user_id' => 98],
            ['id' => 104, 'course_id' => 77, 'user_id' => 99],
            ['id' => 53, 'course_id' => 12, 'user_id' => 100],
            ['id' => 114, 'course_id' => 45, 'user_id' => 100],
            ['id' => 111, 'course_id' => 26, 'user_id' => 100],
            ['id' => 98, 'course_id' => 12, 'user_id' => 104],
            ['id' => 67, 'course_id' => 12, 'user_id' => 105],
            ['id' => 112, 'course_id' => 12, 'user_id' => 108],
            ['id' => 97, 'course_id' => 19, 'user_id' => 111],
            ['id' => 73, 'course_id' => 48, 'user_id' => 111],
            ['id' => 77, 'course_id' => 21, 'user_id' => 111],
            ['id' => 76, 'course_id' => 23, 'user_id' => 111],
            ['id' => 74, 'course_id' => 22, 'user_id' => 111],
            ['id' => 78, 'course_id' => 47, 'user_id' => 111],
            ['id' => 115, 'course_id' => 80, 'user_id' => 113],
            ['id' => 116, 'course_id' => 19, 'user_id' => 113],
            ['id' => 75, 'course_id' => 12, 'user_id' => 113],
            ['id' => 117, 'course_id' => 15, 'user_id' => 113],
            ['id' => 118, 'course_id' => 26, 'user_id' => 113],
            ['id' => 61, 'course_id' => 19, 'user_id' => 118],
            ['id' => 62, 'course_id' => 19, 'user_id' => 118],
            ['id' => 65, 'course_id' => 19, 'user_id' => 119],
            ['id' => 64, 'course_id' => 12, 'user_id' => 119],
            ['id' => 82, 'course_id' => 47, 'user_id' => 119],
            ['id' => 68, 'course_id' => 15, 'user_id' => 120],
            ['id' => 71, 'course_id' => 15, 'user_id' => 125],
            ['id' => 70, 'course_id' => 12, 'user_id' => 125],
            ['id' => 81, 'course_id' => 19, 'user_id' => 125],
            ['id' => 102, 'course_id' => 12, 'user_id' => 127],
            ['id' => 92, 'course_id' => 19, 'user_id' => 130],
            ['id' => 85, 'course_id' => 12, 'user_id' => 130],
            ['id' => 86, 'course_id' => 15, 'user_id' => 130],
            ['id' => 87, 'course_id' => 15, 'user_id' => 130],
            ['id' => 88, 'course_id' => 12, 'user_id' => 130],
            ['id' => 89, 'course_id' => 12, 'user_id' => 130],
            ['id' => 84, 'course_id' => 15, 'user_id' => 130],
            ['id' => 91, 'course_id' => 12, 'user_id' => 130],
            ['id' => 93, 'course_id' => 15, 'user_id' => 130],
            ['id' => 94, 'course_id' => 19, 'user_id' => 130],
            ['id' => 90, 'course_id' => 12, 'user_id' => 130],
            ['id' => 100, 'course_id' => 19, 'user_id' => 146],
            ['id' => 101, 'course_id' => 19, 'user_id' => 146],
            ['id' => 110, 'course_id' => 12, 'user_id' => 163],
            ['id' => 119, 'course_id' => 15, 'user_id' => 172],
            ['id' => 113, 'course_id' => 12, 'user_id' => 172],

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
