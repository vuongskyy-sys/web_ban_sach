@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 text-center p-4 p-md-5 mb-4">
                <div class="mb-3">
                    <span class="badge rounded-circle bg-success-subtle text-success p-3" style="font-size: 2.5rem;">
                        <i class="bi bi-check2-circle"></i>
                    </span>
                </div>
                <h2 class="fw-bold text-success mb-2">Đặt Hàng Thành Công!</h2>
                <p class="text-muted mb-4">
                    Cảm ơn bạn đã tin tưởng và mua sách tại BookStore. Mã đơn hàng của bạn là:
                    <span class="badge bg-primary fs-6 px-3 py-2 ms-1">{{ $order->order_code }}</span>
                </p>

                <div class="card bg-light border-0 text-start p-4 mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-info-circle me-2 text-primary"></i>Chi tiết thông tin đơn hàng
                    </h5>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <span class="text-muted d-block small">Người nhận hàng:</span>
                            <span class="fw-semibold">{{ $order->user->name }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block small">Số điện thoại liên hệ:</span>
                            <span class="fw-semibold">{{ $order->shipping_phone }}</span>
                        </div>
                        <div class="col-12">
                            <span class="text-muted d-block small">Địa chỉ nhận hàng:</span>
                            <span class="fw-semibold">{{ $order->shipping_address }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block small">Phương thức thanh toán:</span>
                            <span class="fw-semibold text-uppercase">
                                {{ $order->payment_method === 'cod' ? 'Tiền mặt khi nhận hàng (COD)' : 'VNPay Sandbox' }}
                            </span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block small">Trạng thái thanh toán:</span>
                            @if ($order->payment_status === 'paid')
                                <span class="badge bg-success">Đã thanh toán</span>
                            @else
                                <span class="badge bg-warning text-dark">Chưa thanh toán</span>
                            @endif
                        </div>
                        @if ($order->note)
                            <div class="col-12">
                                <span class="text-muted d-block small">Ghi chú:</span>
                                <span>{{ $order->note }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card border text-start mb-4">
                    <div class="card-header bg-white fw-bold">
                        <i class="bi bi-receipt me-2"></i>Danh sách sách đã đặt
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th>Tên sách</th>
                                    <th class="text-center">Số lượng</th>
                                    <th class="text-end">Đơn giá</th>
                                    <th class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">{{ $item->book->title ?? 'Sách' }}</span>
                                        </td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end">{{ number_format($item->price, 0, ',', '.') }} đ</td>
                                        <td class="text-end fw-semibold">
                                            {{ number_format($item->quantity * $item->price, 0, ',', '.') }} đ
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Tổng thanh toán:</td>
                                    <td class="text-end fw-bold text-danger fs-5">
                                        {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-outline-primary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i>Tiếp tục mua hàng
                    </a>
                    <a href="{{ route('orders.my') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-receipt me-1"></i>Xem lịch sử đơn hàng
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
