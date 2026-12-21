<?php

namespace App\Http\Controllers\Executor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Proposal;

class ExecutorDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $myOrders = Order::whereHas('proposals', function ($q) use ($user) {
            $q->where('executor_id', $user->id)->where('status', 'accepted');
        })->with(['category', 'subcategory'])->latest()->limit(5)->get();

        $availableCount = Order::where('status', 'open')->count();
        $proposalsCount = Proposal::where('executor_id', $user->id)->count();

        return view('executor.dashboard', compact('myOrders', 'availableCount', 'proposalsCount'));
    }
}
