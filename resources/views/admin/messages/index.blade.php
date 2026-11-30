@extends('layouts.admin')

@section('title', 'Messages')
@section('subtitle', 'Contact form submissions')

@section('content')
    <div class="admin-filters">
        <form method="GET" action="{{ route('admin.messages.index') }}" class="admin-search">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email or message…" aria-label="Search messages">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <button type="submit" class="admin-search-btn" aria-label="Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16 16l4 4"/></svg>
            </button>
        </form>
        <div class="admin-filter-tabs" role="tablist" aria-label="Filter by read status">
            <a href="{{ route('admin.messages.index', array_filter(['q' => $search])) }}" class="admin-tab {{ $status === '' ? 'is-active' : '' }}">All</a>
            <a href="{{ route('admin.messages.index', ['status' => 'unread', 'q' => $search]) }}" class="admin-tab {{ $status === 'unread' ? 'is-active' : '' }}">Unread</a>
            <a href="{{ route('admin.messages.index', ['status' => 'read', 'q' => $search]) }}" class="admin-tab {{ $status === 'read' ? 'is-active' : '' }}">Read</a>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Received</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr class="{{ $message->isRead() ? '' : 'admin-row-unread' }}">
                        <td>
                            <a href="{{ route('admin.messages.show', $message) }}" class="admin-table-title">{{ $message->name }}</a>
                            <span class="admin-table-sub">{{ $message->email }}</span>
                            <span class="admin-table-sub admin-table-excerpt">{{ Str::limit($message->message, 72) }}</span>
                        </td>
                        <td class="admin-table-meta">
                            <span title="{{ $message->created_at->format('M d, Y H:i') }}">{{ $message->created_at->diffForHumans() }}</span>
                            <span class="admin-table-sub">{{ $message->created_at->format('M d, Y H:i') }}</span>
                        </td>
                        <td>
                            <span class="admin-badge {{ $message->isRead() ? 'admin-badge-off' : 'admin-badge-on' }}">{{ $message->isRead() ? 'Read' : 'Unread' }}</span>
                        </td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.messages.show', $message) }}" class="admin-action">Open</a>
                            <form method="POST" action="{{ route('admin.messages.toggleRead', $message) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="admin-link-muted">{{ $message->isRead() ? 'Mark unread' : 'Mark read' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')" style="display:inline">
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
                                <p>No messages found.</p>
                                @if ($search || $status)
                                    <a href="{{ route('admin.messages.index') }}">Clear filters</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $messages->links('admin.partials.pagination') }}
@endsection
