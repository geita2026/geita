<x-app-layout>
    <title>{{ config('app.name') }} | Permissions</title>
    <div class="content">
        <div class="panel panel-flat">
            <div class="panel-heading">
                <h4 class="panel-title">Permissions ({{ $permissions->total() }})</h4>
                <p class="text-muted">Menu permissions show sections. Submenu permissions open pages.
                    Action permissions control what a user can do on each page.</p>
                @can('view-role-submenu')
                    <a href="{{ route('roles.index') }}">Manage role assignments</a>
                @endcan
            </div>
            <table class="table table-striped">
                <thead><tr><th>Permission</th><th>Type</th></tr></thead>
                <tbody>
                    @foreach ($permissions as $permission)
                        <tr>
                            <td>{{ $permission->name }}</td>
                            <td>{{ str_ends_with($permission->name, '-submenu') ? 'Submenu' : (str_ends_with($permission->name, '-menu') ? 'Menu' : 'Action') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="panel-body">{{ $permissions->links() }}</div>
        </div>
    </div>
</x-app-layout>
