<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout {{ ucfirst($template->type) }}: {{ $template->name }}</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .checkout-box {
      margin-top: 50px;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
  </style>
  <script type="text/javascript" src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 checkout-box text-center">
        <img src="{{ $template->thumbnail_url }}" alt="Thumbnail" class="img-fluid mb-3 rounded"
          style="max-height: 200px; object-fit: cover;">
        <h4>Pembelian {{ ucfirst($template->type) }}</h4>
        <h4 class="mb-1">{{ $template->name }}</h4>
        <p class="text-muted mb-4">{{ ucfirst($template->type) }} Premium</p>

        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
          <span class="text-muted">Total Harga</span>
          @if($template->discount_price > 0)
              <div class="text-right">
                  <del class="text-muted" style="font-size: 1rem;">Rp {{ number_format($template->price, 0, ',', '.') }}</del><br>
                  <strong class="text-success" style="font-size: 1.5rem;">Rp {{ number_format($template->discount_price, 0, ',', '.') }}</strong>
              </div>
          @else
              <strong style="font-size: 1.5rem;">Rp {{ number_format($template->price, 0, ',', '.') }}</strong>
          @endif
        </div>

        <p class="text-muted small mb-4">Anda membeli lisensi untuk domain: <strong>{{ $client->domain }}</strong></p>

        @if($purchase->status === 'paid')
          <div class="alert alert-success">
            <i class="fa fa-check-circle"></i> Pembayaran Berhasil!
            <p class="mb-0 mt-2">Silakan kembali ke panel CMS Anda dan klik tombol <strong>Install Template</strong>.</p>
          </div>
        @else
          <button id="pay-button" class="btn btn-primary btn-lg w-100">Bayar Sekarang</button>
          <div id="result-message" class="mt-3"></div>
        @endif

      </div>
    </div>
  </div>

  @if($purchase->status !== 'paid')
    <script type="text/javascript">
      document.getElementById('pay-button').onclick = function () {
        snap.pay('{{ $purchase->snap_token }}', {
          onSuccess: function (result) {
            document.getElementById('result-message').innerHTML = '<div class="alert alert-success">Pembayaran berhasil diproses! Mengarahkan kembali ke CMS Anda...</div>';
            document.getElementById('pay-button').style.display = 'none';
            setTimeout(() => {
              window.location.reload();
            }, 2000);
          },
          onPending: function (result) {
            document.getElementById('result-message').innerHTML = '<div class="alert alert-warning">Menunggu pembayaran Anda!</div>';
          },
          onError: function (result) {
            document.getElementById('result-message').innerHTML = '<div class="alert alert-danger">Pembayaran gagal!</div>';
          },
          onClose: function () {
            console.log('customer closed the popup without finishing the payment');
          }
        });
      };
    </script>
  @endif
</body>

</html>