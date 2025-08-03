<?php

namespace App\Http\Controllers\AdminController;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use App\Models\Tournament;
use App\Models\Bazaar;
use App\Models\Ticket;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dashboard()
    {
        // Count summary for dashboard
        $userCount = User::count();
        // $eventCount = Event::count();
        // $tournamentCount = Tournament::count();
        // $bazaarCount = Bazaar::count();
        // $ticketCount = Ticket::count();

        return view('Admin.dashboard', compact(
            'userCount',
            // 'eventCount',
            // 'tournamentCount',
            // 'bazaarCount',
            // 'ticketCount'
        ));
    }

  public function users()
{
    $users = User::orderBy('created_at', 'desc')->paginate(10);
    return view('admin.users', compact('users'));
}
    // public function events()
    // {
    //     $events = Event::paginate(10);
    //     return view('admin.events', compact('events'));
    // }

    public function tournaments()
    {
        $tournaments = Tournament::paginate(10);
        return view('admin.tournaments', compact('tournaments'));
    }

    // public function bazaar()
    // {
    //     $bazaars = Bazaar::paginate(10);
    //     return view('admin.bazaar', compact('bazaars'));
    // }

    // public function tickets()
    // {
    //     $tickets = Ticket::paginate(10);
    //     return view('admin.tickets', compact('tickets'));
    // }
}
