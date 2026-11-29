@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Lịch sử đơn hàng</li>
        </ol>
    </nav>

    <h1 class="h3 fw-bold mb-4">
        <i class="bi bi-clock-history me-2 text-primary"></i>Lịch sử đơn hàng đã đặt
    </h1>

    @if ($orders->isEmpty())
        <div class="card p-5 text-center my-4 shadow-sm">
            <div class="mb-3">
                <i class="bi bi-receipt text-muted" style="font-size: 3.5rem;"></i>
            </div>
            <h5 class="fw-bold">Bạn chưa có đơn hàng nào</h5>
            <p class="text-muted mb-4">Hãy đặt mua những cuốn sách yêu thích để đơn hàng hiển thị tại đây.</p>
            <div>
                <a href="{{ route('books.index') }}" class="btn btn-primary px-4 py-2">
                    <i class="bi bi-book me-1"></i>Xem danh sách sách
                </a>
            </div>
        </div>
    @else
        <div class="card shadow-sm border-0 mb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Địa chỉ giao</th>
                            <th>Thanh toán</th>
                            <th>Trạng thái đơn</th>
                            <th class="text-end">Tổng tiền</th>
                            <th class="text-center">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="fw-bold text-primary">
                                    {{ $order->order_code }}
                                </td>
                                <td>
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td style="max-width: 250px;" class="text-truncate" title="{{ $order->shipping_address }}">
                                    {{ $order->shipping_address }}
                                </td>
                                <td>
                                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ strtoupper($order->payment_method) }} - {{ $order->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusBadges = [
                                            'pending' => 'bg-secondary',
                                            'processing' => 'bg-info text-dark',
                                            'shipping' => 'bg-primary',
                                            'completed' => 'bg-success',
                                            'cancelled' => 'bg-danger',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Chờ xác nhận',
                                            'processing' => 'Đang xử lý',
                                            'shipping' => 'Đang giao hàng',
                                            'completed' => 'Hoàn thành',
                                            'cancelled' => 'Đã hủy',
                                        ];
                                    @endphp
                                    <span class="badge {{ $statusBadges[$order->status] ?? 'bg-secondary' }}">
                                        {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-danger">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('checkout.success', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
