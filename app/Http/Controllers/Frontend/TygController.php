<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Services;
use App\Support\TygServicePages;

/**
 * Pages of the TYG marketing frontend. Read-only: ordering still goes
 * through the existing user.order.services checkout and ServiceController.
 */
class TygController extends Controller
{
    public function about()
    {
        return view('frontend.tyg.about');
    }

    public function contact()
    {
        return view('frontend.tyg.contact');
    }

    public function seoServices()
    {
        $seoServices = Services::getByCategory(Services::CATEGORY_SEO);

        return view('frontend.tyg.seo-services', compact('seoServices'));
    }

    public function brandingServices()
    {
        return $this->servicePage('branding');
    }

    public function developmentServices()
    {
        return $this->servicePage('development');
    }

    private function servicePage(string $key)
    {
        $page = TygServicePages::get($key);
        $services = Services::getByCategory($page['category']);

        return view('frontend.tyg.service', compact('page', 'services'));
    }
}
