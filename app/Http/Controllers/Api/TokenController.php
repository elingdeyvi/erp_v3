<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class TokenController extends Controller
{
    public function create(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $request->email)->first();

        if ($user === null || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Correo o contraseña incorrectos.'],
            ]);
        }

        if ((int) $user->status === 0) {
            return response()->json([
                'message' => 'Tu cuenta está desactivada. Contacta al administrador.',
            ], JsonResponse::HTTP_FORBIDDEN);
        }

        if ($user->roles()->where('guard_name', 'web')->doesntExist()) {
            return response()->json([
                'message' => 'Tu cuenta no tiene rol asignado. Contacta al administrador.',
            ], JsonResponse::HTTP_FORBIDDEN);
        }

        $tokenName = $request->input('device') === 'mobile' ? 'mobile-ObraLink' : 'api-session';
        $token = $user->createToken($tokenName);

        return response()->json([
            'data' => $token->plainTextToken,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->getRoleNames('web')->toArray(),
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user === null) {
            return response()->json(['message' => 'No autenticado.'], JsonResponse::HTTP_UNAUTHORIZED);
        }

        $bearer = $request->bearerToken();
        if ($bearer !== null) {
            $accessToken = PersonalAccessToken::findToken($bearer);
            $accessToken?->delete();
        } else {
            $current = $user->currentAccessToken();
            if ($current instanceof PersonalAccessToken) {
                $current->delete();
            }
        }

        return response()->json(null, JsonResponse::HTTP_NO_CONTENT);
    }
}
