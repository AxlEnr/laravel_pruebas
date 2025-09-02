<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Models\User;

class UserController extends Controller
{
    public function index(): JsonResponse{
        return response()->json([User::all()]);
    }

    public function show(User $user): JsonResponse{
        return response()->json([User::find($user->id)]);
    }

    public function store(UserRequest $request): JsonResponse{

        $user = User::create($request->all());
        return response()->json([
            'successful',
            'data' => $user
        ], 201);
    }

    public function update(UserRequest $request, User $user): JsonResponse{
        $user->update($request->all());
        return response()->json([
            'successful',
            'data' => $user
        ], 200);
    }

    public function destroy(User $user): JsonResponse{
        $user->delete();
        return response()->json([
            'successful',
            'data' => $user
        ], 200);
    }
}
