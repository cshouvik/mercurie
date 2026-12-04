<?php
declare(strict_types=1);

$site = site_config();
$partner = site_find_partner('rockettoons') ?? [];
$bonusRedirectUrl = (string) ($partner['bonus_redirect_url'] ?? 'https://jvz5.com/c/2943105/454025');

$extraHead = <<<'HTML'
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            },
            colors: {
              merc: {
                50: '#F5F3FF',
                500: '#4F46E5',
                600: '#4338CA',
                orange: '#F97316',
                violet: '#7C3AED',
                slatebg: '#FAFAFC',
              },
            },
            boxShadow: {
              glow: '0 24px 80px rgba(79, 70, 229, 0.18)',
            },
          },
        },
      };
    </script>
    <style>
      html { scroll-behavior: smooth; }
      body {
        font-family: 'Inter', sans-serif;
        background: #fafafc;
      }
      .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
      .glass {
        background: rgba(255, 255, 255, 0.72);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
      }
      .soft-card {
        background: linear-gradient(180deg, rgba(255,255,255,0.92), rgba(248,250,252,0.85));
        border: 1px solid rgba(226, 232, 240, 0.9);
      }
      .nav-link {
        position: relative;
        color: #475569;
        transition: color 0.2s ease;
      }
      .nav-link:hover { color: #0f172a; }
      .nav-link::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, #4f46e5, #7c3aed);
        transform: scaleX(0);
        transform-origin: center;
        transition: transform 0.2s ease;
      }
      .nav-link:hover::after { transform: scaleX(1); }
      .tab-panel { display: none; }
      .tab-panel.active {
        display: block;
        animation: fadeIn 0.25s ease;
      }
      @keyframes fadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
      }
      .material-symbols {
        font-family: 'Material Symbols Rounded';
        font-size: 18px;
        line-height: 1;
        vertical-align: middle;
      }
      .comparison-grid {
        background-image: linear-gradient(to right, rgba(148,163,184,0.2) 1px, transparent 1px),
          linear-gradient(to bottom, rgba(148,163,184,0.2) 1px, transparent 1px);
        background-size: 32px 32px;
      }
      .price-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
      }
      .price-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 55px rgba(15, 23, 42, 0.12);
      }
      .bonus-glow {
        background: radial-gradient(circle at top left, rgba(79, 70, 229, 0.28), transparent 30%),
          linear-gradient(135deg, rgba(15, 23, 42, 1), rgba(15, 23, 42, 0.96));
      }
      .floating-badge { box-shadow: 0 12px 30px rgba(79, 70, 229, 0.18); }
    </style>
HTML;

$pageMeta = [
    'title' => 'RocketToons AI | Animated Video Creator — Mercurie',
    'description' => 'Turn one sentence into a full cartoon episode with consistent characters, 40 AI lip-synced voices, and commercial rights under RocketToons AI.',
    'canonical' => $site['url'] . '/?page=rockettoons',
    'og_title' => 'RocketToons AI | Turn One Sentence Into a Full Cartoon Episode',
    'og_description' => 'Create Pixar-style 3D, Anime, and 2D animated videos with locked character consistency and commercial rights.',
    'include_twitter' => true,
    'fonts_url' => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap',
    'icon_fonts' => [
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,1,0',
    ],
    'stylesheets' => [],
    'body_class' => 'bg-[#FAFAFC] text-slate-900 antialiased',
    'extra_head' => $extraHead,
];

