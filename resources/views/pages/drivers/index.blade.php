@extends('layout.template')

@section('page_title', 'Master Driver')

@section('content')
    <div class="container-fluid pt-4">
        <div class="mb-3 d-flex justify-content-center justify-content-md-end col-12">
            <a href="{{ route('driver.create') }}" class="btn btn-primary col-12 col-md-4 col-lg-3">Tambah Driver</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="drivers-table" style="width:100%">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th style="width: 80px;">Umur</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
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
            $('#drivers-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('driver.data') }}",
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'age',
                        name: 'age',
                        className: 'text-center'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    {
                        data: 'address',
                        name: 'address'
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

                if (confirm('Apakah Anda yakin ingin menghapus data driver ini?')) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            alert('Data berhasil dihapus!');
                            $('#drivers-table').DataTable().ajax.reload();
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
