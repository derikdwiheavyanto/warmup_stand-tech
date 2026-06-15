@extends('layout.template')

@section('page_title', 'Tambah Truk Baru')

@section('content')
    <div class="row">
        <div class="col-md-12">



            <form action="{{ route('truck.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    <div class="form-group mb-3">
                        <label for="merk" class="form-label">Merk Truk</label>
                        <input type="text" class="form-control @error('merk') is-invalid @enderror" id="merk"
                            name="merk" value="{{ old('merk') }}" placeholder="Contoh: Hino Dutro">
                        @error('merk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="no_police" class="form-label">Plat Nomor</label>
                        <input type="text" class="form-control @error('no_police') is-invalid @enderror" id="no_police"
                            name="no_police" value="{{ old('no_police') }}" placeholder="Contoh: B 1234 ABC">
                        @error('no_police')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="color" class="form-label">Warna</label>
                        <input type="text" class="form-control @error('color') is-invalid @enderror" id="color"
                            name="color" value="{{ old('color') }}" placeholder="Contoh: Kuning, Hijau">
                        @error('color')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="card-footer bg-transparent border-top-0 pt-0 mb-3">
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                    <a href="{{ route('truck.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
