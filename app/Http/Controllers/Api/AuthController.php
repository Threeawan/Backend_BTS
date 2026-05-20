<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    #[OA\Post(
        path: "/api/register",
        summary: "Register User",
        tags: ["Auth"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["username", "password", "password_confirmation"],
                properties: [
                    new OA\Property(property: "username", type: "string", example: "tryawan"),
                    new OA\Property(property: "password", type: "string", example: "password"),
                    new OA\Property(property: "password_confirmation", type: "string", example: "password")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Register berhasil"
            ),
            new OA\Response(
                response: 400,
                description: "Validation Error"
            )
        ]
    )]
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()
            ], 400);
        }

        $user = User::create([
            'name' => $request->username,
            'username' => $request->username,
            'email' => $request->username . '@mail.com',
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'message' => 'Register berhasil',
            'data' => $user
        ]);
    }

    #[OA\Post(
        path: "/api/login",
        summary: "Login User",
        tags: ["Auth"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["username", "password"],
                properties: [
                    new OA\Property(property: "username", type: "string", example: "tryawan"),
                    new OA\Property(property: "password", type: "string", example: "password")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Login berhasil"
            ),
            new OA\Response(
                response: 401,
                description: "Unauthorized"
            )
        ]
    )]
  
    public function login(Request $request)
    {
        $credentials = request(['username', 'password']);

        if (!$token = auth()->attempt($credentials)) {
            return response()->json([
                'message' => 'Username atau password salah'
            ], 401);
        }

        return response()->json([
            'authentication_token' => $token,
            'user' => auth()->user()
        ]);
    }
}