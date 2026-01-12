<!DOCTYPE html>
<html>
<head>
    <title>Top Up Saldo</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center fw-bold">TOP UP SALDO</div>
                    <div class="card-body">
                        <form action="{{ route('finance.topup.process') }}" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $user_id }}">
                            
                            <div class="mb-3">
                                <label class="form-label">User ID</label>
                                <input type="text" class="form-control" value="{{ $user_id }}" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nominal Top Up (Rp)</label>
                                <input type="number" name="amount" class="form-control" placeholder="Contoh: 50000" required>
                                <small class="text-muted">Minimal Rp 1.000</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Tambah Saldo Sekarang</button>
                            <a href="/my-balance/{{ $user_id }}" class="btn btn-link w-100 mt-2 text-decoration-none text-muted">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>