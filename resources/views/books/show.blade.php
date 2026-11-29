@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Sách</a></li>
            <li class="breadcrumb-item"><a href="{{ route('books.index', ['category' => $book->category->slug]) }}">{{ $book->category->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $book->title }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm border-0 p-4 mb-5">
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="p-2 border rounded bg-white">
                    @if (!empty($book->image))
                        <img src="{{ asset('storage/' . $book->image) }}" 
                             alt="{{ $book->title }}" 
                             class="img-fluid rounded" 
                             style="max-height: 420px; object-fit: contain;"
                             onerror="this.src='https://placehold.co/300x420?text=Sach';">
                    @else
                        <img src="https://placehold.co/300x420?text=Sach" alt="{{ $book->title }}" class="img-fluid rounded">
                    @endif
                </div>
            </div>

            <div class="col-md-8">
                <h1 class="h2 fw-bold mb-2">{{ $book->title }}</h1>
                
                <div class="mb-3 text-muted">
                    <span class="me-3">
                        <i class="bi bi-person me-1"></i>Tác giả: 
                        <strong class="text-dark">{{ $book->author->name }}</strong>
                    </span>
                    <span>
                        <i class="bi bi-tag me-1"></i>Thể loại: 
                        <span class="badge bg-secondary-subtle text-secondary">{{ $book->category->name }}</span>
                    </span>
                </div>

                <div class="card bg-light border-0 p-3 mb-4">
                    <div class="d-flex align-items-baseline gap-3">
                        <span class="fs-2 fw-bold text-danger">
                            {{ number_format($book->effective_price, 0, ',', '.') }} đ
                        </span>
                        @if ($book->sale_price && $book->sale_price < $book->price)
                            <span class="text-muted text-decoration-line-through fs-5">
                                {{ number_format($book->price, 0, ',', '.') }} đ
                            </span>
                            <span class="badge bg-danger">
                                -{{ round((($book->price - $book->sale_price) / $book->price) * 100) }}%
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mb-4">
                    <div class="fw-semibold mb-2">Tình trạng kho:</div>
                    @if ($book->stock > 0)
                        <span class="badge bg-success-subtle text-success fs-6 px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i>Còn hàng ({{ $book->stock }} cuốn sẵn sàng giao)
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger fs-6 px-3 py-2">
                            <i class="bi bi-x-circle me-1"></i>Tạm hết hàng
                        </span>
                    @endif
                </div>

                @if ($book->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <label for="quantity" class="fw-semibold mb-0">Số lượng mua:</label>
                            <div class="input-group" style="width: 140px;">
                                <input type="number" 
                                       name="quantity" 
                                       id="quantity" 
                                       value="1" 
                                       min="1" 
                                       max="{{ $book->stock }}" 
                                       class="form-control text-center" 
                                       required>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary btn-lg px-4 fw-semibold">
                                <i class="bi bi-cart-plus me-2"></i>Thêm vào giỏ hàng
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning mb-4">
                        <i class="bi bi-exclamation-triangle me-2"></i>Sách này hiện đang tạm hết hàng. Quý khách vui lòng quay lại sau.
                    </div>
                @endif

                <div class="border-top pt-4">
                    <h5 class="fw-bold mb-3">Mô tả nội dung sách</h5>
                    <div class="text-secondary lh-lg" style="white-space: pre-line;">
                        {{ $book->description }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($relatedBooks->isNotEmpty())
        <div class="mb-5">
            <h3 class="h4 fw-bold mb-4">Sách cùng thể loại</h3>
            <div class="row g-4">
                @foreach ($relatedBooks as $related)
                    <div class="col-6 col-md-3">
                        <div class="card h-100 shadow-sm border-0">
                            <a href="{{ route('books.show', $related->slug) }}" class="text-center p-3">
                                @if (!empty($related->image))
                                    <img src="{{ asset('storage/' . $related->image) }}" 
                                         alt="{{ $related->title }}" 
                                         class="img-fluid rounded" 
                                         style="height: 180px; object-fit: contain;"
                                         onerror="this.src='https://placehold.co/150x200?text=Sach';">
                                @else
                                    <img src="https://placehold.co/150x200?text=Sach" alt="{{ $related->title }}" class="img-fluid rounded" style="height: 180px; object-fit: contain;">
                                @endif
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title fw-semibold text-truncate mb-1" title="{{ $related->title }}">
                                    <a href="{{ route('books.show', $related->slug) }}" class="text-dark text-decoration-none">
                                        {{ $related->title }}
                                    </a>
                                </h6>
                                <small class="text-muted mb-2">{{ $related->author->name }}</small>
                                <div class="mt-auto">
                                    <span class="text-danger fw-bold">
                                        {{ number_format($related->effective_price, 0, ',', '.') }} đ
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
