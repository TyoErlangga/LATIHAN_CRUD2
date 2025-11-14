<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Checkout | Warmed77</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --merah: #b00020; --merah-muda: #ff4b6e; }
    body { background: linear-gradient(135deg,#fff,#fff3f3); font-family: 'Poppins', sans-serif; }
    .btn-red { background: var(--merah); color:#fff; border-radius:10px; border:none; }
    .btn-red:hover { background: var(--merah-muda); }
    .card { border-radius:12px; box-shadow:0 6px 20px rgba(176,0,32,0.08); }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card p-4">
        <h5 class="mb-3 text-danger fw-bold">Form Checkout</h5>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email (opsional)</label>
            <input type="email" name="email" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">No. HP / WhatsApp</label>
            <input type="text" name="no_hp" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Alamat Lengkap</label>
            <textarea name="alamat" rows="4" class="form-control" required></textarea>
          </div>

          <div class="d-flex justify-content-between">
            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-red">Bayar & Checkout</button>
          </div>
        </form>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-4">
        <h5 class="mb-3 text-danger fw-bold">Ringkasan Pesanan</h5>
        <ul class="list-group mb-3">
          @foreach($cart as $id => $item)
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <div>
                <div class="fw-semibold">{{ $item['nama'] }}</div>
                <small class="text-muted">Rp {{ number_format($item['harga'],0,',','.') }} × {{ $item['qty'] }}</small>
              </div>
              <div class="fw-bold">Rp {{ number_format($item['harga']*$item['qty'],0,',','.') }}</div>
            </li>
          @endforeach
        </ul>
        <div class="d-flex justify-content-between">
          <div class="text-muted">Total</div>
          <div class="fw-bold">Rp {{ number_format($total,0,',','.') }}</div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
