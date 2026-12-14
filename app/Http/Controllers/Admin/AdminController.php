<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\coffee_shop_admin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

/**
 * Admin Controller
 * 
 * Manages admin operations for admin panel including:
 * - Viewing all admins
 * - Deleting admins
 */
class AdminController extends Controller
{
    /**
     * Display a listing of all admins
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Fetch all admins ordered by admin_id
            $admins = coffee_shop_admin::orderBy('admin_id', 'asc')->get();
            
            return view('Admin.admin_admins', compact('admins'));
        } catch (\Exception $e) {
            Log::error('Error fetching admins: ' . $e->getMessage());
            
            return view('Admin.admin_admins', [
                'admins' => [],
                'error' => 'Unable to fetch admins. Please try again later.'
            ]);
        }
    }

    /**
     * Remove the specified admin from storage
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            // Get the currently authenticated admin
            $currentAdmin = Auth::guard('admin')->user();
            
            // Prevent admin from deleting themselves
            if ($currentAdmin && $currentAdmin->admin_id == $id) {
                return redirect()->route('admin.admins')
                    ->with('error', 'You cannot delete your own account.');
            }
            
            $admin = coffee_shop_admin::findOrFail($id);
            $adminName = $admin->admin_name;
            
            $admin->delete();
            
            return redirect()->route('admin.admins')
                ->with('success', "Admin '{$adminName}' has been deleted successfully.");
        } catch (\Exception $e) {
            Log::error('Error deleting admin: ' . $e->getMessage());
            
            return redirect()->route('admin.admins')
                ->with('error', 'Unable to delete admin. Please try again.');
        }
    }
}

