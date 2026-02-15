<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User; // Don't forget this line!

class DashboardController extends Controller
{
    public function index()
    {
        // This actually counts the rows in your 'users' table
        $userCount = User::count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_users' => $userCount,
                'active_projects' => 12,
                'notifications' => 5
            ]
        ]);
    }
}