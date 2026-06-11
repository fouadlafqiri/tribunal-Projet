<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LanguageController extends Controller
{
    public function switch(string $lang, Request $request)
    {
        if (! in_array($lang, ['ar', 'fr'], true)) {
            abort(404);
        }

        $request->session()->put('locale', $lang);
        App::setLocale($lang);

        return redirect()->back();
    }
}
