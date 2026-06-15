@extends('layout.template')

@section('page_title', 'Master Truck')

@section('content')
    <div class="container-fluid pt-4">
        <div class="mb-3 d-flex justify-content-center justify-content-md-end col-12">
            <a href="{{ route('truck.create') }}" class="btn btn-primary col-12 col-md-4 col-lg-3">Tambah Truk</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="truck-table" style="width:100%">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Kode Truk</th>
                        <th style="width: 80px;">No. Polisi</th>
                        <th>Merk</th>
                        <th>Warna</th>
                        <th>Status</th>
                        <th style="width: 150px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#truck-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('truck.data') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'code_truck',
                        name: 'code_truck'
                    },
                    {
                        data: 'no_police',
                        name: 'no_police',
                        className: 'text-center'
                    },
                    {
                        data: 'merk',
                        name: 'merk'
                    },
                    {
                        data: 'color',
                        name: 'color'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: true,
                        className: 'text-center'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],
            });

            $(document).on('click', '.btn-delete', function(e) {
                e.preventDefault();
                let url = $(this).data('url');

                if (confirm('Apakah Anda yakin ingin menghapus data truck ini?')) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            alert('Data berhasil dihapus!');
                            $('#truck-table').DataTable().ajax.reload();
                        },
                        error: function(xhr) {
                            alert('Gagal menghapus data. Silakan coba lagi.');
                        }
                    });
                }
            });
        });
    </script>
@endpush
