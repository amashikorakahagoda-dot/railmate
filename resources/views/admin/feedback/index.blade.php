@extends('layouts.admin')

@section('title', 'Feedback Management')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">All User Feedback</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-datatable table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Feedback Type</th>
                        <th>Message</th>
                        <th>Rating</th>
                        <th>Submitted Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Controller එකෙන් 'feedbacks' කියන variable එක යවලා තියෙනවා නම් --}}
                    @foreach($feedbacks as $feedback)
                    <tr>
                        <td>{{ $feedback->id }}</td>
                        <td>{{ $feedback->user->name ?? 'Guest' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $feedback->feedback_type ?? 'General' }}</span>
                        </td>
                        <td>{{ \Str::limit($feedback->message, 50) }}</td>
                        <td>
                            @if($feedback->rating)
                                <span class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $feedback->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                    @endfor
                                </span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ $feedback->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <div class="table-actions">
                                {{-- Delete කරන්න ඕන නම් --}}
                                <form action="{{ route('admin.feedback.destroy', $feedback->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this feedback?')">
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