<?php

namespace App\Http\Controllers\controls;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Contracts\Role;

class rolesPermissionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct(){

        $this->middleware('auth');
    }
    public function index(Request $request)
    {
        if($request->user()->cannot('view-role-submenu',Role::class))
        {
            return back()->with('fail',$this->permissionDeniedMessage('view-role-submenu'));
        }

        return redirect()->route('roles.index');
    }
}
