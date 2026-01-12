<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class OrderController extends Controller
{

    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('month')) {
            $monthNum = date('m', strtotime($request->month));
            $query->whereMonth('order_date', $monthNum);
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();

        return view('orders.allorders', compact('orders'));
    }

    public function store(Request $request)
{
    // Validation
    $request->validate([
        'order_number' => 'required|string|unique:orders,order_number',
        'buyer_paypal' => 'required|email',
        'pm_id'        => 'required|string',
        'order_date'   => 'required|date',
        'status'       => 'required|string',
        'market'       => 'required|string',

        'order_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        'review_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        'refund_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',

        'remarks'      => 'nullable|string',
    ]);

    // Image paths
    $orderImagePath  = null;
    $reviewImagePath = null;
    $refundImagePath = null;

    /* ---------- ORDER IMAGE ---------- */
    if ($request->hasFile('order_image')) {
        $image = $request->file('order_image');
        $name = time() . '_order_' . $image->getClientOriginalName();
        $destination = public_path('storage/orders/order');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $image->move($destination, $name);
        $orderImagePath = 'orders/order/' . $name;
    }

    /* ---------- REVIEW IMAGE ---------- */
    if ($request->hasFile('review_image')) {
        $image = $request->file('review_image');
        $name = time() . '_review_' . $image->getClientOriginalName();
        $destination = public_path('storage/orders/review');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $image->move($destination, $name);
        $reviewImagePath = 'orders/review/' . $name;
    }

    /* ---------- REFUND IMAGE ---------- */
    if ($request->hasFile('refund_image')) {
        $image = $request->file('refund_image');
        $name = time() . '_refund_' . $image->getClientOriginalName();
        $destination = public_path('storage/orders/refund');

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $image->move($destination, $name);
        $refundImagePath = 'orders/refund/' . $name;
    }

    // Create Order
    $order = Order::create([
        'order_image'  => $orderImagePath,
        'review_image' => $reviewImagePath,
        'refund_image' => $refundImagePath,
        'order_number' => $request->order_number,
        'buyer_paypal' => $request->buyer_paypal,
        'pm_id'        => $request->pm_id,
        'order_date'   => $request->order_date,
        'status'       => $request->status,
        'market'       => $request->market,
        'remarks'      => $request->remarks,
    ]);

    // Soft delete if status = deleted
    if ($request->status === 'deleted') {
        $order->delete();
    }

    return back()->with('success', 'Order added successfully!');
}



    public function ordered(Request $request)
    {
        $query = Order::where('status', 'ordered');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


        return view('orders.ordered', compact('orders'));
    }


    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->status = $request->status;
        if ($request->status === 'refunded') {

            $order->commission_status = 'unpaid';
            $order->commission_paid_at = null;
        } elseif ($request->status === 'completed') {

            $order->commission_status = 'paid';
            $order->commission_paid_at = now();
        } else {
            $order->commission_status = null;
            $order->commission_paid_at = null;
        }


        if ($request->status === 'deleted') {
            $order->save();
            $order->delete();
        } else {
            $order->save();
        }

        return back()->with('success', 'Order status updated!');
    }




    public function reviewedOrders(Request $request)
    {
        $query = Order::where('status', 'reviewed');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


        return view('orders.reviewed', compact('orders'));
    }


    public function show(Order $order)
    {
        return view('orders.vieworders', compact('order'));
    }

    public function refundedOrders(Request $request)
    {
        $query = Order::where('status', 'refunded');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


        return view('orders.refunded', compact('orders'));
    }

    public function completedOrders(Request $request)
    {
        $query = Order::where('status', 'completed');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();

        return view('orders.completed', compact('orders'));
    }

    public function canceledOrders(Request $request)
    {
        $query = Order::where('status', 'canceled');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


        return view('orders.canceled', compact('orders'));
    }

    public function edit(Order $order)
    {
        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->except(['order_image', 'review_image', 'refund_image', 'from']);
        if ($request->filled('market')) {
        $data['market'] = $request->market;
}
        if (empty($data['order_date'])) {
            $data['order_date'] = $order->order_date ?? now()->format('Y-m-d');
        }

        // Handle image uploads
        foreach (['order_image', 'review_image', 'refund_image'] as $img) {
            if ($request->hasFile($img)) {
                $data[$img] = $request->file($img)->store('orders', 'public');
            }
        }
        if (isset($data['status'])) {

            if ($data['status'] === 'refunded') {

                $data['commission_status'] = 'unpaid';
                $data['commission_paid_at'] = null;
            } elseif ($data['status'] === 'completed') {

                $data['commission_status'] = 'paid';
                $data['commission_paid_at'] = now();
            } else {
                $data['commission_status'] = null;
                $data['commission_paid_at'] = null;
            }
        }


        // Update the order
        $order->update($data);
        $redirectUrl = $request->input('from') ?? route('allorders');

        return redirect($redirectUrl)
            ->with('success', 'Order updated successfully!');
    }



    public function deletedOrders(Request $request)
    {
        $query = Order::onlyTrashed(); // sirf soft deleted orders

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


        return view('orders.deleted', compact('orders'));
    }


    public function forceDelete($id)
    {
        $order = Order::onlyTrashed()->findOrFail($id);

        // Delete image if exists
        if ($order->order_image) {
            Storage::disk('public')->delete($order->order_image);
        }

        $order->forceDelete(); // DB se permanently delete

        return redirect()->route('deleted')
            ->with('success', 'Order permanently deleted!');
    }

    public function onHoldOrders(Request $request)
    {
        $query = Order::where('status', 'on_hold');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();

        return view('orders.onhold', compact('orders'));
    }

    public function scamedOrders(Request $request)
    {
        $query = Order::where('status', 'scamed');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('buyer_paypal')) {
            $query->where('buyer_paypal', 'like', '%' . $request->buyer_paypal . '%');
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


        return view('orders.scamed', compact('orders'));
    }

    public function unpaidCommissions(Request $request)
    {
        $query = Order::where('commission_status', 'unpaid');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('pm_id')) {
            $query->where('pm_id', 'like', '%' . $request->pm_id . '%');
        }

        if ($request->filled('month')) {
            $monthNum = date('m', strtotime($request->month));
            $query->whereMonth('order_date', $monthNum);
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


        return view('commission.unpaid', compact('orders'));
    }



    public function updateCommissionStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Update commission status
        $order->commission_status = $request->commission_status;

        // Update order status based on commission status
        if ($request->commission_status == 'unpaid') {
            $order->status = 'refunded'; // unpaid ka case
        } elseif ($request->commission_status == 'paid') {
            $order->status = 'completed'; // paid ka case
        }

        $order->save();

        return back()->with('success', 'Commission status updated!');
    }



    public function paidCommissions(Request $request)
    {
        $query = Order::where('status', 'completed')
            ->where('commission_status', 'paid');

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('pm_id')) {
            $query->where('pm_id', 'like', '%' . $request->pm_id . '%');
        }

        if ($request->filled('month')) {
            $monthNum = date('m', strtotime($request->month));
            $query->whereMonth('order_date', $monthNum);
        }

        $orders = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


        return view('commission.paid', compact('orders'));
    }
}
