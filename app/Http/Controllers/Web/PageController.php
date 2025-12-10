<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function showLoginPage()
    {
        return view('auth.login');
    }

    public function showDashboardPage()
    {
        return view('dashboard');
    }

    public function showProfilePage()
    {
        // Vamos organizar as nossas páginas numa pasta 'pages'
        return view('pages.profile');
    }

    public function showAccountSettingsPage()
    {
        return view('pages.account-settings');
    }

    public function showCreateEventPage()
    {
        return view('pages.create-event');
    }

    public function showMyEventsPage()
    {
        return view('pages.my-events');
    }

    public function showFindPlayersPage()
    {
        return view('pages.find-players');
    }

    public function showManageEventPage($eventId)
    {
        return view('pages.event-manage', ['eventId' => $eventId]);
    }

    public function showEditEventPage($eventId)
    {
        return view('pages.event-edit', ['eventId' => $eventId]);
    }
}
