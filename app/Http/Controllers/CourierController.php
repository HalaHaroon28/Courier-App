<?php
// FILE PATH: app/Http/Controllers/CourierController.php

namespace App\Http\Controllers; // Namespace theek kiya

use App\Models\Courier;
use App\Models\User;
use App\Notifications\CourierAssignedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourierController extends Controller
{
    public function index(Request $request)
    {
        $query = Courier::with('rider')->orderBy('created_at', 'desc');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('sendername', 'like', "%{$search}%")
                    ->orWhere('senderemail', 'like', "%{$search}%")
                    ->orWhere('receivername', 'like', "%{$search}%")
                    ->orWhere('receiveremail', 'like', "%{$search}%")
                    ->orWhere('phoneno', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $couriers = $query->paginate(10);
        $riders = User::where('usertype', 'rider')->get();

        return view('partials.admin.couriers.index', compact('couriers', 'riders'));
    }

    public function create()
    {
        $riders = User::where('usertype', 'rider')->get();
        return view('partials.admin.couriers.create', compact('riders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sendername' => 'required|string|max:255',
            'senderemail' => 'required|email|max:255',
            'receivername' => 'required|string|max:255',
            'receiveremail' => 'required|email|max:255',
            'phoneno' => 'required|string|max:20',
            'address' => 'required|string',
            'status' => 'required|in:pending,accepted,in_transit,delivered,cancelled',
            'rider_id' => 'nullable|exists:users,id'
        ]);

        $courier = Courier::create($request->all());

        if ($request->has('rider_id') && !empty($request->rider_id)) {
            $rider = User::find($request->rider_id);
            if ($rider) {
                $rider->notify(new CourierAssignedNotification($courier));
            }
        }

        return redirect()->route('admin.couriers.index')->with('success', 'Courier created successfully!');
    }

    public function edit($id)
    {
        $courier = Courier::findOrFail($id);
        $riders = User::where('usertype', 'rider')->get();
        return view('partials.admin.couriers.edit', compact('courier', 'riders'));
    }

    public function update(Request $request, $id)
{
    $courier = Courier::findOrFail($id);
    $oldRiderId = $courier->rider_id;
    
    $courier->update($request->all());
    
    if ($request->has('rider_id') && $request->rider_id != $oldRiderId && !empty($request->rider_id)) {
        $rider = User::find($request->rider_id);
        if ($rider) {
            try {
                $rider->notify(new CourierAssignedNotification($courier));
                
                return redirect()->route('admin.couriers.index')
                    ->with('success', 'Courier updated and notification sent to ' . $rider->email);
                
            } catch (\Exception $e) {
                return redirect()->route('admin.couriers.index')
                    ->with('error', 'Courier updated but email failed: ' . $e->getMessage());
            }
        }
    }

    return redirect()->route('admin.couriers.index')
        ->with('success', 'Courier updated successfully! (No email sent - rider not changed)');
}

    public function destroy($id)
    {
        Courier::findOrFail($id)->delete();
        return redirect()->route('admin.couriers.index')->with('success', 'Courier deleted successfully!');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (is_array($ids) && count($ids) > 0) {
            // Delete the records
            \App\Models\Courier::whereIn('id', $ids)->delete();

            return redirect()->back()->with('success', count($ids) . ' couriers deleted successfully.');
        }

        return redirect()->back()->with('error', 'No couriers selected.');
    }
}
