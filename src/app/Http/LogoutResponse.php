<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;

class LogoutResponse implements LogoutResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        /** @var Request $request */
        $to = $request->input('from') === 'admin' ? '/admin/login' : '/login';
        return redirect()->to($to);
    }
}