<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class GalleryController extends Controller
{
    public function index()
    {
        // Cache gallery images for 1 hour
        $gallery = Cache::remember('mining_gallery', 3600, function() {
            return DB::table('mining_gallery')
                ->where('is_active', 1)
                ->orderBy('display_order', 'asc')
                ->get();
        });
        
        // Group by category
        $categories = [
            'mining' => $gallery->where('category', 'mining'),
            'team' => $gallery->where('category', 'team'),
            'facility' => $gallery->where('category', 'facility'),
            'technology' => $gallery->where('category', 'technology')
        ];
        
        // SEO Data
        $seo = [
            'title' => 'Mining Gallery - See Our Crypto Mining Operations | HOC Mining',
            'description' => 'Take a virtual tour of our state-of-the-art mining facilities. See 10,000+ mining rigs, professional team, and advanced cooling systems. Real proof of our mining operations.',
            'keywords' => 'crypto mining gallery, bitcoin mining farm, mining rigs, HOC mining facility, proof of mining',
            'og_image' => asset('images/og-gallery.jpg')
        ];
        
        return view('frontend.gallery', compact('gallery', 'categories', 'seo'));
    }
    
    public function getLatestPhotos()
    {
        $latest = DB::table('mining_gallery')
            ->where('is_active', 1)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();
        
        return response()->json(['success' => true, 'photos' => $latest]);
    }
}