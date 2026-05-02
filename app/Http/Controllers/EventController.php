<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::query()->paginate(6);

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
    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile("image")) {
            $path = $request->file("image")->store("images", "public");

            $event = Event::create([
                "name" => $data["name"],
                "image_url" => $path,
                "type" => $data["type"],
                "city" => $data["city"],
                "date" => $data["date"],
                "amount" => $data["amount"],
                "quota" => $data["quota"],
                "description" => $data["description"]
            ]);

            return response()->json($event, 200);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return response()->json($event, 200);
    }

    public function eventRegisters(Event $event)
    {
        $eventRegisters = $event->eventRegisters()->with(["user", "event"])->get();

        return response()->json($eventRegisters, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        //
    }
}
