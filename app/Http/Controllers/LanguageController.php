<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        if (array_key_exists($locale, config('app.available_locales', [
            'id' => 'Indonesia',
            'en' => 'English',
            'ar' => 'Arabic',
            'zh' => 'China',
            'de' => 'German',
            'nl' => 'Belanda',
            'es' => 'Spanyol',
        ]))) {
            session(['locale' => $locale]);
        }
        return redirect()->back();
    }
}
