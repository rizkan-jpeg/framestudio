<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Photographer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function dashboard(Request $request)
    {
        $bookings = $request->user()->bookings()->with(['package', 'photographer'])->latest()->get();
        $next = $bookings->whereIn('status', ['pending', 'confirmed'])->where('date', '>=', today())->sortBy('date')->first();
        $packages = Package::where('active', true)->orderBy('price')->take(3)->get();

        return view('dashboard.user', compact('bookings', 'next', 'packages'));
    }

    public function store(Request $request, Package $package)
    {
        abort_unless($package->active, 404);
        $data = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:'.today()->addDays(3)->toDateString(), 'before_or_equal:'.today()->addDays(90)->toDateString()],
            'start' => ['required', Rule::in($package->startTimes())],
            'photographer_id' => ['nullable', Rule::exists('photographers', 'id')->where('active', true)],
            'location' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:300'],
        ], ['date.after_or_equal' => 'Booking paling cepat 3 hari dari sekarang.', 'date.before_or_equal' => 'Booking paling jauh 90 hari ke depan.']);

        $end = Booking::endFor($data['start'], $package->hours);
        $booking = DB::transaction(function () use ($data, $end, $package, $request) {
            $candidates = Photographer::where('active', true)
                ->when($data['photographer_id'] ?? null, fn ($q, $id) => $q->whereKey($id))
                ->withCount(['bookings' => fn ($q) => $q->whereDate('date', $data['date'])->whereIn('status', Booking::BLOCKING)])
                ->orderBy('bookings_count')->lockForUpdate()->get();
            $photographer = $candidates->first(fn ($p) => $p->isFree($data['date'], $data['start'], $end));
            if (! $photographer) {
                return null;
            }

            return $request->user()->bookings()->create([
                'package_id' => $package->id, 'photographer_id' => $photographer->id, 'date' => $data['date'], 'start' => $data['start'], 'end' => $end,
                'location' => $data['location'], 'notes' => $data['notes'] ?? null, 'total' => $package->price, 'dp_amount' => intdiv($package->price, 2),
            ]);
        });

        if (! $booking) {
            return back()->withInput()->withErrors(['start' => ($data['photographer_id'] ?? null) ? 'Fotografer ini sudah ada jadwal di jam tersebut.' : 'Semua fotografer penuh di jam tersebut. Pilih jam atau tanggal lain.']);
        }

        return redirect()->route('bookings.show', $booking)->with('ok', 'Jadwal ditahan. Bayar DP 50% untuk mengonfirmasi.');
    }

    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with(['package', 'photographer'])->orderByDesc('date')->get();

        return view('bookings.index', compact('bookings'));
    }

    public function show(Request $request, Booking $booking)
    {
        $this->own($request, $booking);
        $booking->load(['package', 'photographer']);

        return view('bookings.show', compact('booking'));
    }

    public function payDeposit(Request $request, Booking $booking)
    {
        $this->own($request, $booking);
        abort_unless($booking->status === 'pending', 422);
        $booking->update(['status' => 'confirmed', 'dp_paid_at' => now()]);

        return back()->with('ok', 'DP '.rupiah($booking->dp_amount).' diterima (simulasi). Jadwal terkonfirmasi.');
    }

    public function payOff(Request $request, Booking $booking)
    {
        $this->own($request, $booking);
        abort_unless(in_array($booking->status, ['confirmed', 'shot']) && $booking->dp_paid_at && ! $booking->paid_off_at, 422);
        $booking->update(['paid_off_at' => now()]);

        return back()->with('ok', 'Pelunasan diterima (simulasi). Terima kasih!');
    }

    public function cancel(Request $request, Booking $booking)
    {
        $this->own($request, $booking);
        if (! $booking->cancellable()) {
            return back()->with('error', 'Booking hanya bisa dibatalkan paling lambat 3 hari sebelum sesi.');
        }
        $booking->update(['status' => 'cancelled']);

        return back()->with('ok', 'Booking dibatalkan.'.($booking->dp_paid_at ? ' DP tidak dapat dikembalikan (kebijakan simulasi).' : ''));
    }

    private function own(Request $request, Booking $booking): void
    {
        abort_unless($booking->user_id === $request->user()->id, 404);
    }
}