require SITE_ROOT . '/includes/head.php';
?>
    <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/80 backdrop-blur-xl">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-5">
          <a href="<?= e(site_url('/')) ?>" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-lg font-extrabold text-white shadow-lg shadow-indigo-500/20">
              M
            </div>
            <div class="font-display text-xl font-extrabold tracking-tight text-slate-900">Mercurie</div>
          </a>

          <nav class="hidden items-center gap-8 lg:flex">
            <a class="nav-link text-sm font-medium" href="#workflows">Workflows</a>
            <a class="nav-link text-sm font-medium" href="#styles">Styles</a>
            <a class="nav-link text-sm font-medium" href="#calculator">Savings Calculator</a>
            <!-- <a class="nav-link text-sm font-medium" href="#comparison">Comparison</a> -->
            <a class="nav-link text-sm font-medium" href="#pricing">Pricing</a>
            <a class="nav-link text-sm font-medium" href="#bonus">Free Bonus</a>
            <a class="nav-link text-sm font-medium" href="#faq">FAQ</a>
          </nav>

          <div class="hidden items-center gap-3 lg:flex">
            <a href="#pricing" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">Unlock RocketToons + Bonus</a>
          </div>

          <button id="mobile-menu-button" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 lg:hidden" aria-label="Toggle navigation">
            <span class="material-symbols">menu</span>
          </button>
        </div>

        <div id="mobile-menu" class="hidden border-t border-slate-200 pb-4 pt-3 lg:hidden">
          <div class="flex flex-col gap-3">
            <a class="nav-link text-sm font-medium" href="#workflows">Workflows</a>
            <a class="nav-link text-sm font-medium" href="#styles">Styles</a>
            <a class="nav-link text-sm font-medium" href="#calculator">Savings Calculator</a>
            <!-- <a class="nav-link text-sm font-medium" href="#comparison">Comparison</a> -->
            <a class="nav-link text-sm font-medium" href="#pricing">Pricing</a>
            <a class="nav-link text-sm font-medium" href="#bonus">Free Bonus</a>
            <a class="nav-link text-sm font-medium" href="#faq">FAQ</a>
            <a href="#pricing" class="mt-2 inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-3 text-sm font-semibold text-white">Unlock RocketToons + Bonus</a>
          </div>
        </div>
      </div>
    </header>

    <main>
      <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(79,70,229,0.12),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(249,115,22,0.12),_transparent_25%)]"></div>
        <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-16 sm:px-6 lg:px-8 lg:pb-20 lg:pt-20">
          <div class="grid items-center gap-12 lg:grid-cols-[1.15fr_0.85fr]">
            <div>
              <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold uppercase tracking-[0.12em] text-indigo-700">
                2026 AI Animation &amp; Short-Form Benchmark
              </div>

              <h1 class="font-display text-4xl font-extrabold leading-tight text-slate-900 sm:text-5xl lg:text-[4rem] lg:leading-[1.02] xl:text-[4.3rem]">
                Stop Paying $1,500+ Per Minute for Animation. Turn One Sentence Into a Full Cartoon Episode.
              </h1>

              <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                Create Pixar-style 3D, Anime, and 2D animated videos with locked character consistency, 40 AI lip-synced voices, and full commercial rights—no drawing, rigging, or timeline editing required.
              </p>

              <div class="mt-7 space-y-4">
                <div class="flex items-start gap-3">
                  <span class="material-symbols mt-0.5 text-indigo-600">check_circle</span>
                  <div><span class="font-semibold text-slate-900">True Character Consistency:</span> <span class="text-slate-600">Save characters and reuse the exact same cast across every scene and episode.</span></div>
                </div>
                <div class="flex items-start gap-3">
                  <span class="material-symbols mt-0.5 text-indigo-600">check_circle</span>
                  <div><span class="font-semibold text-slate-900">Photo-to-Cartoon Engine:</span> <span class="text-slate-600">Turn real people, mascots, or physical products into animated characters.</span></div>
                </div>
                <div class="flex items-start gap-3">
                  <span class="material-symbols mt-0.5 text-indigo-600">check_circle</span>
                  <div><span class="font-semibold text-slate-900">Commercial Rights Included:</span> <span class="text-slate-600">Export watermark-free HD MP4s in 16:9, 9:16, and 1:1 for YouTube, Reels, or client campaigns.</span></div>
                </div>
              </div>

              <div class="mt-8 flex flex-col gap-4 sm:flex-row">
                <a href="#pricing" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3.5 text-base font-semibold text-white shadow-glow transition hover:brightness-110">Get RocketToons ($37)</a>
                <a href="#bonus" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-base font-semibold text-slate-800 transition hover:border-indigo-300 hover:text-indigo-700">Claim 50 Free Toon Script Ideas</a>
              </div>

              <p class="mt-4 text-sm text-slate-500">30-Day Money-Back Guarantee • Instant Access to 50 Winning Toon Script Ideas</p>
            </div>

            <div class="relative">
              <div class="soft-card floating-badge rounded-[28px] p-4 shadow-glow">
                <div class="mb-4 flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-slate-800">Production Cost Benchmark</span>
                  </div>
                  <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-amber-700">1-Minute Episode</span>
                </div>

                <div class="space-y-4">
                  <div class="rounded-2xl border border-red-200 bg-red-50/80 p-4">
                    <div class="flex items-center justify-between gap-3">
                      <div>
                        <div class="text-sm font-semibold text-slate-800">Traditional Freelance Animator / Studio</div>
                        <div class="mt-1 text-xs font-medium uppercase tracking-[0.12em] text-red-600">Volatile</div>
                      </div>
                    </div>
                    <div class="mt-3 flex items-end justify-between">
                      <div class="text-2xl font-extrabold text-slate-900">$1,200 – $3,000</div>
                    </div>
                    <div class="mt-3 text-sm leading-6 text-slate-600">2–4 weeks turnaround, revision fees, voiceover &amp; music billed separately.</div>
                  </div>

                  <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4">
                    <div class="flex items-center justify-between gap-3">
                      <div>
                        <div class="text-sm font-semibold text-slate-800">RocketToons - Commercial</div>
                        <div class="mt-1 text-xs font-medium uppercase tracking-[0.12em] text-emerald-600">Front-End License</div>
                      </div>
                    </div>
                    <div class="mt-3 flex items-end justify-between">
                      <div class="text-2xl font-extrabold text-slate-900">$37</div>
                    </div>
                    <div class="mt-3 text-sm leading-6 text-slate-600">1,000 starting credits, 8 signature styles, lip-sync in 25 languages, and commercial license included.</div>
                  </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-600">
                  <span class="rounded-full border border-slate-200 bg-white px-2.5 py-1.5">8 Animation Styles</span>
                  <span class="rounded-full border border-slate-200 bg-white px-2.5 py-1.5">Commercial Rights Included</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="border-y border-slate-200 bg-white/80">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
          <div class="grid gap-6 md:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
              <div class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">8 Styles</div>
              <div class="mt-2 text-lg font-bold text-slate-900">Pixar 3D, Classic 2D, Anime, Ghibli-inspired, Claymation, Comic, Storybook &amp; Preschool</div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
              <div class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">40 Voices / 25 Languages</div>
              <div class="mt-2 text-lg font-bold text-slate-900">Built-in AI dialogue, lip-syncing, soundtracks, and auto-captions</div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5">
              <div class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">100%</div>
              <div class="mt-2 text-lg font-bold text-slate-900">Commercial usage rights included from the $37 front-end license</div>
            </div>
          </div>
        </div>
      </section>

      <section id="demo-overview" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div style="position: relative; padding-bottom: 56.25%; height: 0;"><iframe src="https://www.loom.com/embed/74f8ec09847744569a9a9324ccfff8a6" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></iframe></div>
      </section>

      <section id="workflows" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-700">Built for creators, marketers, and agencies</p>
          <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Select Your Creator Workflow</h2>
        </div>

        <div class="mt-10 flex flex-wrap justify-center gap-3">
          <button class="workflow-tab active rounded-full border border-indigo-200 bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md" data-tab="tab-1">Faceless YouTube &amp; Shorts</button>
          <button class="workflow-tab rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700" data-tab="tab-2">Brand &amp; Local Business Ads</button>
          <button class="workflow-tab rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700" data-tab="tab-3">Agencies &amp; Client Studios</button>
        </div>

        <div class="mt-10">
          <div id="tab-1" class="tab-panel active">
            <div class="grid gap-5 md:grid-cols-3">
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-sm font-bold text-indigo-700">01</div>
                <div class="text-xl font-bold text-slate-900">Enter a 1-sentence story idea</div>
                <p class="mt-3 text-slate-600">or choose from 11 story formats &amp; 88 built-in ideas</p>
              </div>
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-sm font-bold text-violet-700">02</div>
                <div class="text-xl font-bold text-slate-900">Lock your recurring cast</div>
                <p class="mt-3 text-slate-600">keep the same hero across a 30-episode series</p>
              </div>
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 text-sm font-bold text-orange-700">03</div>
                <div class="text-xl font-bold text-slate-900">Export in 16:9 &amp; 9:16</div>
                <p class="mt-3 text-slate-600">publish full episodes + vertical Shorts/Reels without watermarks</p>
              </div>
            </div>
            <div class="mt-6 rounded-2xl border border-indigo-100 bg-indigo-50 p-5 text-center text-slate-700"><span class="font-semibold text-slate-900">Series retention advantage:</span> Consistent characters build recognizable IP faster than generic stock-footage videos.</div>
          </div>

          <div id="tab-2" class="tab-panel">
            <div class="grid gap-5 md:grid-cols-3">
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-sm font-bold text-indigo-700">01</div>
                <div class="text-xl font-bold text-slate-900">Upload a store, founder, or product photo</div>
                <p class="mt-3 text-slate-600">convert real-world assets into cartoon mascots</p>
              </div>
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-sm font-bold text-violet-700">02</div>
                <div class="text-xl font-bold text-slate-900">Generate hook-driven ad dialogue</div>
                <p class="mt-3 text-slate-600">edit individual lines without re-rendering the entire scene</p>
              </div>
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 text-sm font-bold text-orange-700">03</div>
                <div class="text-xl font-bold text-slate-900">Deploy across Meta, TikTok &amp; YouTube Ads</div>
                <p class="mt-3 text-slate-600">1:1 square and 9:16 vertical ad creatives ready in minutes</p>
              </div>
            </div>
            <div class="mt-6 rounded-2xl border border-amber-100 bg-amber-50 p-5 text-center text-slate-700"><span class="font-semibold text-slate-900">Pattern-interrupt CTR:</span> Animated mascot ads cut scroll fatigue in crowded local and e-commerce feeds.</div>
          </div>

          <div id="tab-3" class="tab-panel">
            <div class="grid gap-5 md:grid-cols-3">
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-sm font-bold text-indigo-700">01</div>
                <div class="text-xl font-bold text-slate-900">Pick client niche &amp; visual style</div>
                <p class="mt-3 text-slate-600">children's storybooks, explainers, comedy skits, or educational series</p>
              </div>
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-100 text-sm font-bold text-violet-700">02</div>
                <div class="text-xl font-bold text-slate-900">Direct camera angles &amp; sound</div>
                <p class="mt-3 text-slate-600">control shot framing, actions, SFX, and pacing</p>
              </div>
              <div class="soft-card rounded-3xl p-6">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-orange-100 text-sm font-bold text-orange-700">03</div>
                <div class="text-xl font-bold text-slate-900">Deliver &amp; bill $300–$1,500/video</div>
                <p class="mt-3 text-slate-600">full commercial rights let you sell finished MP4s to clients and keep 100% profit</p>
              </div>
            </div>
            <div class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 p-5 text-center text-slate-700"><span class="font-semibold text-slate-900">Agency margin engine:</span> Produce custom cartoon deliverables in-house without outsourcing to $100/hr animators.</div>
          </div>
        </div>
      </section>

      <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="mx-auto max-w-3xl text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-700">Core studio capabilities</p>
            <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Everything you need to ship cartoon content faster</h2>
          </div>

          <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            <div class="soft-card rounded-3xl p-6">
              <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600"><span class="material-symbols">auto_awesome</span></div>
              <div class="text-xl font-bold text-slate-900">1-Prompt Screenplay &amp; Storyboard</div>
              <p class="mt-3 text-slate-600">Turn a single sentence or pasted script into scene-by-scene animated episodes.</p>
            </div>
            <div class="soft-card rounded-3xl p-6">
              <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600"><span class="material-symbols">face_6</span></div>
              <div class="text-xl font-bold text-slate-900">Consistent Character Lock</div>
              <p class="mt-3 text-slate-600">Save your cast so protagonists look identical from scene one to episode ten.</p>
            </div>
            <div class="soft-card rounded-3xl p-6">
              <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-100 text-violet-600"><span class="material-symbols">record_voice_over</span></div>
              <div class="text-xl font-bold text-slate-900">40 Voices + 25-Language Lip-Sync</div>
              <p class="mt-3 text-slate-600">Characters talk, sing, and animate with line-by-line dialogue editing.</p>
            </div>
            <div class="soft-card rounded-3xl p-6">
              <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-100 text-orange-600"><span class="material-symbols">image</span></div>
              <div class="text-xl font-bold text-slate-900">Photo-to-Cartoon Conversion</div>
              <p class="mt-3 text-slate-600">Bring real people, pets, storefronts, or products directly into animated worlds.</p>
            </div>
            <div class="soft-card rounded-3xl p-6">
              <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-orange-100 text-orange-600"><span class="material-symbols">videocam</span></div>
              <div class="text-xl font-bold text-slate-900">Shot Direction &amp; Soundtrack</div>
              <p class="mt-3 text-slate-600">Control camera angles, character actions, background music, and automatic captions.</p>
            </div>
            <div class="soft-card rounded-3xl p-6">
              <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600"><span class="material-symbols">download</span></div>
              <div class="text-xl font-bold text-slate-900">Multi-Ratio HD Export</div>
              <p class="mt-3 text-slate-600">Export clean 16:9, 9:16, and 1:1 MP4s ready for YouTube, TikTok, Reels, and client delivery.</p>
            </div>
          </div>
        </div>
      </section>

      <section id="styles" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-700">8 signature visual styles</p>
          <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Pick the look that matches your brand</h2>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
          <div class="soft-card rounded-3xl p-5"><span class="inline-flex rounded-full bg-indigo-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-indigo-700">Pixar 3D</span><div class="mt-4 text-lg font-bold text-slate-900">Family stories, brand mascots, high-retention YouTube</div></div>
          <div class="soft-card rounded-3xl p-5"><span class="inline-flex rounded-full bg-sky-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-sky-700">Classic 2D</span><div class="mt-4 text-lg font-bold text-slate-900">Explainers, comedy skits, Saturday-morning nostalgia</div></div>
          <div class="soft-card rounded-3xl p-5"><span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-emerald-700">Preschool 2D</span><div class="mt-4 text-lg font-bold text-slate-900">Kids education, nursery rhymes, bedtime stories</div></div>
          <div class="soft-card rounded-3xl p-5"><span class="inline-flex rounded-full bg-pink-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-pink-700">Storybook</span><div class="mt-4 text-lg font-bold text-slate-900">Narrated fables, KDP/children's book trailers</div></div>
          <div class="soft-card rounded-3xl p-5"><span class="inline-flex rounded-full bg-violet-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-violet-700">Ghibli-Inspired</span><div class="mt-4 text-lg font-bold text-slate-900">Atmospheric fantasy, calming storytelling</div></div>
          <div class="soft-card rounded-3xl p-5"><span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-red-700">Action Anime</span><div class="mt-4 text-lg font-bold text-slate-900">High-energy hooks, gaming, dramatic shorts</div></div>
          <div class="soft-card rounded-3xl p-5"><span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-amber-700">Comic Book</span><div class="mt-4 text-lg font-bold text-slate-900">Punchy ad creatives, bold product intros</div></div>
          <div class="soft-card rounded-3xl p-5"><span class="inline-flex rounded-full bg-slate-200 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-700">Claymation</span><div class="mt-4 text-lg font-bold text-slate-900">Handcrafted stop-motion look that stops the scroll</div></div>
        </div>
      </section>

      <section id="calculator" class="bg-slate-900 py-20 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
              <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-200">Savings calculator</p>
              <h2 class="font-display mt-4 text-3xl font-extrabold text-white sm:text-4xl">See what you save with RocketToons</h2>
              <div class="mt-8 space-y-8">
                <div>
                  <div class="mb-2 flex items-center justify-between text-sm text-slate-300"><label for="video-count">Animated videos needed per month</label><span id="video-count-label" class="font-semibold text-white">4</span></div>
                  <input id="video-count" type="range" min="1" max="30" value="4" class="h-2.5 w-full cursor-pointer appearance-none rounded-full bg-slate-700 accent-indigo-500" />
                </div>
                <div>
                  <div class="mb-2 flex items-center justify-between text-sm text-slate-300"><label for="quote-value">Average freelancer / agency quote per video</label><span id="quote-value-label" class="font-semibold text-white">$500</span></div>
                  <input id="quote-value" type="range" min="150" max="2000" step="10" value="500" class="h-2.5 w-full cursor-pointer appearance-none rounded-full bg-slate-700 accent-indigo-500" />
                </div>
              </div>
            </div>

            <div class="rounded-[30px] border border-slate-700 bg-slate-800/80 p-6 shadow-2xl shadow-purple-950/20">
              <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-700 bg-slate-900/60 p-4"><div class="text-sm text-slate-400">Estimated Freelance Cost / Month</div><div id="freelance-total" class="mt-2 text-3xl font-extrabold text-white">$2,000</div></div>
                <div class="rounded-2xl border border-emerald-700 bg-emerald-500/10 p-4"><div class="text-sm text-emerald-200">RocketToons - Commercial Entry Price</div><div class="mt-2 text-3xl font-extrabold text-white">$37</div></div>
                <div class="rounded-2xl border border-indigo-700 bg-indigo-500/10 p-4 sm:col-span-2"><div class="text-sm text-indigo-200">Estimated First-Month Savings</div><div id="savings-total" class="mt-2 text-3xl font-extrabold text-white">$1,963.00</div></div>
              </div>
              <div class="mt-6 rounded-2xl border border-slate-700 bg-slate-900/60 p-4 text-sm leading-7 text-slate-300"><span class="font-semibold text-white">Production Speed:</span> Minutes instead of 2–3 weeks per episode</div>
            </div>
          </div>
        </div>
      </section>

      <!-- <section id="comparison" class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 display-none">
        <div class="mx-auto max-w-3xl text-center">
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-700">Comparison</p>
          <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Why RocketToons beats traditional animation</h2>
        </div>

        <div class="comparison-grid mt-10 overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-lg shadow-slate-200/50">
          <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_1fr_1fr_1fr]">
            <div class="border-b border-r border-slate-200 bg-slate-50 p-5 font-semibold text-slate-800">Capability</div>
            <div class="border-b border-r border-slate-200 bg-indigo-600 p-5 font-bold text-white">RocketToons - Commercial ($37)</div>
            <div class="border-b border-r border-slate-200 bg-slate-50 p-5 font-semibold text-slate-800">Traditional Animation Studio</div>
            <div class="border-b border-slate-200 bg-slate-50 p-5 font-semibold text-slate-800">Generic AI Video Generators</div>

            <div class="border-b border-r border-slate-200 p-5 text-slate-700">Character consistency across scenes</div>
            <div class="border-b border-r border-slate-200 bg-indigo-50 p-5 text-center font-semibold text-indigo-700">Yes</div>
            <div class="border-b border-r border-slate-200 p-5 text-center text-slate-700">Inconsistent</div>
            <div class="border-b p-5 text-center text-slate-700">Limited</div>

            <div class="border-b border-r border-slate-200 p-5 text-slate-700">Lip-synced voices &amp; built-in music</div>
            <div class="border-b border-r border-slate-200 bg-indigo-50 p-5 text-center font-semibold text-indigo-700">Included</div>
            <div class="border-b border-r border-slate-200 p-5 text-center text-slate-700">Extra cost</div>
            <div class="border-b p-5 text-center text-slate-700">Often missing</div>

            <div class="border-b border-r border-slate-200 p-5 text-slate-700">Photo-to-cartoon mascot support</div>
            <div class="border-b border-r border-slate-200 bg-indigo-50 p-5 text-center font-semibold text-indigo-700">Yes</div>
            <div class="border-b border-r border-slate-200 p-5 text-center text-slate-700">Manual work</div>
            <div class="border-b p-5 text-center text-slate-700">Basic</div>

            <div class="border-b border-r border-slate-200 p-5 text-slate-700">8 dedicated cartoon styles</div>
            <div class="border-b border-r border-slate-200 bg-indigo-50 p-5 text-center font-semibold text-indigo-700">Included</div>
            <div class="border-b border-r border-slate-200 p-5 text-center text-slate-700">Custom pricing</div>
            <div class="border-b p-5 text-center text-slate-700">Limited</div>

            <div class="border-b border-r border-slate-200 p-5 text-slate-700">Commercial license included</div>
            <div class="border-b border-r border-slate-200 bg-indigo-50 p-5 text-center font-semibold text-indigo-700">Yes</div>
            <div class="border-b border-r border-slate-200 p-5 text-center text-slate-700">Usually extra</div>
            <div class="border-b p-5 text-center text-slate-700">Not always</div>

            <div class="border-r border-slate-200 p-5 text-slate-700">Entry cost</div>
            <div class="border-r border-slate-200 bg-indigo-50 p-5 text-center font-extrabold text-indigo-700">$37</div>
            <div class="border-r border-slate-200 p-5 text-center text-slate-700">Per-video fees</div>
            <div class="p-5 text-center text-slate-700">Heavy monthly subscriptions</div>
          </div>
        </div>
      </section> -->

      <section id="demo-video" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl py-10 text-center">
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-700">Demo Video</p>
          <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">What we offer</h2>
        </div>
        <div style="position:relative;padding-top:56.25%;"><iframe src="https://player.mediadelivery.net/embed/792787/52c54441-a817-44e3-b89b-124a232234e2?autoplay=false&amp;loop=false&amp;muted=false&amp;preload=true&amp;responsive=true" loading="lazy" style="border:0;position:absolute;top:0;height:100%;width:100%;" allow="accelerometer;gyroscope;autoplay;encrypted-media;picture-in-picture;fullscreen;" allowfullscreen="true"></iframe></div>
      </section>

      <section id="pricing" class="bg-slate-50 py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
          <div class="mx-auto max-w-3xl text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-700">Pricing</p>
            <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Choose your RocketToons plan</h2>
            <p class="mt-3 text-base text-slate-600">Start with the core Commercial studio or unlock all 6 products, bundle-only upgrades, and 6,000 credits in one payment.</p>
          </div>

          <div class="mt-12 grid items-stretch gap-8 lg:grid-cols-2">
            <div class="price-card flex flex-col rounded-[28px] border border-slate-200 bg-white p-7 shadow-sm sm:p-8">
              <div class="flex items-center justify-between gap-3">
                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.12em] text-slate-700">Front-End License</span>
                <span class="text-xs font-semibold text-emerald-700">Commercial Rights Included</span>
              </div>

              <h3 class="font-display mt-4 text-2xl font-extrabold tracking-tight text-slate-900">RocketToons — Commercial</h3>
              <p class="mt-2 text-sm leading-6 text-slate-600">Complete AI cartoon studio to turn a single prompt or script into voiced, watermark-free films for your channels or clients.</p>

              <div class="mt-6 flex items-baseline gap-2 border-b border-slate-100 pb-6">
                <span class="text-[2.75rem] font-extrabold leading-none tracking-[-0.05em] text-slate-900">$37</span>
                <span class="text-sm font-medium text-slate-500">one-time payment</span>
              </div>

              <ul class="mt-6 flex-1 space-y-3 text-sm text-slate-700">
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>1,000 credits</strong> · up to 50 films (up to 3 min each) &amp; 60-day cloud storage</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Single-prompt films:</strong> AI screenplay builder with 11 story formats, 88 ideas &amp; 26 occasion presets</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>100% character consistency:</strong> custom cast, locations &amp; props placed via <code>@</code>-mentions</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Photo-to-cartoon engine:</strong> turn real people, mascots, or products into animated characters</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>8 visual styles:</strong> Pixar 3D, Classic 2D, Ghibli-inspired, Anime, Claymation, Comic, Storybook &amp; Preschool</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Storyboard &amp; take control:</strong> approve stills + voiced animatic first; keep 6 takes per shot &amp; edit single dialogue lines</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>40 AI voices · 54 languages:</strong> lip-syncing, 38 music tracks, 9 transitions &amp; 2 caption styles</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Multi-ratio HD MP4 exports:</strong> 16:9, 9:16 &amp; 1:1 (no watermarks), 1-click social posting &amp; private client watch pages</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Commercial License included:</strong> create &amp; sell videos to clients or monetize channels</span></li>
              </ul>

              <div class="mt-8">
                <a href="<?= e(site_url('/go.php?page=rockettoons&product=rockettoons-commercial-37')) ?>" rel="noopener noreferrer" class="inline-flex w-full items-center justify-center rounded-xl border border-indigo-600 bg-white px-5 py-3.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50">Get RocketToons Commercial ($37)</a>
                <p class="mt-3 text-center text-xs text-slate-500">Backed by a 30-day money-back guarantee via JVZoo</p>
              </div>
            </div>

            <div class="price-card highlighted relative flex flex-col rounded-[28px] border-2 border-indigo-500 bg-gradient-to-b from-indigo-50/80 via-white to-white p-7 shadow-xl shadow-indigo-500/10 sm:p-8">
              <div class="flex items-center justify-between gap-3">
                <span class="inline-flex rounded-full bg-indigo-600 px-3 py-1 text-xs font-bold uppercase tracking-[0.12em] text-white">Best Value · All 6 Products</span>
                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">Coupon: TOON50 ($50 off)</span>
              </div>

              <h3 class="font-display mt-4 text-2xl font-extrabold tracking-tight text-slate-900">RocketToons — Complete Bundle</h3>
              <p class="mt-2 text-sm leading-6 text-slate-600">Every upgrade, bundle-only perks, and 6,000 credits in one payment—Commercial + Elite + Pro + Studio + AI Agent + Reseller.</p>

              <div class="mt-6 flex flex-wrap items-baseline gap-3 border-b border-indigo-100 pb-6">
                <span class="text-[2.75rem] font-extrabold leading-none tracking-[-0.05em] text-slate-900">$347</span>
                <span class="text-sm font-medium text-slate-500">one-time payment · no monthly fees</span>
              </div>

              <ul class="mt-6 flex-1 space-y-3 text-sm text-slate-700">
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Part 1 — Commercial (Front End):</strong> Full core cartoon studio, 8 styles, 40 voices, 54 languages &amp; Commercial License</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Part 2 — Elite Upgrade:</strong> Unlimited films (no 50-film cap), 15-minute movies, multi-channel content calendar, batch social scheduler &amp; AI captions/hashtags</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Part 3 — Pro Upgrade:</strong> Pro Video &amp; Image Engines, 14 total cinematic styles, 30 Pro voice actors + Voiceover Studio, multi-track timeline editor, 1080p HD codec exports &amp; VIP priority rendering</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Part 4 — Studio Upgrade:</strong> Instant 1-sentence clips (no storyboard needed), photo-to-video ads, clip extend &amp; shot chaining, 7 directed camera styles &amp; reaction/B-roll clips</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Part 5 — AI Agent (MCP):</strong> Write scripts, design cast, edit storyboards, render &amp; schedule directly inside ChatGPT, Claude &amp; MCP-ready agents</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-indigo-600">check_circle</span><span><strong>Part 6 — Reseller License:</strong> Create &amp; sell up to 25 client accounts from a Reseller dashboard and keep 100% of profits</span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-emerald-600">stars</span><span><strong>Bundle-Only Perks:</strong> <strong>6,000 total credits</strong> (double credits), <strong>12-month Founders' Pass</strong> (all new styles/voices/models free), <strong>Permanent cloud storage + 10 team seats</strong></span></li>
                <li class="flex items-start gap-2.5"><span class="material-symbols mt-0.5 text-emerald-600">redeem</span><span><strong>Included Launch Bonuses:</strong> Kids Channel Starter Pack, Bible Story Script Vault &amp; Viral Shorts Prompt Library</span></li>
              </ul>

              <div class="mt-8">
                <a href="<?= e(site_url('/go.php?page=rockettoons&product=rockettoons-complete-bundle-347')) ?>" rel="noopener noreferrer" class="inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">Get Complete RocketToons Bundle ($347)</a>
                <p class="mt-3 text-center text-xs text-slate-500">One-time payment · 30-day money-back guarantee via JVZoo</p>
              </div>
            </div>
          </div>

          <p class="mt-8 text-center text-sm text-slate-500">Prices shown reflect current launch pricing (apply coupon <code class="rounded bg-slate-200 px-1.5 py-0.5 font-mono text-xs text-slate-800">TOON50</code> on the Bundle checkout if active). After purchasing through either link above, submit your email in the Bonus Vault below to unlock your 50 Winning Toon Script Ideas.</p>
        </div>
      </section>

      <section id="bonus" class="py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
          <div class="bonus-glow overflow-hidden rounded-[32px] border border-slate-700 p-6 text-white shadow-2xl shadow-indigo-950/20 sm:p-8 lg:p-10">
            <div class="grid gap-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
              <div>
                <div class="inline-flex items-center rounded-full border border-indigo-500/50 bg-indigo-500/10 px-3 py-2 text-xs font-bold uppercase tracking-[0.14em] text-indigo-200">FREE MERCURIE EXCLUSIVE BONUS ($197 VALUE)</div>
                <h2 class="font-display mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Unlock "50 Winning Toon Script Ideas" — Free Upon Email Submission</h2>
                <p class="mt-4 max-w-xl text-base leading-7 text-slate-200">Never stare at a blank prompt box again. Enter your email to get instant access to 50 proven cartoon concepts engineered for YouTube Shorts, kids' series, viral brand ads, and client pitches—formatted to paste straight into RocketToons.</p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                  <div class="rounded-2xl border border-slate-700 bg-slate-900/50 p-4"><div class="text-sm font-semibold text-indigo-200">15 Viral Shorts &amp; Reels Hooks</div><p class="mt-2 text-sm text-slate-300">3-second pattern-interrupt openings &amp; punchlines</p></div>
                  <div class="rounded-2xl border border-slate-700 bg-slate-900/50 p-4"><div class="text-sm font-semibold text-indigo-200">12 Kids &amp; Bedtime Story Frameworks</div><p class="mt-2 text-sm text-slate-300">Moral tales, animal adventures &amp; recurring-cast series</p></div>
                  <div class="rounded-2xl border border-slate-700 bg-slate-900/50 p-4"><div class="text-sm font-semibold text-indigo-200">13 Local Business &amp; SaaS Ad Scripts</div><p class="mt-2 text-sm text-slate-300">Mascot-led promos for cafés, fitness, real estate &amp; apps</p></div>
                  <div class="rounded-2xl border border-slate-700 bg-slate-900/50 p-4"><div class="text-sm font-semibold text-indigo-200">10 Educational &amp; Explainer Storyboards</div><p class="mt-2 text-sm text-slate-300">Complex topics simplified into memorable 60-second cartoons</p></div>
                </div>
              </div>

              <div class="rounded-[28px] border border-slate-700 bg-white/5 p-5 backdrop-blur-sm">
                <div id="bonus-form-panel">
                  <form
                    id="bonus-form"
                    action="<?= e(site_url('/admin/submit.php')) ?>"
                    method="post"
                    class="space-y-4"
                    data-mercurie-form
                    data-success-mode="drawer"
                    data-panel-selector="#bonus-form-panel"
                    data-success-selector="#bonus-success"
                    data-error-selector="#bonus-form-error"
                    data-prefer-first-name="true"
                    data-loading-text="Sending..."
                    data-redirect-url="<?= e($bonusRedirectUrl) ?>"
                    data-redirect-product="RocketToons Complete Bundle"
                  >
                    <input type="text" name="website_hp" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;pointer-events:none;" />
                    <input type="hidden" name="name" value="Mercurie RocketToons Bonus" />
                    <input type="hidden" name="category" value="referral_lead" />
                    <input type="hidden" name="request_type" value="rockettoons_bonus_unlock" />
                    <input type="hidden" name="source" value="mercurie_rockettoons_bonus" />

                    <div class="grid gap-4 sm:grid-cols-2">
                      <div>
                        <label for="first-name" class="mb-2 block text-sm font-medium text-slate-200">First Name</label>
                        <input id="first-name" name="first_name" type="text" placeholder="Your first name" class="w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-3 text-white placeholder:text-slate-400 focus:border-indigo-400 focus:outline-none" />
                      </div>
                      <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Work / Creator Email</label>
                        <input id="email" name="email" type="email" required placeholder="you@example.com" class="w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-3 text-white placeholder:text-slate-400 focus:border-indigo-400 focus:outline-none" />
                      </div>
                    </div>

                    <div>
                      <label for="receipt" class="mb-2 block text-sm font-medium text-slate-200">Order Receipt # (Optional)</label>
                      <input id="receipt" name="receipt" type="text" placeholder="Optional order receipt #" class="w-full rounded-xl border border-slate-600 bg-slate-900/60 px-4 py-3 text-white placeholder:text-slate-400 focus:border-indigo-400 focus:outline-none" />
                    </div>

                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition hover:brightness-110">Send Me the 50 Toon Script Ideas</button>
                    <div id="bonus-form-error" class="hidden rounded-xl border border-red-400/60 bg-red-500/10 px-3 py-2 text-sm text-red-200"></div>
                  </form>
                </div>

                <div id="bonus-success" class="hidden">
                  <div class="rounded-2xl border border-emerald-500/50 bg-emerald-500/10 p-4 text-sm text-emerald-100"><span class="font-bold">Success!</span> Your "50 Winning Toon Script Ideas" pack has been sent &amp; unlocked.</div>
                  <div class="mt-5 rounded-2xl border border-slate-700 bg-slate-900/60 p-4">
                    <div class="mb-3 text-sm font-semibold text-white">Live Preview Drawer</div>
                    <div class="space-y-3">
                      <div class="rounded-xl border border-slate-700 bg-slate-800 p-3 text-sm text-slate-200">
                        <div class="flex items-center justify-between gap-3">
                          <div class="font-medium text-white">Sample Prompt 01</div>
                          <button class="copy-prompt rounded-lg border border-slate-600 bg-slate-700 px-2 py-1 text-[11px] font-semibold text-slate-100" data-copy="A shy fox opens a bakery in a magical forest and learns to build a loyal community through kindness and creative desserts.">Copy Prompt</button>
                        </div>
                        <p class="mt-2 text-slate-300">A shy fox opens a bakery in a magical forest and learns to build a loyal community through kindness and creative desserts.</p>
                      </div>
                      <div class="rounded-xl border border-slate-700 bg-slate-800 p-3 text-sm text-slate-200">
                        <div class="flex items-center justify-between gap-3">
                          <div class="font-medium text-white">Sample Prompt 02</div>
                          <button class="copy-prompt rounded-lg border border-slate-600 bg-slate-700 px-2 py-1 text-[11px] font-semibold text-slate-100" data-copy="A young inventor builds a flying bicycle to help a small town save its old library by turning stories into glowing nighttime lanterns.">Copy Prompt</button>
                        </div>
                        <p class="mt-2 text-slate-300">A young inventor builds a flying bicycle to help a small town save its old library by turning stories into glowing nighttime lanterns.</p>
                      </div>
                      <div class="rounded-xl border border-slate-700 bg-slate-800 p-3 text-sm text-slate-200">
                        <div class="flex items-center justify-between gap-3">
                          <div class="font-medium text-white">Sample Prompt 03</div>
                          <button class="copy-prompt rounded-lg border border-slate-600 bg-slate-700 px-2 py-1 text-[11px] font-semibold text-slate-100" data-copy="A local coffee shop mascot gains magical powers after a thunderstorm and turns every customer interaction into a viral cartoon challenge.">Copy Prompt</button>
                        </div>
                        <p class="mt-2 text-slate-300">A local coffee shop mascot gains magical powers after a thunderstorm and turns every customer interaction into a viral cartoon challenge.</p>
                      </div>
                    </div>

                    <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                      <a href="<?= e(site_url('/go.php?page=rockettoons&product=rockettoons-commercial-37')) ?>" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-xl border border-indigo-500/50 bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">Continue to RocketToons ($37)</a>
                      <a href="#pricing" class="inline-flex items-center justify-center rounded-xl border border-slate-600 bg-slate-800 px-4 py-3 text-sm font-semibold text-white transition hover:border-slate-500">Compare All Plans</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="faq" class="mx-auto max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
          <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-700">FAQ</p>
          <h2 class="font-display mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Everything you need to know before you launch</h2>
        </div>

        <div class="mt-10 space-y-4">
          <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm faq-item">
            <button class="faq-question flex w-full items-center justify-between gap-3 text-left text-lg font-semibold text-slate-900" type="button">Do I need animation, drawing, or video editing skills?<span class="material-symbols text-slate-500">expand_more</span></button>
            <div class="faq-answer mt-4 hidden text-slate-600">No. RocketToons is designed for non-designers and creators who want to turn a single prompt or idea into animated video content without drawing, rigging, or editing timelines manually.</div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm faq-item">
            <button class="faq-question flex w-full items-center justify-between gap-3 text-left text-lg font-semibold text-slate-900" type="button">How does character consistency work across episodes?<span class="material-symbols text-slate-500">expand_more</span></button>
            <div class="faq-answer mt-4 hidden text-slate-600">You lock your cast once and reuse the same hero, style, and visual identity across every scene and later episode so the story feels connected and recognizable.</div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm faq-item">
            <button class="faq-question flex w-full items-center justify-between gap-3 text-left text-lg font-semibold text-slate-900" type="button">How do I receive the 50 Winning Toon Script Ideas bonus?<span class="material-symbols text-slate-500">expand_more</span></button>
            <div class="faq-answer mt-4 hidden text-slate-600">Submit your email in the bonus vault above and the script pack unlocks instantly in the confirmation state. You can also copy sample prompts directly or download the full pack when available.</div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm faq-item">
            <button class="faq-question flex w-full items-center justify-between gap-3 text-left text-lg font-semibold text-slate-900" type="button">Which RocketToons option should I start with?<span class="material-symbols text-slate-500">expand_more</span></button>
            <div class="faq-answer mt-4 hidden text-slate-600">The RocketToons - Commercial plan at $37 is the best front-end option for most creators. If you want unlimited films, 1080p Pro rendering, Studio clips, AI Agent control, Reseller rights, and 6,000 credits, choose the Complete Bundle plan ($347).</div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm faq-item">
            <button class="faq-question flex w-full items-center justify-between gap-3 text-left text-lg font-semibold text-slate-900" type="button">Does it include a Commercial License and refund guarantee?<span class="material-symbols text-slate-500">expand_more</span></button>
            <div class="faq-answer mt-4 hidden text-slate-600">Yes. Commercial rights are included with the front-end license, and the standard 30-day money-back guarantee applies through JVZoo for eligible purchases.</div>
          </div>
        </div>
      </section>

      <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="rounded-[30px] border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/50">
          <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-700">Start now</p>
              <h2 class="font-display mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Launch RocketToons - Commercial ($37) and unlock your bonus.</h2>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
              <a href="#pricing" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3.5 text-sm font-semibold text-white shadow-glow transition hover:brightness-110">Get RocketToons</a>
              <a href="#bonus" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-semibold text-slate-800 transition hover:border-indigo-300 hover:text-indigo-700">Claim Bonus</a>
            </div>
          </div>
        </div>
      </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
      <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
          <a href="<?= e(site_url('/')) ?>" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-600 text-lg font-extrabold text-white">M</div>
            <div class="font-display text-xl font-extrabold text-slate-900">Mercurie</div>
          </a>

          <div class="flex flex-wrap items-center gap-5 text-sm text-slate-600">
            <a href="#workflows" class="hover:text-slate-900">Workflows</a>
            <a href="#styles" class="hover:text-slate-900">Styles</a>
            <a href="#calculator" class="hover:text-slate-900">Calculator</a>
            <a href="#pricing" class="hover:text-slate-900">Pricing</a>
            <a href="#faq" class="hover:text-slate-900">FAQ</a>
            <a href="<?= e(site_page_url('privacy-policy')) ?>" class="hover:text-slate-900">Privacy Policy</a>
            <a href="<?= e(site_page_url('terms')) ?>" class="hover:text-slate-900">Terms</a>
            <a href="mailto:<?= e($site['email']) ?>" class="hover:text-slate-900"><?= e($site['email']) ?></a>
          </div>
        </div>

        <div class="mt-6 space-y-2 border-t border-slate-200 pt-6 text-sm text-slate-500">
          <p>Affiliate Disclosure: Mercurie (operated by <?= e($site['operator']) ?>, <?= e($site['location']) ?>) may earn a commission if readers purchase through links on this page at no extra cost to the buyer.</p>
          <p>Results Disclaimer: Cost savings calculators and agency billing examples ($300–$1,500/video) are illustrative only and depend on client demand, service scope, and execution. Contact: <a href="mailto:<?= e($site['email']) ?>" class="underline hover:text-slate-700"><?= e($site['email']) ?></a>.</p>
        </div>
      </div>
    </footer>
<?php
$footerConfig = [
    'default' => false,
    'scripts' => ['assets/js/rockettoons.js'],
];
require SITE_ROOT . '/includes/footer.php';
