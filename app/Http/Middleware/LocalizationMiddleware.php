<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocalizationMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $availableLocales = config('app.available_locales', ['es', 'en', 'pt']);
        $defaultLocale = config('app.locale', 'es');
        
        // Prioridad de detección de idioma:
        // 1. Parámetro en la URL
        // 2. Sesión
        // 3. Header Accept-Language del navegador
        // 4. Idioma por defecto
        
        $locale = $defaultLocale;
        
        // 1. Verificar parámetro en URL
        if ($request->has('lang') && in_array($request->lang, $availableLocales)) {
            $locale = $request->lang;
            Session::put('locale', $locale);
        }
        // 2. Verificar sesión
        elseif (Session::has('locale') && in_array(Session::get('locale'), $availableLocales)) {
            $locale = Session::get('locale');
        }
        // 3. Verificar header del navegador
        else {
            $acceptLanguage = $request->header('Accept-Language');
            if ($acceptLanguage) {
                $browserLanguages = $this->parseAcceptLanguage($acceptLanguage);
                foreach ($browserLanguages as $lang) {
                    if (in_array($lang, $availableLocales)) {
                        $locale = $lang;
                        break;
                    }
                }
            }
            Session::put('locale', $locale);
        }
        
        App::setLocale($locale);
        
        return $next($request);
    }
    
    private function parseAcceptLanguage($acceptLanguage)
    {
        $languages = [];
        $pairs = explode(',', $acceptLanguage);
        
        foreach ($pairs as $pair) {
            $parts = explode(';', trim($pair));
            $lang = trim($parts[0]);
            
            // Convertir códigos de idioma a nuestro formato
            if (strpos($lang, '-') !== false) {
                $lang = substr($lang, 0, 2);
            }
            
            // Mapear algunos códigos específicos
            $langMap = [
                'pt-BR' => 'pt',
                'pt-PT' => 'pt',
                'en-US' => 'en',
                'en-GB' => 'en',
                'es-ES' => 'es',
                'es-AR' => 'es',
            ];
            
            if (isset($langMap[$lang])) {
                $lang = $langMap[$lang];
            }
            
            $languages[] = $lang;
        }
        
        return array_unique($languages);
    }
}