<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Link;
use App\Models\Visit;

class RedirectController extends Controller
{
    public function redirect(Request $request)
    {
        $link = Link::where('short_code', $request->short_code)->firstOrFail();

        $link->visits()->create([
            'ip_address' => request()->ip(),
            'visited_at' => now(),
        ]);

        return redirect()->away($link->original_url);
    }
}
