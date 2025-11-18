<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Enums\PaymentStatus;
use App\Enums\BookingStatus;
use App\Http\Requests\StorePaymentRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Services\PaymentService;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Process payment for a booking
     */
    public function store(StorePaymentRequest $request, Booking $booking): JsonResponse
    {
        // Check if the booking belongs to the authenticated user
        if ($booking->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if booking is already paid
        if ($booking->status === BookingStatus::CONFIRMED) {
            return response()->json(['message' => 'This booking is already paid'], 400);
        }

        // Process payment
        $paymentResult = $this->paymentService->processPayment([
            'amount' => $booking->total_price,
            'currency' => $request->currency ?? 'USD',
            'payment_method' => $request->payment_method ?? 'stripe',
            'description' => "Payment for booking #{$booking->id}",
        ]);

        if (!$paymentResult['success']) {
            return response()->json([
                'message' => 'Payment processing failed',
                'error' => $paymentResult['message']
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Create payment record
            $payment = new Payment([
                'user_id' => auth()->id(),
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'currency' => $request->currency ?? 'USD',
                'payment_method' => $request->payment_method ?? 'stripe',
                'transaction_id' => $paymentResult['transaction_id'] ?? null,
                'status' => $paymentResult['status'] ?? PaymentStatus::PENDING,
                'metadata' => [
                    'description' => $paymentResult['message'] ?? 'Payment processed',
                    'payment_method_id' => $request->payment_method_id,
                ]
            ]);
            $payment->save();

            // Update booking status
            $booking->status = BookingStatus::CONFIRMED;
            $booking->payment_id = $payment->id;
            $booking->save();

            DB::commit();

            return response()->json([
                'message' => 'Payment processed successfully',
                'data' => [
                    'payment_id' => $payment->id,
                    'status' => $payment->status,
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'transaction_id' => $payment->transaction_id,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Payment processing failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show payment details
     */
    public function show(Payment $payment): JsonResponse
    {
        // Check if the payment belongs to the authenticated user
        if ($payment->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'data' => $payment->load('booking')
        ]);
    }
}