<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        abort_if(!in_array($locale, ['ar', 'en']), 400);
        session(['locale' => $locale]);
        return redirect()->back();
    }
}
