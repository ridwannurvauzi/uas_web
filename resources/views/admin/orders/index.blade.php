@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page_title', 'Kelola Pesanan')

@section('content')
    <div class="admin-toolbar">
        <form method="GET" class="admin-search admin-filter-wide">
            <input name="q" value="{{ request('q') }}" placeholder="Cari nomor pesanan atau nama pembeli...">
            <select class="form-control" name="status" style="max-width:210px;border:0;background:#f8fafc">
                <option value="">Semua Status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button>Filter</button>
        </form>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>No Pesanan</th><th>Pembeli</th><th>Status</th><th>Item</th><th>Total</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->buyer_name }}<br><span class="muted">{{ $order->buyer_phone }}</span></td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                        <td>{{ $order->items_count }}</td>
                        <td>Rp{{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td><a class="btn btn-outline" href="{{ route('admin.orders.show', $order) }}">Kelola</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:18px">{{ $orders->links() }}</div>
@endsection
