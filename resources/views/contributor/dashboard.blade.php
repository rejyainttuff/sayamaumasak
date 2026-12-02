<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Saya | Contributor Bali Culinary</title>
    <link rel="icon" type="image/png" href="{{ asset('Assets/images/baliculinarylogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/css/recipes.css') }}?v={{ filemtime(public_path('Assets/css/recipes.css')) }}">
</head>

<body class="recipe-page">
    <div class="admin-shell">
        {{-- Mobile Capsule Trigger for Contributor Dashboard --}}
        <div class="mobile-dash-capsule-bar">
            <button type="button" class="mobile-dash-capsule-btn" data-drawer-open="contributor-mobile-sidebar" aria-expanded="false">
                <img src="{{ asset('Assets/images/baliculinarylogo.png') }}" alt="" width="24" height="24" class="capsule-mini-logo">
                <span>Menu Dasbor</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <line x1="4" y1="7" x2="20" y2="7" />
                    <line x1="4" y1="12" x2="20" y2="12" />
                    <line x1="4" y1="17" x2="20" y2="17" />
                </svg>
            </button>
            <a href="{{ route('home') }}" class="pill-tag">Beranda</a>
        </div>

        <div class="mobile-drawer-backdrop" data-drawer-backdrop="contributor-mobile-sidebar"></div>

        {{-- Dedicated Contributor Sidebar (strictly Contributor-only navigation, no Helper/Admin links) --}}
        <aside class="admin-sidebar" id="contributor-mobile-sidebar" data-mobile-drawer>
            <div class="mobile-drawer-head">
                <a href="{{ route('contributor.dashboard') }}" class="bali-brand brand-with-logo" title="Kembali ke Dasbor Saya">
                    <img src="{{ asset('Assets/images/baliculinarylogo.png') }}" alt="Bali Culinary" width="34" height="34" class="brand-logo-img">
                    <span>Bali <em style="font-style: normal; color: var(--terracotta);">Culinary</em></span>
                </a>
                <button type="button" class="mobile-drawer-close" data-drawer-close="contributor-mobile-sidebar" aria-label="Tutup menu">&times;</button>
            </div>

            <nav class="admin-nav" aria-label="Menu Dasbor Contributor">
                <a href="{{ route('contributor.dashboard') }}" class="{{ request()->routeIs('contributor.dashboard') ? 'active' : '' }}">Dasbor Saya</a>
                <a href="{{ route('submissions.index') }}" class="{{ request()->routeIs('submissions.*') ? 'active' : '' }}">Kiriman Saya</a>
                <a href="{{ route('recipe.create') }}" class="{{ request()->routeIs('recipe.create') ? 'active' : '' }}">Kirim Resep</a>
                @if ($contributor->canSubmitCulinaryStory())
                    <a href="{{ route('stories.create') }}" class="{{ request()->routeIs('stories.create') ? 'active' : '' }}">Kirim Cerita</a>
                @endif

                <div class="admin-nav-divider"></div>
                <a href="{{ route('activity.index') }}">Aktivitas Saya</a>
                <a href="{{ route('account.edit') }}">Edit Profil</a>
                <a href="{{ route('account') }}">Profil Saya</a>
                <a href="{{ route('home') }}">Beranda</a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="account-logout-btn">&#8617; Logout</button>
            </form>
        </aside>

        <div class="admin-workspace">
            <header class="admin-topbar">
                <div class="recipe-nav-links" style="display: flex;">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('explore') }}">Resep</a>
                    <a href="{{ route('stories') }}">Cerita</a>
                    <a href="{{ route('about') }}">Tentang Kami</a>
                </div>

                <div class="recipe-nav-right">
                    <form action="{{ route('explore') }}" method="GET" class="recipe-nav-search">
                        <label for="contributor-top-search" class="sr-only">Cari resep atau kuliner</label>
                        <input type="text" id="contributor-top-search" name="search" placeholder="Cari resep Bali..." aria-label="Cari resep Bali">
                        <button type="submit" aria-label="Cari">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                        </button>
                    </form>
                    <a href="{{ route('account') }}" class="recipe-icon-btn" title="Profil Saya" aria-label="Profil Saya">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </a>
                </div>
            </header>

            <main>
                <section class="admin-hero">
                    <div class="admin-hero-content">
                        <h1>Dasbor Contributor, {{ $contributor->name }}!</h1>
                        <p>
                            Contributor Level <strong>{{ $levelProgress['contributor_level'] ?? ($contributor->contributor_level ?? 1) }}</strong> &middot;
                            Pantau ringkasan kontribusi kuliner Bali Anda, kunjungan pembaca pada karya yang terbit, dan status setiap kiriman.
                        </p>
                    </div>
                </section>

                <div class="admin-body">
                    @if (session('success'))
                        <div class="alert-banner success" style="margin-bottom: 0;">{{ session('success') }}</div>
                    @endif

                    {{-- A. Summary Cards --}}
                    <div class="admin-stats-grid">
                        @php
                            $cardIcons = [
                                'total_recipes' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
                                'total_stories' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
                                'approved_recipes' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
                                'approved_stories' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>',
                            ];
                        @endphp

                        @foreach ($statCards as $key => $card)
                            <div class="admin-stat-card detailed">
                                <div class="admin-stat-icon">{!! $cardIcons[$key] ?? '' !!}</div>
                                <span class="admin-stat-label">{{ $card['label'] }}</span>
                                <strong class="admin-stat-value">{{ $card['total'] }}</strong>
                                <span class="admin-stat-delta tone-{{ $card['tone'] }}">
                                    {{ $card['caption'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- B. Contribution Visit Analytics (Exactly ONE Line Chart) --}}
                    <section class="admin-card white" id="statistik-kunjungan-konten">
                        <div class="admin-card-head" style="flex-wrap: wrap; gap: 12px;">
                            <div>
                                <h2>Statistik Kunjungan Konten Saya</h2>
                                <span style="font-size: 12px; color: var(--muted); display: block; margin-top: 2px;">
                                    Menampilkan kunjungan pada resep dan cerita kuliner milik Anda yang telah disetujui ({{ $visitChart['range'] === '30d' ? '30 hari terakhir' : '7 hari terakhir' }}).
                                </span>
                            </div>
                            <div class="admin-range-filters" role="group" aria-label="Pilih periode kunjungan konten">
                                <a href="{{ route('contributor.dashboard', ['range' => '7d']) }}" class="pill-tag {{ $visitChart['range'] === '7d' ? 'active' : '' }}">7 hari terakhir</a>
                                <a href="{{ route('contributor.dashboard', ['range' => '30d']) }}" class="pill-tag {{ $visitChart['range'] === '30d' ? 'active' : '' }}">30 hari terakhir</a>
                            </div>
                        </div>

                        <div class="helper-visit-summary-strip">
                            <div class="helper-visit-metric">
                                <span>Total Kunjungan Periode Ini</span>
                                <strong>{{ $visitChart['total_visits'] }}</strong>
                            </div>
                            <div class="helper-visit-metric">
                                <span>Kunjungan Resep &amp; Hidangan</span>
                                <strong>{{ $visitChart['total_food_visits'] }}</strong>
                            </div>
                            <div class="helper-visit-metric">
                                <span>Kunjungan Cerita Kuliner</span>
                                <strong>{{ $visitChart['total_story_visits'] }}</strong>
                            </div>
                        </div>

                        @if (($visitChart['published_foods_count'] + $visitChart['published_stories_count']) === 0)
                            <p class="helper-chart-note">
                                Anda belum memiliki resep atau cerita kuliner yang berstatus Disetujui. Kirim resep atau cerita baru agar kunjungan pembaca mulai tercatat di grafik ini.
                            </p>
                        @elseif ($visitChart['total_visits'] === 0)
                            <p class="helper-chart-note">
                                Belum ada kunjungan pembaca pada konten terbit Anda dalam periode ini.
                            </p>
                        @endif

                        <div class="chart-canvas-wrap">
                            <canvas id="contributorVisitLineChart" aria-label="Grafik garis Statistik Kunjungan Konten Saya"></canvas>
                        </div>
                    </section>

                    {{-- C. My Submissions & D. Quick Access --}}
                    <div class="admin-lower-grid">
                        <section class="admin-card white" id="kiriman-saya">
                            <div class="admin-card-head" style="flex-wrap: wrap; gap: 8px;">
                                <h2>Kiriman Saya</h2>
                                <a href="{{ route('submissions.index') }}">Kelola Semua &rarr;</a>
                            </div>

                            @if (count($mySubmissions) > 0)
                                <div style="display: flex; flex-direction: column; gap: 12px;">
                                    @foreach (array_slice($mySubmissions, 0, 8) as $item)
                                        <div class="admin-approval-card" style="margin: 0; padding: 14px;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap;">
                                                <div style="flex: 1; min-width: 200px;">
                                                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                        <h3 style="margin: 0; font-family: 'Playfair Display', serif; font-size: 16.5px; color: var(--terracotta);">
                                                            {{ $item['title'] }}
                                                        </h3>
                                                        <span class="pill-tag" style="font-size: 11px; padding: 2px 8px;">{{ $item['type'] }}</span>
                                                        <span class="status-pill {{ $item['status'] }}">{{ $item['status_label'] }}</span>
                                                    </div>
                                                    <p style="margin: 4px 0 0; font-size: 12px; color: var(--muted);">
                                                        Dikirim pada {{ $item['submitted_at'] }}
                                                    </p>
                                                </div>
                                                <div style="display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
                                                    <a href="{{ $item['view_url'] }}" class="action-btn review" style="font-size: 12px; padding: 5px 10px;">Detail</a>
                                                    @if ($item['edit_url'])
                                                        <a href="{{ $item['edit_url'] }}" class="pill-tag" style="font-size: 12px;">
                                                            {{ $item['status'] === 'rejected' ? 'Revisi' : 'Edit' }}
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>

                                            @if ($item['status'] === 'rejected' && $item['rejection_reason'] !== '')
                                                <div class="alert-banner error" style="margin: 10px 0 0; padding: 8px 12px; font-size: 12px;">
                                                    <strong>Alasan Penolakan:</strong> {{ $item['rejection_reason'] }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p style="font-size: 13px; color: var(--muted); margin: 8px 0 14px;">
                                    Anda belum mengirim resep atau cerita kuliner. Mulai kontribusi pertama Anda sekarang.
                                </p>
                                <a href="{{ route('recipe.create') }}" class="btn-terracotta sm">+ Kirim Resep Pertama</a>
                            @endif
                        </section>

                        <section class="admin-card white">
                            <div class="admin-card-head">
                                <h2>Akses Cepat</h2>
                            </div>

                            <div class="helper-quick-grid">
                                @foreach ($quickLinks as $item)
                                    <a href="{{ $item['url'] }}" class="helper-quick-card">
                                        <div class="helper-quick-card-top">
                                            <h3>{{ $item['title'] }}</h3>
                                            <span class="helper-quick-badge">{{ $item['badge'] }}</span>
                                        </div>
                                        <p>{{ $item['description'] }}</p>
                                        <span class="helper-quick-cta">Buka {{ $item['title'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const visitPayload = @json($visitChart);
            const canvas = document.getElementById('contributorVisitLineChart');

            if (canvas && typeof Chart !== 'undefined') {
                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: visitPayload.labels,
                        datasets: [
                            {
                                label: 'Kunjungan Resep & Hidangan',
                                data: visitPayload.food_visits,
                                borderColor: '#c05a2b',
                                backgroundColor: 'rgba(192, 90, 43, 0.14)',
                                fill: true,
                                tension: 0.32,
                                borderWidth: 2.3,
                                pointRadius: 3
                            },
                            {
                                label: 'Kunjungan Cerita Kuliner',
                                data: visitPayload.story_visits,
                                borderColor: '#4e6128',
                                backgroundColor: 'rgba(78, 97, 40, 0.14)',
                                fill: true,
                                tension: 0.32,
                                borderWidth: 2.3,
                                pointRadius: 3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { boxWidth: 12, padding: 14 }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            }
        })();
    </script>
    <script src="{{ asset('Assets/js/animations.js') }}" defer></script>
</body>

</html>
