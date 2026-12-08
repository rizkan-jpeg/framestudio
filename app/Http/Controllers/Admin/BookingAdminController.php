<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = array_key_exists($request->query('status'), Booking::STATUSES) ? $request->query('status') : null;
        $bookings = Booking::with(['user', 'package', 'photographer'])->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw("case status when 'pending' then 0 when 'confirmed' then 1 when 'shot' then 2 else 3 end")
            ->orderBy('date')->paginate(20)->withQueryString();
        $counts = Booking::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.bookings.index', compact('bookings', 'status', 'counts'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'package', 'photographer']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Booking::STATUSES))],
            'gallery_url' => ['nullable', 'url:https', 'max:255'],
            'admin_note' => ['nullable', 'string', 'max:200'],
        ]);
        $to = $data['status'];
        if ($to !== $booking->status) {
            if (! in_array($to, Booking::FLOW[$booking->status])) {
                return back()->with('error', 'Status tidak bisa diubah dari "'.Booking::STATUSES[$booking->status].'" ke "'.Booking::STATUSES[$to].'".');
            }
            if ($to === 'shot' && $booking->date->isFuture()) {
                return back()->with('error', 'Sesi belum berlangsung.');
            }
            if ($to === 'delivered' && (! $booking->paid_off_at || empty($data['gallery_url']))) {
                return back()->withInput()->with('error', 'Foto hanya bisa dikirim jika sudah lunas dan link galeri diisi.');
            }
        }
        $booking->update($data);

        return back()->with('ok', 'Booking '.$booking->code.' diperbarui.');
    }
}
