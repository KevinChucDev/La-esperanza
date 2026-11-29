<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $url = $request->user()->role === 'admin'
            ? route('admin.dashboard')
            : route('menu');

        return $request->wantsJson()
            ? response()->json(['redirect' => $url])
            : redirect()->to($url);
    }
}