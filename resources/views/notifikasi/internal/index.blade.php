@extends('layouts.app')

@section('content')
<style>
    .internal-notifications { color: #1f2937; }
    .internal-notifications .notification-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }
    .internal-notifications .notification-row {
        border: 1px solid #e5e7eb;
        border-left: 4px solid #cbd5e1;
        border-radius: 12px;
        padding: 16px;
        transition: .2s ease;
    }
    .internal-notifications .notification-row.unread {
        background: #f0fdf4;
        border-left-color: #16a34a;
    }
    .internal-notifications .notification-row:hover {
        border-color: #86efac;
        transform: translateY(-2px);
    }
    .internal-notifications .notification-icon {
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        color: #15803d;
        background: #dcfce7;
    }
    .internal-notifications .unread-badge {
        color: #166534;
        background: #dcfce7;
    }
</style>

<div class="container-fluid internal-notifications py-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <span class="text-muted small">Dashboard / Notifikasi</span>
            <h2 class="h4 fw-bold mt-2 mb-1">Notifikasi {{ ucfirst(Auth::user()->level) }}</h2>
            <p class="text-muted mb-0">Pesan ini hanya ditampilkan untuk akun Anda.</p>
        </div>
        <span class="badge rounded-pill unread-badge px-3 py-2">
            {{ $jumlahBelumDibaca }} belum dibaca
        </span>
    </div>

    <div class="notification-card p-3 p-md-4">
        <form method="GET" action="{{ route('notifikasi.user.index') }}" class="row g-2 mb-4">
            <div class="col-md-9">
                <input type="search" name="keyword" value="{{ request('keyword') }}"
                       class="form-control" placeholder="Cari judul, pesan, atau nomor servis">
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-success" type="submit">
                    <i class="bi bi-search me-1"></i> Cari notifikasi
                </button>
            </div>
        </form>

        <div class="d-grid gap-3">
            @forelse($notifikasi as $item)
                <a href="{{ route('notifikasi.detail', $item->id) }}"
                   class="notification-row {{ $item->read_at ? '' : 'unread' }} text-decoration-none text-reset">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="notification-icon"><i class="bi bi-bell-fill"></i></span>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                                <strong>{{ $item->title }}</strong>
                                @unless($item->read_at)
                                    <span class="badge rounded-pill unread-badge">Baru</span>
                                @endunless
                            </div>
                            <p class="text-secondary my-2">{{ $item->message }}</p>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                                @if($item->request_code)
                                    <span class="mx-1">·</span> Servis {{ $item->request_code }}
                                @endif
                            </small>
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
                    Belum ada notifikasi untuk akun Anda.
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $notifikasi->links() }}</div>
    </div>
</div>
@endsection
