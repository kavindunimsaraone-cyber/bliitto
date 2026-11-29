@extends('layouts.admin')

@section('title', 'News')
@section('subtitle', 'Manage the news cards on the home page')

@section('topbar_actions')
    <a class="btn btn-primary admin-btn-sm" href="{{ route('admin.news.create') }}">New news item</a>
@endsection

@section('content')
    <div class="admin-filters">
        <form method="GET" action="{{ route('admin.news.index') }}" class="admin-search">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search title or description…" aria-label="Search news">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <button type="submit" class="admin-search-btn" aria-label="Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16 16l4 4"/></svg>
            </button>
        </form>
        <div class="admin-filter-tabs" role="tablist" aria-label="Filter by status">
            <a href="{{ route('admin.news.index', array_filter(['q' => $search])) }}" class="admin-tab {{ $status === '' ? 'is-active' : '' }}">All</a>
            <a href="{{ route('admin.news.index', ['status' => 'published', 'q' => $search]) }}" class="admin-tab {{ $status === 'published' ? 'is-active' : '' }}">Published</a>
            <a href="{{ route('admin.news.index', ['status' => 'draft', 'q' => $search]) }}" class="admin-tab {{ $status === 'draft' ? 'is-active' : '' }}">Drafts</a>
        </div>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:56px"></th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($newsItems as $item)
                    <tr>
                        <td>
                            <span class="admin-thumb">
                                @if ($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="" loading="lazy">
                                @else
                                    <span class="admin-thumb-placeholder" aria-hidden="true">—</span>
                                @endif
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.news.edit', $item) }}" class="admin-table-title">{{ $item->title }}</a>
                            @if ($item->description)
                                <span class="admin-table-sub">{{ Str::limit($item->description, 64) }}</span>
                            @endif
                        </td>
                        <td class="admin-table-meta">{{ $item->date->format('M d, Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.news.toggle', $item) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="admin-toggle {{ $item->published ? 'is-on' : 'is-off' }}" aria-label="{{ $item->published ? 'Published — click to move to drafts' : 'Draft — click to publish' }}">
                                    <span class="admin-toggle-knob"></span>
                                    <span class="admin-toggle-label">{{ $item->published ? 'Published' : 'Draft' }}</span>
                                </button>
                            </form>
                        </td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.news.edit', $item) }}" class="admin-action">Edit</a>
                            <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Delete this news item? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-link-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="admin-empty-cell">
                            <div class="admin-empty-state">
                                <p>No news items found.</p>
                                @if ($search || $status)
                                    <a href="{{ route('admin.news.index') }}">Clear filters</a>
                                @else
                                    <a href="{{ route('admin.news.create') }}" class="btn btn-primary admin-btn-sm">Create your first news item</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $newsItems->links('admin.partials.pagination') }}
@endsection
