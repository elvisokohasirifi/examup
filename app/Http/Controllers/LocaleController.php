<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocaleRequest;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function store(StoreLocaleRequest $request): RedirectResponse
    {
        $request->session()->put('locale', $request->string('locale')->toString());

        return back();
    }
}
