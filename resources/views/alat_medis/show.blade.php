@extends('app')
@section('title', 'Detail Alat Medis')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Detail Informasi Alat</h4>
            <a href="{{ route('alat-medis.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="30%">Nama Alat Medis</th>
                    <td>{{ $alat->nama }}</td>
                </tr>
                <tr>
                    <th>Tipe / Kategori</th>
                    <td>{{ $alat->tipe }}</td>
                </tr>
                <tr>
                    <th>Lokasi Penempatan</th>
                    <td>{{ $alat->lokasi }}</td>
                </tr>
                <tr>
                    <th>Kondisi Saat Ini</th>
                    <td>
                        <span class="badge {{ $alat->kondisi == 'Baik' ? 'bg-success' : 'bg-danger' }}">
                            {{ $alat->kondisi }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Terakhir Update</th>
                    <td>{{ $alat->updated_at->format('d M Y, H:i') }}</td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection