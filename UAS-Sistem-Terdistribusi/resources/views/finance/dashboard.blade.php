<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Finance System - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">E-Finance Service</span>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3 shadow">
                    <div class="card-body">
                        <h5 class="card-title">Total Saldo (User ID: {{ $user_id }})</h5>
                        <h2 class="card-text">Rp {{ number_format($balance->amount ?? 0, 0, ',', '.') }}</h2>
                    </div>
                </div>

                <hr>
                <a href="/topup/{{ $user_id }}" class="btn btn-light btn-sm fw-bold">
                    ＋ Top Up Saldo
                </a>
            </div>

            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-white font-weight-bold">Riwayat Transaksi</div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Tipe</th>
                                    <th>Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($histories as $h)
                                <tr>
                                    <td>{{ $h->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $h->description }} <br> <small class="text-muted">Ref: {{ $h->reference_id }}</small></td>
                                    <td>
                                        <span class="badge {{ $h->type == 'debit' ? 'bg-success' : 'bg-danger' }}">
                                            {{ strtoupper($h->type) }}
                                        </span>
                                    </td>
                                    <td class="{{ $h->type == 'debit' ? 'text-success' : 'text-danger' }}">
                                        {{ $h->type == 'debit' ? '+' : '-' }} Rp {{ number_format($h->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada transaksi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>