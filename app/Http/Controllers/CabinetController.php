<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CabinetController extends Controller
{
    public function index(): View
    {
        $applications = auth()->user()->applications()
            ->with(['room', 'review'])
            ->latest()
            ->get();

        return view('cabinet', compact('applications'));
    }
}
