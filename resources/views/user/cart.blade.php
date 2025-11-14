<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Keranjang | Warmed77</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --merah: #b00020; --merah-muda: #ff4b6e; }
    body { background: linear-gradient(135deg, #fff, #fff3f3); font-family: 'Poppins', sans-serif; }
    .btn-red { background: var(--merah); color:white; border:none; border-radius:25px; transition:0.3s; }
    .btn-red:hover { background: var(--merah-muda); transform:scale(1.05); box-shadow:0 0 10px rgba(255,75,110,0.4); }
    .card { border-radius:12px; box-shadow:0 4px 16px rgba(176,0,32,0.08); }
  </style>
</head>
<body>

<div class="container py-5">
  <h2 class="fw-bold text-danger mb-4 text-center">Keranjang Belanja</h2>

  @if(session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
  @elseif(session('error'))
    <div class="alert alert-danger text-center">{{ session('error') }}</div>
  @endif

  @if(empty($cart))
    <div class="text-center text-muted mt-5">
      <p>Keranjang masih kosong.</p>
      <a href="{{ route('user.produk.index') }}" class="btn btn-red mt-2">Kembali Belanja</a>
    </div>
  @else
    <div class="card p-4">
      <div class="table-responsive">
        <table class="table align-middle bg-white">
          <thead class="table-danger text-center">
            <tr>
              <th>Foto</th>
              <th>Nama</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody class="align-middle">
            @foreach($cart as $id => $item)
              <tr>
                <td class="text-center">
                  @if($item['foto'])
                    <img src="{{ asset('uploads/'.$item['foto']) }}" width="60" class="rounded">
                  @else
                    <img src="https://via.placeholder.com/60x60" alt="no image" class="rounded">
                  @endif
                </td>
                <td>{{ $item['nama'] }}</td>
                <td class="text-center">Rp {{ number_format($item['harga'],0,',','.') }}</td>
                <td class="text-center">{{ $item['qty'] }}</td>
                <td class="text-center">Rp {{ number_format($item['harga']*$item['qty'],0,',','.') }}</td>
                <td class="text-center">
                  <form action="{{ route('cart.remove', $id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger px-3">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
          <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-outline-secondary">Kosongkan</button>
          </form>
        </div>
        <h5 class="fw-bold text-end mb-0">Total: Rp {{ number_format($total,0,',','.') }}</h5>
      </div>

      <div class="text-end mt-4">
        <a href="{{ route('user.produk.index') }}" class="btn btn-outline-danger me-2">← Lanjut Belanja</a>
        <a href="{{ route('checkout.index') }}" class="btn btn-red px-4">Checkout</a>
      </div>
    </div>
  @endif
</div>

</body>
</html>
