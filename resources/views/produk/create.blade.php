<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow p-4 border-0">
    <h2 class="text-danger fw-bold mb-4 text-center">Tambah Produk</h2>

    {{-- Pesan sukses/error --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form tambah produk --}}
    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="form-label fw-semibold">Nama Produk</label>
        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama produk" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Harga (Rp)</label>
        <input type="number" name="harga" class="form-control" placeholder="Masukkan harga" required>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tulis deskripsi produk"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Foto Produk</label>
        <input type="file" name="foto" class="form-control">
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-danger px-4">Simpan</button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary px-4">Kembali</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
