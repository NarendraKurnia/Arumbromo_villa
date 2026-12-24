<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request, $locale)
    {
        $availableLocales = ['id', 'en'];

        if (!in_array($locale, $availableLocales)) {
            abort(404);
        }

        session(['locale' => $locale]);

        return redirect()->back();
    }
}
