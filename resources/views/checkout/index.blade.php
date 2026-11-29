@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Giỏ hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Xác nhận đặt hàng</li>
        </ol>
    </nav>

    <h1 class="h3 fw-bold mb-4">
        <i class="bi bi-bag-check me-2 text-primary"></i>Thông tin đặt hàng & Thanh toán
    </h1>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">
                    <i class="bi bi-geo-alt me-2 text-danger"></i>Địa chỉ nhận hàng
                </h5>

                <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Người nhận</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->name }}" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email tài khoản</label>
                            <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly disabled>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="shipping_phone" class="form-label fw-semibold">
                            Số điện thoại nhận hàng <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="shipping_phone" 
                               id="shipping_phone" 
                               class="form-control @error('shipping_phone') is-invalid @enderror" 
                               value="{{ old('shipping_phone', $user->phone) }}" 
                               placeholder="Ví dụ: 0987654321" 
                               required>
                        @error('shipping_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="shipping_address" class="form-label fw-semibold">
                            Địa chỉ giao hàng chi tiết <span class="text-danger">*</span>
                        </label>
                        <textarea name="shipping_address" 
                                  id="shipping_address" 
                                  rows="3" 
                                  class="form-control @error('shipping_address') is-invalid @enderror" 
                                  placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố" 
                                  required>{{ old('shipping_address', $user->address) }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="note" class="form-label fw-semibold">Ghi chú cho người bán / giao hàng</label>
                        <textarea name="note" 
                                  id="note" 
                                  rows="2" 
                                  class="form-control @error('note') is-invalid @enderror" 
                                  placeholder="Ví dụ: Giao hàng vào giờ hành chính, gọi trước khi đến...">{{ old('note') }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-wallet2 me-2 text-primary"></i>Phương thức thanh toán
                    </h5>

                    <div class="mb-4">
                        <div class="form-check p-3 border rounded mb-2 bg-white">
                            <input class="form-check-input ms-0 me-3" 
                                   type="radio" 
                                   name="payment_method" 
                                   id="payment_cod" 
                                   value="cod" 
                                   {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}>
                            <label class="form-check-label d-flex align-items-center" for="payment_cod">
                                <i class="bi bi-cash-stack text-success fs-4 me-3"></i>
                                <div>
                                    <div class="fw-bold">Thanh toán khi nhận hàng (COD)</div>
                                    <small class="text-muted">Nhận sách tại nhà và thanh toán tiền mặt trực tiếp cho bưu tá.</small>
                                </div>
                            </label>
                        </div>

                        <div class="form-check p-3 border rounded bg-white">
                            <input class="form-check-input ms-0 me-3" 
                                   type="radio" 
                                   name="payment_method" 
                                   id="payment_vnpay" 
                                   value="vnpay" 
                                   {{ old('payment_method') === 'vnpay' ? 'checked' : '' }}>
                            <label class="form-check-label d-flex align-items-center" for="payment_vnpay">
                                <i class="bi bi-credit-card-2-front text-primary fs-4 me-3"></i>
                                <div>
                                    <div class="fw-bold">Thanh toán trực tuyến qua VNPAY Sandbox</div>
                                    <small class="text-muted">Hỗ trợ thẻ ATM nội địa, Internet Banking và quét mã VNPAY-QR.</small>
                                </div>
                            </label>
                        </div>
                        @error('payment_method')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-bold shadow-sm">
                        <i class="bi bi-check-circle me-2"></i>Xác nhận đặt hàng ngay
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm p-4 sticky-top" style="top: 80px;">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h5 class="fw-bold mb-0">Đơn hàng của bạn</h5>
                    <a href="{{ route('cart.index') }}" class="small text-decoration-none">
                        <i class="bi bi-pencil me-1"></i>Sửa
                    </a>
                </div>

                <div class="cart-review-list mb-3" style="max-height: 320px; overflow-y: auto;">
                    @foreach ($cart as $item)
                        @php
                            $itemSubtotal = $item['price'] * $item['quantity'];
                        @endphp
                        <div class="d-flex align-items-center py-2 border-bottom">
                            <div class="flex-shrink-0 me-3">
                                @if (!empty($item['image']))
                                    <img src="{{ asset('storage/' . $item['image']) }}" 
                                         alt="{{ $item['title'] }}" 
                                         class="rounded border" 
                                         style="width: 50px; height: 65px; object-fit: cover;"
                                         onerror="this.src='https://placehold.co/50x65?text=Sach';">
                                @else
                                    <img src="https://placehold.co/50x65?text=Sach" alt="{{ $item['title'] }}" class="rounded border">
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold text-truncate" style="max-width: 220px;" title="{{ $item['title'] }}">
                                    {{ $item['title'] }}
                                </div>
                                <small class="text-muted">
                                    {{ number_format($item['price'], 0, ',', '.') }} đ &times; {{ $item['quantity'] }}
                                </small>
                            </div>
                            <div class="text-end fw-bold">
                                {{ number_format($itemSubtotal, 0, ',', '.') }} đ
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tạm tính:</span>
                    <span class="fw-semibold">{{ number_format($total, 0, ',', '.') }} đ</span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Phí vận chuyển:</span>
                    <span class="text-success fw-semibold">Miễn phí toàn quốc</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold fs-5">Tổng cộng:</span>
                    <span class="fw-bold fs-4 text-danger">{{ number_format($total, 0, ',', '.') }} đ</span>
                </div>

                <small class="text-muted d-block text-center mt-3">
                    <i class="bi bi-shield-lock me-1"></i>Bảo mật thông tin đơn hàng theo tiêu chuẩn SSL
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
