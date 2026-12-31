<?php

use GreenWorld\Storefront\Http\Controllers\CatalogueController;
use Illuminate\Support\Facades\Route;

Route::get('boutique', [CatalogueController::class, 'index'])->name('greenworld.catalogue.index');
