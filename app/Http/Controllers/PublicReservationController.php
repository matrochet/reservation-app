<?php

namespace App\Http\Controllers;

use App\Mail\ReservationCreated;
use App\Models\Reservation;
use App\Models\Resource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PublicReservationController extends Controller
{
    public function show(): View
    {
        $resources = Resource::where('is_active', true)->orderBy('name')->get();

        return view('site', compact('resources'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'resource_id' => ['required', 'exists:resources,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'notes' => ['nullable', 'string'],
        ]);

        $overlap = Reservation::where('resource_id', $data['resource_id'])
            ->where(function ($q) use ($data) {
                $q->where('starts_at', '<', $data['ends_at'])
                    ->where('ends_at', '>', $data['starts_at']);
            })
            ->exists();

        if ($overlap) {
            return redirect()->route('site.form')
                ->withErrors(['starts_at' => 'Ce créneau est déjà réservé pour cette ressource.'])
                ->withInput();
        }

        $reservation = Reservation::create([
            'resource_id' => $data['resource_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        // Emails (client + éventuel admin si configuré)
        Mail::to($reservation->email)->send(new ReservationCreated($reservation->load('resource')));
        if (config('mail.from.address')) {
            Mail::to(config('mail.from.address'))->send(new ReservationCreated($reservation));
        }

        return redirect()->route('site.form')
            ->with('success', 'Réservation enregistrée. Vous allez recevoir une confirmation.');
    }
}
