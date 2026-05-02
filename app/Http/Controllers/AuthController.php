<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AuthRegisterRequest;
use App\Http\Resources\AuthResource;
use App\Models\Event;
use App\Models\EventRegister;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function users()
    {

        $users = User::all();

        return response()->json($users, 200);
    }

    public function  index()
    {
        $users = User::all();
        $events = Event::all();
        $eventsRegister = EventRegister::all();

        return response()->json([
            "data" => [
                "users" => $users,
                "events" => $events,
                "eventRegisters" =>  $eventsRegister
            ]
        ], 200);
    }

    public function register(AuthRegisterRequest $request)
    {
        $data = $request->validated();

        if (User::query()->where("email", $data["email"])->count() >= 1) {
            throw new HttpResponseException(response()->json([
                "errors" => "Email already taken"
            ], 400));
        }

        $user = User::create($data);
        $user->password = Hash::make($data["password"]);

        $user->save();

        $token = $user->createToken("auth_token")->plainTextToken;

        return response()->json(new AuthResource([
            "user" => $user,
            "token" => $token
        ]), 200);
    }

    public function login(AuthLoginRequest $request)
    {
        $credentials = $request->validated();



        if (!Auth::attempt($credentials)) {
            throw new HttpResponseException(response()->json([
                "errors" => "Email or Password incorrect",
                "message" => "Email or Password incorrect"

            ], 401));
        }

        $user = User::query()->where("email", $credentials["email"])->firstOrFail();

        $token = $user->createToken("auth_token")->plainTextToken;

        return response()->json(new AuthResource([
            "user" => $user,
            "token" => $token
        ]), 200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            "status" => "success",
            "message" => "Logout successfully"
        ], 200);
    }
}
