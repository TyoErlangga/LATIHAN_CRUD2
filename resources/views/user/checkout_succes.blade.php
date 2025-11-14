<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pembayaran Berhasil | Warmed77</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --merah: #b00020; }
    body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg,#fff,#fff3f3); }
    .card { border-radius:12px; box-shadow:0 6px 20px rgba(176,0,32,0.06); }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-danger">Terima kasih!</h2>
    <p class="text-muted">Pesanan kamu sudah berhasil diproses.</p>
  </div>

  <div class="card p-4 mb-4">
    <h5 class="mb-3">Ringkasan Pesanan — #{{ $order->id }}</h5>
    <div class="row">
      <div class="col-md-6">
        <p><strong>Nama:</strong> {{ $order->nama }}</p>
        <p><strong>Email:</strong> {{ $order->email ?? '-' }}</p>
        <p><strong>No HP:</strong> {{ $order->no_hp ?? '-' }}</p>
      </div>
      <div class="col-md-6">
        <p><strong>Total:</strong> Rp {{ number_format($order->total,0,',','.') }}</p>
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
      </div>
    </div>

    <hr>

    <h6>Items</h6>
    <ul class="list-group mb-3">
      @foreach($order->items as $it)
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            <div class="fw-semibold">{{ $it->nama_produk }}</div>
            <small class="text-muted">Rp {{ number_format($it->harga,0,',','.') }} × {{ $it->qty }}</small>
          </div>
          <div class="fw-bold">Rp {{ number_format($it->subtotal,0,',','.') }}</div>
        </li>
      @endforeach
    </ul>

    <div class="text-end">
      <a href="{{ route('user.produk.index') }}" class="btn btn-danger">Kembali Belanja</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  window.addEventListener('load', () => {
    const modal = new bootstrap.Modal(document.createElement('div'))
  })
</script>
</body>
</html>
