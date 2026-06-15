@extends('layout.template')

@section('page_title', 'Detail Pengemudi')

@section('content')
    <div class="container-fluid">

        <div class="row">

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-primary">
                        <i class="fas fa-truck"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">
                            Truk Saat Ini
                        </span>

                        <span class="info-box-number">
                            @if ($driver_summary['current_truck'] != null)
                                {{ $driver_summary['current_truck']['merk'] }} :
                                <small>{{ $driver_summary['current_truck']['no_police'] }}</small>
                            @else
                                <small>Tidak Ada Truk</small>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-success">
                        <i class="fas fa-route"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">
                            Total Penugasan
                        </span>

                        <span class="info-box-number">
                            {{ $driver_summary['total_assignment'] }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-warning">
                        <i class="fas fa-calendar"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">
                            Penugasan Terakhir
                        </span>

                        <span class="info-box-number">
                            {{ $driver_summary['last_assignment'] ?? 'Tidak Ada Penugasan' }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    Informasi Pengemudi
                </h3>

                <div class="card-tools">
                    <a href="{{ route('driver.edit', $driver->id) }}" class="btn btn-warning btn-sm">
                        Ubah
                    </a>
                </div>
            </div>

            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Nama</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $driver->name }}
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Usia</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $driver->age }} Tahun
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>No. Telepon</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $driver->phone }}
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Alamat</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $driver->address }}
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Status</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge {{ $driver_summary['current_truck'] ? 'bg-success' : 'bg-danger' }}">
                            {{ $driver_summary['current_truck'] ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                </div>

            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    Riwayat Penugasan
                </h3>
            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Truk</th>
                            <th>Plat Nomor</th>
                            <th>Tanggal Ditugaskan</th>
                            <th>Tanggal Selesai</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (count($driver_assignment_history) == 0)
                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak Ada Riwayat Penugasan
                                </td>
                            </tr>
                        @else
                            @foreach ($driver_assignment_history as $key => $assignment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $assignment['truck']['merk'] }}</td>
                                    <td>{{ $assignment['truck']['no_police'] }}</td>
                                    <td>{{ $assignment['start_date'] }}</td>
                                    <td>{{ $assignment['end_date'] ?? 'Masih Berjalan' }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection
