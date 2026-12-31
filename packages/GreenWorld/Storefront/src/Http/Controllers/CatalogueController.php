<?php

namespace GreenWorld\Storefront\Http\Controllers;

use Illuminate\Contracts\View\View;

class CatalogueController
{
    /**
     * Display the full product catalogue.
     */
    public function index(): View
    {
        return view('greenworld::catalogue.index');
    }
}
