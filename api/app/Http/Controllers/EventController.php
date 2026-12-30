<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use function App\Helpers\UploadImage;

class EventController extends Controller
{
    private function forbiddenIfNotOwner(Event $event, $user)
    {
        if ($user->role === User::ROLE_ORGANIZER && $event->organizer_id !== $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return null;
    }

    public function events()
    {
        try {
            $events = Event::FetchEvents();
            return response()->json(['events' => $events], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function manage(Request $request)
    {
        try {
            $user = $request->user();
            $query = Event::latest();

            if ($user->role === User::ROLE_ORGANIZER) {
                $query->where('organizer_id', $user->id);
            }

            return response()->json(['events' => $query->get()], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                "title" => "required|unique:events|min:4|max:255",
                "description" => "required|min:4|max:200",
                "location" => "required|string|max:255",
                "slug" => "required",
                "image" => "required|image|max:2048|mimes:jpeg,jpg,png,gif",
                "start_date" => "required|date_format:Y-m-d H:i:s|after:now",
                "end_date" => "required|date_format:Y-m-d H:i:s|after:now",
                "price" => "nullable|integer|min:0",
                "category" => "nullable|string|max:50",
            ]);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = UploadImage($image, 'events');
                $data['image'] = $imageName;
            }
            $data['organizer_id'] = $request->user()->id;
            $event = Event::createEvent($data);
            return response()->json(['events' => $event], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.' . $e], 500);
        }
    }
    public function show($slug)
    {
        try {
            $event = Event::getEvent($slug);
            return response()->json(['event' => $event], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Event not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function edit(Request $request, $slug)
    {
        try {
            $event = Event::editEvent($slug);
            if ($forbidden = $this->forbiddenIfNotOwner($event, $request->user())) {
                return $forbidden;
            }
            return response()->json(['event' => $event], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Event not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function update(Request $request, $slug)
    {
        try {
            // dd($request->all());
            $data = $request->validate([
                "title" => "required|min:4|max:255",
                "description" => "required|min:4|max:200",
                "location" => "required|string|max:255",
                "slug" => "required",
                "image" => "nullable|image|max:2048|mimes:jpg,gif,png",
                "start_date" => "required|date_format:Y-m-d H:i:s|after:now",
                "end_date" => "required|date_format:Y-m-d H:i:s|after:now",
                "price" => "nullable|integer|min:0",
                "category" => "nullable|string|max:50",
            ]);
            $event = Event::getEvent($slug);
            if ($forbidden = $this->forbiddenIfNotOwner($event, $request->user())) {
                return $forbidden;
            }

            if ($request->hasFile('image')) {
                $image = $request->file('image');

                if ($event->image && file_exists(public_path('uploads/events/' . $event->image))) {
                    unlink(public_path('uploads/events/' . $event->image));
                }

                $imageName = UploadImage($image, 'events');
                $data['image'] = $imageName;
            } else {
                $data['image'] = $event->image;
            }

            $events = Event::updateEvent($slug, $data);
            return response()->json(['event' => $events], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Event not found.'], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
    public function delete(Request $request, $slug)
    {
        try {
            $event = Event::getEvent($slug);
            if ($forbidden = $this->forbiddenIfNotOwner($event, $request->user())) {
                return $forbidden;
            }

            if ($event->image && file_exists(public_path('uploads/events/' . $event->image))) {
                unlink(public_path('uploads/events/' . $event->image));
            }

            Event::deleteEvent($slug);
            return response()->json(['message' => 'The event has been deleted.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Event not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
    public function count()
    {
        try {
            $events = Event::FetchEvents();
            $eventCount = count($events);
            return response()->json(['count' => $eventCount], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function publicUpcoming()
    {
        $events = Event::where('start_date', '>', now())
            ->orderBy('start_date')
            ->take(6)
            ->get(['title', 'slug', 'image', 'start_date', 'description', 'location', 'price', 'category']);

        return response()->json(['events' => $events]);
    }

    public function countUpcomingEvents()
    {
        try {
            $currentDate = now();
            $events = Event::where('start_date', '>=', $currentDate)
                ->get();

            $eventCount = $events->count();
            return response()->json(['count' => $eventCount], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
}
