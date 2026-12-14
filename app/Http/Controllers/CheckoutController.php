<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderSummary;
use Illuminate\Support\Facades\Auth;
use App\Models\orders;
use App\Models\order_items;
use App\Models\products;

class CheckoutController extends Controller
{
    public function processCheckout(Request $request)
    {
        try {
            // ✅ Validate the incoming request data
            $request->validate([
                'cart_data' => 'required|array',
                'cart_data.*.id' => 'required',
                'cart_data.*.name' => 'required|string',
                'cart_data.*.price' => 'required|numeric',
                'cart_data.*.quantity' => 'required|integer|min:1',
                'order_summary' => 'required|array',
                'payment_method' => 'required|array',
                'payment_method.method' => 'required|string|in:cash,gcash,bank'
            ]);

            // ✅ Get validated cart data and order summary
            $cartData = $request->input('cart_data');
            $orderSummary = $request->input('order_summary');
            $paymentMethod = $request->input('payment_method');
            
            // ✅ Get the authenticated user
            $user = Auth::user();

            if (!$user) {
                throw new \Exception('User not authenticated');
            }

            // ✅ Use database transaction with row-level locking to ensure stock & price integrity
            DB::beginTransaction();

            try {
                $lockedItems = $this->lockAndValidateProducts($cartData);
                if (!$lockedItems['valid']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => $lockedItems['message'],
                        'out_of_stock_items' => $lockedItems['out_of_stock_items']
                    ], 400);
                }

                // ✅ Create order record using authoritative server-side totals
                $order = $this->createOrder($lockedItems['items'], $lockedItems['total'], $user, $paymentMethod);

                // ✅ Create order items and decrease stock atomically
                $this->createOrderItemsAndDecreaseStock($order, $lockedItems['items']);

                DB::commit();
            } catch (\Exception $dbException) {
                DB::rollBack();
                throw $dbException;
            }
            
            // ✅ Try to send the order summary email (optional - won't fail checkout if email fails)
            $emailSent = false;
            $emailError = null;
            
            try {
                // Check if email is configured
                $mailDriver = Config::get('mail.default');
                $mailHost = Config::get('mail.mailers.smtp.host');
                
                if ($mailDriver && $mailDriver !== 'array' && $mailHost) {
                    Mail::to($user->email)->send(new OrderSummary($cartData, $orderSummary, $user, $order));
                    $emailSent = true;
                    Log::info('Order confirmation email sent successfully', [
                        'order_id' => $order->order_id,
                        'user_email' => $user->email
                    ]);
                } else {
                    Log::warning('Email not configured - skipping email send', [
                        'order_id' => $order->order_id
                    ]);
                    $emailError = 'Email not configured';
                }
            } catch (\Exception $emailException) {
                // Log email error but don't fail the checkout
                Log::error('Failed to send order confirmation email', [
                    'error' => $emailException->getMessage(),
                    'order_id' => $order->order_id,
                    'user_email' => $user->email
                ]);
                $emailError = $emailException->getMessage();
            }
            
            $message = 'Order processed successfully!';
            if ($emailSent) {
                $message .= ' Check your email for confirmation.';
            } else {
                $message .= ' (Note: Email notification not sent - please configure email settings)';
            }
            
            return response()->json([
                'success' => true,
                'message' => $message,
                'order_number' => $order->order_number,
                'email_sent' => $emailSent,
                'email_error' => $emailError
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Checkout validation error', [
                'errors' => $e->errors()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Invalid order data. Please check your cart.',
                'errors' => $e->errors()
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Checkout error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process order: ' . $e->getMessage(),
                'error' => $e->getMessage(),
                'error_type' => get_class($e)
            ], 500);
        }
    }

    // ✅ Create Order using your existing orders model
    private function createOrder($validatedItems, $serverTotal, $user, $paymentMethod)
    {
        // Generate order name from cart items (truncated to 50 chars for VARCHAR(50))
        $orderName = $this->generateOrderName($validatedItems);

        // Generate unique order number
        $orderNumber = $this->generateOrderNumber();

        // Extract payment method type
        $paymentMethodType = $paymentMethod['method'];

        // Cash orders need to be paid on pickup ('pending'); GCash/Bank are 'paid'
        $paymentStatus = ($paymentMethodType === 'cash') ? 'pending' : 'paid';

        $order = orders::create([
            'user_id' => $user->user_id,
            'employee_id' => null,
            'order_name' => $orderName,
            'order_number' => $orderNumber,
            'order_payment_method' => $paymentMethodType,
            'order_total_price' => $serverTotal,
            'payment_status' => $paymentStatus,
            'order_date' => now(),
        ]);

        return $order;
    }

    private function generateOrderName($validatedItems)
    {
        $itemNames = array_map(function ($item) {
            $product = $item['product'];
            return $product->product_name . ' (x' . $item['quantity'] . ')';
        }, $validatedItems);

        $baseName = implode(', ', $itemNames);

        return mb_strimwidth($baseName, 0, 50, '...');
    }

    private function generateOrderNumber()
    {
        $timestamp = substr(time(), -6);
        $random = rand(100, 999);

        return (int) ($timestamp . $random);
    }

    /**
     * Lock product rows, validate stock, and compute authoritative server-side totals.
     */
    private function lockAndValidateProducts($cartData)
    {
        $outOfStockItems = [];
        $validatedItems = [];
        $serverTotal = 0;

        foreach ($cartData as $item) {
            $product = products::where('product_id', $item['id'])->lockForUpdate()->first();

            if (!$product) {
                $outOfStockItems[] = [
                    'name' => $item['name'],
                    'reason' => 'Product not found'
                ];
                continue;
            }

            if ($product->product_stock < $item['quantity']) {
                $outOfStockItems[] = [
                    'name' => $product->product_name,
                    'requested' => $item['quantity'],
                    'available' => $product->product_stock
                ];
                continue;
            }

            $lineTotal = (float) $product->product_price * (int) $item['quantity'];
            $serverTotal += $lineTotal;

            $validatedItems[] = [
                'product' => $product,
                'quantity' => (int) $item['quantity'],
            ];
        }

        if (!empty($outOfStockItems)) {
            return [
                'valid' => false,
                'message' => 'Some items in your cart are out of stock or have insufficient quantity. Please update your cart and try again.',
                'out_of_stock_items' => $outOfStockItems
            ];
        }

        return [
            'valid' => true,
            'items' => $validatedItems,
            'total' => round($serverTotal, 2),
        ];
    }

    /**
     * Create order items and decrease product stock
     */
    private function createOrderItemsAndDecreaseStock($order, $validatedItems)
    {
        foreach ($validatedItems as $item) {
            $product = $item['product'];
            $quantity = $item['quantity'];

            order_items::create([
                'order_id' => $order->order_id,
                'product_id' => $product->product_id,
                'product_name' => mb_strimwidth($product->product_name, 0, 50, '...'),
                'quantity' => $quantity,
                'unit_price' => $product->product_price
            ]);

            $product->product_stock -= $quantity;
            $product->save();

            Log::info('Stock decreased for product', [
                'product_id' => $product->product_id,
                'product_name' => $product->product_name,
                'quantity_ordered' => $quantity,
                'remaining_stock' => $product->product_stock
            ]);
        }
    }
}