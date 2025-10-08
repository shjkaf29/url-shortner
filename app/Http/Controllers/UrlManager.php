<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;

class UrlManager extends Controller
{
    public function createShortUrl(Request $request){
        $request->validate([
            'original_url' => 'required|url'
        ]);

        $url = Url::where('original_url', $request->original_url)->first();

        if(!$url){
            $shortCode = Url::generateShortCode();
            $url = new Url();
            $url->original_url = $request->original_url;
            $url->short_code = $shortCode;
            $url->visits = 0; // optional default
            $url->save();
        } else {
            $shortCode = $url->short_code;
        }

        return response()->json([
            'short_url' => url('/') . '/' . $shortCode
        ]);
    }

    public function redirectToOriginalUrl($code){
        $url = Url::where('short_code', $code)->first();
        if(!$url){
            abort(404);
        }

        $url->increment('visits');

        return redirect($url->original_url);
    }

    public function stats($code){
        $url = Url::where('short_code', $code)->first();
        if(!$url){
            abort(404);
        }

        return response()->json([
            'original_url' => $url->original_url,
            'visits' => $url->visits,
            'short_url' => url('/') . '/' . $url->short_code,
        ]);
    }
}
