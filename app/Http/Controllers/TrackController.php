<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('id') && !empty($request->id)) {
            $courier = Courier::with('rider')->find($request->id);
            
            if ($courier) {
                return view('partials.dashboard', compact('courier'));
            } else {
                $error = "No courier found with ID: " . $request->id;
                return view('partials.dashboard', compact('error'));
            }
        }
        return view('partials.dashboard');
    }
}