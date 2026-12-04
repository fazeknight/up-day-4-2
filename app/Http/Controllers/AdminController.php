<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $applications = Application::with(['user', 'room'])->latest()->get();
        return view('admin.index', compact('applications'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:Новая,Мероприятие назначено,Мероприятие завершено',
        ]);

        $application->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Статус заявки обновлен!');
    }
}