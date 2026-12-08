<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Photographer;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $month = now()->startOfMonth();
        $income = Booking::whereNotNull('dp_paid_at')->where('dp_paid_at', '>=', $month)->sum('dp_amount')
            + Booking::whereNotNull('paid_off_at')->where('paid_off_at', '>=', $month)->get()->sum(fn ($b) => $b->total - $b->dp_amount);
        $stats = [
            'income' => $income,
            'week' => Booking::where('status', 'confirmed')->whereBetween('date', [today(), today()->addDays(6)])->count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'deliver' => Booking::where('status', 'shot')->count(),
        ];
        $days = collect(range(0, 6))->map(fn ($i) => today()->addDays($i));
        $photographers = Photographer::where('active', true)->orderBy('name')->get();
        $week = Booking::with('package')->whereIn('status', ['pending', 'confirmed'])->whereBetween('date', [today(), today()->addDays(6)])->get()
            ->groupBy(fn ($b) => $b->photographer_id.'|'.$b->date->toDateString());
        $toDeliver = Booking::with(['user', 'package'])->where('status', 'shot')->orderBy('date')->take(5)->get();
        $byCategory = Package::query()->join('bookings', 'bookings.package_id', '=', 'packages.id')->where('bookings.status', '!=', 'cancelled')
            ->selectRaw('packages.category, count(*) as n, sum(bookings.total) as value')->groupBy('packages.category')->orderByDesc('value')->get();

        return view('dashboard.admin', compact('stats', 'days', 'photographers', 'week', 'toDeliver', 'byCategory'));
    }
}
