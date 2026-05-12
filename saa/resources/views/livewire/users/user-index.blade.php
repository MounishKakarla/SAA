<div>
    <div class="page-title">
        User Management
        <span style="display:inline-flex;gap:7px;">
            @can('manage-users')
            <a href="{{ route('users.create') }}" class="btn">+ New</a>
            <a href="{{ route('users.import') }}" class="btn" style="font-size:13px;">⬇ Import / Export Users</a>
            <a href="{{ route('users.import') }}" class="btn" style="font-size:13px;">⬇ Import / Export User–Company Mapping</a>
            @endcan
        </span>
    </div>

    <div style="display:flex; gap:10px; margin-bottom:10px; align-items: center;">
        <input wire:model.live.debounce.300ms="search" class="finput" style="max-width:300px;" placeholder="Search users...">
        <select wire:model.live="roleFilter" class="fselect" style="max-width:150px;">
            <option value="">All Roles</option>
            <option value="admin">Admin</option>
            <option value="accountant">Accountant</option>
            <option value="jr_accountant">Jr Accountant</option>
        </select>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td><a href="mailto:{{ $user->email }}" style="color:#555">{{ $user->email }}</a></td>
                <td>{{ $user->phone ?? '—' }}</td>
                <td>
                    @if($user->role === 'admin') Admin
                    @elseif($user->role === 'accountant') Accountant
                    @elseif($user->role === 'jr_accountant') Jr Accountant
                    @endif
                </td>
                <td>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($users->hasPages())
    <div style="margin-top:10px;">
        {{ $users->links() }}
    </div>
    @endif
</div>
