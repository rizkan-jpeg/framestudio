<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Photographer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PackageController extends Controller
{
    public function home()
    {
        $packages = Package::where('active', true)->orderBy('price')->get();
        $photographers = Photographer::where('active', true)->get();

        return view('welcome', compact('packages', 'photographers'));
    }

    public function index(Request $request)
    {
        $category = array_key_exists($request->query('kategori'), Package::CATEGORIES) ? $request->query('kategori') : null;
        $packages = Package::where('active', true)->when($category, fn ($q) => $q->where('category', $category))->orderBy('price')->get();

        return view('packages.index', compact('packages', 'category'));
    }

    public function show(Request $request, Package $package)
    {
        abort_unless($package->active, 404);
        $first = today()->addDays(3);
        try {
            $date = Carbon::parse($request->query('tanggal', $first->toDateString()))->startOfDay();
        } catch (\Throwable) {
            $date = $first;
        }
        if ($date->lt($first) || $date->gt(today()->addDays(90))) {
            $date = $first;
        }
        $photographers = Photographer::where('active', true)->get();
        $slots = collect($package->startTimes())->mapWithKeys(function ($start) use ($package, $photographers, $date) {
            $end = Booking::endFor($start, $package->hours);

            return [$start => $photographers->filter(fn ($p) => $p->isFree($date->toDateString(), $start, $end))->pluck('id')->all()];
        });
        $others = Package::where('active', true)->whereKeyNot($package->id)->inRandomOrder()->take(3)->get();

        return view('packages.show', compact('package', 'date', 'slots', 'photographers', 'others'));
    }
}
