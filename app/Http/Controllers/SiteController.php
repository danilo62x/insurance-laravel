<?php

namespace App\Http\Controllers;

use App\Support\InData;
use Illuminate\View\View;

/**
 * Public marketing site (mirrors insurance/react src/pages/public): home,
 * products, product detail, quote, about, contact.
 */
class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function products(): View
    {
        return view('pages.products', ['pageTitle' => 'Produtos']);
    }

    public function productDetail(string $slug): View
    {
        $product = collect(InData::products())->firstWhere('slug', $slug);
        abort_unless($product, 404);

        return view('pages.product-detail', [
            'pageTitle' => 'Produtos',
            'product' => $product,
        ]);
    }

    public function quote(): View
    {
        return view('pages.quote', ['pageTitle' => 'Cotação']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
