<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\Message;

/**
 * Employee Dashboard Controller
 * 
 * Handles employee dashboard operations including:
 * - Viewing orders
 * - Updating order status
 * - Viewing messages
 */
class EmployeeDashboardController extends Controller
{
    /**
     * Display the employee dashboard with orders
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Fetch all orders with related user information
            $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
            
            return view('Employee.E_dashboard', compact('orders'));
        } catch (\Exception $e) {
            Log::error('Error fetching orders for employee: ' . $e->getMessage());
            
            return view('Employee.E_dashboard', [
                'orders' => [],
                'error' => 'Unable to fetch orders. Please try again later.'
            ]);
        }
    }

    /**
     * Update the specified order status
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateOrder(Request $request, $id)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'status' => 'required|in:pending,paid,completed'
            ]);

            // Find the order
            $order = Order::findOrFail($id);
            
            // Update the status and record which employee handled the order
            $order->status = $validated['status'];
            $order->employee_id = Auth::guard('employee')->id();
            $order->save();

            Log::info('Employee updated order status', [
                'employee_id' => Auth::guard('employee')->id(),
                'order_id' => $id,
                'new_status' => $validated['status']
            ]);

            return redirect()->route('employee.dashboard')
                ->with('success', 'Order status updated successfully!');
                
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('employee.dashboard')
                ->with('error', 'Order not found.');
                
        } catch (\Exception $e) {
            Log::error('Error updating order by employee: ' . $e->getMessage());
            
            return redirect()->route('employee.dashboard')
                ->with('error', 'Failed to update order. Please try again.');
        }
    }

    /**
     * Remove the specified order from storage
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteOrder($id)
    {
        try {
            // Find and delete the order
            $order = Order::findOrFail($id);
            $order->delete();

            Log::info('Employee deleted order', [
                'employee_id' => Auth::guard('employee')->id(),
                'order_id' => $id
            ]);

            return redirect()->route('employee.dashboard')
                ->with('success', 'Order deleted successfully!');
                
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('employee.dashboard')
                ->with('error', 'Order not found.');
                
        } catch (\Exception $e) {
            Log::error('Error deleting order by employee: ' . $e->getMessage());
            
            return redirect()->route('employee.dashboard')
                ->with('error', 'Failed to delete order. Please try again.');
        }
    }

    /**
     * Display messages for employee
     *
     * @return \Illuminate\View\View
     */
    public function messages()
    {
        try {
            // Fetch all messages ordered by newest first
            $messages = Message::with('user')
                ->orderBy('is_read', 'asc')
                ->orderBy('created_at', 'desc')
                ->get();
            
            return view('Employee.E_messages', compact('messages'));
        } catch (\Exception $e) {
            Log::error('Error fetching messages for employee: ' . $e->getMessage());
            
            return view('Employee.E_messages', [
                'messages' => collect([]),
                'error' => 'Unable to fetch messages. Please try again later.'
            ]);
        }
    }

    /**
     * Mark a message as read
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markMessageAsRead($id)
    {
        try {
            $message = Message::findOrFail($id);
            $message->is_read = true;
            $message->save();

            Log::info('Employee marked message as read', [
                'employee_id' => Auth::guard('employee')->id(),
                'message_id' => $id
            ]);

            return redirect()->route('employee.messages')
                ->with('success', 'Message marked as read.');
                
        } catch (\Exception $e) {
            Log::error('Error marking message as read by employee: ' . $e->getMessage());
            
            return redirect()->route('employee.messages')
                ->with('error', 'Failed to mark message as read.');
        }
    }

    /**
     * Delete a message
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteMessage($id)
    {
        try {
            $message = Message::findOrFail($id);
            $message->delete();

            Log::info('Employee deleted message', [
                'employee_id' => Auth::guard('employee')->id(),
                'message_id' => $id
            ]);

            return redirect()->route('employee.messages')
                ->with('success', 'Message deleted successfully.');
                
        } catch (\Exception $e) {
            Log::error('Error deleting message by employee: ' . $e->getMessage());
            
            return redirect()->route('employee.messages')
                ->with('error', 'Failed to delete message.');
        }
    }
}

