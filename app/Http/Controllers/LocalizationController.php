<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class LocalizationController extends Controller
{
    public function getTranslations($locale = null)
    {
        $availableLocales = config('app.available_locales', ['es', 'en', 'pt']);
        $currentLocale = $locale ?: App::getLocale();
        
        if (!in_array($currentLocale, $availableLocales)) {
            $currentLocale = config('app.locale', 'es');
        }
        
        $translationsPath = resource_path("lang/{$currentLocale}/app.php");
        
        if (!File::exists($translationsPath)) {
            return response()->json([
                'error' => 'Translations not found for locale: ' . $currentLocale
            ], 404);
        }
        
        $translations = include $translationsPath;
        
        return response()->json([
            'locale' => $currentLocale,
            'translations' => $translations,
            'available_locales' => $availableLocales
        ]);
    }
    
    public function setLocale(Request $request)
    {
        $locale = $request->input('locale');
        $availableLocales = config('app.available_locales', ['es', 'en', 'pt']);
        
        if (!in_array($locale, $availableLocales)) {
            return response()->json([
                'error' => 'Invalid locale: ' . $locale
            ], 400);
        }
        
        Session::put('locale', $locale);
        App::setLocale($locale);
        
        return response()->json([
            'success' => true,
            'locale' => $locale,
            'message' => 'Locale set successfully'
        ]);
    }
    
    public function getCurrentLocale()
    {
        return response()->json([
            'locale' => App::getLocale(),
            'available_locales' => config('app.available_locales', ['es', 'en', 'pt'])
        ]);
    }
}