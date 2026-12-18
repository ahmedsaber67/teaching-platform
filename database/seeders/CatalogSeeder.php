<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Material;
use App\Models\Plan;
use Illuminate\Database\Seeder;

/**
 * The catalogue exactly as it appears in the approved front-end.
 *
 * Prices are the placeholder numbers from that front-end (500 / 350 / 400 EGP
 * per month). The lifetime prices are placeholders too: change both from the
 * admin panel once the real numbers are decided.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $baccalaureate = $this->course([
            'title' => 'Programming & AI — Part 1',
            'slug' => 'baccalaureate-part-1',
            'track' => 'baccalaureate',
            'level' => 'تانية بكالوريا',
            'code' => 'BAC',
            'summary' => 'تانية بكالوريا: من أول درس في الكتاب لحد آخر Part 1، حصة لكل درس.',
            'description' => 'Part 1 من منهج Programming & Artificial Intelligence لتانية بكالوريا. كل حصة بتغطي درس واحد، بسرعة تناسب الحصة، وبشيت بيتحل مع بعض في الحصة نفسها — مش واجب بيتصحح بعدين.',
            'objectives' => [
                'تفهم فكرة الدرس قبل أي تعريف أو مصطلح.',
                'تطبّق اللي اتعلمته في نفس الحصة على مسألة حقيقية.',
                'تعرف إنت فاهم ولا محتاج ترجع، من كويز قصير بعد كل درس.',
                'تجهّز لأسئلة الامتحان من أول حصة، مش في آخر الترم.',
            ],
            'session_count' => 14,
            'session_minutes' => 70,
            'status' => Course::STATUS_AVAILABLE,
            'sort_order' => 1,
        ]);

        $this->plans($baccalaureate, [
            ['name' => 'شهري', 'billing_type' => Plan::BILLING_MONTHLY, 'price_cents' => 50000, 'duration_days' => 30],
            ['name' => 'دفعة واحدة — وصول كامل', 'billing_type' => Plan::BILLING_LIFETIME, 'price_cents' => 350000, 'duration_days' => null],
        ]);

        $lessons = [
            ['Lesson 1-1', 'Development of IT and Social Transformation', 'development-of-it-and-social-transformation', 'من أول درس: يعني إيه IT، إزاي غيرت الشغل والتعليم والتجارة، والأثر الاجتماعي اللي بنعيشه. الدرس متاح كمعاينة كاملة.', true],
            ['Lesson 1-2', 'How AI Works', 'how-ai-works', 'أساسيات الذكاء الاصطناعي: البيانات، التدريب، والقرار. بأمثلة من حياة الطالب.', false],
        ];

        for ($i = 3; $i <= 14; $i++) {
            $lessons[] = [
                'Lesson 1-'.$i,
                '[عنوان الدرس من الكتاب]',
                'lesson-1-'.$i,
                '[وصف الحصة] — يتكتب من الكتاب مع هدف الحصة والشيت والكويز.',
                false,
            ];
        }

        foreach ($lessons as $index => $row) {
            Lesson::create([
                'course_id' => $baccalaureate->id,
                'code' => $row[0],
                'title' => $row[1],
                'slug' => $row[2],
                'summary' => $row[3],
                'duration_minutes' => 70,
                'is_free_preview' => $row[4],
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $this->course([
            'title' => 'Programming & AI — Part 2',
            'slug' => 'baccalaureate-part-2',
            'track' => 'baccalaureate',
            'level' => 'تانية بكالوريا',
            'code' => 'BAC',
            'summary' => 'تكملة المنهج بعد Part 1، بنفس نظام الحصص والشيتات.',
            'description' => 'لسه بيتحضّر. النظام هو نفسه: حصة لكل درس، شيت في النص، كويز في الآخر.',
            'session_count' => 0,
            'session_minutes' => 70,
            'status' => Course::STATUS_COMING_SOON,
            'sort_order' => 2,
        ]);

        $this->course([
            'title' => 'IGCSE ICT (0417) — Theory',
            'slug' => 'igcse-ict-theory',
            'track' => 'igcse',
            'level' => 'IGCSE',
            'code' => 'IG',
            'summary' => 'Paper 1: النظري كامل، بنظام نقاط واضحة ومصطلحات Cambridge.',
            'description' => 'لسه بيتحضّر. الخطة 24 حصة نظرية، كل حصة 60 دقيقة.',
            'session_count' => 24,
            'session_minutes' => 60,
            'status' => Course::STATUS_COMING_SOON,
            'sort_order' => 3,
        ]);

        $this->course([
            'title' => 'IGCSE ICT — Practical',
            'slug' => 'igcse-ict-practical',
            'track' => 'igcse',
            'level' => 'IGCSE',
            'code' => 'IG',
            'summary' => 'Paper 2 و3: مهام عملية على الملفات وقواعد البيانات والويب، بالتصحيح خطوة بخطوة.',
            'description' => 'لسه بيتحضّر. 16 حصة عملية على المهام اللي بتيجي في الامتحان.',
            'session_count' => 16,
            'session_minutes' => 60,
            'status' => Course::STATUS_COMING_SOON,
            'sort_order' => 4,
        ]);

        $python = $this->course([
            'title' => 'Python من الصفر',
            'slug' => 'python-from-zero',
            'track' => 'school',
            'level' => 'الصف التاسع والعاشر',
            'code' => 'PY',
            'summary' => 'للصف التاسع والعاشر: المتغيرات، الشروط، اللوب، الدوال، وأول مشروع صغير.',
            'description' => 'كورس Python من أول print لحد أول برنامج بيحل مسألة. 10 حصص، كل حصة 60 دقيقة.',
            'objectives' => [
                'تكتب برنامج صغير من الأول للآخر بنفسك.',
                'تفهم الشروط واللوب بدل ما تحفظهم.',
                'تعرف تقرا رسالة الخطأ وتصلّحها.',
            ],
            'session_count' => 10,
            'session_minutes' => 60,
            'status' => Course::STATUS_AVAILABLE,
            'sort_order' => 5,
        ]);

        $this->plans($python, [
            ['name' => 'شهري', 'billing_type' => Plan::BILLING_MONTHLY, 'price_cents' => 35000, 'duration_days' => 30],
            ['name' => 'دفعة واحدة — وصول كامل', 'billing_type' => Plan::BILLING_LIFETIME, 'price_cents' => 250000, 'duration_days' => null],
        ]);

        $pythonLessons = [
            ['المتغيرات والطباعة', 'variables-and-print'],
            ['المدخلات والعمليات الحسابية', 'input-and-arithmetic'],
            ['الشروط if / elif / else', 'conditions'],
            ['حلقة while', 'while-loop'],
            ['حلقة for', 'for-loop'],
            ['القوائم Lists', 'lists'],
            ['الدوال Functions', 'functions'],
            ['القواميس Dictionaries', 'dictionaries'],
            ['الأخطاء ومعالجتها', 'errors'],
            ['مشروع صغير', 'mini-project'],
        ];

        foreach ($pythonLessons as $index => $row) {
            Lesson::create([
                'course_id' => $python->id,
                'code' => 'Lesson '.($index + 1),
                'title' => $row[0],
                'slug' => $row[1],
                'summary' => null,
                'duration_minutes' => 60,
                'is_free_preview' => $index === 0,
                'is_published' => true,
                'sort_order' => $index + 1,
            ]);
        }

        $arduino = $this->course([
            'title' => 'Arduino & Robotics',
            'slug' => 'arduino-robotics',
            'track' => 'school',
            'level' => 'الصف الحادي عشر',
            'code' => 'ARD',
            'summary' => 'للصف الحادي عشر: من أول LED لحد مشروع بقرا حساسات ويتحرك.',
            'description' => '8 حصص، كل حصة 90 دقيقة، عملية على البورد.',
            'session_count' => 8,
            'session_minutes' => 90,
            'status' => Course::STATUS_AVAILABLE,
            'sort_order' => 6,
        ]);

        $this->plans($arduino, [
            ['name' => 'شهري', 'billing_type' => Plan::BILLING_MONTHLY, 'price_cents' => 40000, 'duration_days' => 30],
            ['name' => 'دفعة واحدة — وصول كامل', 'billing_type' => Plan::BILLING_LIFETIME, 'price_cents' => 280000, 'duration_days' => null],
        ]);

        $this->materials($baccalaureate, $python, $arduino);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function course(array $attributes): Course
    {
        return Course::updateOrCreate(
            ['slug' => $attributes['slug']],
            $attributes + ['is_published' => true]
        );
    }

    /**
     * @param  array<int, array<string, mixed>>  $plans
     */
    private function plans(Course $course, array $plans): void
    {
        foreach ($plans as $index => $plan) {
            Plan::updateOrCreate(
                ['course_id' => $course->id, 'billing_type' => $plan['billing_type']],
                $plan + ['currency' => 'EGP', 'is_active' => true, 'sort_order' => $index + 1]
            );
        }
    }

    private function materials(Course $baccalaureate, Course $python, Course $arduino): void
    {
        $rows = [
            ['IGCSE ICT — Past Paper 2024 · Paper 1', 'paper', 'igcse', '2024', 'Paper 1', '2.4 MB', false],
            ['IGCSE ICT — Past Paper 2023 · Paper 1', 'paper', 'igcse', '2023', 'Paper 1', '2.1 MB', false],
            ['IGCSE ICT — Past Paper 2024 · Paper 2', 'paper', 'igcse', '2024', 'Paper 2', '1.8 MB', false],
            ['سلايدات البكالوريا — Part 1', 'slides', 'baccalaureate', null, null, '38 MB', false],
            ['شيتات البكالوريا — الحصة 01', 'worksheet', 'baccalaureate', null, null, '0.6 MB', true],
            ['كويزات البكالوريا — Part 1', 'quiz', 'baccalaureate', null, null, '0.3 MB', false],
            ['شيتات Python — الصف التاسع', 'worksheet', 'school', null, null, '3.2 MB', false],
            ['ملفات Arduino — أمثلة الكود', 'code', 'school', null, null, '0.9 MB', false],
        ];

        foreach ($rows as $index => $row) {
            $courseId = match ($row[2]) {
                'baccalaureate' => $baccalaureate->id,
                'school' => $row[0] === 'ملفات Arduino — أمثلة الكود' ? $arduino->id : $python->id,
                default => null,
            };

            Material::firstOrCreate([
                'title' => $row[0],
            ], [
                'course_id' => $courseId,
                'type' => $row[1],
                'track' => $row[2],
                'exam_session' => $row[3],
                'paper' => $row[4],
                'size_label' => $row[5],
                'is_public' => $row[6],
                'sort_order' => $index + 1,
            ]);
        }
    }
}
