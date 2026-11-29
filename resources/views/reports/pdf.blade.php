<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .page { padding: 28px 34px; }
        .header { border-bottom: 3px solid #4f46e5; padding-bottom: 16px; margin-bottom: 18px; }
        .eyebrow { color: #4f46e5; font-size: 9px; font-weight: bold; text-transform: uppercase; letter-spacing: 1.5px; }
        h1 { margin: 5px 0 4px; font-size: 22px; color: #0f172a; }
        .period { color: #64748b; }
        .summary { width: 100%; border-spacing: 8px 0; margin: 0 -8px 16px; }
        .summary td { width: 33.333%; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; }
        .summary .label { display: block; color: #64748b; font-size: 9px; text-transform: uppercase; letter-spacing: .6px; }
        .summary .value { display: block; margin-top: 6px; font-size: 14px; font-weight: bold; }
        .income { color: #047857; }
        .expense { color: #e11d48; }
        .net { color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 9px 8px; background: #f1f5f9; border-bottom: 1px solid #cbd5e1; color: #475569; font-size: 9px; text-transform: uppercase; letter-spacing: .5px; }
        tbody td { padding: 8px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        tbody tr:nth-child(even) td { background: #fbfdff; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .amount { font-weight: bold; white-space: nowrap; }
        .muted { color: #64748b; }
        .empty { padding: 30px 8px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <div class="eyebrow">Ringkasan keuangan</div>
            <h1>Laporan Keuangan</h1>
            <div class="period">Periode {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</div>
        </div>

        <table class="summary">
            <tr>
                <td>
                    <span class="label">Total pemasukan</span>
                    <span class="value income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                </td>
                <td>
                    <span class="label">Total pengeluaran</span>
                    <span class="value expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
                </td>
                <td>
                    <span class="label">Selisih periode</span>
                    <span class="value net">Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}</span>
                </td>
            </tr>
        </table>

        <h2>Statistik per Kategori</h2>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th class="text-center">Jumlah Transaksi</th>
                    <th class="text-right">Total Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categoryStats as $stat)
                    @php($isIncome = $stat->transactionType->code === 'income')
                    <tr>
                        <td>{{ $stat->category?->name ?? 'Tanpa kategori' }}</td>
                        <td class="{{ $isIncome ? 'income' : 'expense' }}">{{ $isIncome ? 'Pemasukan' : 'Pengeluaran' }}</td>
                        <td class="text-center">{{ $stat->transaction_count }}</td>
                        <td class="text-right amount {{ $isIncome ? 'income' : 'expense' }}">Rp {{ number_format($stat->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">Belum ada transaksi berkategori pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Kategori</th>
                    <th>Rekening</th>
                    <th class="text-right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    @php($isIncome = $trx->transactionType->code === 'income')
                    <tr>
                        <td class="muted">{{ \Carbon\Carbon::parse($trx->date)->format('d/m/Y') }}</td>
                        <td><strong>{{ $trx->description ?: 'Transaksi' }}</strong></td>
                        <td>{{ $trx->category->name ?? '-' }}</td>
                        <td>{{ $trx->account->name ?? '-' }}</td>
                        <td class="text-right amount {{ $isIncome ? 'income' : 'expense' }}">
                            {{ $isIncome ? '+' : '−' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>