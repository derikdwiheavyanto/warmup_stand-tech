@extends('layout.template')

@section('page_title', 'Detail Truk')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show " role="alert">
            <h5><i class="icon fas fa-check-circle mr-2"></i> Berhasil!</h5>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5><i class="icon fas fa-exclamation-triangle mr-2"></i> Terjadi Kesalahan!</h5>
            {{ session('error') }}
        </div>
    @endif
    <div class="container-fluid">

        <div class="row">

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-primary">
                        <i class="fas fa-user-tie"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">
                            Pengemudi Saat Ini
                        </span>

                        <span class="info-box-number">
                            @if ($truck_summary['current_driver'] != null)
                                {{ $truck_summary['current_driver']['name'] }} :
                                <small>{{ $truck_summary['current_driver']['phone'] }}</small>
                            @else
                                <small>Tidak Ada Pengemudi</small>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-success">
                        <i class="fas fa-history"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">
                            Total Penugasan
                        </span>

                        <span class="info-box-number">
                            {{ $truck_summary['total_assignment'] }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-box">
                    <span class="info-box-icon bg-warning">
                        <i class="fas fa-calendar-alt"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">
                            Penugasan Terakhir
                        </span>

                        <span class="info-box-number">
                            {{ $truck_summary['last_assignment'] ?? 'Tidak Ada Penugasan' }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    Informasi Truk
                </h3>

                <div class="card-tools">
                    <a href="{{ route('truck.edit', $truck->id) }}" class="btn btn-warning btn-sm">
                        Ubah
                    </a>
                </div>
            </div>

            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Kode Truk</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $truck->code_truck }}
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Merk Truk</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $truck->merk }}
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Plat Nomor</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="bg-dark"
                            style="font-weight: bold; font-size: 14px; letter-spacing: 1px;">{{ $truck->no_police }}</span>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Warna</strong>
                    </div>
                    <div class="col-md-9">
                        {{ $truck->color }}
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-3">
                        <strong>Status Truk</strong>
                    </div>
                    <div class="col-md-9">
                        <span class="badge {{ $truck_summary['current_driver'] ? 'bg-success' : 'bg-secondary' }}">
                            {{ $truck_summary['current_driver'] ? 'Beroperasi' : 'Tersedia (Idle)' }}
                        </span>
                    </div>
                </div>

            </div>
        </div>

        <div class="card card-info mt-3">
            <div class="card-header">
                <h3 class="card-title">Penugasan Pengemudi</h3>
            </div>
            <div class="card-body">
                @if ($truck_summary['current_driver'] != null)
                    <div class="alert alert-info py-2">
                        Truk ini sedang dioperasikan oleh
                        <strong>{{ $truck_summary['current_driver']['name'] }}</strong> (No. Telp:
                        {{ $truck_summary['current_driver']['phone'] }}).
                    </div>

                    <form action="{{ route('truck.release-driver', $truck->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin melepas pengemudi ini dari tugas?');">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-user-times mr-1"></i> Lepas Pengemudi Sekarang
                        </button>
                    </form>
                @else
                    <form action="{{ route('truck.assign-driver', $truck->id) }}" method="POST">
                        @csrf
                        <div class="form-group row mb-0 align-items-center">
                            <label for="id_driver" class="col-md-3 col-form-label "><strong>Tugaskan Pengemudi
                                    Baru</strong></label>
                            <div class="col-md-6">
                                <select name="id_driver" id="id_driver"
                                    class="form-control @error('id_driver') is-invalid @enderror js-example-basic-single select2-dark" required>
                                    <option value="">-- Pilih Pengemudi Yang Tersedia --</option>
                                    @foreach ($available_drivers as $available_driver)
                                        <option value="{{ $available_driver->id }}">
                                            {{ $available_driver->name }} (Usia: {{ $available_driver->age }} Thn)
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_driver')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-success btn-block">
                                    <i class="fas fa-user-plus mr-1"></i> Mulai Tugas
                                </button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">
                    Riwayat Pengemudi
                </h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Pengemudi</th>
                            <th>No. Telepon</th>
                            <th>Tanggal Mulai Tugas</th>
                            <th>Tanggal Selesai Tugas</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (count($truck_assignment_history) == 0)
                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak Ada Riwayat Pengemudi untuk Truk Ini
                                </td>
                            </tr>
                        @else
                            @foreach ($truck_assignment_history as $key => $assignment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $assignment['driver']['name'] }}</td>
                                    <td>{{ $assignment['driver']['phone'] }}</td>
                                    <td>{{ $assignment['start_date'] }}</td>
                                    <td>{{ $assignment['end_date'] ?? 'Masih Berjalan' }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>

                </table>

            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">
                    Riwayat Plat Nomor
                </h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Plat Nomor Lama</th>
                            <th>Plat Nomor Baru</th>
                            <th>Tanggal Diperbarui</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if (count($truck_history_no_police) == 0)
                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak Ada Riwayat Plat Nomor untuk Truk Ini
                                </td>
                            </tr>
                        @else
                            @foreach ($truck_history_no_police as $key => $history)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $history['old_no_police'] }}</td>
                                    <td>{{ $history['new_no_police'] }}</td>
                                    <td>{{ $history['changed_at'] }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('.js-example-basic-single').select2({
                theme: 'bootstrap4',
                dropdownCssClass: 'bg-dark text-white',
            });
        });
    </script>
@endpush
