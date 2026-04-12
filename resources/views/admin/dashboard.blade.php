@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<style>
/* Custom Dashboard Styles */
.stat-card {
    background: #ffffff;
    padding: 1.75rem;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0,0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}
.stat-card:hover {
    box-shadow: 0 20px 25px -5px rgba(0, 0,0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    transform: translateY(-4px);
}
.table-custom {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0,0, 0.1);
    overflow: hidden;
    border: 1px solid #e5e7eb;
}
.table-custom .table th {
    border-top: none;
    background: #f8fafc;
    font-weight: 600;
    color: #374151;
}
.table-custom .table td {
    vertical-align: middle;
    border-color: #f1f5f9;
}
.bg-purple {
    background-color: #8b5cf6 !important;
}
.text-purple {
    color: #8b5cf6 !important;
}
@media (max-width: 991.98px) {
    .stat-card {
        margin-bottom: 1.5rem;
    }
}
</style>

<!-- Statistik Cards -->
<div class="row">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Layanan</h6>
                    <h2 class="mb-0">{{ $totalServices ?? 0 }}</h2>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-cogs text-primary fa-2x"></i>
                </div>
            </div>
            <a href="{{ route('admin.services.index') }}" class="text-decoration-none small mt-3 d-block">
                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Portfolio</h6>
                    <h2 class="mb-0">{{ $totalPortfolios ?? 0 }}</h2>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-folder-open text-success fa-2x"></i>
                </div>
            </div>
            <a href="{{ route('admin.portfolios.index') }}" class="text-decoration-none small mt-3 d-block">
                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Tim</h6>
                    <h2 class="mb-0">{{ $totalTeams ?? 0 }}</h2>
                </div>
                <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-users text-info fa-2x"></i>
                </div>
            </div>
            <a href="{{ route('admin.teams.index') }}" class="text-decoration-none small mt-3 d-block">
                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Pesan</h6>
                    <h2 class="mb-0">{{ $totalMessages ?? 0 }}</h2>
                    @if(($unreadMessages ?? 0) > 0)
                        <small class="text-danger">{{ $unreadMessages }} belum dibaca</small>
                    @endif
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-envelope text-warning fa-2x"></i>
                </div>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="text-decoration-none small mt-3 d-block">
                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Statistik Tambahan (Baris 2) -->
<div class="row mt-4">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Sliders</h6>
                    <h2 class="mb-0">{{ $totalSliders ?? 0 }}</h2>
                </div>
                <div class="bg-secondary bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-images text-secondary fa-2x"></i>
                </div>
            </div>
            <a href="{{ route('admin.sliders.index') }}" class="text-decoration-none small mt-3 d-block">
                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Testimoni</h6>
                    <h2 class="mb-0">{{ $totalTestimonials ?? 0 }}</h2>
                </div>
                <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-star text-danger fa-2x"></i>
                </div>
            </div>
            <a href="{{ route('admin.testimonials.index') }}" class="text-decoration-none small mt-3 d-block">
                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Users</h6>
                    <h2 class="mb-0">{{ $totalUsers ?? 0 }}</h2>
                </div>
                <div class="bg-dark bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-users text-dark fa-2x"></i>
                </div>
            </div>
            <a href="{{ route('admin.users.index') }}" title="Kelola Testimoni via Database" class="text-decoration-none small mt-3 d-block">
                Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <!-- Profile Card -->
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Profil</h6>
                    <h2 class="mb-0">{{ $totalProfiles ?? 0 }}</h2>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                    <i class="fas fa-building text-primary fa-2x"></i>
                </div>
            </div>
            <a href="{{ route('admin.profile.edit') }}" class="text-decoration-none small mt-3 d-block">
                Edit Profil <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Pesan Terbaru -->
<div class="row mt-4">
    <div class="col-12">
        <div class="table-custom">
            <div class="p-3 bg-white border-bottom">
                <h5 class="mb-0">
                    <i class="fas fa-inbox me-2"></i> Pesan Terbaru
                </h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Pesan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMessages ?? [] as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ Str::limit($message->message, 50) }}</td>
                            <td>
                                @if($message->is_read)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i> Dibaca
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i> Belum Dibaca
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.messages.show', $message->id) }}"
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <i class="fas fa-inbox fa-2x text-muted mb-2 d-block"></i>
                                Belum ada pesan masuk
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
