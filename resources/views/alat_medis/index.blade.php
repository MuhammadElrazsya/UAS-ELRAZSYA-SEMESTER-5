@extends('app') 
@section('title','Daftar Alat Medis')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Daftar Alat Medis</h3>
            <a href="{{ route('alat-medis.create') }}" class="btn btn-primary">Tambah Alat Medis</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Alat</th>
                            <th>Tipe</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($data_alat as $index => $alat)
                        <tr>
                            <td>{{ $data_alat->firstItem() + $index }}</td>
                            <td>{{ $alat->nama }}</td>
                            <td>{{ $alat->tipe }}</td>
                            <td>{{ $alat->lokasi }}</td>
                            <td>
                                {{-- Menampilkan badge warna berdasarkan kondisi --}}
                                @if($alat->kondisi == 'Baik')
                                    <span class="badge bg-success">Baik</span>
                                @elseif($alat->kondisi == 'Rusak')
                                    <span class="badge bg-danger">Rusak</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $alat->kondisi }}</span>
                                @endif
                            </td>
                            <td style="width: 220px;">
                                <a href="{{ route('alat-medis.show', $alat->id) }}" class="btn btn-sm btn-info">Lihat</a>
                                <a href="{{ route('alat-medis.edit', $alat->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('alat-medis.destroy', $alat->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus alat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data alat medis.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                
                {{ $data_alat->links() }}
            </div>
        </div>
    </div>
@endsection