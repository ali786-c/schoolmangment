<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('why_choose_us')) {
            DB::table('why_choose_us')
                ->where('description', 'like', '%student`s%')
                ->update(['description' => DB::raw("REPLACE(description, 'student`s', 'student''s')")]);
            DB::table('why_choose_us')
                ->where('description', 'like', '%child`s%')
                ->update(['description' => DB::raw("REPLACE(REPLACE(description, 'child`s', 'child''s'), 'potential .', 'potential.')")]);
        }

        if (Schema::hasTable('settings')) {
            DB::table('settings')
                ->where('name', 'copyright_text')
                ->where('value', 'like', '%All Rights Reserved by%')
                ->update(['value' => '&copy; ' . date('Y') . ' Al Islam Educational Complex. All rights reserved.']);
        }

        if (!Schema::hasTable('pages')) {
            return;
        }

        $pages = [
            'facilities' => '<p>Al Islam Educational Complex provides a safe, disciplined and caring campus on Main Road, Neelam Town, Sharifabad, Islamabad, where every child is known by name.</p><p>Students learn in dedicated classrooms with qualified, subject-specialist teachers, alongside Qur’an and Islamic studies, computer classes through our Computer Academy, and sports and co-curricular activities during the school year.</p><p>Play Group to Class 5 is co-educational, while Classes 6 to Matric are exclusively for girls, so every stage of schooling has the right environment. Parents are welcome to visit the campus during office hours, 8:00 AM to 2:00 PM, or call the office on 0512243513.</p>',
            'approach' => '<p>Our approach is simple: strong academics, Islamic values and individual attention, side by side.</p><p>Children begin in the early years with play-based learning that builds language, number sense and confidence. In primary classes they develop firm foundations in English, Urdu, Mathematics, Islamiyat, General Science and Computer, with regular assessment and reading practice. From Class 6 onwards, subject-specialist teachers prepare students step by step for board-level study and Matric examinations.</p><p>Small class groups, regular parent and teacher communication, and a disciplined campus help every student stay focused and keep progressing.</p>',
            'houses-mentoring' => '<p>Every student at Al Islam Educational Complex is known by name, and mentoring is part of daily school life.</p><p>Teachers follow each child’s academic progress, discipline and character, and parents are kept informed through regular communication with the school. Students who need extra support are identified early so that help can be given before small gaps become bigger problems.</p><p>Our aim is that no child feels unseen: guidance, encouragement and honest feedback help students grow in confidence as well as in marks.</p>',
            'student-council' => '<p>The Student Council gives students a voice in school life and a first experience of responsibility and leadership.</p><p>Council members help maintain discipline, support school events and activities, and represent their classmates when concerns or suggestions need to reach the school administration.</p><p>Through these roles, students practise teamwork, public speaking and service to others, qualities that matter as much as examination results.</p>',
            'school-uniform' => '<p>A neat, complete school uniform is part of the discipline and identity of Al Islam Educational Complex, and students are expected to wear it properly every school day.</p><p>Parents are requested to confirm the current uniform requirements for their child’s class from the school office before purchasing, so that colours and items match the school’s specification exactly.</p><p>For uniform guidance, please call the office on 0512243513 between 8:00 AM and 2:00 PM.</p>',
            'career-counselling' => '<p>Choosing subjects after Class 8, and a direction after Matric, are important decisions for every family. Our teachers guide students and parents through these choices with honest advice based on each student’s strengths and results.</p><p>Students preparing for Matric are supported with subject guidance for Science and Arts groups, past-paper practice, tests and result-focused revision.</p><p>Parents who would like to discuss their child’s future path are welcome to meet the school during office hours, 8:00 AM to 2:00 PM.</p>',
            'mission' => '<p>Our mission is to provide quality education from Play Group to Matric that builds character, discipline and academic excellence in every student.</p><p>We combine strong teaching in English, Urdu, Mathematics, Science and Computer with Qur’an, Islamic studies and moral training, so that our students succeed in examinations and in life.</p><p>Through our NGO school initiative, we also work to keep the doors of education open for deserving children of the community, because no child should be left behind for financial reasons.</p>',
            'vision' => '<p>Our vision is a community where every child, boy or girl, receives an education that develops the mind, strengthens faith and builds character.</p><p>Al Islam Educational Complex aims to be the school families in Sharifabad and surrounding areas trust first: known for disciplined students, caring teachers, honest communication with parents, and results that open doors to college and beyond.</p>',
        ];

        foreach ($pages as $slug => $content) {
            DB::table('pages')
                ->where('slug', $slug)
                ->where('content', 'like', '%content goes here%')
                ->update(['content' => $content, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Content corrections are not reverted.
    }
};
