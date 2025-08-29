@extends('layouts.app')

@section('content')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .welcome-text {
        font-size: 1.8rem;
        margin-bottom: 0;
    }

    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }

    .card-header {
        background: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 15px 20px;
    }

    .table {
        margin-bottom: 0;
    }

    .table th {
        background: black;
        color: white;
        font-weight: 500;
        border: none;
    }

    .table-bordered td {
        border-color: #e3e6f0;
        vertical-align: middle;
    }

    .badge {
        padding: 8px 12px;
        font-weight: 500;
        border-radius: 30px;
    }

    .btn-group {
        gap: 0.5rem;
    }

    .table-icon {
        margin-right: 5px;
        width: 16px;
    }

    .restore-message {
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="dashboard-header">
                <h1 class="welcome-text">
                    <i class="fas fa-user-shield me-2"></i>Admin Dashboard
                </h1>
                <p class="lead mb-4">Welcome, <strong>{{ Auth::user()->name }}</strong>!</p>
            </div>

            @if(session('success'))
            <div class="alert alert-success mt-4 mb-4">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger mt-4 mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <i class="fas fa-users me-2"></i>All Users
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-user table-icon"></i>Name</th>
                                    <th><i class="fas fa-envelope table-icon"></i>Email</th>
                                    <th><i class="fas fa-user-tag table-icon"></i>Roles</th>
                                    <th><i class="fas fa-clock table-icon"></i>Created At</th>
                                    <th><i class="fas fa-info-circle table-icon"></i>Status</th>
                                    <th><i class="fas fa-cogs table-icon"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td>{{ $user['name'] }}</td>
                                    <td>{{ $user['email'] }}</td>
                                    <td>
                                        @if($user['roles'] === 'Admin')
                                            <span class="badge bg-primary">Admin</span>
                                        @else
                                            <span class="badge bg-secondary">User</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($user['created_at'])->format('M d, Y H:i') }}</td>
                                    <td>
                                        @if($user['deleted_at'])
                                            <span class="badge bg-danger">Deleted</span>
                                        @else
                                            <span class="badge bg-success">Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user['id'] === $currentUser->id)
                                            <span class="badge bg-info">Current user</span>
                                        @elseif(!$user['deleted_at'])
                                            <a href="{{ route('admin.users.edit', $user['id']) }}" class="btn btn-sm btn-primary">Edit</a>
                                            <form action="{{ route('admin.users.destroy', $user['id']) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.users.restore', $user['id']) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-undo"></i> Restore
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add confirmation for delete buttons
    document.querySelectorAll('.delete-user-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to delete this user?')) {
                e.preventDefault();
            }
        });
    });

    // Auto-hide alerts after 3 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });
});
</script>
@endsection
