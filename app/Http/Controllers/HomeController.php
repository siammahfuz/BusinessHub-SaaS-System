<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_published', true)->orderBy('sort_order')->limit(6)->get();
        $faqs = Faq::where('is_published', true)->orderBy('sort_order')->limit(6)->get();
        $posts = BlogPost::published()->latest('published_at')->limit(3)->get();
        $businessCount = Tenant::whereIn('status', ['active', 'trial'])->count();

        return view('public.home', compact('plans', 'testimonials', 'faqs', 'posts', 'businessCount'));
    }
}
