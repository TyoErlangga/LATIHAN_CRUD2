<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $produk->nama }} | Warmed77</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root { 
      --merah: #b00020; 
      --merah-muda: #ff4b6e; 
    }
    body {
      background: linear-gradient(135deg, #fff, #fff3f3);
      font-family: 'Poppins', sans-serif;
    }
    .btn-red {
      background: var(--merah);
      color: white;
      border: none;
      border-radius: 25px;
      padding: 10px 25px;
      transition: all 0.3s ease;
    }
    .btn-red:hover {
      background: var(--merah-muda);
      transform: scale(1.05);
      box-shadow: 0 0 10px rgba(255,75,110,0.6);
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      @if($produk->foto)
        <img src="{{ asset('uploads/'.$produk->foto) }}" class="img-fluid rounded shadow-sm">
      @else
        <img src="https://via.placeholder.com/400x400?text=No+Image" class="img-fluid rounded shadow-sm">
      @endif
    </div>

    <div class="col-md-6">
      <h2 class="fw-bold text-danger mb-3">{{ $produk->nama }}</h2>
      <p class="text-muted">{{ $produk->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
      <h4 class="fw-bold mb-4">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>

      {{-- Pesan sukses/error --}}
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <div class="d-flex gap-3">
        <a href="{{ route('user.produk.index') }}" class="btn btn-outline-dark">← Kembali</a>

        <form action="{{ route('cart.add', $produk->id) }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-red">Tambah ke Keranjang</button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
