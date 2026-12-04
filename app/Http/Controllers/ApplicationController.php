<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Room;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{

    public function index()
    {
        $applications = auth()->user()->applications()->with('room')->latest()->get();

        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        $rooms = Room::all();
        return view('applications.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date|after_or_equal:today',
            'payment_method' => 'required|string',
        ], [
            'room_id.required' => 'Выберите помещение',
            'room_id.exists' => 'Выбранное помещение не найдено',
            'start_date.required' => 'Укажите дату начала конференции',
            'start_date.after_or_equal' => 'Дата должна быть сегодня или позже',
            'payment_method.required' => 'Выберите способ оплаты',
        ]);

        Application::create([
            'user_id' => auth()->user()->id,
            'room_id' => $request->room_id,
            'start_date' => $request->start_date,
            'payment_method' => $request->payment_method,
            'status' => 'Новая',
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка успешно отправлена на согласование!');
    }

    public function addReview(Request $request, Application $application)
    {
        $request->validate([
            'review' => 'required|string|max:1000',
        ]);

        $application->update([
            'review' => $request->review,
        ]);

        return back()->with('success', 'Отзыв успешно сохранен!');
    }
}