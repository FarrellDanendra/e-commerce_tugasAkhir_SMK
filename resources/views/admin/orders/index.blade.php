@include('admin.layouts.style')
@include('admin.layouts.sidebar')
<div class="main-panel">
    <div class="main-header">
        @include('admin.layouts.header')
    </div>
    @include('admin.layouts.script_admin')
    <title>Kelola Pesanan</title>
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Daftar Pesanan</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="add-row" class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Nama</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Tanggal Order</th>
                                            <th>Keterangan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $order)
                                            <tr>
                                                <td>{{ $order->order_id }}</td>
                                                <td>{{ $order->name }}</td>
                                                <td>Rp. {{ $order->total }}</td>
                                                <td>{{ ucfirst($order->status) }}</td>
                                                <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                                                <td>
                                                    @if ($order->status === 'paid')
                                                        <form action="{{ route('admin.order.update', $order->id) }}"
                                                            method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="btn btn-success">
                                                                <span class="btn-label">
                                                                    <i class="bi bi-truck"></i>
                                                                </span>
                                                                Kirim
                                                            </button>
                                                        </form>
                                                    @elseif ($order->status === 'pengiriman')
                                                        <span class="badge bg-success text">Barang telah dikirim</span>
                                                    @else
                                                        <span class="badge bg-secondary">Pembayaran tertunda</span>
                                                    @endif
                                                </td>
                                                <style>
                                                    span {
                                                        color: white;
                                                    }
                                                </style>
                                                <td>
                                                    @if ($order->status !== 'pending')
                                                        <form action="{{ route('admin.order.show', $order->id) }}"
                                                            method="GET" style="display:inline;">
                                                            <button type="submit" class="btn btn-info">
                                                                <span class="btn-label">
                                                                    <i class="bi bi-journal-text"></i>
                                                                </span>
                                                                Detail
                                                            </button>
                                                        </form>
                                                        <br><br>
                                                        <form action="{{ route('admin.order.invoice', $order->id) }}"
                                                            method="GET" style="display:inline;">
                                                            <button type="submit" class="btn btn-primary">
                                                                <span class="btn-label">
                                                                    <i class="bi bi-receipt"></i>
                                                                </span>
                                                                Invoice
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
