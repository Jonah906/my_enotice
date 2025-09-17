<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    public function settings()
    {
        $data['settings'] = Subscription::where('user', Auth::user()->id)->get();
        return view('settings', $data);

    }
}
