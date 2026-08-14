@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">All Users</h5>
        {{-- ඔබට User අලුතින් හදන්න ඕන නම් මේ button එක පාවිච්චි කරන්න --}}
        {{-- <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New User
        </a> --}}
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-datatable table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Total Journeys</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Controller එකෙන් 'users' කියන variable එක යවලා තියෙනවා නම් --}}
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            {{-- මේක තමයි ඔබට කලින් SQL Error එක ආපු කොටස. දැන් DB එකේ user_id තියෙන නිසා මේක වැඩ කරයි --}}
                            <span class="badge bg-info">{{ $user->journeys_count ?? $user->journeys()->count() }}</span>
                        </td>
                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div class="table-actions">
                                {{-- Edit කරන්න ඕන නම් --}}
                                {{-- <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a> --}}
                                
                                {{-- Delete කරන්න ඕන නම් --}}
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection