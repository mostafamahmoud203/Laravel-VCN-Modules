<?php

declare(strict_types=1);

namespace Modules\Users\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Modules\Users\Requests\RegisterRequest;
use Modules\Users\Services\RegisterUserService;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('users::register');
    }

    public function store(RegisterRequest $request, RegisterUserService $service): RedirectResponse
    {
        $user = $service->register($request->validated());

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
