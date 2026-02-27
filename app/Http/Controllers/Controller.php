<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WelcomeController extends Controller
{
    public function index()
    {
        // Check if Database is actually connected
        $dbStatus = 'Disconnected';
        try {
            DB::connection()->getPdo();
            $dbStatus = 'Connected';
        } catch (\Exception $e) {
            $dbStatus = 'Error';
        }

        // Get Environment Details
        $data = [
            'projectName' => 'ACT1_SANTOS_STABLE',
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'dbStatus' => $dbStatus,
            'appKeyStatus' => config('app.key') ? 'Active' : 'Missing',
            'dbDriver' => config('database.default'),
        ];

        return view('welcome', $data);
    }
}