<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WelcomeController extends Controller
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

        
        $allCategories = ['Electronics', 'Fashion', 'Home & Garden', 'Books'];

        
        $data = [
            'projectName'    => 'ACT1_SANTOS_STABLE',
            'phpVersion'     => PHP_VERSION,
            'laravelVersion' => app()->version(),
            'dbStatus'       => $dbStatus,
            'dbDriver'       => config('database.default'),
           
            'categories'     => $allCategories,
        ];

        
        return view('welcome', $data);
    }
}