<?php

namespace Modules\Auth\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Auth\Http\Requests\CheckUserRequest;

class AuthController extends Controller
{
    public function checkUser(CheckUserRequest $request)
    {
        $data = $request->validated();
        return response()->json([
            'contact' => $data['contact']
        ]);
    }
}
