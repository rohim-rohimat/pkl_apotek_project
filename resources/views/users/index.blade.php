@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1100px; margin-top: 40px;">

    {{-- Tombol Add User --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm fw-bold shadow-sm">
            <i class="fas fa-plus me-1"></i> Add User
        </a>
    </div>

    {{-- Card --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
            <h3 class="mb-0 fs-5 fw-bold">Registered Users</h3>
        </div>

        <div class="card-body p-3">

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th style="width: 40px;">No</th>
                            <th class="text-start">Name</th>
                            <th class="text-start">Email</th>
                            <th style="width: 90px;">Role</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 140px;">Registered At</th>
                            <th style="width: 140px;">Verified At</th>
                            <th style="width: 180px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                            <tr>
                                <td>{{ $users->firstItem() + $index }}</td>
                                <td class="text-start">{{ $user->name }}</td>
                                <td class="text-start text-truncate" style="max-width: 180px;">{{ $user->email }}</td>
                                <td class="fw-bold {{ $user->role === 'admin' ? 'text-danger' : 'text-primary' }}">
                                    {{ $user->role === 'user' ? 'Customer' : ucfirst($user->role) }}
                                </td>
                                <td>
                                    @if($user->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @elseif($user->is_verified)
                                        <span class="badge bg-success">Active</span>
                                    @elseif($user->is_suspended)
                                        <span class="badge bg-warning">Suspend</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $user->created_at->format('d M Y H:i') }}</td>
                                <td class="text-nowrap">
                                    @if($user->verified_at)
                                        {{ $user->verified_at->format('d M Y H:i') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->status !== 'rejected')
                                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                                            @if($user->is_verified)
                                                {{-- Jika aktif, tampilkan tombol Suspend --}}
                                                <form action="{{ route('users.suspend', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-danger">Suspend</button>
                                                </form>
                                            @elseif($user->is_suspended)
                                                {{-- Jika sudah suspended, tampilkan tombol Verify --}}
                                                <form action="{{ route('users.verify', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success">Verify</button>
                                                </form>
                                            @else
                                                {{-- Status Pending: tampilkan tombol Verify dan Reject --}}
                                                <form action="{{ route('users.verify', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success">Verify</button>
                                                </form>

                                                <form action="{{ route('users.reject', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-warning">Reject</button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">Account Has Been Blocked</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">
                                    No registered users found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3 d-flex justify-content-end">
                {{ $users->withQueryString()->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
