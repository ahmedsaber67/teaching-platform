<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'students' => User::where('role', User::ROLE_STUDENT)->count(),
                'active_subscriptions' => Subscription::where('status', Subscription::STATUS_ACTIVE)->count(),
                'revenue' => Payment::where('status', Payment::STATUS_PAID)->sum('amount_cents') / 100,
                'pending_payments' => Payment::where('status', Payment::STATUS_PENDING)->count(),
                'new_leads' => Lead::where('status', 'new')->count(),
                'courses' => Course::count(),
            ],
        ]);
    }
}
