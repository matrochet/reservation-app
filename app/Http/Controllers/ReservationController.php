<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Mail\ReservationCreated;
use Illuminate\Support\Facades\Mail;

class ReservationController extends Controller
{
    public function index()
    {
        return response()->json(
            Reservation::with('resource')->orderByDesc('starts_at')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'resource_id' => ['required', 'exists:resources,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'status' => ['sometimes', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $resourceId = $data['resource_id'];
        $startsAt = $data['starts_at'];
        $endsAt = $data['ends_at'];

        $overlap = Reservation::where('resource_id', $resourceId)
            ->where(function ($q) use ($startsAt, $endsAt) {
                $q->where('starts_at', '<', $endsAt)
                  ->where('ends_at', '>', $startsAt);
            })
            ->exists();

        if ($overlap) {
            return response()->json([
                'message' => 'Créneau déjà réservé pour cette ressource.',
            ], 422);
        }

        $reservation = Reservation::create($data);

        Mail::to($reservation->email)->send(new ReservationCreated($reservation->load('resource')));
        if (config('mail.from.address')) {
            Mail::to(config('mail.from.address'))->send(new ReservationCreated($reservation));
        }

        return response()->json($reservation->load('resource'), 201);
    }

    public function show(Reservation $reservation)
    {
        return response()->json($reservation->load('resource'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'resource_id' => ['sometimes', 'required', 'exists:resources,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255'],
            'starts_at' => ['sometimes', 'required', 'date'],
            'ends_at' => ['sometimes', 'required', 'date', 'after:starts_at'],
            'status' => ['sometimes', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);

        $resourceId = $data['resource_id'] ?? $reservation->resource_id;
        $startsAt = $data['starts_at'] ?? $reservation->starts_at;
        $endsAt = $data['ends_at'] ?? $reservation->ends_at;

        $overlap = Reservation::where('resource_id', $resourceId)
            ->where('id', '!=', $reservation->id)
            ->where(function ($q) use ($startsAt, $endsAt) {
                $q->where('starts_at', '<', $endsAt)
                  ->where('ends_at', '>', $startsAt);
            })
            ->exists();

        if ($overlap) {
            return response()->json([
                'message' => 'Créneau déjà réservé pour cette ressource.',
            ], 422);
        }

        $reservation->update($data);

        return response()->json($reservation->load('resource'));
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return response()->json(null, 204);
    }
}
