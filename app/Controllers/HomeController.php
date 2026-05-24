<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index(): never
    {
        $featured     = (new Product())->featured(6);
        $testimonials = (new Testimonial())->listOrdered();
        $faqs         = (new Faq())->listOrdered();

        $this->view('site/home', [
            'featured'     => $featured,
            'testimonials' => $testimonials,
            'faqs'         => $faqs,
        ]);
    }

    public function faq(): never
    {
        $this->view('site/faq', ['faqs' => (new Faq())->listOrdered()]);
    }
}
