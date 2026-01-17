<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Program;
use App\Models\ClassSchedule;
use App\Models\Membership;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use App\Models\PaymentStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@sifarbeauty.gym'],
            [
                'name' => 'Admin Sifar',
                'password' => bcrypt('password')
            ]
        );

        $programs = [];
        foreach ([
            [
                'title' => 'Glow & Strong',
                'subtitle' => 'Full-body sculpting',
                'description' => 'Strength + pilates hybrid untuk toning dan posture.',
                'level' => 'Beginner - Intermediate',
                'duration_weeks' => 6,
                'price' => 950000,
                'is_featured' => true,
                'featured_image' => 'https://images.unsplash.com/photo-1579758629938-03607ccdbaba',
            ],
            [
                'title' => 'Power Pink HIIT',
                'subtitle' => 'Cardio boost',
                'description' => 'HIIT low-impact yang aman untuk sendi, fokus fat-burn.',
                'level' => 'All Level',
                'duration_weeks' => 4,
                'price' => 750000,
                'is_featured' => false,
                'featured_image' => 'https://images.unsplash.com/photo-1554344058-8d1d1bc9f0e7',
            ],
            [
                'title' => 'Graceful Barre',
                'subtitle' => 'Posture & flexibility',
                'description' => 'Kombinasi barre, balet, dan mobility untuk lini bahu & pinggul.',
                'level' => 'Beginner',
                'duration_weeks' => 5,
                'price' => 820000,
                'is_featured' => false,
                'featured_image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836',
            ],
        ] as $programData) {
            $programs[] = Program::create($programData);
        }

        foreach ([
            [
                'program_id' => $programs[0]->id,
                'day_of_week' => 'Senin',
                'start_time' => '07:00',
                'end_time' => '08:00',
                'coach_name' => 'Coach Naya',
                'location' => 'Studio A',
                'intensity' => 'Moderate',
                'capacity' => 12,
            ],
            [
                'program_id' => $programs[1]->id,
                'day_of_week' => 'Rabu',
                'start_time' => '18:00',
                'end_time' => '19:00',
                'coach_name' => 'Coach Mita',
                'location' => 'Studio B',
                'intensity' => 'High',
                'capacity' => 16,
            ],
            [
                'program_id' => $programs[2]->id,
                'day_of_week' => 'Jumat',
                'start_time' => '09:00',
                'end_time' => '10:00',
                'coach_name' => 'Coach Alia',
                'location' => 'Studio Barre',
                'intensity' => 'Low',
                'capacity' => 10,
            ],
        ] as $scheduleData) {
            ClassSchedule::create($scheduleData);
        }

        foreach ([
            [
                'name' => 'Pink Starter',
                'slug' => 'pink-starter',
                'description' => 'Akses 8 kelas/bulan, booking fleksibel.',
                'price_monthly' => 550000,
                'price_yearly' => 6000000,
                'perks' => ['8 kelas per bulan', 'Locker personal', 'Akses lounge & vanity'],
                'badge_color' => '#f9a8d4',
                'is_featured' => false,
            ],
            [
                'name' => 'Glow Unlimited',
                'slug' => 'glow-unlimited',
                'description' => 'Akses kelas tanpa batas + recovery corner.',
                'price_monthly' => 950000,
                'price_yearly' => 10200000,
                'perks' => ['Unlimited kelas', 'Priority booking', 'Gratis 1 personal coaching/bulan'],
                'badge_color' => '#f472b6',
                'is_featured' => true,
            ],
            [
                'name' => 'Elite Beauty',
                'slug' => 'elite-beauty',
                'description' => 'Personal training 4x/bulan + konsultasi nutrisi.',
                'price_monthly' => 1500000,
                'price_yearly' => 16500000,
                'perks' => ['4x PT session', 'Analisis body composition', 'Program makan personal'],
                'badge_color' => '#ec4899',
                'is_featured' => false,
            ],
        ] as $membershipData) {
            Membership::create($membershipData);
        }

        foreach ([
            [
                'title' => 'Studio Pink',
                'description' => 'Studio dengan pencahayaan lembut.',
                'media_url' => 'https://images.unsplash.com/photo-1554284126-aa88f22d8b74',
                'media_type' => 'image',
                'display_order' => 1,
            ],
            [
                'title' => 'Locker Room',
                'description' => 'Privasi dan nyaman.',
                'media_url' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1',
                'media_type' => 'image',
                'display_order' => 2,
            ],
            [
                'title' => 'Recovery Bar',
                'description' => 'Minuman sehat pasca-latihan.',
                'media_url' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314',
                'media_type' => 'image',
                'display_order' => 3,
            ],
        ] as $galleryData) {
            GalleryItem::create($galleryData);
        }

        foreach ([
            [
                'member_name' => 'Dita',
                'role' => 'Entrepreneur',
                'message' => 'Ambience pink baby bikin semangat. Coach sabar dan hasilnya terlihat.',
                'rating' => 5,
                'avatar_url' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1',
                'published_at' => now()->subDays(5),
                'is_featured' => true,
            ],
            [
                'member_name' => 'Salma',
                'role' => 'Product Manager',
                'message' => 'Jadwal fleksibel dan kelasnya fun. Fasilitas bersih dan eksklusif.',
                'rating' => 4.8,
                'avatar_url' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1',
                'published_at' => now()->subDays(2),
            ],
        ] as $testimonialData) {
            Testimonial::create($testimonialData);
        }

        foreach ([
            ['code' => 'pending', 'label' => 'Pending', 'description' => 'Menunggu pembayaran'],
            ['code' => 'paid', 'label' => 'Paid', 'description' => 'Sudah dibayar'],
            ['code' => 'failed', 'label' => 'Failed', 'description' => 'Gagal atau dibatalkan'],
            ['code' => 'refunded', 'label' => 'Refunded', 'description' => 'Telah direfund'],
        ] as $statusData) {
            PaymentStatus::create($statusData);
        }
    }
}
