@extends('layouts.app')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Danh sách sách</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card shadow-sm border-0 p-3 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">
                    <i class="bi bi-funnel me-1 text-primary"></i>Bộ lọc tìm kiếm
                </h5>

                <form action="{{ route('books.index') }}" method="GET">
                    <div class="mb-3">
                        <label for="keyword" class="form-label fw-semibold">Từ khóa</label>
                        <input type="text" 
                               name="keyword" 
                               id="keyword" 
                               class="form-control form-control-sm" 
                               value="{{ request('keyword') }}" 
                               placeholder="Tìm theo tên sách, tác giả...">
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label fw-semibold">Thể loại</label>
                        <select name="category" id="category" class="form-select form-select-sm">
                            <option value="">-- Tất cả thể loại --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="author" class="form-label fw-semibold">Tác giả</label>
                        <select name="author" id="author" class="form-select form-select-sm">
                            <option value="">-- Tất cả tác giả --</option>
                            @foreach ($authors as $aut)
                                <option value="{{ $aut->id }}" {{ request('author') == $aut->id ? 'selected' : '' }}>
                                    {{ $aut->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-search me-1"></i>Áp dụng lọc
                        </button>
                        @if (request()->hasAny(['keyword', 'category', 'author']))
                            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Xóa bộ lọc
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 fw-bold mb-0">Tất cả đầu sách</h1>
                <span class="text-muted small">
                    Tìm thấy <strong class="text-dark">{{ $books->total() }}</strong> đầu sách
                </span>
            </div>

            @if ($books->isEmpty())
                <div class="card p-5 text-center shadow-sm border-0">
                    <div class="mb-3">
                        <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold">Không tìm thấy sách phù hợp</h5>
                    <p class="text-muted mb-4">Vui lòng thử lại với từ khóa hoặc tiêu chí lọc khác.</p>
                    <div>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-primary btn-sm">
                            Xem tất cả sách
                        </a>
                    </div>
                </div>
            @else
                <div class="row g-4 mb-4">
                    @foreach ($books as $book)
                        <div class="col-6 col-md-4">
                            <div class="card h-100 shadow-sm border-0">
                                <a href="{{ route('books.show', $book->slug) }}" class="text-center p-3">
                                    @if (!empty($book->image))
                                        <img src="{{ asset('storage/' . $book->image) }}" 
                                             alt="{{ $book->title }}" 
                                             class="img-fluid rounded" 
                                             style="height: 190px; object-fit: contain;"
                                             onerror="this.src='https://placehold.co/160x220?text=Sach';">
                                    @else
                                        <img src="https://placehold.co/160x220?text=Sach" alt="{{ $book->title }}" class="img-fluid rounded" style="height: 190px; object-fit: contain;">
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
                                        @if ($book->stock > 0)
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                                    <i class="bi bi-cart-plus me-1"></i>Thêm vào giỏ
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-secondary btn-sm w-100" disabled>
                                                Hết hàng
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center">
                    {{ $books->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
