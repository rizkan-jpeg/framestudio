<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackageAdminController extends Controller
{
    public function index()
    {
        $packages = Package::withCount(['bookings' => fn ($q) => $q->where('status', '!=', 'cancelled')])->orderBy('category')->orderBy('price')->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.form', ['package' => new Package(['category' => 'portrait', 'hours' => 2, 'includes' => [], 'photos' => [], 'active' => true])]);
    }

    public function store(Request $request)
    {
        Package::create($this->validated($request));

        return redirect()->route('admin.packages.index')->with('ok', 'Paket ditambahkan.');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.form', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $package->update($this->validated($request));

        return redirect()->route('admin.packages.index')->with('ok', 'Paket diperbarui.');
    }

    public function destroy(Package $package)
    {
        if ($package->bookings()->exists()) {
            $package->update(['active' => false]);

            return back()->with('ok', 'Paket sudah punya booking, jadi dinonaktifkan (tidak dihapus).');
        }
        $package->delete();

        return back()->with('ok', 'Paket dihapus.');
    }

    private function validated(Request $request): array
    {
        $split = fn ($v, $re) => array_values(array_filter(array_map('trim', preg_split($re, (string) $v))));
        $request->merge(['includes' => $split($request->input('includes_text'), '/\R/'), 'photos' => $split($request->input('photos_text'), '/[\s,]+/')]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', Rule::in(array_keys(Package::CATEGORIES))],
            'tagline' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'hours' => ['required', 'integer', 'between:1,10'],
            'price' => ['required', 'integer', 'min:100000', 'max:200000000'],
            'edited_photos' => ['required', 'integer', 'between:1,2000'],
            'includes' => ['array', 'min:1', 'max:8'],
            'includes.*' => ['string', 'max:80'],
            'photos' => ['array', 'min:1', 'max:4'],
            'photos.*' => ['regex:/^[0-9]{10,13}-[0-9a-f]{12}$/'],
        ], ['includes.min' => 'Isi minimal satu item yang didapat.', 'photos.min' => 'Isi minimal satu foto.', 'photos.*.regex' => 'Setiap foto harus berupa ID Unsplash.']);

        return $data + ['active' => $request->boolean('active')];
    }
}
