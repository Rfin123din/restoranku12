@extends('admin.layouts.master')
@section('title', 'Daftar Pesanan')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/admin/extensions/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/compiled/css/table-datatable.css') }}">
<style>
    .orders-table {
        width: 100%;
        min-width: 1360px;
        table-layout: fixed;
    }

    .orders-table th,
    .orders-table td {
        padding: 0.75rem;
        vertical-align: middle;
        white-space: normal;
        overflow-wrap: break-word;
    }

    .orders-table thead th { text-align: center; }
    .orders-table th:nth-child(1), .orders-table td:nth-child(1) { width: 55px; text-align: center; }
    .orders-table th:nth-child(2), .orders-table td:nth-child(2) { width: 130px; }
    .orders-table th:nth-child(3), .orders-table td:nth-child(3) { width: 180px; }
    .orders-table th:nth-child(4), .orders-table td:nth-child(4) { width: 125px; white-space: nowrap; }
    .orders-table th:nth-child(5), .orders-table td:nth-child(5) { width: 100px; text-align: center; }
    .orders-table th:nth-child(6), .orders-table td:nth-child(6) { width: 85px; text-align: center; }
    .orders-table th:nth-child(7), .orders-table td:nth-child(7) { width: 180px; }
    .orders-table th:nth-child(8), .orders-table td:nth-child(8) { width: 140px; }
    .orders-table th:nth-child(9), .orders-table td:nth-child(9) {
        width: 150px;
        white-space: nowrap;
        overflow-wrap: normal;
    }
    .orders-table th:nth-child(10), .orders-table td:nth-child(10) { width: 210px; text-align: center; }

    .orders-table td:nth-child(10) .d-flex { flex-wrap: wrap; }
</style>
@endsection

@section('content')
<div class="page-heading orders-page">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Daftar Pesanan</h3>
                <p class="text-subtitle text-muted">Informasi Pesanan yang Masuk</p>
            </div>
            {{-- <div class="col-12 col-md-6 order-md-2 order-first">
                <a href="{{ route('items.create') }}" class="btn btn-primary float-start float-lg-end">
                    <i class="bi bi-plus"></i>
                    Tambah Menu
                </a>
            </div> --}}
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <p><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="table-responsive">
                <table class="table table-striped orders-table" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>No. Meja</th>
                            <th>Metode Pembayaran</th>
                            <th>Catatan</th>
                            <th>Dibuat Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        <tr>

                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $order->order_code }}</td>
                            <td>{{ $order->user->fullname }}</td>
                            <td>{{ 'Rp'. number_format($order->grand_total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $order->status == 'settlement' ? 'bg-success' : ($order->status == 'pending' ? 'bg-warning' : ($order->status == 'cooked' ? 'bg-primary' : 'bg-danger')) }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td>{{ $order->table_number }}</td>
                            <td>{{ $order->payment_method }}</td>
                            <td>{{ $order->note ?? '-' }}</td>
                            <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                            <td class="align-middle">
                                <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                                <a href="{{ route('orders.show', $order->id) }}"
                                    class="btn btn-primary btn-sm d-inline-flex align-items-center gap-2 text-decoration-none">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                    <span>Lihat</span>
                                </a>
                                @php($roleName = optional(optional(Auth::user())->role)->role_name)
                                @if ($roleName == 'admin' || $roleName == 'cashier')
                                    @if ($order->status == 'pending' && $order->payment_method == 'tunai')
                                        <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-check-circle"></i> Terima Pembayaran
                                            </button>
                                        </form>
                                    @endif
                                @elseif($roleName == 'chef' && $order->status == 'settlement')
                                    <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-check-circle"></i> Pesanan Siap
                                        </button>
                                    </form>
                                @endif
                                </div>
                            </td>
                        </tr>

                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>

    </section>
</div>
@endsection

@section('script')
<script src="{{ asset('assets/admin/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
<script src="{{ asset('assets/admin/static/js/pages/simple-datatables.js') }}"></script>
@endsection
