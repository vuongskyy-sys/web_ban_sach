<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống. Vui lòng chọn sách trước khi đặt hàng.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $user = Auth::user();

        return view('checkout.index', compact('cart', 'total', 'user'));
    }

    public function store(CheckoutRequest $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống. Vui lòng thêm sách vào giỏ hàng.');
        }

        try {
            $order = DB::transaction(function () use ($request, $cart) {
                $totalAmount = 0;

                foreach ($cart as $item) {
                    $book = Book::where('id', $item['book_id'])->lockForUpdate()->first();

                    if (!$book) {
                        throw new Exception('Sách "' . $item['title'] . '" không còn tồn tại trong kho hệ thống.');
                    }

                    if ($book->stock < $item['quantity']) {
                        throw new Exception('Sách "' . $book->title . '" không đủ số lượng trong kho (chỉ còn ' . $book->stock . ' cuốn, bạn đặt ' . $item['quantity'] . ' cuốn).');
                    }

                    $totalAmount += $item['price'] * $item['quantity'];
                }

                $lastOrder = Order::latest('id')->first();
                $nextSequence = $lastOrder ? ($lastOrder->id + 1) : 1001;
                $orderCode = 'DH' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

                while (Order::where('order_code', $orderCode)->exists()) {
                    $nextSequence++;
                    $orderCode = 'DH' . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'order_code' => $orderCode,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'unpaid',
                    'shipping_address' => $request->shipping_address,
                    'shipping_phone' => $request->shipping_phone,
                    'note' => $request->note,
                ]);

                foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'book_id' => $item['book_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);

                    Book::where('id', $item['book_id'])->decrement('stock', $item['quantity']);
                }

                session()->forget('cart');

                return $order;
            });

            if ($request->payment_method === 'vnpay') {
                return $this->createVnpayPayment($order);
            }

            return redirect()->route('checkout.success', $order->id)->with(
                'success',
                'Đặt hàng thành công! Đơn hàng ' . $order->order_code . ' đã được ghi nhận và đang chờ xử lý.'
            );
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function success($id)
    {
        $order = Order::with(['items.book', 'user'])
            ->where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }

    public function vnpayReturn(Request $request)
    {
        $vnpResponseCode = $request->get('vnp_ResponseCode');
        $orderCode = $request->get('vnp_TxnRef');

        if ($orderCode) {
            $order = Order::where('order_code', $orderCode)
                ->where('user_id', Auth::id())
                ->first();

            if ($order && $vnpResponseCode === '00') {
                $order->update(['payment_status' => 'paid']);

                return redirect()->route('checkout.success', $order->id)->with(
                    'success',
                    'Thanh toán VNPay thành công cho đơn hàng ' . $order->order_code . '!'
                );
            }
        }

        return redirect()->route('cart.index')->with(
            'error',
            'Giao dịch VNPay không thành công hoặc đã bị hủy bỏ.'
        );
    }

    protected function createVnpayPayment(Order $order)
    {
        $vnpUrl = env('VNP_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
        $vnpTmnCode = env('VNP_TMNCODE', 'SANDBOXCODE');
        $vnpHashSecret = env('VNP_HASHSECRET', 'SANDBOXSECRET');
        $vnpReturnurl = route('vnpay.return');

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $vnpTmnCode,
            'vnp_Amount' => (int) ($order->total_amount * 100),
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => date('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => request()->ip() ?? '127.0.0.1',
            'vnp_Locale' => 'vn',
            'vnp_OrderInfo' => 'Thanh toan don hang ' . $order->order_code,
            'vnp_OrderType' => 'billpayment',
            'vnp_ReturnUrl' => $vnpReturnurl,
            'vnp_TxnRef' => $order->order_code,
        ];

        ksort($inputData);
        $query = '';
        $hashdata = '';
        $i = 0;

        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . '=' . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . '=' . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . '=' . urlencode($value) . '&';
        }

        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnpHashSecret);
        $paymentUrl = $vnpUrl . '?' . $query . 'vnp_SecureHash=' . $vnpSecureHash;

        return redirect($paymentUrl);
    }
}
