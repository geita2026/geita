<?php

namespace App\Http\Controllers\controls;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;

class permissionController extends Controller
{
    public function index()
    {
        $this->authorize('view-permission-submenu');

        $permissions = Permission::where('guard_name', 'web')->orderBy('name')->paginate(50);

        return view('controls.permissions', compact('permissions'));
    }
}
