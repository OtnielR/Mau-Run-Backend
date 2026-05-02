<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRegisterRequest;
use App\Http\Requests\UpdateEventRegisterRequest;
use App\Models\Event;
use App\Models\EventRegister;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class EventRegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $events = $request->user()->events()->get();

        return response()->json($events, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRegisterRequest $request)
    {
        $data = $request->validated();
        $user = $request->user();

        if (Event::query()->where("id", $data["event_id"])->count() == 0) {
            throw new HttpResponseException(response()->json([
                "errors" => "Event not found",

                "message" => "Event not found"
            ], 404));
        }

        if (EventRegister::query()->where([["user_id", "=", $user->id], ["event_id", "=", $data["event_id"]]])->count() >= 1) {
            throw new HttpResponseException(response()->json([
                "errors" => "User already register",
                "message" => "User already register"
            ], 404));
        }


        $eventRegister = EventRegister::create([
            "user_id" => $user->id,
            "event_id" => $data["event_id"],
            "size" => $data["size"],
            "coupon" => $data["coupon"]
        ]);

        return response()->json($eventRegister, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(EventRegister $eventRegister)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EventRegister $eventRegister)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRegisterRequest $request, EventRegister $eventRegister)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EventRegister $eventRegister)
    {
        //
    }
}
