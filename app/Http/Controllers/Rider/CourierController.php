<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\User;
use App\Notifications\StatusUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourierController extends Controller
{

    public function index(Request $request)
    {
        if (!Auth::check() || Auth::user()->usertype !== 'rider') {
            abort(403, 'Unauthorized access. Only riders allowed.');
        }
        
        $riderId = Auth::id(); 
        
        $query = Courier::where('rider_id', $riderId)
                        ->with('rider')
                        ->orderBy('created_at', 'desc');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('sendername', 'like', "%{$search}%")
                  ->orWhere('senderemail', 'like', "%{$search}%")
                  ->orWhere('receivername', 'like', "%{$search}%")
                  ->orWhere('receiveremail', 'like', "%{$search}%")
                  ->orWhere('phoneno', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        $couriers = $query->paginate(10);
        
        return view('partials.rider.couriers.index', compact('couriers'));
    }

    public function edit($id)
    {
        if (!Auth::check() || Auth::user()->usertype !== 'rider') {
            abort(403, 'Unauthorized access. Only riders allowed.');
        }
        
        $riderId = Auth::id();
        
    
        $courier = Courier::where('id', $id)
                          ->where('rider_id', $riderId)
                          ->firstOrFail();
        
        return view('partials.rider.couriers.edit', compact('courier'));
    }

   public function update(Request $request, $id)
{
    if (!Auth::check() || Auth::user()->usertype !== 'rider') {
        abort(403, 'Unauthorized access. Only riders allowed.');
    }
    
    $riderId = Auth::id();
    
    $request->validate([
        'status' => 'required|in:pending,accepted,in_transit,delivered,cancelled',
    ]);
    
    $courier = Courier::where('id', $id)
                      ->where('rider_id', $riderId)
                      ->firstOrFail();
    
    $oldStatus = $courier->status;
    $newStatus = $request->status;
    
    $courier->update([
        'status' => $newStatus
    ]);
    
    if ($oldStatus != $newStatus) {
        try {
            $courier->notify(new StatusUpdatedNotification($courier, $oldStatus, $newStatus));
            
            return redirect()->route('rider.couriers.index')
                ->with('success', 'Status updated! Email sent to ' . $courier->receiveremail);
            
        } catch (\Exception $e) {
            return redirect()->route('rider.couriers.index')
                ->with('warning', 'Status updated but email failed: ' . $e->getMessage());
        }
    }
    
    return redirect()->route('rider.couriers.index')
        ->with('success', 'Status updated successfully!');
}

    public function show($id)
    {
        if (!Auth::check() || Auth::user()->usertype !== 'rider') {
            abort(403, 'Unauthorized access. Only riders allowed.');
        }
        
        $riderId = Auth::id();
        
        $courier = Courier::where('id', $id)
                          ->where('rider_id', $riderId)
                          ->with('rider')
                          ->firstOrFail();
        
        return view('partials.rider.couriers.show', compact('courier'));
    }
}