<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller as BaseController;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Http\Traits\CanLoadRelationships;
use App\Models\Event;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Gate;


class EventController extends BaseController
{
     use AuthorizesRequests;
     use CanLoadRelationships;
     private $relations = ['user','attendees','attendees.user'];

    public function __construct()
         {
            $this->middleware('throttle:60,1')->only(['store','destroy']);
            $this->middleware('auth:sanctum')->except(['index', 'show']);
            $this->authorizeResource(Event::class, 'event');
         }


    public function index()
    {
        $query=$this->loadRelationships(Event::query());

        return EventResource::collection($query->latest()->paginate());
    }



    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = $request->user()->id;

        $event = Event::create($data);

         return new EventResource($this->loadRelationships($event));

    }


    public function show(Event $event)
    {
          return new EventResource($this->loadRelationships($event));
    }


    public function update(UpdateEventRequest $request, Event $event)
   {
       if(Gate::denies('update-event', $event)){
           abort(403, 'Unauthorized');
       }
       $validated = $request->validated();

       $event->update($validated);

       return new EventResource($this->loadRelationships($event));

     }

    public function destroy(Event $event)
    {
            Event::destroy($event->id);

         return response()->noContent();

    }
}

