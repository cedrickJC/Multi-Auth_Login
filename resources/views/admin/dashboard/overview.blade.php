@extends('layouts.app')

@push('styles')
<style>
    /* Dark mode styles */
    @media (prefers-color-scheme: dark) {
        .card {
            background-color: #2d3748 !important;
            border-color: #4a5568 !important;
        }
        .card-header {
            background-color: #2d3748 !important;
            border-bottom-color: #4a5568 !important;
        }
        .card-subtitle {
            color: #a0aec0 !important;
        }
        .card-title {
            color: #e2e8f0 !important;
        }
        .text-muted {
            color: #a0aec0 !important;
        }
        .table {
            color: #e2e8f0 !important;
        }
        .table th {
            color: #a0aec0 !important;
            border-bottom-color: #4a5568 !important;
        }
        .table td {
            border-color: #4a5568 !important;
        }
        .table-hover tbody tr:hover {
            background-color: #2d3748 !important;
            color: #fff !important;
        }
        .shadow-sm {
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.2) !important;
        }
    }

    /* Common styles for both light and dark modes */
    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .table th {
        font-weight: 500;
    }
    .card-subtitle {
        font-size: 0.875rem;
        font-weight: 500;
    }
    .shadow-sm {
        box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important;
    }
    .table-hover tbody tr {
        transition: all 0.2s ease-in-out;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="m-0 text-muted">Dashboard Overview</h2>
            </div>

            @if(isset($error))
                <div class="alert alert-danger">
                    {{ $error }}
                </div>
            @endif
            
            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                <h6 class="card-subtitle mb-2 text-muted">Admin Users</h6>
                                <h3 class="card-title mb-0">{{ $admins->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                <h6 class="card-subtitle mb-2 text-muted">Users</h6>
                                <h3 class="card-title mb-0">{{ $stats['regular_users'] }}</h3>
                                <small class="text-muted">{{ $stats['new_users_this_month'] }} new this month</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                <h6 class="card-subtitle mb-2 text-muted">Deleted Accounts</h6>
                                <h3 class="card-title mb-0">{{ $deletedAccounts->count() }}</h3>
                                <small class="text-muted">{{ $stats['deleted_this_month'] }} this month</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                <h6 class="card-subtitle mb-2 text-muted">Total Users</h6>
                                <h3 class="card-title mb-0">{{ $stats['total_users'] }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Lists -->
            <div class="row g-4">
                <!-- Admin Users -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title m-0">Admin Users</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover m-0">
                                    <thead>
                                        <tr>
                                            <th class="px-4">Name</th>
                                            <th>Email</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($admins as $admin)
                                        <tr>
                                            <td class="px-4">{{ $admin->name }}</td>
                                            <td>{{ $admin->email }}</td>
                                            <td>{{ $admin->created_at->format('M d, Y') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Regular Users -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title m-0">Users</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover m-0">
                                    <thead>
                                        <tr>
                                            <th class="px-4">Name</th>
                                            <th>Email</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($regularUsers as $user)
                                        <tr>
                                            <td class="px-4">{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Deleted Accounts -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title m-0">Deleted Accounts</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover m-0">
                                    <thead>
                                        <tr>
                                            <th class="px-4">Name</th>
                                            <th>Email</th>
                                            <th>Created At</th>
                                            <th>Deleted At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($deletedAccounts as $deleted)
                                        <tr>
                                            <td class="px-4">{{ $deleted->name }}</td>
                                            <td>{{ $deleted->email }}</td>
                                            <td>{{ $deleted->created_at->format('M d, Y') }}</td>
                                            <td>{{ $deleted->deleted_at->format('M d, Y') }}</td>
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
    </div>
</div>
@endsection
