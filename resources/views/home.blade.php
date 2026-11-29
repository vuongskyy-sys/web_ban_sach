@extends('layouts.app')

@section('content')
<div class="container">
    <div class="p-5 mb-5 bg-white rounded-3 shadow-sm border text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold text-primary mb-3">Chào mừng đến với BookStore</h1>
                <p class="fs-5 text-muted mb-4">
                    Thế giới tri thức phong phú với hàng ngàn tựa sách hay nhất, giá tốt nhất và giao hàng tận nơi nhanh chóng.
                </p>
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
                    <a href="{{ route('books.index') }}" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-compass me-2"></i>Khám phá ngay
                    </a>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                        <i class="bi bi-cart3 me-2"></i>Giỏ hàng
                    </a>
                </div>
            </div>
            <div class="col-md-4 text-center mt-4 mt-md-0">
                <i class="bi bi-journal-bookmark-fill text-primary" style="font-size: 7rem;"></i>
            </div>
        </div>
    </div>

    @if ($saleBooks->isNotEmpty())
        <div class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3 fw-bold mb-0 text-danger">
                    <i class="bi bi-fire me-2"></i>Sách Đang Giảm Giá
                </h2>
                <a href="{{ route('books.index') }}" class="text-decoration-none fw-semibold">
                    Xem tất cả <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach ($saleBooks as $book)
                    <div class="col-6 col-md-3">
                        <div class="card h-100 shadow-sm border-0">
                            <a href="{{ route('books.show', $book->slug) }}" class="text-center p-3">
                                @if (!empty($book->image))
                                    <img src="{{ asset('storage/' . $book->image) }}" 
                                         alt="{{ $book->title }}" 
                                         class="img-fluid rounded" 
                                         style="height: 200px; object-fit: contain;"
                                         onerror="this.src='https://placehold.co/180x240?text=Sach';">
                                @else
                                    <img src="https://placehold.co/180x240?text=Sach" alt="{{ $book->title }}" class="img-fluid rounded" style="height: 200px; object-fit: contain;">
                                @endif
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title fw-semibold text-truncate mb-1" title="{{ $book->title }}">
                                    <a href="{{ route('books.show', $book->slug) }}" class="text-dark text-decoration-none">
                                        {{ $book->title }}
                                    </a>
                                </h6>
                                <small class="text-muted mb-2">{{ $book->author->name }}</small>
                                <div class="mt-auto">
                                    <div class="d-flex align-items-baseline gap-2 mb-2">
                                        <span class="text-danger fw-bold fs-5">
                                            {{ number_format($book->effective_price, 0, ',', '.') }} đ
                                        </span>
                                        <span class="text-muted small text-decoration-line-through">
                                            {{ number_format($book->price, 0, ',', '.') }} đ
                                        </span>
                                    </div>
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                            <i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 fw-bold mb-0">
                <i class="bi bi-star me-2 text-warning"></i>Sách Nổi Bật Mới Nhất
            </h2>
            <a href="{{ route('books.index') }}" class="text-decoration-none fw-semibold">
                Xem tất cả <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($featuredBooks as $book)
                <div class="col-6 col-md-3">
                    <div class="card h-100 shadow-sm border-0">
                        <a href="{{ route('books.show', $book->slug) }}" class="text-center p-3">
                            @if (!empty($book->image))
                                <img src="{{ asset('storage/' . $book->image) }}" 
                                     alt="{{ $book->title }}" 
                                     class="img-fluid rounded" 
                                     style="height: 200px; object-fit: contain;"
                                     onerror="this.src='https://placehold.co/180x240?text=Sach';">
                            @else
                                <img src="https://placehold.co/180x240?text=Sach" alt="{{ $book->title }}" class="img-fluid rounded" style="height: 200px; object-fit: contain;">
                            @endif
                        </a>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title fw-semibold text-truncate mb-1" title="{{ $book->title }}">
                                <a href="{{ route('books.show', $book->slug) }}" class="text-dark text-decoration-none">
                                    {{ $book->title }}
                                </a>
                            </h6>
                            <small class="text-muted mb-2">{{ $book->author->name }}</small>
                            <div class="mt-auto">
                                <div class="mb-2">
                                    <span class="text-danger fw-bold fs-5">
                                        {{ number_format($book->effective_price, 0, ',', '.') }} đ
                                    </span>
                                    @if ($book->sale_price && $book->sale_price < $book->price)
                                        <span class="text-muted small text-decoration-line-through ms-1">
                                            {{ number_format($book->price, 0, ',', '.') }} đ
                                        </span>
                                    @endif
                                </div>
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                        <i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
