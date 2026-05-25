<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Switch language
     */
    public function switch($locale)
    {
        // Validate locale
        if (!in_array($locale, ['id', 'en'])) {
            abort(400);
        }
        
        // Store locale in session
        Session::put('locale', $locale);
        
        // Redirect back
        return redirect()->back();
    }
}
