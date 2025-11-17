<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Session;

class PaymentController extends Controller
{
    public function index()
    {
        return view('payment');
    }

    public function createOrder(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        // Create order
        $orderData = [
            'receipt'         => 'order_' . rand(1000, 9999),
            'amount'          => $request->amount * 100, // Convert to paise
            'currency'        => 'INR',
            'payment_capture' => 1 // Auto capture
        ];

        $razorpayOrder = $api->order->create($orderData);
        
        return response()->json([
            'order_id' => $razorpayOrder['id'],
            'razorpay_key' => env('RAZORPAY_KEY'),
            'amount' => $request->amount
        ]);
    }

    public function paymentSuccess(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $payment = $api->payment->fetch($request->razorpay_payment_id);
            $payment->capture(['amount' => $payment['amount']]);

            return response()->json([
                'status' => 'success',
                'payment_id' => $request->razorpay_payment_id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'failure',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
