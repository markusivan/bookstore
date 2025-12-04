<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the dashboard for customer.
     */
    public function index()
    {
        return view('customers.dashboard.index', [
            'user' => Auth::user()
        ]);
    }
}
