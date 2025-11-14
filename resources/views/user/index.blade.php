<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Katalog Produk | Warmed77</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --merah: #b00020; --merah-muda: #ff4b6e; --gelap: #1c1c1c; }
    body { background: linear-gradient(135deg, #fff, #fff3f3); font-family: 'Poppins', sans-serif; animation: fadeIn 0.6s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .navbar { background-color: var(--merah); box-shadow: 0 2px 10px rgba(0,0,0,.15); }
    .navbar-brand { font-weight: 700; color: white !important; }
    .btn-light { border-radius: 20px; font-weight: 500; }
    .card { border: none; border-radius: 18px; overflow: hidden; box-shadow: 0 5px 18px rgba(0, 0, 0, 0.1); transition: all 0.4s ease; }
    .card:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(176, 0, 32, 0.2); }
    .card img { height: 220px; object-fit: cover; transition: 0.4s; }
    .card:hover img { transform: scale(1.05); filter: brightness(1.1); }
    .btn-red { background: var(--merah); color: white; border-radius: 25px; transition: all 0.3s; font-weight: 500; border: none; }
    .btn-red:hover { background: var(--merah-muda); transform: scale(1.05); box-shadow: 0 0 12px rgba(255,75,110,0.6); }
    footer { margin-top: 60px; background-color: var(--gelap); color: #fff; padding: 25px 0; text-align: center; font-size: 14px; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container d-flex justify-content-between">
    <a class="navbar-brand" href="{{ route('user.produk.index') }}">Warmed77</a>
    <a href="{{ route('cart.index') }}" class="btn btn-light">Keranjang</a>
  </div>
</nav>

<div class="container py-5">
  <h2 class="fw-bold text-center text-danger mb-5">Katalog Produk</h2>
  <div class="row">
    @forelse($data as $item)
      <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 text-center">
          @if($item->foto)
            <img src="{{ asset('uploads/'.$item->foto) }}" class="card-img-top">
          @else
            <img src="https://via.placeholder.com/250x220?text=No+Image" class="card-img-top">
          @endif
          <div class="card-body">
            <h5 class="card-title text-danger">{{ $item->nama }}</h5>
            <p class="text-muted mb-3">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
            <a href="{{ route('user.produk.show', $item->id) }}" class="btn btn-red px-4">Lihat Detail</a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12 text-center text-muted">Belum ada produk tersedia.</div>
    @endforelse
  </div>
  <div class="d-flex justify-content-center mt-4">
    {{ $data->links('pagination::bootstrap-5') }}
  </div>
</div>

<footer>
  <p>© {{ date('Y') }} Warmed77 | Dibuat dengan ❤️ dan Laravel</p>
</footer>

</body>
</html>
