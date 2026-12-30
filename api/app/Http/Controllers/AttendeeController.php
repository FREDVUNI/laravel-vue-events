<?php

namespace App\Http\Controllers;

use \App\Models\Attendee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendeeController extends Controller
{
    private function forbiddenIfNotOwner(Attendee $attendee, $user)
    {
        if ($user->role === User::ROLE_ORGANIZER
            && (!$attendee->event || $attendee->event->organizer_id !== $user->id)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return null;
    }

    public function attendees(Request $request)
    {
        try {
            $user = $request->user();
            $organizerId = $user->role === User::ROLE_ORGANIZER ? $user->id : null;
            $attendees = Attendee::fetchAttendees($organizerId);
            return response()->json(['attendees' => $attendees], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
    public function store(Request $request)
    {
        try {
            $eventId = $request->input('event_id');

            $data = $request->validate([
                'name' => 'required|min:3|string',
                'phone' => [
                    'required', 'min:10', 'max:14',
                    Rule::unique('attendees')->where('event_id', $eventId),
                ],
                'email' => [
                    'required', 'email',
                    Rule::unique('attendees')->where('event_id', $eventId),
                ],
                'slug' => 'required',
                'event_id' => 'required|exists:events,id',
            ]);

            $user = $request->user();
            if ($user->role === User::ROLE_ORGANIZER) {
                $event = Event::find($data['event_id']);
                if (!$event || $event->organizer_id !== $user->id) {
                    return response()->json(['message' => 'Forbidden.'], 403);
                }
            }

            $attendee = Attendee::createAttendee($data);
            return response()->json(['attendees' => $attendee], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.' . $e], 500);
        }
    }
    public function show(Request $request, $slug)
    {
        try {
            $attendee = Attendee::getAttendee($slug);
            if ($forbidden = $this->forbiddenIfNotOwner($attendee, $request->user())) {
                return $forbidden;
            }
            return response()->json(['attendee' => $attendee], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Attendee not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
    public function edit(Request $request, $slug)
    {
        try {
            $attendee = Attendee::editAttendee($slug);
            if ($forbidden = $this->forbiddenIfNotOwner($attendee, $request->user())) {
                return $forbidden;
            }
            return response()->json(['attendee' => $attendee], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Attendee not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
    public function update(Request $request, $slug)
    {
        try {
            $data = $request->validate([
                'name' => 'required|min:5',
                'phone' => 'required|min:10|max:14',
                'email' => 'required|email',
                'slug' => 'required',
                'event_id' => 'required|exists:events,id',
            ]);

            $attendee = Attendee::getAttendee($slug);
            $user = $request->user();
            if ($forbidden = $this->forbiddenIfNotOwner($attendee, $user)) {
                return $forbidden;
            }
            if ($user->role === User::ROLE_ORGANIZER) {
                $targetEvent = Event::find($data['event_id']);
                if (!$targetEvent || $targetEvent->organizer_id !== $user->id) {
                    return response()->json(['message' => 'Forbidden.'], 403);
                }
            }

            $update = Attendee::updateAttendee($data, $slug);

            return response()->json(['attendee' => $update], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Attendee not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
    public function delete(Request $request, $slug)
    {
        try {
            $attendee = Attendee::getAttendee($slug);
            if ($forbidden = $this->forbiddenIfNotOwner($attendee, $request->user())) {
                return $forbidden;
            }
            Attendee::deleteAttendee($slug);
            return response()->json(["message" => "Attendee has been deleted."]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['message' => 'Attendee not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
}
