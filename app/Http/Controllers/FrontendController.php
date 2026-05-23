<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\Gallery;
use App\Models\Car;

class FrontendController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'packages' => Package::latest()->take(6)->get(),
            'testimonials' => Testimonial::all(),
            'gallery' => Gallery::latest()->take(8)->get(),
            'cars' => Car::latest()->take(6)->get()
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    // RENT CAR
// RENT CAR
public function rentCar(Request $request)
{
    $startDate = $request->start_date;
    $endDate = $request->end_date;

    $cars = Car::query();

    /*
    ======================================================
    FILTER MOBIL
    ======================================================

    Tampilkan:
    - mobil available
    - mobil booked tapi tanggalnya TIDAK bentrok
    - sembunyikan maintenance
    */

    $cars->where('status', '!=', 'maintenance');

    // jika user memilih tanggal
    if ($startDate && $endDate) {

        $cars->where(function ($query) use ($startDate, $endDate) {

            // mobil available langsung tampil
            $query->where('status', 'available')

            // ATAU mobil booked tapi tanggalnya tidak bentrok
            ->orWhere(function ($q) use ($startDate, $endDate) {

                $q->where('status', 'booked')

                ->where(function ($dateQuery) use ($startDate, $endDate) {

                    /*
                    LOGIKA TIDAK BENTROK

                    booking lama:
                    13 - 14

                    user pilih:
                    15 - 16

                    maka tampil
                    */

                    $dateQuery
                        ->where('end_date', '<', $startDate)
                        ->orWhere('start_date', '>', $endDate);
                });
            });
        });
    }

    return view('pages.rent-car', [
        'cars' => $cars->latest()->get()
    ]);
}

    // TRAVEL & TOUR
    public function travelTour()
    {
        return view('pages.travel-tour', [
            'packages' => Package::latest()->get()
        ]);
    }

    // DETAIL TOUR
    public function detail($slug)
    {
        $package = Package::where('slug', $slug)->firstOrFail();

        return view('pages.detail', compact('package'));
    }

    // BLOG
 public function blog()
{
    return view('pages.blog', [
        'blogs' => Gallery::latest()->paginate(6)
    ]);
}

public function blogDetail($slug)
{
    $blog = Gallery::where('slug', $slug)->firstOrFail();

    $related = Gallery::where('id', '!=', $blog->id)
        ->latest()
        ->take(3)
        ->get();

    return view('pages.blog-detail', compact('blog', 'related'));
}
}
