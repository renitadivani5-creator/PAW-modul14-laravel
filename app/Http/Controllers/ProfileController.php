<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $pageTitle = 'Profile';
        $user = Auth::user();

        return view('profile', [
            'pageTitle' => $pageTitle,
            'user' => $user
        ]);
    }
}
