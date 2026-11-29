@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Giỏ hàng của bạn</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 fw-bold">
            <i class="bi bi-cart3 me-2 text-primary"></i>Giỏ hàng
        </h1>
        @if (!empty($cart) && count($cart) > 0)
            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa toàn bộ giỏ hàng không?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash3 me-1"></i>Xóa toàn bộ giỏ
                </button>
            </form>
        @endif
    </div>

    @if (empty($cart) || count($cart) === 0)
        <div class="card p-5 text-center my-4 shadow-sm">
            <div class="mb-3">
                <i class="bi bi-cart-x text-muted" style="font-size: 4rem;"></i>
            </div>
            <h4 class="fw-bold">Giỏ hàng của bạn hiện đang trống</h4>
            <p class="text-muted mb-4">Hãy khám phá hàng ngàn đầu sách hấp dẫn và thêm vào giỏ hàng ngay hôm nay!</p>
            <div>
                <a href="{{ route('books.index') }}" class="btn btn-primary px-4 py-2">
                    <i class="bi bi-book me-2"></i>Khám phá kho sách
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 45%;">Sản phẩm</th>
                                    <th scope="col" class="text-center" style="width: 15%;">Đơn giá</th>
                                    <th scope="col" class="text-center" style="width: 20%;">Số lượng</th>
                                    <th scope="col" class="text-end" style="width: 15%;">Thành tiền</th>
                                    <th scope="col" class="text-center" style="width: 5%;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart as $id => $item)
                                    @php
                                        $lineSubtotal = $item['price'] * $item['quantity'];
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 me-3">
                                                    @if (!empty($item['image']))
                                                        <img src="{{ asset('storage/' . $item['image']) }}" 
                                                             alt="{{ $item['title'] }}" 
                                                             class="rounded border" 
                                                             style="width: 60px; height: 80px; object-fit: cover;"
                                                             onerror="this.src='https://placehold.co/60x80?text=Sach';">
                                                    @else
                                                        <img src="https://placehold.co/60x80?text=Sach" alt="{{ $item['title'] }}" class="rounded border">
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1">
                                                    <a href="{{ route('books.show', $item['slug']) }}" class="text-decoration-none fw-semibold text-dark d-block mb-1">
                                                        {{ $item['title'] }}
                                                    </a>
                                                    <small class="text-muted d-block">
                                                        Tồn kho: <span class="fw-bold text-success">{{ $item['stock'] }}</span> cuốn
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="fw-bold text-danger">
                                                {{ number_format($item['price'], 0, ',', '.') }} đ
                                            </div>
                                            @if ($item['price'] < $item['original_price'])
                                                <div class="text-muted small text-decoration-line-through">
                                                    {{ number_format($item['original_price'], 0, ',', '.') }} đ
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center justify-content-center">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="book_id" value="{{ $item['book_id'] }}">
                                                <div class="input-group input-group-sm" style="width: 120px;">
                                                    <input type="number" 
                                                           name="quantity" 
                                                           value="{{ $item['quantity'] }}" 
                                                           min="1" 
                                                           max="{{ $item['stock'] }}" 
                                                           class="form-control text-center">
                                                    <button type="submit" class="btn btn-outline-secondary" title="Cập nhật số lượng">
                                                        <i class="bi bi-arrow-repeat"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="text-end fw-bold text-primary">
                                            {{ number_format($lineSubtotal, 0, ',', '.') }} đ
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('cart.remove', $item['book_id']) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa cuốn sách này khỏi giỏ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Xóa cuốn sách">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('books.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-1"></i>Tiếp tục chọn thêm sách
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm p-4 sticky-top" style="top: 80px;">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Tóm tắt đơn hàng</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tạm tính:</span>
                        <span class="fw-semibold">{{ number_format($total, 0, ',', '.') }} đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Phí vận chuyển:</span>
                        <span class="text-success fw-semibold">Miễn phí</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold fs-5">Tổng thanh toán:</span>
                        <span class="fw-bold fs-4 text-danger">{{ number_format($total, 0, ',', '.') }} đ</span>
                    </div>

                    @auth
                        <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg w-100 py-3 fw-bold shadow-sm">
                            <i class="bi bi-credit-card me-2"></i>Tiến hành đặt hàng
                        </a>
                    @else
                        <div class="alert alert-info py-2 small mb-3">
                            <i class="bi bi-info-circle me-1"></i>Bạn cần đăng nhập để tiến hành đặt hàng.
                        </div>
                        <a href="/login" class="btn btn-primary btn-lg w-100 py-3 fw-bold shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập để đặt hàng
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
