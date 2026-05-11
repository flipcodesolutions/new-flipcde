<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Services;

class ServiceController extends Controller
{
    public function getAllService()
    {
        $service = Services::all();
        return response()->json([
            "status" => true,
            "message" => "Services fetch successfully",
            "data" => $service
        ]);
    }
}
