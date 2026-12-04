<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use App\Models\Faq;
use App\Models\Plan;

class PageController extends Controller
{
    public function pricing()
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $faqs = Faq::where('is_published', true)->orderBy('sort_order')->get();

        return view('public.pricing', compact('plans', 'faqs'));
    }

    public function features()
    {
        return view('public.features');
    }

    public function solutions()
    {
        return view('public.solutions');
    }

    public function about()
    {
        $page = CmsPage::where('slug', 'about')->where('is_published', true)->first();

        return view('public.about', compact('page'));
    }

    public function faq()
    {
        $faqs = Faq::where('is_published', true)->orderBy('sort_order')->get();

        return view('public.faq', compact('faqs'));
    }

    public function legal(string $slug)
    {
        $page = CmsPage::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('public.legal', compact('page'));
    }
}
