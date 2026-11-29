<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $id => $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if ($book->stock <= 0) {
            return redirect()->back()->with('error', 'Sách "' . $book->title . '" hiện đã hết hàng.');
        }

        $cart = session()->get('cart', []);
        $bookId = $book->id;
        $requestedQuantity = (int) $validated['quantity'];

        $existingQuantity = isset($cart[$bookId]) ? (int) $cart[$bookId]['quantity'] : 0;
        $newQuantity = $existingQuantity + $requestedQuantity;

        if ($newQuantity > $book->stock) {
            return redirect()->back()->with(
                'error',
                'Số lượng đặt mua (' . $newQuantity . ') vượt quá số lượng tồn kho hiện tại (' . $book->stock . ').'
            );
        }

        $unitPrice = ($book->sale_price !== null && $book->sale_price > 0 && $book->sale_price < $book->price)
            ? (float) $book->sale_price
            : (float) $book->price;

        $cart[$bookId] = [
            'book_id' => $book->id,
            'title' => $book->title,
            'slug' => $book->slug,
            'price' => $unitPrice,
            'original_price' => (float) $book->price,
            'quantity' => $newQuantity,
            'image' => $book->image,
            'stock' => (int) $book->stock,
        ];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Đã thêm "' . $book->title . '" vào giỏ hàng thành công.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);
        $bookId = (int) $validated['book_id'];
        $newQuantity = (int) $validated['quantity'];

        if (!isset($cart[$bookId])) {
            return redirect()->route('cart.index')->with('error', 'Sản phẩm không có trong giỏ hàng.');
        }

        if ($newQuantity <= 0) {
            unset($cart[$bookId]);
            session()->put('cart', $cart);

            return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }

        $book = Book::findOrFail($bookId);

        if ($newQuantity > $book->stock) {
            return redirect()->route('cart.index')->with(
                'error',
                'Số lượng yêu cầu (' . $newQuantity . ') vượt quá số lượng tồn kho (' . $book->stock . ').'
            );
        }

        $cart[$bookId]['quantity'] = $newQuantity;
        $cart[$bookId]['stock'] = (int) $book->stock;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cập nhật số lượng giỏ hàng thành công.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        $bookId = (int) $id;

        if (isset($cart[$bookId])) {
            unset($cart[$bookId]);
            session()->put('cart', $cart);
        }

        if (empty($cart)) {
            session()->forget('cart');
        }

        return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Đã làm trống giỏ hàng thành công.');
    }
}
