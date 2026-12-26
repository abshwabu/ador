<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use Illuminate\View\View;

class PageController extends Controller
{
    public function solutions(): View
    {
        $settings = Setting::instance();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $products = Product::where('is_active', true)->orderBy('sort_order')->take(4)->get();
        $projects = Project::where('is_active', true)->orderBy('sort_order')->take(3)->get();

        return view('solutions', compact('settings', 'services', 'products', 'projects'));
    }

    public function about(): View
    {
        $settings = Setting::instance();
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $galleryItems = GalleryItem::where('is_active', true)->orderBy('sort_order')->get();
        $teamMembers = TeamMember::where('is_active', true)->where('featured', true)->orderBy('sort_order')->get();
        $projects = Project::where('is_active', true)->orderBy('sort_order')->take(6)->get();

        return view('about', compact('settings', 'services', 'galleryItems', 'teamMembers', 'projects'));
    }

    public function process(): View
    {
        $settings = Setting::instance();
        $processSteps = ProcessStep::where('is_active', true)->orderBy('sort_order')->get();
        $galleryItems = GalleryItem::where('is_active', true)->orderBy('sort_order')->get();
        $projects = Project::where('is_active', true)->orderBy('sort_order')->get();

        return view('process', compact('settings', 'processSteps', 'galleryItems', 'projects'));
    }

    public function showroom(): View
    {
        $settings = Setting::instance();
        $galleryItems = GalleryItem::where('is_active', true)->orderBy('sort_order')->get();
        $products = Product::where('is_active', true)->orderBy('sort_order')->get();

        return view('showroom', compact('settings', 'galleryItems', 'products'));
    }

    public function contact(): View
    {
        $settings = Setting::instance();
        $products = Product::where('is_active', true)->orderBy('sort_order')->get();
        $teamMembers = TeamMember::where('is_active', true)->where('featured', true)->orderBy('sort_order')->take(2)->get();

        return view('contact', compact('settings', 'products', 'teamMembers'));
    }
}
