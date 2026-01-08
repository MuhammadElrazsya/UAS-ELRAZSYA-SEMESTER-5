@extends('app')
@section('title', 'Edit Alat Medis')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Edit Data Alat: {{ $alat->nama }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('alat-medis.update', $alat->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group mb-3">
                    <label for="nama">Nama Alat</label>
                    <input type="text" name="nama" class="form-control" value="{{ $alat->nama }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="tipe">Tipe Alat</label>
                    <input type="text" name="tipe" class="form-control" value="{{ $alat->tipe }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="lokasi">Lokasi Penempatan</label>
                    <input type="text" name="lokasi" class="form-control" value="{{ $alat->lokasi }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="kondisi">Kondisi Alat</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="Baik" {{ $alat->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak" {{ $alat->kondisi == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="Perbaikan" {{ $alat->kondisi == 'Perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    </select>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-warning">Perbarui Data</button>
                    <a href="{{ route('alat-medis.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection