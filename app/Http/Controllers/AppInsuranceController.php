<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated broker area — policies, quotes (pipeline), claims, clients
 * and finance. All state/filtering is handled client-side by the Alpine
 * `insurance` store; these actions just render the page shells.
 * (mirrors insurance/react src/pages/app)
 */
class AppInsuranceController extends Controller
{
    public function policies(): View
    {
        return view('pages.app.policies', ['pageTitle' => 'Apólices']);
    }

    public function quotes(): View
    {
        return view('pages.app.quotes', ['pageTitle' => 'Cotações']);
    }

    public function claims(): View
    {
        return view('pages.app.claims', ['pageTitle' => 'Sinistros']);
    }

    public function clients(): View
    {
        return view('pages.app.clients', ['pageTitle' => 'Segurados']);
    }

    public function finance(): View
    {
        return view('pages.app.finance', ['pageTitle' => 'Financeiro']);
    }
}
