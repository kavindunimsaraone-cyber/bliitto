@extends('layouts.admin')

@section('title', 'Announcements')
@section('subtitle', 'Manage the announcement strip on the home page')

@section('topbar_actions')
    <a class="btn btn-primary admin-btn-sm" href="{{ route('admin.announcements.create') }}">New announcement</a>
@endsection

@section('content')
    <div class="admin-filters">
        <form method="GET" action="{{ route('admin.announcements.index') }}" class="admin-search">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search announcements…" aria-label="Search announcements">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <button type="submit" class="admin-search-btn" aria-label="Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16 16l4 4"/></svg>
            </button>
        </form>
        <div class="admin-filter-tabs" role="tablist" aria-label="Filter by status">
            <a href="{{ route('admin.announcements.index', array_filter(['q' => $search])) }}" class="admin-tab {{ $status === '' ? 'is-active' : '' }}">All</a>
            <a href="{{ route('admin.announcements.index', ['status' => 'active', 'q' => $search]) }}" class="admin-tab {{ $status === 'active' ? 'is-active' : '' }}">Active</a>
            <a href="{{ route('admin.announcements.index', ['status' => 'hidden', 'q' => $search]) }}" class="admin-tab {{ $status === 'hidden' ? 'is-active' : '' }}">Hidden</a>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Text</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($announcements as $announcement)
                    <tr>
                        <td class="admin-table-meta">{{ $announcement->date->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="admin-table-title">{{ Str::limit($announcement->text, 88) }}</a>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.announcements.toggle', $announcement) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="admin-toggle {{ $announcement->active ? 'is-on' : 'is-off' }}" aria-label="{{ $announcement->active ? 'Active — click to hide' : 'Hidden — click to activate' }}">
                                    <span class="admin-toggle-knob"></span>
                                    <span class="admin-toggle-label">{{ $announcement->active ? 'Active' : 'Hidden' }}</span>
                                </button>
                            </form>
                        </td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.announcements.edit', $announcement) }}" class="admin-action">Edit</a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-link-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="admin-empty-cell">
                            <div class="admin-empty-state">
                                <p>No announcements found.</p>
                                @if ($search || $status)
                                    <a href="{{ route('admin.announcements.index') }}">Clear filters</a>
                                @else
                                    <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary admin-btn-sm">Create your first announcement</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $announcements->links('admin.partials.pagination') }}
@endsection
