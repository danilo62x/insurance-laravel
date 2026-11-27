<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated broker area — dashboard + settings. The policies / quotes /
 * claims / clients / finance pages live in AppInsuranceController.
 * (mirrors insurance/react src/pages/app)
 */
class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
