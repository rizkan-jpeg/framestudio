<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photographer;
use Illuminate\Http\Request;

class PhotographerAdminController extends Controller
{
    public function index()
    {
        $photographers = Photographer::withCount(['bookings as upcoming_count' => fn ($q) => $q->whereIn('status', ['pending', 'confirmed'])->whereDate('date', '>=', today()), 'bookings as done_count' => fn ($q) => $q->whereIn('status', ['shot', 'delivered'])])->orderBy('name')->get();

        return view('admin.photographers.index', compact('photographers'));
    }

    public function store(Request $request)
    {
        Photographer::create($this->validated($request) + ['active' => true]);

        return back()->with('ok', 'Fotografer ditambahkan.');
    }

    public function update(Request $request, Photographer $photographer)
    {
        $photographer->update($this->validated($request) + ['active' => $request->boolean('active')]);

        return back()->with('ok', 'Data fotografer diperbarui.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'specialty' => ['required', 'string', 'max:60'],
            'bio' => ['required', 'string', 'max:200'],
        ]);
    }
}
