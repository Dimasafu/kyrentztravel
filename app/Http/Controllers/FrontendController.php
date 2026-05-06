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
            'gallery' => Gallery::latest()->take(8)->get()
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function packages()
    {
        return view('pages.packages', [
            'packages' => Package::all(),
            'cars' => Car::all()
        ]);
    }

    public function detail($slug)
    {
        $package = Package::where('slug', $slug)->firstOrFail();

        return view('pages.detail', compact('package'));
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'gallery' => Gallery::all()
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
