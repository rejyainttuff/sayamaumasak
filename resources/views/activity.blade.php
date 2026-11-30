@extends('layouts.app')

@section('title', 'Aktivitas Saya | Bali Culinary')

@php
    $resolveActivityImage = static function (?string $rawPath): ?string {
        if (! is_string($rawPath) || trim($rawPath) === '') {
            return null;
        }
        $clean = ltrim(trim($rawPath), '/');
        if ($clean !== '' && is_file(public_path($clean))) {
            return asset($clean);
        }
        if (str_starts_with($clean, 'storage/')) {
            $diskPath = substr($clean, strlen('storage/'));
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($diskPath)) {
                return asset($clean);
            }
        }

        return null;
    };
@endphp

@section('content')
    <header class="bali-hero hero-dashboard">
        <div class="bali-hero-inner">
            <div class="bali-hero-content">
                <h1>Aktivitas <span class="accent">Saya</span></h1>
                <p>Kelola daftar makanan favorit, ulasan yang pernah kamu tulis, dan riwayat kuliner yang terakhir dilihat dalam satu halaman.</p>
                <div class="bali-hero-actions">
                    <a href="{{ route('account') }}" class="pill-tag">&larr; Kembali ke Profil Saya</a>
                </div>
            </div>
        </div>
    </header>

    <section class="home-section">
        <div class="recipe-container">
            @if (session('success'))
                <div class="alert-banner success">{{ session('success') }}</div>
            @endif

            {{-- Centralized Activity Tabs --}}
            <div class="activity-tabs-bar" role="tablist" aria-label="Kategori Aktivitas Saya">
                <a
                    href="{{ route('activity.index', ['tab' => 'favorites']) }}"
                    role="tab"
                    id="tab-btn-favorites"
                    aria-controls="panel-favorites"
                    aria-selected="{{ $activeTab === 'favorites' ? 'true' : 'false' }}"
                    data-activity-tab="favorites"
                    class="activity-tab-btn {{ $activeTab === 'favorites' ? 'active' : '' }}"
                >
                    <span>Favorit Saya</span>
                    <span class="activity-tab-count">{{ count($favoriteFoods) }}</span>
                </a>

                <a
                    href="{{ route('activity.index', ['tab' => 'reviews']) }}"
                    role="tab"
                    id="tab-btn-reviews"
                    aria-controls="panel-reviews"
                    aria-selected="{{ $activeTab === 'reviews' ? 'true' : 'false' }}"
                    data-activity-tab="reviews"
                    class="activity-tab-btn {{ $activeTab === 'reviews' ? 'active' : '' }}"
                >
                    <span>Ulasan Saya</span>
                    <span class="activity-tab-count">{{ count($userReviews) }}</span>
                </a>

                <a
                    href="{{ route('activity.index', ['tab' => 'recent']) }}"
                    role="tab"
                    id="tab-btn-recent"
                    aria-controls="panel-recent"
                    aria-selected="{{ $activeTab === 'recent' ? 'true' : 'false' }}"
                    data-activity-tab="recent"
                    class="activity-tab-btn {{ $activeTab === 'recent' ? 'active' : '' }}"
                >
                    <span>Terakhir Dilihat</span>
                    <span class="activity-tab-count">{{ count($recentlyViewedFoods) }}</span>
                </a>
            </div>

            {{-- Panel A: Favorit Saya --}}
            <div
                id="panel-favorites"
                role="tabpanel"
                aria-labelledby="tab-btn-favorites"
                data-activity-panel="favorites"
                class="activity-tab-panel {{ $activeTab === 'favorites' ? 'is-active' : '' }}"
            >
                @if (count($favoriteFoods) > 0)
                    <div class="explore-editorial-grid">
                        @foreach ($favoriteFoods as $fav)
                            @php $favImg = $resolveActivityImage($fav['image'] ?? null); @endphp
                            <article class="explore-recipe-item">
                                <a href="{{ route('food.detail', $fav['slug']) }}" class="explore-item-media" aria-label="Buka {{ $fav['name'] }}">
                                    @if ($favImg)
                                        <img src="{{ $favImg }}" alt="{{ $fav['name'] }}" width="480" height="300" loading="lazy">
                                    @else
                                        <div class="explore-card-illustrated">
                                            <img src="{{ asset('Assets/images/image-for-reciepe.png') }}" alt="" width="92" height="74" loading="lazy">
                                            <span>{{ $fav['name'] }}</span>
                                        </div>
                                    @endif
                                    <span class="explore-item-region">{{ $fav['region'] }}</span>
                                </a>
                                <div class="explore-item-body">
                                    <div class="explore-item-meta">
                                        <span>{{ $fav['category'] }}</span>
                                    </div>
                                    <h3>
                                        <a href="{{ route('food.detail', $fav['slug']) }}">{{ $fav['name'] }}</a>
                                    </h3>
                                    <p>{{ Str::limit($fav['description'], 100) }}</p>
                                    <div class="explore-item-footer" style="gap: 8px; flex-wrap: wrap;">
                                        <a href="{{ route('food.detail', $fav['slug']) }}" class="editorial-read-link">Lihat Detail</a>
                                        <form action="{{ route('favorites.toggle', $fav['slug']) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="action-btn reject" style="height: 34px; font-size: 12px;">Hapus Favorit</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="recipe-empty">
                        <h3 style="font-family: 'Playfair Display', serif; color: var(--terracotta-dark); margin: 0 0 8px;">Belum ada makanan favorit</h3>
                        <p style="font-size: 13.5px; color: var(--muted); margin: 0 0 16px;">Simpan hidangan Bali yang ingin kamu masak kembali melalui tombol Simpan Resep di halaman detail makanan.</p>
                        <a href="{{ route('explore') }}" class="btn-terracotta sm">Jelajahi Resep</a>
                    </div>
                @endif
            </div>

            {{-- Panel B: Ulasan Saya --}}
            <div
                id="panel-reviews"
                role="tabpanel"
                aria-labelledby="tab-btn-reviews"
                data-activity-panel="reviews"
                class="activity-tab-panel {{ $activeTab === 'reviews' ? 'is-active' : '' }}"
            >
                @if (count($userReviews) > 0)
                    <div class="activity-reviews-stack">
                        @foreach ($userReviews as $rev)
                            <article class="admin-card white activity-review-card">
                                <div class="activity-review-head">
                                    <div>
                                        <h3 style="margin: 0; font-family: 'Playfair Display', serif; font-size: 20px;">
                                            @if ($rev['slug'] !== '')
                                                <a href="{{ route('food.detail', $rev['slug']) }}#ulasan-section" style="text-decoration: none; color: var(--terracotta-dark);">{{ $rev['dish'] }}</a>
                                            @else
                                                {{ $rev['dish'] }}
                                            @endif
                                        </h3>
                                        <div class="review-card-stars" style="margin-top: 4px;" aria-label="Rating {{ $rev['rating'] }} dari 5">
                                            @for ($s = 1; $s <= 5; $s++)
                                                <span class="summary-star {{ $s <= $rev['rating'] ? 'is-filled' : '' }}">&#9733;</span>
                                            @endfor
                                            <span class="review-card-score">{{ $rev['rating'] }}/5</span>
                                        </div>
                                    </div>
                                    <span style="font-size: 12px; color: var(--muted);">{{ $rev['date'] }}</span>
                                </div>

                                @if (! empty($rev['feedback_reasons']) && is_array($rev['feedback_reasons']))
                                    <div class="review-reasons-display">
                                        @foreach ($rev['feedback_reasons'] as $reasonLabel)
                                            <span class="review-reason-badge">{{ $reasonLabel }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                @if (! empty($rev['feedback_other']))
                                    <p class="review-other-note"><strong>Catatan kendala:</strong> {{ $rev['feedback_other'] }}</p>
                                @endif

                                @if ($rev['comment'] !== '')
                                    <p class="review-comment-body">{{ $rev['comment'] }}</p>
                                @else
                                    <p style="margin: 8px 0 0; font-size: 12.5px; color: var(--muted); font-style: italic;">Ulasan bintang tanpa komentar tertulis.</p>
                                @endif

                                @if ($rev['slug'] !== '')
                                    <div style="margin-top: 12px;">
                                        <a href="{{ route('food.detail', $rev['slug']) }}#ulasan-section" class="pill-tag">Buka Halaman Makanan &rarr;</a>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="recipe-empty">
                        <h3 style="font-family: 'Playfair Display', serif; color: var(--terracotta-dark); margin: 0 0 8px;">Belum ada ulasan</h3>
                        <p style="font-size: 13.5px; color: var(--muted); margin: 0 0 16px;">Kamu belum menulis ulasan pada makanan mana pun. Bagikan pendapatmu setelah mencoba resep khas Bali.</p>
                        <a href="{{ route('explore') }}" class="btn-terracotta sm">Cari Resep untuk Diulas</a>
                    </div>
                @endif
            </div>

            {{-- Panel C: Terakhir Dilihat --}}
            <div
                id="panel-recent"
                role="tabpanel"
                aria-labelledby="tab-btn-recent"
                data-activity-panel="recent"
                class="activity-tab-panel {{ $activeTab === 'recent' ? 'is-active' : '' }}"
            >
                @if (count($recentlyViewedFoods) > 0)
                    <div class="explore-editorial-grid">
                        @foreach ($recentlyViewedFoods as $recent)
                            @php $recImg = $resolveActivityImage($recent['image'] ?? null); @endphp
                            <article class="explore-recipe-item">
                                <a href="{{ route('food.detail', $recent['slug']) }}" class="explore-item-media" aria-label="Buka {{ $recent['name'] }}">
                                    @if ($recImg)
                                        <img src="{{ $recImg }}" alt="{{ $recent['name'] }}" width="480" height="300" loading="lazy">
                                    @else
                                        <div class="explore-card-illustrated">
                                            <img src="{{ asset('Assets/images/image-for-reciepe.png') }}" alt="" width="92" height="74" loading="lazy">
                                            <span>{{ $recent['name'] }}</span>
                                        </div>
                                    @endif
                                    <span class="explore-item-region">{{ $recent['region'] }}</span>
                                </a>
                                <div class="explore-item-body">
                                    <div class="explore-item-meta">
                                        <span>{{ $recent['category'] }}</span>
                                        <span>&bull; {{ $recent['cook_time'] }}</span>
                                        <span>&bull; {{ $recent['difficulty'] }}</span>
                                    </div>
                                    <h3>
                                        <a href="{{ route('food.detail', $recent['slug']) }}">{{ $recent['name'] }}</a>
                                    </h3>
                                    <p>{{ Str::limit($recent['description'], 100) }}</p>
                                    <div class="explore-item-footer">
                                        <span class="recipe-rating">
                                            <span class="star" aria-hidden="true">&#9733;</span>
                                            @if (((int) ($recent['reviews_count'] ?? 0)) > 0)
                                                <span>{{ number_format((float) $recent['rating'], 1) }} ({{ $recent['reviews_count'] }})</span>
                                            @else
                                                <span style="color: var(--muted); font-weight: 500;">Belum dinilai</span>
                                            @endif
                                        </span>
                                        <a href="{{ route('food.detail', $recent['slug']) }}" class="editorial-read-link">Buka Kembali</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="recipe-empty">
                        <h3 style="font-family: 'Playfair Display', serif; color: var(--terracotta-dark); margin: 0 0 8px;">Belum ada riwayat kunjungan</h3>
                        <p style="font-size: 13.5px; color: var(--muted); margin: 0 0 16px;">Halaman resep dan makanan yang kamu buka saat login akan muncul secara otomatis di bagian ini.</p>
                        <a href="{{ route('explore') }}" class="btn-terracotta sm">Mulai Jelajahi Resep</a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const tabs = Array.from(document.querySelectorAll('[data-activity-tab]'));
            const panels = Array.from(document.querySelectorAll('[data-activity-panel]'));
            if (tabs.length === 0 || panels.length === 0) {
                return;
            }

            function activateTab(tabKey, pushState) {
                tabs.forEach(function (btn) {
                    const active = btn.getAttribute('data-activity-tab') === tabKey;
                    btn.classList.toggle('active', active);
                    btn.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                panels.forEach(function (panel) {
                    panel.classList.toggle('is-active', panel.getAttribute('data-activity-panel') === tabKey);
                });
                if (pushState && window.history && window.history.replaceState) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', tabKey);
                    window.history.replaceState({}, '', url.toString());
                }
            }

            tabs.forEach(function (btn) {
                btn.addEventListener('click', function (event) {
                    event.preventDefault();
                    activateTab(btn.getAttribute('data-activity-tab'), true);
                });
            });
        })();
    </script>
@endpush
