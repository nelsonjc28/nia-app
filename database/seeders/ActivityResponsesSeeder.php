<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ActivityResponsesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $activity_responses = [
            ['id' =>2,'course_id' =>2,'topic_id' =>1,'user_id' =>1,'question_id' => 1, 'user_answer' => 'B', 'answer' => 'B'],
            ['id' =>3,'course_id' =>2,'topic_id' =>1,'user_id' =>2,'question_id' => 1, 'user_answer' => 'B', 'answer' => 'B'],
            ['id' =>4,'course_id' =>1,'topic_id' =>2,'user_id' =>4,'question_id' => 2, 'user_answer' => 'B', 'answer' => 'B'],
            ['id' =>5,'course_id' =>4,'topic_id' =>3,'user_id' =>1,'question_id' => 3, 'user_answer' => 'C', 'answer' => 'D'],
            ['id' =>6,'course_id' =>1,'topic_id' =>2,'user_id' =>1,'question_id' => 2, 'user_answer' => 'A', 'answer' => 'B']
        ];
        

    }
}
