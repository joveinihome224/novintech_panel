<?php

namespace NovinTech\AdminBuilder\Core\Admin\app\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use NovinTech\AdminBuilder\Core\Admin\app\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    public function show()
    {
        return view("core-admin::auth.login");
    }
    public function login(LoginRequest $request)
    {
        try {
            $data = $request->validated();
            if (!Auth::guard(config("adminbuilder.guard"))->attempt($data)) {
                return back()->with("error", __("core::message.error_occured"));
            }

            return redirect()->route('admin.index');
        } catch (\Throwable $th) {
            return backWithError($th);
        }
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
