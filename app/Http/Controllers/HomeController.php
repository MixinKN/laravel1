<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promotion;
use App\Models\About;
use App\Models\Advantage;
use App\Models\Contact;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $products    = Product::active()->ordered()->get();
        $promotions  = Promotion::active()->get();
        $about       = About::first();
        $advantages  = Advantage::orderBy('sort_order')->get();
        $contact     = Contact::first();
        $reviews     = Review::latest()->take(6)->get();

        return view('pages.home', compact(
            'products', 'promotions', 'about', 'advantages', 'contact', 'reviews'
        ));
    }

    public function contacts()
    {
        $contact = Contact::first();
        return view('pages.contacts', compact('contact'));
    }
}
