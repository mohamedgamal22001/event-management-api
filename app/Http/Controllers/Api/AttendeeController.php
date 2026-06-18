<?php

namespace App\Http\Controllers\Api;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Http\Resources\AttendeeResource;
use App\Models\Attendee;
use App\Models\Event;
use Illuminate\Http\Request;

class AttendeeController extends BaseController
{
    use AuthorizesRequests;

        public function __construct()
        {
            $this->middleware('throttle:api')->only(['store','destroy']);
            $this->authorizeResource(Attendee::class, 'attendee');
            $this->middleware('auth:sanctum')->except(['index', 'show']);
        }

    public function index(Event $event)
    {
       $attendees=$event->attendees()->latest();
       return AttendeeResource::collection($attendees->paginate());
    }


    public function store(Request $request ,Event $event)
    {
        $attendee =$event->attendees()->create([
            'user_id'=>1,
        ]);
        return new AttendeeResource($attendee);
    }


    public function show(Event $event, Attendee $attendee)
    {
        return new AttendeeResource($attendee);
    }


    public function update(Request $request, string $id)
    {

    }


    public function destroy(Event $event, Attendee $attendee)
    {
        $this->authorize('delete-attendee',$event ,$attendee);
        $attendee->delete();
        return response(status:204);
    }



}
