<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\Gallery;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [

            'totalCars' => Car::count(),

            'totalPackages' => Package::count(),

            'totalTestimonials' => Testimonial::count(),

            'totalBlogs' => Gallery::count(),

            'availableCars' => Car::where('status', 'available')
                ->latest()
                ->take(5)
                ->get(),

            'recentCars' => Car::latest()
                ->take(5)
                ->get()

        ]);
    }
}