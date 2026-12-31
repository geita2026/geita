<?php

namespace App\Http\Controllers\users;

use App\Http\Controllers\Controller;
use App\Models\settings\events;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerPasswordResertController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->user()->cannot('view-customer-password-reset-submenu',User::class))
        {
            return back()->with('fail',$this->permissionDeniedMessage('view-customer-password-reset-submenu'));
        }
        $event = events::where('event_status', 1)->first();
        if (!$event) {
    return back()->with('fail', 'No active event. Please activate an event first.');
}
        $users = User::orderBy('users.first_name')
            ->leftJoin('roles', 'users.role', '=', 'roles.id')
            ->leftJoin('exhibitors', 'users.myCompany', '=', 'exhibitors.exhibitor_id')
            ->where('exhibitors.exhibitor_event', $event->event_id)
            ->where('roles.name', 'Customer')
            ->where('roles.guard_name', 'web')
            ->get([
                'users.id', 'users.first_name', 'users.middle_name', 'users.last_name',
                'users.name', 'users.email', 'users.myCompany', 'users.user_ip_address',
                'users.role', 'users.phone_number', 'users.account_status',
            ]);

        return view('users.CustomerResertPassword', compact('users'));

    }


}
