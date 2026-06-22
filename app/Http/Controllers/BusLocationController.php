<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BusLocationController extends Controller
{
    /* =========================================
       PUBLIC MAP PAGE (parents view)
    ========================================= */
    public function index()
    {
        return view('bus.index');
    }

    /* =========================================
       DRIVER PAGE (driver shares location)
    ========================================= */
    public function driver()
    {
        return view('bus.driver');
    }

    /* =========================================
       DRIVER SENDS LOCATION (POST)
    ========================================= */
    public function update(Request $request)
    {
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        DB::table('bus_locations')->where('id', 1)->update([
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
            'driver_name'  => $request->driver_name ?? 'School Bus Driver',
            'is_active'    => true,
            'last_updated' => now(),
            'updated_at'   => now(),
        ]);

        return response()->json(['success' => true]);
    }

    /* =========================================
       PARENTS FETCH LOCATION (GET)
    ========================================= */
    public function getLocation()
    {
        $bus = DB::table('bus_locations')->where('id', 1)->first();

        if (!$bus) {
            return response()->json(['active' => false]);
        }

        // Mark inactive if not updated in last 30 seconds
        $lastUpdated = strtotime($bus->last_updated);
        $isActive    = (time() - $lastUpdated) < 30;

        return response()->json([
            'active'       => $isActive,
            'latitude'     => $bus->latitude,
            'longitude'    => $bus->longitude,
            'driver_name'  => $bus->driver_name,
            'last_updated' => $bus->last_updated,
        ]);
    }

    /* =========================================
       DRIVER STOPS SHARING
    ========================================= */
    public function stop()
    {
        DB::table('bus_locations')->where('id', 1)->update([
            'is_active'  => false,
            'updated_at' => now(),
        ]);

        return response()->json(['success' => true]);
    }
}
