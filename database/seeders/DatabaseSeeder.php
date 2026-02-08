<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $author = User::factory()->create([
            'name' => 'Admin Author',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $categories = collect([
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Product launches, engineering notes, and emerging tools.'],
            ['name' => 'Design', 'slug' => 'design', 'description' => 'Design systems, visual direction, and interfaces that earn trust.'],
            ['name' => 'Culture', 'slug' => 'culture', 'description' => 'Internet culture, communities, and creator stories.'],
            ['name' => 'Travel', 'slug' => 'travel', 'description' => 'City guides, slow travel playbooks, and routes worth the detour.'],
            ['name' => 'Food', 'slug' => 'food', 'description' => 'Home cooking, cafes, and the dishes we keep making.'],
            ['name' => 'Health', 'slug' => 'health', 'description' => 'Wellness experiments, recovery, and movement that sticks.'],
            ['name' => 'Finance', 'slug' => 'finance', 'description' => 'Personal finance, pricing, and resilient money habits.'],
            ['name' => 'Productivity', 'slug' => 'productivity', 'description' => 'Workflows, tooling, and routines for focused teams.'],
            ['name' => 'Photography', 'slug' => 'photography', 'description' => 'Field notes on cameras, light, and storytelling.'],
        ])->mapWithKeys(fn (array $category) => [
            $category['slug'] => Category::query()->create($category),
        ]);

        $posts = [
            [
                'title' => "How Berlin Became Europe's Remote Work Capital",
                'category' => 'travel',
                'image_url' => 'https://images.unsplash.com/photo-1505761671935-60b3a7427bad?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Co-working lofts, late trams, and neighborhoods built for long stays.',
                'body' => "Berlin's mix of visas, cheap transit, and dense cafe networks turned it into the remote worker's capital. I spent a month testing every neighborhood for Wi-Fi stability, late-night groceries, and green space within a ten-minute walk. Kreuzberg still wins for balance, but Wedding is the sleeper pick if you want big apartments and calm streets.",
            ],
            [
                'title' => 'The Rise of Lightweight AI Agents in Everyday Apps',
                'category' => 'technology',
                'image_url' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Micro-agents are slipping into notes, email triage, and calendars.',
                'body' => "Instead of one mega assistant, small agents now handle narrow jobs: rewriting awkward replies, reconciling receipts, or summarizing meetings into action items. The best ones expose their reasoning so you can audit decisions, and they degrade gracefully when context is thin. Shipping them means designing for override first, not full autonomy.",
            ],
            [
                'title' => "Inside a Designer's OS for 2026",
                'category' => 'design',
                'image_url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'A stack built around fast feedback, trusted references, and reversible changes.',
                'body' => "My daily stack is Figma for fast layout, a local component library synced with tokens, and FigJam boards that freeze decisions with links back to research. I archive every exploration in a changelog doc, so PMs can see trade-offs without another meeting. The rule: no screen ships without a paired content doc and motion note.",
            ],
            [
                'title' => "A Weekend Guide to Mexico City's Cafes",
                'category' => 'travel',
                'image_url' => 'https://images.unsplash.com/photo-1523475472560-d2df97ec485c?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Forty-eight hours of espresso, conchas, and late-night churros.',
                'body' => "Base yourself in Roma Norte, walk Juarez for the morning pastry run, then bike to Condesa for a slow afternoon at Blend Station. Skip the obvious tourist stops and book a late reservation at a pulqueria. If you're remote, Chilakillers opens early and has outlets at every table.",
            ],
            [
                'title' => 'The Minimalist Meal Prep That Actually Tastes Good',
                'category' => 'food',
                'image_url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Four base sauces, two grains, and a sheet-pan rotation.',
                'body' => "I keep four sauces on rotation: ginger scallion, tahini miso, chili crisp yogurt, and a bright chimichurri. Pair them with roasted vegetables, farro or rice, and a protein cooked once a week. Everything fits in five containers and reheats without turning soggy.",
            ],
            [
                'title' => 'Building a Calm Phone: Homescreen Audit',
                'category' => 'productivity',
                'image_url' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'I cut my homescreen to 12 apps and turned off 90% of badges.',
                'body' => 'A calm phone starts with ruthless defaults: focus modes tied to time and place, a monochrome wallpaper, and one folder for everything that pings. I buried social apps behind search and moved camera, maps, and notes to the dock. Screen Time dropped 28% in a week.',
            ],
            [
                'title' => 'What Fitness Trackers Still Get Wrong About Recovery',
                'category' => 'health',
                'image_url' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'HRV scores help, but muscle fatigue and context matter more.',
                'body' => 'Recovery is more than an algorithmic strain score. Trackers often miss localized fatigue and the stress of travel. I logged sleep, soreness, and calories for eight weeks across two devices. The best metric turned out to be a three-question morning check-in combined with a weekly deload.',
            ],
            [
                'title' => 'How I Set Up a Zero-Interest Budget in 90 Minutes',
                'category' => 'finance',
                'image_url' => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'A simple workflow to clear revolving debt and automate buckets.',
                'body' => 'Step one: list every recurring bill and route them to a single checking account. Step two: open a high-yield savings bucket for taxes and emergencies. Step three: schedule biweekly paydowns on any card balance before interest posts. The goal is boring money, not perfect spreadsheets.',
            ],
            [
                'title' => 'Capturing Neon Nights in Tokyo With a 35mm',
                'category' => 'photography',
                'image_url' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'How to tame mixed light and keep skin tones believable.',
                'body' => 'Shoot at 1/125, f/1.8, and auto ISO capped at 3200 to keep motion sharp without banding. I gelled a tiny LED to balance the magenta cast from signage. In post, I pushed greens down and warmed midtones so faces do not look alien under the neon haze.',
            ],
            [
                'title' => 'Redesigning the Newsletter Landing Page for Trust',
                'category' => 'design',
                'image_url' => 'https://images.unsplash.com/photo-1506765515384-028b60a970df?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Swapping hero sliders for proof, pacing, and one CTA.',
                'body' => 'We removed the carousel, added a three-bullet promise, and surfaced recent issues with read times. Social proof sits under the fold with a single form field. The result: a 21% lift in signups and fewer support emails asking what the newsletter is about.',
            ],
            [
                'title' => 'Six Micro-Habits That Saved My Mornings',
                'category' => 'productivity',
                'image_url' => 'https://images.unsplash.com/photo-1492724441997-5dc865305da7?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'No 5 a.m. club required, just tiny defaults.',
                'body' => 'I prep coffee gear the night before, set my phone to grayscale until 9 a.m., and write a three-line plan on an index card. Breakfast is the same protein oats daily to remove one decision. These small defaults freed an hour without a dramatic routine overhaul.',
            ],
            [
                'title' => "A Founder's Playbook for the First 100 Customers",
                'category' => 'technology',
                'image_url' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => "Do things that don't scale, then write the playbook you can hand off.",
                'body' => 'Your first customers arrive through warm intros, communities, and hand-built onboarding. Record every objection, publish your FAQ as a living doc, and instrument activation with three events, not thirty. Once patterns repeat, replace yourself with lightweight tooling and a single support hire.',
            ],
            [
                'title' => 'Why Analog Notebooks Still Win in a Digital Studio',
                'category' => 'culture',
                'image_url' => 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Paper keeps explorations messy and portable.',
                'body' => "I draft interface flows on paper because it invites bad ideas to appear quickly. There's no version history to worry about, and flipping through pages reveals patterns faster than scrolling thumbnails. Later, I photograph spreads and tag them so the team can search the chaos.",
            ],
            [
                'title' => 'Slow Coffee Gear Guide for Beginners',
                'category' => 'food',
                'image_url' => 'https://images.unsplash.com/photo-1522199992905-29661a13f16b?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Scales, kettles, and brewers that survive daily use.',
                'body' => 'Start with a reliable scale, a gooseneck kettle, and a Kalita Wave. Grind size consistency matters more than brand loyalty, so budget for a good burr grinder. Keep a simple recipe: 1:16 ratio, 45-second bloom, and pour in three slow pulses.',
            ],
            [
                'title' => 'The Future of Commuter Bikes Is Utility-First',
                'category' => 'technology',
                'image_url' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538e?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Integrated lights, belt drives, and frames built for baskets.',
                'body' => 'Urban bikes are borrowing from cargo rigs: wider tires, dynamo hubs, and modular racks. Belt drives keep clothes clean, while internal gears survive bad weather. I tested three models across cobblestones and rain, and weight matters less than brake reliability when traffic gets messy.',
            ],
            [
                'title' => "Design Tokens That Don't Break in Dark Mode",
                'category' => 'design',
                'image_url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ef?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Name color roles, not hex values.',
                'body' => 'Tokens should describe purpose, like surface, border-muted, and accent-strong, so themes can swap palettes without renaming. I store decisions in a single JSON source of truth and mirror them to Figma variables. The key is testing elevation and contrast pairs together, not as isolated values.',
            ],
            [
                'title' => "New Parent's Survival Kit for Remote Work",
                'category' => 'productivity',
                'image_url' => 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Split shifts, noise maps, and honest status updates.',
                'body' => "We mapped every loud appliance and timed naps to align with deep work blocks. Meetings dropped to three per week, all with agendas. Status updates moved to Loom so teammates could watch later. It's not perfect, but work feels less like a race against the nap clock.",
            ],
            [
                'title' => 'Making Maps: How I Plan Solo Hikes',
                'category' => 'travel',
                'image_url' => 'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Weather windows, water sources, and bail-out points.',
                'body' => "I start with slope maps to avoid surprise scrambles, then cache offline GPS tiles and mark every water source. A printed map lives in the top pocket, and I text two friends with my turnaround time. The best routes have an early exit so a twisted ankle isn't a rescue story.",
            ],
            [
                'title' => 'From DSLR to Mirrorless: What Changes in Real Shoots',
                'category' => 'photography',
                'image_url' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Battery life, viewfinders, and skin tone handling.',
                'body' => 'Mirrorless bodies shine with silent shutters and face detect, but battery life still lags. EVFs help nail exposure in tricky light, and skin tones render warmer on Sony than Canon in my tests. I carry two extra batteries and a tiny USB-C brick on event days.',
            ],
            [
                'title' => 'How to Run a Tiny Team Standup in 12 Minutes',
                'category' => 'productivity',
                'image_url' => 'https://images.unsplash.com/photo-1489515217757-5fd1be406fef?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Three prompts, one blocker rule, and async notes.',
                'body' => "We use a fixed prompt: what moved, what's stuck, and what needs a decision. If something takes longer than one minute to unpack, it moves to a huddle after standup. Notes live in a shared doc with owners and due dates. The meeting rarely exceeds 12 minutes for six people.",
            ],
            [
                'title' => 'The Quiet Power of Email-Only Communities',
                'category' => 'culture',
                'image_url' => 'https://images.unsplash.com/photo-1522199493462-112cd0e1b4b9?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'No feeds, no doomscrolling, just thoughtful replies.',
                'body' => 'I run a small email circle with weekly prompts and a reply-all rule. Without likes or boosts, people write longer, kinder updates. It feels slower in the best way, and the archive becomes a searchable knowledge base instead of disappearing into chat history.',
            ],
            [
                'title' => 'Meal Kits vs Farmers Markets: Cost Breakdown',
                'category' => 'food',
                'image_url' => 'https://images.unsplash.com/photo-1483478550801-ceba5fe50e8e?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Convenience fees hide in shipping and packaging.',
                'body' => "I cooked four dinners from two meal kit brands and matched them with market hauls. Meal kits saved 20 minutes of prep but cost 38% more per serving. Markets took planning but left me with herbs and staples for lunches. For busy weeks, I'd rather batch shop once and prep twice.",
            ],
            [
                'title' => 'My Year Trying Subscription Fitness Apps',
                'category' => 'health',
                'image_url' => 'https://images.unsplash.com/photo-1522780553800-0315e1ab7b22?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'What stuck, what fizzled, and why coaches still matter.',
                'body' => 'I rotated through five apps: HIIT, pilates, strength, and mobility. Completion rates spiked when programs had clear deload weeks and calendar nudges. The only plans I kept were ones with a human coach checking form once a month. Algorithms are improving, but accountability is still human.',
            ],
            [
                'title' => 'A/B Testing a Pricing Page Without Traffic',
                'category' => 'finance',
                'image_url' => 'https://images.unsplash.com/photo-1523475472560-21d193d1225a?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Use fake door tests, sales calls, and invoices as signal.',
                'body' => 'Before running classic tests, I pitched three price points in sales calls and tracked close rates. We shipped a fake door toggle for annual billing and measured clicks before building the plan. Invoices told us more than surveys: annual buyers churned 40% less even when paying the same effective rate.',
            ],
            [
                'title' => 'What Makes Scandinavian Interiors Feel Warm',
                'category' => 'design',
                'image_url' => 'https://images.unsplash.com/photo-1487017159836-4e23ece2e4cf?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'It is not just white walls, it is contrast and tactility.',
                'body' => 'Warmth comes from layers: birch wood, wool throws, and paper lamps that diffuse light. Contrast keeps rooms from feeling sterile, like dark window frames against pale floors. Add plants at two heights and a single sculptural object; the room feels intentional without clutter.',
            ],
            [
                'title' => 'Why Everyone Is Buying Mechanical Keyboards Again',
                'category' => 'technology',
                'image_url' => 'https://images.unsplash.com/photo-1503602642458-232111445657?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Ergonomics, sound, and the joy of modular parts.',
                'body' => 'Mechanical boards let you tune travel, sound, and layout. Low-force switches reduce finger fatigue, and split layouts ease shoulders. I built a quiet office board with silent tactiles and foam, then a loud clicky one for home. Swapping keycaps is the new fidget toy.',
            ],
            [
                'title' => 'The Airbnb Alternatives I Book for Better Sleep',
                'category' => 'travel',
                'image_url' => 'https://images.unsplash.com/photo-1499951360447-b19be8fe80f5?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Smaller platforms, verified hosts, and hotel-adjacent stays.',
                'body' => 'I moved to platforms that vet noise levels and enforce quiet hours. Boutique hotels with kitchenettes beat large shared apartments every time. I travel with a white noise app and a compact doorstop; better sleep pays for the extra booking fee in productivity alone.',
            ],
            [
                'title' => 'How to Photograph Harsh Noon Light',
                'category' => 'photography',
                'image_url' => 'https://images.unsplash.com/photo-1504203700686-0f4e3c02bdc6?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Use open shade, negative fill, and tighter compositions.',
                'body' => 'Midday sun is brutal, so I hunt for open shade or use buildings as giant diffusers. A cheap collapsible flag adds negative fill to shape faces. Shooting tighter frames cuts out blown backgrounds, and a polarizer tames glare on water and windows.',
            ],
            [
                'title' => 'Recession-Proofing a Freelance Income',
                'category' => 'finance',
                'image_url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Retainers, runway, and ruthless scope control.',
                'body' => "I shifted 40% of my work to retainers with clear SLAs, kept three months of expenses in cash, and trimmed any subscription that didn't earn back its cost monthly. Every proposal now includes a smaller backup package so clients can downshift instead of cancel.",
            ],
            [
                'title' => 'Turning Commutes Into Language Labs',
                'category' => 'culture',
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Shadowing podcasts and one grammar rule per ride.',
                'body' => 'I load two episodes of native podcasts, then shadow aloud at 0.9x speed. Each ride gets one grammar rule and five new words. A tiny phrasebook lives in my notes app with emoji markers for tone. Progress feels slow, but 40 minutes a day compounds fast.',
            ],
            [
                'title' => 'Pantry Staples for 10-Minute Dinners',
                'category' => 'food',
                'image_url' => 'https://images.unsplash.com/photo-1506086679524-493c64fdfaa6?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Anchovies, canned beans, and one good vinegar.',
                'body' => 'With good pasta, canned chickpeas, and a bright vinegar, you can build dinner in ten minutes. I keep frozen peas, parm, and lemon on hand. Anchovies melt into a salty base, and finishing with chili oil makes every bowl feel deliberate.',
            ],
            [
                'title' => "Desk Yoga Routines That Don't Look Weird",
                'category' => 'health',
                'image_url' => 'https://images.unsplash.com/photo-1528716321680-815a8cdb8cbe?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Three moves you can do between calls.',
                'body' => 'Thoracic rotations, seated hamstring flossing, and wrist CARs fit into five-minute breaks. I set calendar nudges at 11 a.m. and 3 p.m., and pair them with water refills. Co-workers barely notice, and my back stopped complaining by week two.',
            ],
            [
                'title' => 'The Case for 3-Day Workweeks',
                'category' => 'productivity',
                'image_url' => 'https://images.unsplash.com/photo-1517244683847-7456b54b1747?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Compression creates focus, but only with ruthless scope.',
                'body' => 'When we compressed to three days, meetings vanished and decisions sped up. The trade-off: we had to cut 25% of planned scope and ship fewer features. Quality improved because every task needed a clear owner and a definition of done. Burnout dropped within a month.',
            ],
            [
                'title' => 'Sketching Interfaces on iPad vs Paper',
                'category' => 'design',
                'image_url' => 'https://images.unsplash.com/photo-1521310192548-6b6987cc72a1?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Digital for iterations, paper for discovery.',
                'body' => 'Paper wins for the first messy hour because it is impossible to obsess over alignment. iPad wins for iteration: copy, resize, and test flows without redrawing. I start on paper, snap a photo, and trace in Procreate to explore variants before moving to Figma.',
            ],
            [
                'title' => 'Why I Quit Multitasking With Two Monitors',
                'category' => 'productivity',
                'image_url' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df087?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Single-tasking beat my dual-setup for deep work.',
                'body' => 'I retired the second monitor and set my main display to full-screen apps with hotkeys. Context switching dropped, and so did idle browsing. When I need extra space for comparing docs, I open a floating window and close it when done. Focus feels easier without the constant visual noise.',
            ],
            [
                'title' => 'Cooking with Induction: My Power Bill Surprise',
                'category' => 'food',
                'image_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Faster boils, cooler kitchens, and lower usage than expected.',
                'body' => 'After switching to induction, I tracked power usage for a month. Boils were twice as fast as gas, the kitchen stayed cooler, and my bill barely moved. The only upgrade I needed was a flat-bottomed pan; everything else already worked.',
            ],
            [
                'title' => 'Noise-Cancelling Headphones Ranked for Focus',
                'category' => 'technology',
                'image_url' => 'https://images.unsplash.com/photo-1523475472560-0fa3f4b0d54d?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'ANC strength matters, but clamp force does too.',
                'body' => 'I tested four pairs across flights, cafes, and a noisy coworking floor. The best set balanced strong ANC with light clamp so I could wear them for six hours. Transparency modes that keep voices natural beat robot-filtered audio. Spare earpads are a must for year-two comfort.',
            ],
            [
                'title' => 'How to Host a Low-Stress Friendsgiving',
                'category' => 'food',
                'image_url' => 'https://images.unsplash.com/photo-1502945015378-0e284ca1a5be?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Divide the menu, stagger oven times, and set a cleanup squad.',
                'body' => 'I assign every guest one dish with a delivery window, leaving my oven free for the turkey and a single side. Drinks are self-serve with a big ice bucket. Cleanup is a scheduled 20-minute sprint after dessert with music blasting. The night ends with everyone still relaxed.',
            ],
            [
                'title' => 'Documenting Family Stories With Audio',
                'category' => 'culture',
                'image_url' => 'https://images.unsplash.com/photo-1504198453319-5ce911bafcde?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Skip scripts, use prompts and silence.',
                'body' => 'I record with a tiny lav mic and a phone app, using open prompts like tell me about the house you grew up in. Pauses invite details. I tag each clip with names, places, and years so future relatives can search. The best stories appear after the formal questions end.',
            ],
            [
                'title' => 'What I Learned Shooting Film for 100 Days',
                'category' => 'photography',
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=80',
                'excerpt' => 'Slowing down made composition deliberate.',
                'body' => 'With 36 frames per roll, every shot needed intention. I metered carefully, embraced grain, and stopped chimping. The discipline spilled into my digital work, with fewer throwaway shots, better framing, and a renewed love for natural light.',
            ],
        ];

        foreach ($posts as $index => $post) {
            Post::query()->create([
                'category_id' => $categories[$post['category']]->id,
                'user_id' => $author->id,
                'title' => $post['title'],
                'slug' => Str::slug($post['title']).'-seed-'.($index + 1),
                'image_url' => $post['image_url'],
                'excerpt' => $post['excerpt'],
                'body' => $post['body'],
                'published_at' => now()->subDays(max(0, 60 - $index)),
            ]);
        }
    }
}
