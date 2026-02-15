@extends('layouts.app')

@section('style-page')
<style>

/* Background subtle */
.content-wrapper {
    background: linear-gradient(135deg, #f5f7ff, #eef1ff);
}

/* Header */
.page-header-custom {
    background: linear-gradient(135deg, #11998e, #38ef7d);
    color: white;
    padding: 25px;
    border-radius: 20px;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Glass Card */
.glass-card {
    background: rgba(255,255,255,0.8);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
}

/* Button Modern */
.btn-modern {
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    color: white;
    padding: 8px 18px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s ease;
}

.btn-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0,114,255,0.3);
    color: white;
}

/* Table */
.table-modern {
    border-collapse: separate;
    border-spacing: 0 10px;
}

.table-modern thead th {
    border: none;
    font-weight: 600;
    color: #555;
}

.table-modern tbody tr {
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-radius: 15px;
    transition: 0.3s ease;
}

.table-modern tbody tr:hover {
    transform: scale(1.01);
}

.table-modern td {
    border-top: none;
    padding: 15px;
    vertical-align: middle;
}

/* Badge Kategori */
.badge-modern {
    background: #eef2ff;
    color: #4f46e5;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
}

/* Delete Button */
.btn-delete {
    background: #ff4d6d;
    border: none;
    padding: 6px 14px;
    border-radius: 30px;
    color: white;
    transition: 0.3s ease;
}

.btn-delete:hover {
    background: #e03150;
    transform: scale(1.05);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 40px;
    color: #888;
}

</style>
@endsection


@section('content')

<div class="page-header-custom">
    <h2 class="mb-1">📚 Data Buku</h2>
    <p class="mb-0">Kelola koleksi buku berdasarkan kategori.</p>
</div>

<div class="glass-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Daftar Buku</h5>
        <a href="{{ route('buku.create') }}" class="btn-modern">
            + Tambah Buku
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-3">
            {{ session('success') }}
        </div>
    @endif

    @if($bukus->count() > 0)

    <table class="table table-modern">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kode</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Kategori</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bukus as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->kode }}</td>
                <td>{{ $b->judul }}</td>
                <td>{{ $b->pengarang }}</td>
                <td>
                    <span class="badge-modern">
                        {{ $b->kategori->nama_kategori ?? '-' }}
                    </span>
                </td>
                <td class="text-center">
                    <form action="{{ route('buku.destroy', $b->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete">
                            🗑 Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @else

        <div class="empty-state">
            <h5>Belum ada buku 😔</h5>
            <p>Silakan tambahkan buku baru.</p>
        </div>

    @endif

</div>

@endsection
