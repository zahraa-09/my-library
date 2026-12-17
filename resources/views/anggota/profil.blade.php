
@extends('layouts.app')

@section('content')

<style>
    .profile-banner {
        background: linear-gradient(120deg, #642D3D, #875364);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .avatar {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: #F0DFDC;
        color: #642D3D;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 38px;
        flex-shrink: 0;
    }

    .profile-card {
        background: white;
        border-radius: 13px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(0,0,0,.04);
    }

    .section-title {
        font-weight: bold;
        color: #642D3D;
        margin-bottom: 22px;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #f0e9e5;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: #F5EBE9;
        color: #642D3D;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .info-label {
        font-size: 12px;
        color: #918487;
        margin-bottom: 5px;
    }

    .info-value {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .status {
        background: #e7f3e9;
        color: #327344;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .account-box {
        background: #FAF6F0;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 15px;
    }
</style>

<h2 class="fw-bold mb-1">Profil Anggota</h2>
<p class="text-secondary mb-4">Kelola dan lihat informasi akun My Library kamu.</p>

<div class="profile-banner">
    <div class="d-flex align-items-center gap-4 flex-wrap">
        <div class="avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <div>
            <h3 class="fw-bold mb-2">
                {{ $anggota->nama_anggota ?? auth()->user()->name }}
            </h3>
            <p class="mb-2 opacity-75">
                {{ auth()->user()->email }}
            </p>
            <span class="status">
                <i class="bi bi-check-circle-fill"></i>
                Anggota Terdaftar
            </span>
        </div>
    </div>
</div>

<div class="row g-4">

    <div class="col-lg-7">
        <div class="profile-card">
            <h5 class="section-title">
                <i class="bi bi-person-lines-fill me-2"></i>
                Informasi Pribadi
            </h5>

            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value">
                        {{ $anggota->nama_anggota ?? '-' }}
                    </div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-telephone"></i>
                </div>
                <div>
                    <div class="info-label">Nomor Telepon</div>
                    <div class="info-value">
                        {{ $anggota->no_telp ?: 'Belum dilengkapi' }}
                    </div>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <div>
                    <div class="info-label">Alamat</div>
                    <div class="info-value">
                        {{ $anggota->alamat ?: 'Belum dilengkapi' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="profile-card">
            <h5 class="section-title">
                <i class="bi bi-shield-check me-2"></i>
                Informasi Akun
            </h5>

            <div class="account-box">
                <div class="info-label">Alamat Email</div>
                <div class="info-value">
                    {{ auth()->user()->email }}
                </div>
            </div>

            <div class="account-box">
                <div class="info-label">Jenis Akun</div>
                <div class="info-value">Anggota Perpustakaan</div>
            </div>

            <div class="account-box">
                <div class="info-label">Tanggal Bergabung</div>
                <div class="info-value">
                    {{ auth()->user()->created_at?->format('d F Y') ?? '-' }}
                </div>
            </div>

            <div class="account-box mb-0">
                <div class="info-label">Status Akun</div>
                <div class="info-value text-success">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Aktif
                </div>
            </div>
        </div>
    </div>

</div>

<div class="mt-4 text-secondary small">
    <i class="bi bi-info-circle me-1"></i>
    Pastikan informasi akun kamu selalu benar dan terbaru.
</div>

@endsection
