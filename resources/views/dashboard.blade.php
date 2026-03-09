@extends('layouts/template')
@section('title','Home')
@section('container')
<div class="container-xxl container-p-y">
    {{-- Alert untuk Supervisor yang belum ada pegawai mentoring --}}
    @if (Auth::user()->role === 'supervisor' && !$hasMentoring)
        <div class="alert alert-warning alert-dismissible d-flex align-items-center mb-4" role="alert">
            <i class="ri-alert-line ri-22px me-2"></i>
            <div class="flex-grow-1">
                <p class="mb-0">
                    Anda belum memiliki pegawai yang di-mentoring. Silakan hubungi administrator untuk menambahkan pegawai ke dalam mentoring Anda, 
                    atau Anda dapat menambahkannya sendiri melalui menu <a href="{{ route('mentoring.index') }}" class="alert-link fw-bold">Mentoring</a>.
                </p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (in_array(Auth::user()->role, ['admin', 'supervisor']))
        <div class="d-flex flex-column flex-md-row gap-5">
            <div class="card col">
                <div class="card-header">
                    <h5 class="mb-1">Informasi Supervisor</h5>
                    <p class="mb-0 card-subtitle">Kegiatan Supervisor</p>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-6">
                        <div class="avatar">
                            <div class="avatar-initial bg-label-info rounded">
                            <i class="ri-user-line ri-24px"></i>
                            </div>
                        </div>
                        <div class="ms-3 d-flex flex-column">
                            <h6 class="mb-1">Supervisor</h6>
                            <small>{{$jumlahSupervisor}}</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card col">
                <div class="card-header">
                    <h5 class="mb-1">Informasi Pegawai</h5>
                    <p class="mb-0 card-subtitle">
                        Kegiatan Pegawai
                    </p>
                </div>
                <div class="card-body">
                    @if(Auth::user()->role === 'supervisor' && !$hasMentoring)
                        {{-- Tampilan khusus untuk supervisor tanpa mentoring --}}
                        <div class="text-center py-4">
                            <div class="avatar avatar-lg mx-auto mb-3">
                                <div class="avatar-initial bg-label-warning rounded">
                                    <i class="ri-user-forbid-line ri-36px"></i>
                                </div>
                            </div>
                            <h6 class="mb-2 text-muted">Belum Ada Pegawai</h6>
                            <p class="text-muted small mb-3">Anda belum memiliki pegawai yang di-mentoring</p>
                            <a href="{{ route('mentoring.index') }}" class="btn btn-sm btn-outline-primary">
                                <i class="ri-add-line me-1"></i>
                                Tambah Mentoring
                            </a>
                        </div>
                    @else
                        {{-- Tampilan normal dengan data --}}
                        <div class="d-flex align-items-center mb-6">
                            <div class="avatar">
                                <div class="avatar-initial bg-label-success rounded">
                                <i class="ri-user-line ri-24px"></i>
                                </div>
                            </div>
                            <div class="ms-3 d-flex flex-column">
                                <h6 class="mb-1">
                                    Pegawai
                                </h6>
                                <small>{{$jumlahPegawai}}</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-6">
                            <div class="avatar">
                                <div class="avatar-initial bg-label-success rounded">
                                <i class="ri-book-line ri-24px"></i>
                                </div>
                            </div>
                            <div class="ms-3 d-flex flex-column">
                                <h6 class="mb-1">Laporan Harian Pegawai</h6>
                                <small>{{$jumlahLogHarian}} @if($jumlahPegawai > 0)dari {{$jumlahPegawai}} ({{round(($jumlahLogHarian / $jumlahPegawai) * 100)}}%)@endif</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-6">
                            <div class="avatar">
                                <div class="avatar-initial bg-label-success rounded">
                                <i class="ri-book-line ri-24px"></i>
                                </div>
                            </div>
                            <div class="ms-3 d-flex flex-column">
                                <h6 class="mb-1">Kehadiran</h6>
                                <small>{{$jumlahKehadiran}} @if($jumlahPegawai > 0)dari {{$jumlahPegawai}} ({{round(($jumlahKehadiran / $jumlahPegawai) * 100)}}%)@endif</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div class="d-flex flex-column flex-md-row gap-5">
            <div class="card col">
                <div class="card-header">
                    <h5 class="mb-1">Informasi Pegawai</h5>
                    <p class="mb-0 card-subtitle">Kegiatan Pegawai</p>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-6">
                        <div class="avatar">
                            <div class="avatar-initial bg-label-success rounded">
                            <i class="ri-user-line ri-24px"></i>
                            </div>
                        </div>
                        <div class="ms-3 d-flex flex-column">
                            <h6 class="mb-1">Pegawai</h6>
                            <small>{{$jumlahPegawai}}</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-6">
                        <div class="avatar">
                            <div class="avatar-initial bg-label-success rounded">
                            <i class="ri-book-line ri-24px"></i>
                            </div>
                        </div>
                        <div class="ms-3 d-flex flex-column">
                            <h6 class="mb-1">Laporan Harian Pegawai</h6>
                            <small>{{$jumlahLogHarian}}</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-6">
                        <div class="avatar">
                            <div class="avatar-initial bg-label-success rounded">
                            <i class="ri-book-line ri-24px"></i>
                            </div>
                        </div>
                        <div class="ms-3 d-flex flex-column">
                            <h6 class="mb-1">Kehadiran</h6>
                            <small>{{$jumlahKehadiran}}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@stop 