<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function register(Request $request): JsonResponse
    {
        $data = $request->all();

        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            return response()->json(['error' => 'name, email and password are required'], Response::HTTP_BAD_REQUEST);
        }

        if (User::where('email', $data['email'])->exists()) {
            return response()->json(['error' => 'Email already exists'], Response::HTTP_CONFLICT);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_CLIENT,
        ]);

        return response()->json(['data' => $user], Response::HTTP_CREATED);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (empty($credentials['email']) || empty($credentials['password'])) {
            return response()->json(['error' => 'email and password are required'], Response::HTTP_BAD_REQUEST);
        }

        $token = auth('api')->attempt($credentials);
        if (!$token) {
            return response()->json(['error' => 'Invalid email or password'], Response::HTTP_UNAUTHORIZED);
        }

        return $this->tokenResponse($token);
    }

    /**
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * @return JsonResponse
     */
    public function refresh(): JsonResponse
    {
        try {
            $token = auth('api')->refresh();
        } catch (JWTException $e) {
            return response()->json(['error' => $e->getMessage()], Response::HTTP_UNAUTHORIZED);
        }

        return $this->tokenResponse($token);
    }

    /**
     * @param string $token
     * @return JsonResponse
     */
    private function tokenResponse(string $token): JsonResponse
    {
        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->getTTL() * 60,
        ], Response::HTTP_OK);
    }
}
