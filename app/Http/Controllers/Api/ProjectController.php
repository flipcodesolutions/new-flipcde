<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Projects;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function getAllProjects()
    {
        $project = Projects::all();
        return response()->json([
            "status" => true,
            "message" => "Projects data fetched successfully",
            "data" => $project
        ], 400);
    }
}
