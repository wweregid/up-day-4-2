<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function create(): View
    {
        return view('applications.create', [
            'rooms' => Room::orderBy('id')->get(),
            'paymentMethods' => Application::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'start_date' => ['required', 'date'],
            'payment_method' => ['required', Rule::in(Application::PAYMENT_METHODS)],
        ], [
            'room_id.required' => 'Выберите помещение.',
            'room_id.exists' => 'Выбранное помещение не найдено.',
            'start_date.required' => 'Укажите дату начала конференции.',
            'start_date.date' => 'Укажите корректную дату.',
            'payment_method.required' => 'Выберите способ оплаты.',
            'payment_method.in' => 'Выберите способ оплаты из списка.',
        ]);

        $request->user()->applications()->create($data + ['status' => Application::STATUS_NEW]);

        return redirect()->route('cabinet');
    }
}
