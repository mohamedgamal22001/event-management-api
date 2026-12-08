<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller as BaseController;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Http\Traits\CanLoadRelationships;
use App\Models\Event;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class EventController extends BaseController
{
     use AuthorizesRequests;
     use CanLoadRelationships;
     private $relations = ['user','attendees','attendees.user'];

    public function index()
    {
        $query=$this->loadRelationships(Event::query());

        return EventResource::collection($query->latest()->paginate());
    }



    public function store(StoreEventRequest $request)
    {
        $this->authorize('create', Event::class);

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
       $this->authorize('update', $event);

       $validated = $request->validated();

       $event->update($validated);

       return new EventResource($this->loadRelationships($event));

     }


    public function destroy(Event $event)
    {
            $this->authorize('delete', $event);

            $event->delete();

         return response()->noContent();

    }
}
