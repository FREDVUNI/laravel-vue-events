<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function commissionRate()
    {
        return response()->json(['commission_rate' => Setting::commissionRate()]);
    }

    public function updateCommissionRate(Request $request)
    {
        try {
            $data = $request->validate([
                'commission_rate' => 'required|numeric|min:0|max:100',
            ]);

            Setting::set('commission_rate', $data['commission_rate']);

            return response()->json(['commission_rate' => Setting::commissionRate()]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
}
