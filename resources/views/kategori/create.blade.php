@extends('layouts.app')

@section('style-page')
<style>

/* Background */
.content-wrapper {
    background: linear-gradient(135deg, #f5f7ff, #eef1ff);
}

/* Header */
.page-header-custom {
    background: linear-gradient(135deg, #667eea, #764ba2);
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
    max-width: 500px;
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
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.2);
}

/* Label */
.form-label {
    font-weight: 500;
    margin-bottom: 5px;
}

/* Button */
.btn-save {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    padding: 10px 25px;
    border-radius: 50px;
    color: white;
    transition: 0.3s ease;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(118,75,162,0.3);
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
    <h2 class="mb-1">📂 Tambah Kategori</h2>
    <p class="mb-0">Tambahkan kategori baru untuk koleksi buku.</p>
</div>

<div class="glass-card">

    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label">Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   class="form-control form-control-modern"
                   placeholder="Contoh: Novel, Biografi, Komik"
                   required>
        </div>

        <div class="text-end">
            <a href="{{ route('kategori.index') }}" class="btn-back">
                ← Kembali
            </a>
            <button type="submit" class="btn-save">
                💾 Simpan Kategori
            </button>
        </div>

    </form>

</div>

@endsection
