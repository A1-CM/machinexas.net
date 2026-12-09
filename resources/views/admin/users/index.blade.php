@extends('layouts.workspace')
@section('title', 'Manage accounts — Machinexas')
@section('page-title', 'Manage accounts')
@section('content')
<section class="panel">
    <div class="panel-header"><div><h2>Registered accounts</h2><p style="font-size:10px;color:#68787d;margin:6px 0 0">Only grant administrator access to people who should manage education content and account roles.</p></div></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Joined</th><th>Role</th><th></th></tr></thead><tbody>
    @foreach ($users as $managedUser)
        <tr><td>{{ $managedUser->name }}</td><td>{{ $managedUser->email }}</td><td>{{ $managedUser->created_at->format('M j, Y') }}</td><td>{{ $managedUser->is_admin ? 'Content administrator' : 'Member' }}</td><td>
        @if ($managedUser->id === auth()->id())<span class="tag">Current account</span>
        @else
            <form method="POST" action="{{ route('admin.users.role.update', $managedUser) }}">@csrf @method('PUT')
                <input type="hidden" name="is_admin" value="{{ $managedUser->is_admin ? '0' : '1' }}">
                <button class="link-button" type="submit">{{ $managedUser->is_admin ? 'Remove admin access' : 'Grant admin access' }}</button>
            </form>
        @endif
        </td></tr>
    @endforeach
    </tbody></table></div>
    <div style="margin-top:16px">{{ $users->links() }}</div>
</section>
@endsection
