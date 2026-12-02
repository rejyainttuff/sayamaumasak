<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Contributor | Bali Culinary</title>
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
            <section class="admin-hero">
                <div class="admin-hero-content">
                    <h1>Pengajuan Contributor</h1>
                    <p>Tinjau seluruh pengajuan pengguna yang ingin bergabung menjadi Contributor Bali Culinary Guide.</p>
                </div>
            </section>

            <div class="admin-body">
                @if (session('success'))
                    <div class="alert-banner success">{{ session('success') }}</div>
                @endif

                <div class="admin-card white">
                    <div class="admin-card-head" style="flex-wrap: wrap;">
                        <h2>Daftar Pengajuan Contributor</h2>
                        <div class="admin-range-filters" role="group" aria-label="Filter status pengajuan contributor">
                            <a href="{{ route('admin.contributors.index', ['status' => 'all']) }}" class="pill-tag {{ $statusFilter === 'all' ? 'active' : '' }}">Semua ({{ $counts['all'] }})</a>
                            <a href="{{ route('admin.contributors.index', ['status' => 'pending']) }}" class="pill-tag {{ $statusFilter === 'pending' ? 'active' : '' }}">Menunggu ({{ $counts['pending'] }})</a>
                            <a href="{{ route('admin.contributors.index', ['status' => 'approved']) }}" class="pill-tag {{ $statusFilter === 'approved' ? 'active' : '' }}">Disetujui ({{ $counts['approved'] }})</a>
                            <a href="{{ route('admin.contributors.index', ['status' => 'rejected']) }}" class="pill-tag {{ $statusFilter === 'rejected' ? 'active' : '' }}">Ditolak ({{ $counts['rejected'] }})</a>
                        </div>
                    </div>

                    @php
                        $statusLabels = [
                            'pending' => 'Menunggu',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                        ];
                    @endphp

                    @forelse ($requests as $req)
                        <div class="admin-approval-card">
                            <div class="admin-approval-head">
                                <div style="flex: 1; min-width: 240px;">
                                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                        <h3 style="margin: 0; font-family: 'Playfair Display', serif; font-size: 19px; color: var(--terracotta);">
                                            {{ $req->user?->name ?? 'Pengguna' }}
                                        </h3>
                                        <span class="status-pill {{ $req->status }}">{{ $statusLabels[$req->status] ?? ucfirst((string) $req->status) }}</span>
                                    </div>
                                    <p style="margin: 4px 0 0; font-size: 12.5px; color: var(--muted);">
                                        Username: <strong>{{ $req->user?->display_username ?? '-' }}</strong> &middot;
                                        Email: <strong>{{ $req->user?->email ?? '-' }}</strong> &middot;
                                        Tanggal: <strong>{{ $req->created_at?->format('d M Y, H:i') }}</strong>
                                    </p>
                                    @if ($req->specialty)
                                        <p style="margin: 4px 0 0; font-size: 12px; color: var(--text);">
                                            Keahlian: <strong>{{ $req->specialty }}</strong>
                                        </p>
                                    @endif
                                </div>

                                <div style="display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
                                    @php
                                        $canApproveReq = auth()->user()?->isAdmin() ? ($req->status !== 'approved') : ($req->status === 'pending');
                                        $canRejectReq = auth()->user()?->isAdmin() ? ($req->status !== 'rejected') : ($req->status === 'pending');
                                    @endphp
                                    @if ($canApproveReq)
                                        <form action="{{ route('admin.contributor.status', $req) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="action-btn approve">Setujui</button>
                                        </form>
                                    @endif
                                    @if ($canRejectReq)
                                        <form action="{{ route('admin.contributor.status', $req) }}" method="POST" style="display: inline-flex; gap: 4px; align-items: center;">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <input type="text" name="rejection_reason" placeholder="Alasan penolakan..." aria-label="Alasan penolakan pengajuan" class="form-control" style="height: 36px; width: 170px; font-size: 12px;">
                                            <button type="submit" class="action-btn reject">Tolak</button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            @if ($req->status === 'rejected' && ! empty($req->rejection_reason))
                                <div class="alert-banner error" style="margin: 10px 0 0; font-size: 12.5px;">
                                    <strong>Alasan Penolakan:</strong> {{ $req->rejection_reason }}
                                </div>
                            @endif

                            @if ($req->reviewer)
                                <p style="margin: 8px 0 0; font-size: 11.5px; color: var(--muted);">
                                    Ditinjau oleh <strong>{{ $req->reviewer->name }}</strong> ({{ ucfirst($req->reviewer->role) }})
                                    @if ($req->reviewed_at)
                                        &middot; {{ $req->reviewed_at->format('d M Y, H:i') }}
                                    @endif
                                </p>
                            @endif

                            <details class="admin-approval-details" open>
                                <summary>Alasan Pengajuan ({{ mb_strlen((string) $req->reason) }} karakter)</summary>
                                <p style="margin: 8px 0 0; font-size: 13px; line-height: 1.65; color: var(--text); white-space: pre-line;">{{ $req->reason }}</p>
                            </details>
                        </div>
                    @empty
                        <p style="font-size: 13.5px; color: var(--muted); margin: 12px 0;">Belum ada pengajuan Contributor.</p>
                    @endforelse

                    @if ($requests->hasPages())
                        <div style="margin-top: 18px;">
                            {{ $requests->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
    <script src="{{ asset('Assets/js/animations.js') }}" defer></script>
</body>

</html>
