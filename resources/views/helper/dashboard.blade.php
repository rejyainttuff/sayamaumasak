<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Saya | Bali Culinary</title>
    <link rel="icon" type="image/png" href="{{ asset('Assets/images/baliculinarylogo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Assets/css/recipes.css') }}?v={{ filemtime(public_path('Assets/css/recipes.css')) }}">
</head>

<body class="recipe-page">
    <div class="admin-shell">
        @include('admin.partials.sidebar')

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
                        <label for="helper-top-search" class="sr-only">Cari resep atau kuliner</label>
                        <input type="text" id="helper-top-search" name="search" placeholder="Cari resep Bali..." aria-label="Cari resep Bali">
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
                        <h1>Selamat Datang, {{ $helper->name }}!</h1>
                        <p>Tinjau pengajuan resep dan cerita kuliner komunitas, serta pantau kunjungan pembaca pada kiriman Anda yang sudah terbit.</p>
                    </div>
                </section>

                <div class="admin-body">
                    @if (session('success'))
                        <div class="alert-banner success" style="margin-bottom: 0;">{{ session('success') }}</div>
                    @endif

                    <div class="admin-stats-grid">
                        @php
                            $cardIcons = [
                                'pending' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>',
                                'approved_recipes' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
                                'rejected_recipes' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
                                'my_submissions' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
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

                    <section class="admin-card white" id="statistik-kunjungan-konten">
                        <div class="admin-card-head" style="flex-wrap: wrap; gap: 12px;">
                            <div>
                                <h2>Statistik Kunjungan Konten Saya</h2>
                                <span style="font-size: 12px; color: var(--muted); display: block; margin-top: 2px;">
                                    Menampilkan kunjungan pada makanan, resep, dan cerita kuliner milik Anda yang telah disetujui ({{ $visitChart['range'] === '30d' ? '30 hari terakhir' : '7 hari terakhir' }}).
                                </span>
                            </div>
                            <div class="admin-range-filters" role="group" aria-label="Pilih periode kunjungan konten">
                                <a href="{{ route('helper.dashboard', ['range' => '7d']) }}" class="pill-tag {{ $visitChart['range'] === '7d' ? 'active' : '' }}">7 hari terakhir</a>
                                <a href="{{ route('helper.dashboard', ['range' => '30d']) }}" class="pill-tag {{ $visitChart['range'] === '30d' ? 'active' : '' }}">30 hari terakhir</a>
                            </div>
                        </div>

                        <div class="helper-visit-summary-strip">
                            <div class="helper-visit-metric">
                                <span>Total Kunjungan Periode Ini</span>
                                <strong>{{ $visitChart['total_visits'] }}</strong>
                            </div>
                            <div class="helper-visit-metric">
                                <span>Kunjungan Makanan &amp; Resep</span>
                                <strong>{{ $visitChart['total_food_visits'] }}</strong>
                            </div>
                            <div class="helper-visit-metric">
                                <span>Kunjungan Cerita Kuliner</span>
                                <strong>{{ $visitChart['total_story_visits'] }}</strong>
                            </div>
                        </div>

                        @if (($visitChart['published_foods_count'] + $visitChart['published_stories_count']) === 0)
                            <p class="helper-chart-note">
                                Anda belum memiliki resep atau cerita kuliner yang berstatus Disetujui. Kirim resep atau cerita baru melalui halaman Kiriman Saya agar kunjungan pembaca tercatat di grafik ini.
                            </p>
                        @elseif ($visitChart['total_visits'] === 0)
                            <p class="helper-chart-note">
                                Belum ada kunjungan pembaca pada konten terbit Anda dalam periode ini.
                            </p>
                        @endif

                        <div class="chart-canvas-wrap">
                            <canvas id="helperVisitLineChart" aria-label="Grafik garis Statistik Kunjungan Konten Saya"></canvas>
                        </div>
                    </section>

                    <div class="admin-lower-grid">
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

                        <section class="admin-card white">
                            <div class="admin-card-head">
                                <h2>Aktivitas Terbaru</h2>
                            </div>
                            <ul class="activity-feed-list">
                                @forelse ($recentActivities as $act)
                                    <li>
                                        <span class="activity-dot type-{{ $act['type'] }}" aria-hidden="true"></span>
                                        <div>
                                            <p>{{ $act['text'] }}</p>
                                            <small>{{ $act['time'] }}</small>
                                        </div>
                                    </li>
                                @empty
                                    <li style="color: var(--muted); font-size: 12.5px;">
                                        Belum ada aktivitas moderasi atau pengiriman konten yang tercatat. Buka Persetujuan Resep atau Kiriman Saya untuk memulai.
                                    </li>
                                @endforelse
                            </ul>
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
            const canvas = document.getElementById('helperVisitLineChart');

            if (canvas && typeof Chart !== 'undefined') {
                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: visitPayload.labels,
                        datasets: [
                            {
                                label: 'Kunjungan Makanan & Resep',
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
