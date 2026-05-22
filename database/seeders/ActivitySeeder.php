<?php

namespace Database\Seeders;

use App\Models\ActivityCategory;
use App\Models\Activity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cycling & Biking',
                'description' => 'Explore the scenic trails, mountain passes, and valleys of the Himalayas on two wheels.',
                'sort_order' => 1,
                'activities' => [
                    [
                        'title' => 'Pokhara Valley Mountain Biking',
                        'tagline' => 'Pedal through scenic lakesides and terraced hillsides',
                        'duration' => '1 Day',
                        'difficulty' => 'Moderate',
                        'price' => 75.00,
                        'price_display' => '$75 per person',
                        'season' => 'All Year Round',
                        'group_size' => '2-12 people',
                        'gradient' => 'from-emerald-900 to-teal-950',
                        'overview' => '<p> Pokhara Valley offers some of the best mountain biking trails in Nepal, passing through lush countryside, vibrant local villages, and showcasing stunning reflections of the Annapurna range on Fewa Lake.</p><p>This full-day ride is designed for intermediate riders who want to experience both single-track challenges and pleasant dirt roads with spectacular mountain vistas.</p>',
                        'requirements' => [
                            'fitness' => 'Basic cardiovascular fitness is required. You should be comfortable cycling for 4-5 hours with short breaks.',
                            'experience' => 'Basic mountain biking experience (shifting gears, handling moderate descents and gravel paths).',
                            'gear' => 'Comfortable sportswear, cycling shorts (recommended), sports shoes, and a small daypack. We provide the hardtail mountain bike and helmet.'
                        ],
                        'gallery' => []
                    ],
                    [
                        'title' => 'Annapurna Circuit Mountain Biking',
                        'tagline' => 'The ultimate high-altitude mountain biking adventure',
                        'duration' => '12 Days',
                        'difficulty' => 'Challenging',
                        'price' => 1850.00,
                        'price_display' => '$1,850 per person',
                        'season' => 'March - May, Sept - Nov',
                        'group_size' => '4-8 people',
                        'gradient' => 'from-blue-900 to-slate-950',
                        'overview' => '<p>Ride the legendary Annapurna Circuit trails. This high-altitude mountain biking tour takes you over the Thorong La Pass at 5,416 meters, descending into the majestic Mustang region.</p><p>Experience rugged terrains, ancient Buddhist monasteries, deep gorges, and some of the most dramatic alpine descents on the planet.</p>',
                        'requirements' => [
                            'fitness' => 'Excellent physical condition. High stamina is required to ride at high altitudes for multiple consecutive days.',
                            'experience' => 'Advanced mountain biking skills are mandatory. Comfort with technical singletrack, steep drops, rock gardens, and carrying/pushing your bike on ascents.',
                            'gear' => 'Layered thermal clothing, windproof jacket, full-finger cycling gloves, padded shorts, cycling shoes, hydration pack, and personal protective gear.'
                        ],
                        'gallery' => []
                    ]
                ]
            ],
            [
                'name' => 'Heli Tours',
                'description' => 'Fly above the clouds and experience majestic peaks up close with premium helicopter excursions.',
                'sort_order' => 2,
                'activities' => [
                    [
                        'title' => 'Everest Base Camp Heli Tour',
                        'tagline' => 'Breakfast at Everest - A premium luxury flight-seeing tour',
                        'duration' => '4 Hours',
                        'difficulty' => 'Easy',
                        'price' => 1250.00,
                        'price_display' => '$1,250 per person (group sharing)',
                        'season' => 'Jan - May, Sept - Dec',
                        'group_size' => '1-5 people',
                        'gradient' => 'from-indigo-900 to-violet-950',
                        'overview' => '<p>Experience the grandeur of Mount Everest without the strenuous trek. This helicopter tour departs from Kathmandu, flying over beautiful Sherpa valleys before landing at Kalapatthar (5,545m) for unparalleled views of Mount Everest, Lhotse, Nuptse, and Ama Dablam.</p><p>Wrap up the trip with a luxurious breakfast at the Everest View Hotel, the highest-placed hotel in the world, before returning to Kathmandu.</p>',
                        'requirements' => [
                            'fitness' => 'Suitable for all ages and fitness levels. No specific physical training is required.',
                            'experience' => 'No experience needed. Safe and fully guided by experienced high-altitude pilots.',
                            'gear' => 'Heavy down jacket, warm sunglasses (crucial to prevent snow blindness), camera, and sturdy shoes for the brief landing on snow/rocks.'
                        ],
                        'gallery' => []
                    ],
                    [
                        'title' => 'Annapurna Sanctuary Heli Tour',
                        'tagline' => 'Soar into the heart of the Annapurna Amphitheater',
                        'duration' => '3 Hours',
                        'difficulty' => 'Easy',
                        'price' => 450.00,
                        'price_display' => '$450 per person',
                        'season' => 'All Year Round',
                        'group_size' => '1-5 people',
                        'gradient' => 'from-cyan-900 to-indigo-955',
                        'overview' => '<p>Fly from Pokhara directly into the Annapurna Sanctuary. Landing at Annapurna Base Camp (4,130m), you are surrounded by a 360-degree wall of giant peaks including Annapurna I, Annapurna South, Machapuchare (Fishtail), and Hiunchuli.</p><p>Spend 30 minutes taking photos, sipping hot coffee, and breathing in the crisp mountain air before returning to Pokhara.</p>',
                        'requirements' => [
                            'fitness' => 'No fitness requirements. Ideal for senior citizens, families with children, or travelers with limited time.',
                            'experience' => 'None required.',
                            'gear' => 'Warm windproof jacket, comfortable footwear, sunglasses, and camera.'
                        ],
                        'gallery' => []
                    ]
                ]
            ],
            [
                'name' => 'Cultural & Religious Tours',
                'description' => 'Discover ancient heritage sites, sacred temples, and the rich traditions of Nepalese communities.',
                'sort_order' => 3,
                'activities' => [
                    [
                        'title' => 'Kathmandu Valley UNESCO World Heritage Tour',
                        'tagline' => 'Unveil the rich history, art, and spirituality of Kathmandu',
                        'duration' => '1 Day',
                        'difficulty' => 'Easy',
                        'price' => 60.00,
                        'price_display' => '$60 per person',
                        'season' => 'All Year Round',
                        'group_size' => '1-15 people',
                        'gradient' => 'from-amber-900 to-stone-950',
                        'overview' => '<p>Kathmandu Valley is home to seven UNESCO World Heritage sites. This guided day tour covers the most prominent sites: the sacred Hindu temple of Pashupatinath, the massive Buddhist stupas of Boudhanath and Swayambhunath (Monkey Temple), and the historic Kathmandu Durbar Square.</p><p>Immerse yourself in Newari craftsmanship, stone sculptures, ancient temples, and local lifestyle.</p>',
                        'requirements' => [
                            'fitness' => 'Low to moderate. Comfortable with walking through temple complexes and cobblestone streets for a few hours.',
                            'experience' => 'No experience needed. Excellent for culture lovers and photographers.',
                            'gear' => 'Comfortable walking shoes, conservative clothing (shoulders and knees covered when entering temples), slip-on shoes (for easy removal at shrines).'
                        ],
                        'gallery' => []
                    ],
                    [
                        'title' => 'Lumbini Pilgrimage - Birthplace of Buddha',
                        'tagline' => 'A journey of peace and spiritual awakening',
                        'duration' => '3 Days',
                        'difficulty' => 'Easy',
                        'price' => 320.00,
                        'price_display' => '$320 per person',
                        'season' => 'September - June',
                        'group_size' => '2-10 people',
                        'gradient' => 'from-rose-900 to-amber-950',
                        'overview' => '<p>Lumbini, located in the plains of Nepal, is the birthplace of Siddhartha Gautama (Lord Buddha). This tour takes you to the Maya Devi Temple, the exact spot where Buddha was born, the sacred Ashoka Pillar, and the beautiful international monastic zone representing Buddhist nations around the globe.</p><p>Experience serene meditation gardens and study ancient architectural ruins dating back to the 3rd century BC.</p>',
                        'requirements' => [
                            'fitness' => 'Suitable for everyone. Lightweight walking shoes are recommended to stroll around the large peace park.',
                            'experience' => 'None required.',
                            'gear' => 'Light summer clothing, sunscreen, insect repellent, and sunglasses.'
                        ],
                        'gallery' => []
                    ]
                ]
            ],
            [
                'name' => 'Wildlife Tours & Safaris',
                'description' => 'Encounter rare wild species including the Bengal Tiger and One-horned Rhino in their natural habitats.',
                'sort_order' => 4,
                'activities' => [
                    [
                        'title' => 'Chitwan National Park Jungle Safari',
                        'tagline' => 'Search for the Royal Bengal Tiger and Greater One-Horned Rhino',
                        'duration' => '3 Days',
                        'difficulty' => 'Easy',
                        'price' => 280.00,
                        'price_display' => '$280 per person',
                        'season' => 'October - May',
                        'group_size' => '2-15 people',
                        'gradient' => 'from-olive-900 to-stone-950',
                        'overview' => '<p>Chitwan National Park is Nepal\'s premier wildlife sanctuary. This safari package includes elephant-back or jeep safaris, canoe rides along the Rapti River to spot crocodiles, jungle walks, bird watching, and visits to the local Tharu village.</p><p>Chitwan is home to over 500 species of birds, wild leopards, one-horned rhinos, and the elusive Royal Bengal Tiger.</p>',
                        'requirements' => [
                            'fitness' => 'Low. Ideal for families and couples.',
                            'experience' => 'None required.',
                            'gear' => 'Neutral-colored clothing (avoid bright reds/yellows that alert wildlife), insect repellent, sun hat, binoculars, and a camera with a zoom lens.'
                        ],
                        'gallery' => []
                    ],
                    [
                        'title' => 'Bardia National Park Wilderness Tour',
                        'tagline' => 'Off-the-beaten-path safari in Nepal\'s largest undisturbed wilderness',
                        'duration' => '4 Days',
                        'difficulty' => 'Moderate',
                        'price' => 480.00,
                        'price_display' => '$480 per person',
                        'season' => 'October - April',
                        'group_size' => '2-8 people',
                        'gradient' => 'from-green-900 to-neutral-950',
                        'overview' => '<p>For the ultimate wilderness enthusiast, Bardia National Park in far-western Nepal offers a raw and pristine wildlife experience. With fewer tourists than Chitwan, Bardia provides a higher chance of spotting tigers, wild Asian elephants, and gangetic dolphins in the Karnali River.</p><p>We specialize in full-day walking safaris inside the core tiger territory led by local wildlife trackers.</p>',
                        'requirements' => [
                            'fitness' => 'Moderate. Jungle walks involve walking on sandy tracks and riverbanks for 4-6 hours in warm weather.',
                            'experience' => 'No experience required, but must strictly follow guide instructions during foot safaris for safety.',
                            'gear' => 'Sturdy walking boots, earth-toned clothing, water bottle, insect repellent, sun protection, and personal medication.'
                        ],
                        'gallery' => []
                    ]
                ]
            ],
            [
                'name' => 'Adventure Sports',
                'description' => 'Satisfy your adrenaline cravings with white-water rafting, bungee jumping, and paragliding.',
                'sort_order' => 5,
                'activities' => [
                    [
                        'title' => 'Trishuli River White-Water Rafting',
                        'tagline' => 'Ride thrilling Class III rapids on Nepal\'s most popular river',
                        'duration' => '1 Day',
                        'difficulty' => 'Moderate',
                        'price' => 50.00,
                        'price_display' => '$50 per person',
                        'season' => 'Sept - June',
                        'group_size' => '4-20 people',
                        'gradient' => 'from-blue-900 to-sky-950',
                        'overview' => '<p>White-water rafting on the Trishuli River is an excellent day trip from Kathmandu or Pokhara. Experience a mix of exciting rapids ("Twin Rocks", "Ladies Delight", "Landslide"), sandy river beaches, and beautiful river gorges.</p><p>Our international-standard rafts, experienced river guides, and safety kayakers ensure an unforgettable and safe adventure for both beginners and experienced rafters.</p>',
                        'requirements' => [
                            'fitness' => 'Basic swimming skills and general fitness. You should be active and comfortable on water.',
                            'experience' => 'No prior rafting experience required. Full safety briefing and paddling instruction is provided.',
                            'gear' => 'Swimwear, change of clothes, towel, strap-on sandals, sunscreen, and water bottle. Life jackets, helmets, and paddles are provided.'
                        ],
                        'gallery' => []
                    ],
                    [
                        'title' => 'The Last Resort Bungee Jump',
                        'tagline' => 'A 160-meter freefall over the wild Bhote Koshi River gorge',
                        'duration' => '1 Day',
                        'difficulty' => 'Challenging',
                        'price' => 110.00,
                        'price_display' => '$110 per person',
                        'season' => 'All Year Round',
                        'group_size' => '1-10 people',
                        'gradient' => 'from-red-900 to-zinc-950',
                        'overview' => '<p>Take the ultimate plunge at one of the world\'s most spectacular bungee jump sites. Located near the Tibetan border, you jump from a 166m-wide steel suspension bridge hanging 160 meters over the raging Bhote Koshi River.</p><p>Operated by highly experienced jumpmasters using Swiss-designed safety systems, this is the ultimate adrenaline rush in Nepal.</p>',
                        'requirements' => [
                            'fitness' => 'No heart conditions, high blood pressure, epilepsy, or back/neck injuries. Weight limits apply (min 40kg, max 100kg).',
                            'experience' => 'None required, just the courage to step off the platform!',
                            'gear' => 'Comfortable clothing and closed-toe shoes (mandatory). Avoid loose accessories.'
                        ],
                        'gallery' => []
                    ]
                ]
            ]
        ];

        foreach ($categories as $catData) {
            $category = ActivityCategory::create([
                'name' => $catData['name'],
                'slug' => Str::slug($catData['name']),
                'description' => $catData['description'],
                'is_active' => true,
                'sort_order' => $catData['sort_order'],
            ]);

            foreach ($catData['activities'] as $actData) {
                Activity::create([
                    'activity_category_id' => $category->id,
                    'title' => $actData['title'],
                    'slug' => Str::slug($actData['title']),
                    'tagline' => $actData['tagline'],
                    'duration' => $actData['duration'],
                    'difficulty' => $actData['difficulty'],
                    'price' => $actData['price'],
                    'currency' => 'USD',
                    'price_display' => $actData['price_display'],
                    'season' => $actData['season'],
                    'group_size' => $actData['group_size'],
                    'gradient' => $actData['gradient'],
                    'overview' => $actData['overview'],
                    'requirements' => $actData['requirements'],
                    'gallery' => $actData['gallery'],
                    'is_active' => true,
                    'featured' => true,
                    'sort_order' => 0,
                ]);
            }
        }
    }
}
