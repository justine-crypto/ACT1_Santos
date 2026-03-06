<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

abstract class Controller
{
    public function index()
    {
        
        $dbStatus = 'Disconnected';
        try {
            DB::connection()->getPdo();
            $dbStatus = 'Connected';
        } catch (\Exception $e) {
            $dbStatus = 'Error';
        }

        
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