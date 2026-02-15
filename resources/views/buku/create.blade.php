@extends('layouts.app')

@section('style-page')
<style>

/* Background */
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
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    max-width: 600px;
    margin: auto;
}

/* Form Control */
.form-control-modern {
    border-radius: 12px;
    padding: 10px 15px;
    border: 1px solid #ddd;
    transition: 0.3s;
}

.form-control-modern:focus {
    border-color: #11998e;
    box-shadow: 0 0 0 3px rgba(17,153,142,0.2);
}

/* Label */
.form-label {
    font-weight: 500;
    margin-bottom: 5px;
}

/* Button */
.btn-save {
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    border: none;
    padding: 10px 25px;
    border-radius: 50px;
    color: white;
    transition: 0.3s ease;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(0,114,255,0.3);
}

.btn-back {
    background: #6c757d;
    border: none;
    padding: 10px 25px;
    border-radius: 50px;
    color: white;
    margin-right: 10px;
}

</style>
@endsection


@section('content')

<div class="page-header-custom">
    <h2 class="mb-1">📚 Tambah Buku</h2>
    <p class="mb-0">Tambahkan koleksi buku baru ke dalam sistem.</p>
</div>

<div class="glass-card">

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Kode Buku</label>
            <input type="text" name="kode" class="form-control form-control-modern" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text" name="judul" class="form-control form-control-modern" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pengarang</label>
            <input type="text" name="pengarang" class="form-control form-control-modern" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-control form-control-modern" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}">
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="text-end">
            <a href="{{ route('buku.index') }}" class="btn-back">
                ← Kembali
            </a>
            <button type="submit" class="btn-save">
                💾 Simpan Buku
            </button>
        </div>

    </form>

</div>

@endsection
