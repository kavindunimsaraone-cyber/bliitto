@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your public site content')

@section('topbar_actions')
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary admin-btn-sm">New news item</a>
    <a href="{{ route('admin.announcements.create') }}" class="admin-btn admin-btn-ghost">New announcement</a>
@endsection

@section('content')
    <div class="admin-stats">
        <a href="{{ route('admin.news.index') }}" class="admin-stat">
            <span class="admin-stat-icon admin-stat-icon--burgundy" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H19a1 1 0 0 1 1 1v11a1 1 0 0 1-1 1H6.5A2.5 2.5 0 0 1 4 14.5v-8Z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
            </span>
            <span class="admin-stat-body">
                <span class="admin-stat-value">{{ $publishedNews }}</span>
                <span class="admin-stat-label">Published news</span>
                <span class="admin-stat-meta">{{ $draftNews }} draft{{ $draftNews === 1 ? '' : 's' }} · {{ $totalNews }} total</span>
            </span>
        </a>
        <a href="{{ route('admin.announcements.index') }}" class="admin-stat">
            <span class="admin-stat-icon admin-stat-icon--amber" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 8a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v6l-3-1.5L8 14V8Z"/><path d="M14 9h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3"/></svg>
            </span>
            <span class="admin-stat-body">
                <span class="admin-stat-value">{{ $activeAnnouncements }}</span>
                <span class="admin-stat-label">Active announcements</span>
                <span class="admin-stat-meta">{{ $hiddenAnnouncements }} hidden</span>
            </span>
        </a>
        <a href="{{ route('admin.messages.index') }}" class="admin-stat {{ $unreadMessages > 0 ? 'admin-stat--alert' : '' }}">
            <span class="admin-stat-icon admin-stat-icon--slate" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H8l-4 4V6Z"/></svg>
            </span>
            <span class="admin-stat-body">
                <span class="admin-stat-value">{{ $unreadMessages }}</span>
                <span class="admin-stat-label">Unread messages</span>
                <span class="admin-stat-meta">{{ $unreadMessages > 0 ? 'Needs attention' : 'Inbox clear' }}</span>
            </span>
        </a>
    </div>

    <div class="admin-grid-2">
        <section class="admin-panel">
            <div class="admin-panel-head">
                <h2>Recent news</h2>
                <a href="{{ route('admin.news.index') }}" class="admin-panel-link">View all</a>
            </div>
            @if ($recentNews->isEmpty())
                <p class="admin-empty">No news items yet.</p>
            @else
                <ul class="admin-recent-list">
                    @foreach ($recentNews as $item)
                        <li class="admin-recent-row">
                            <span class="admin-recent-thumb">
                                @if ($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="">
                                @else
                                    <span class="admin-thumb-placeholder" aria-hidden="true">—</span>
                                @endif
                            </span>
                            <span class="admin-recent-main">
                                <a href="{{ route('admin.news.edit', $item) }}" class="admin-recent-title">{{ $item->title }}</a>
                                <span class="admin-recent-meta">{{ $item->date->format('M d, Y') }} · <span class="admin-badge {{ $item->published ? 'admin-badge-on' : 'admin-badge-off' }}">{{ $item->published ? 'Published' : 'Draft' }}</span></span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
            <a href="{{ route('admin.news.create') }}" class="admin-panel-cta">+ New news item</a>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-head">
                <h2>Recent announcements</h2>
                <a href="{{ route('admin.announcements.index') }}" class="admin-panel-link">View all</a>
            </div>
            @if ($recentAnnouncements->isEmpty())
                <p class="admin-empty">No announcements yet.</p>
            @else
                <ul class="admin-recent-list">
                    @foreach ($recentAnnouncements as $a)
                        <li class="admin-recent-row">
                            <span class="admin-recent-main">
                                <a href="{{ route('admin.announcements.edit', $a) }}" class="admin-recent-title">{{ Str::limit($a->text, 72) }}</a>
                                <span class="admin-recent-meta">{{ $a->date->format('M d, Y') }} · <span class="admin-badge {{ $a->active ? 'admin-badge-on' : 'admin-badge-off' }}">{{ $a->active ? 'Active' : 'Hidden' }}</span></span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
            <a href="{{ route('admin.announcements.create') }}" class="admin-panel-cta">+ New announcement</a>
        </section>
    </div>

    <section class="admin-panel">
        <div class="admin-panel-head">
            <h2>Inbox</h2>
            <a href="{{ route('admin.messages.index') }}" class="admin-panel-link">Open inbox</a>
        </div>
        @if ($recentMessages->isEmpty())
            <p class="admin-empty">No messages yet.</p>
        @else
            <ul class="admin-recent-list">
                @foreach ($recentMessages as $m)
                    <li class="admin-recent-row {{ $m->isRead() ? '' : 'is-unread' }}">
                        <span class="admin-recent-dot {{ $m->isRead() ? '' : 'is-unread' }}" aria-hidden="true"></span>
                        <span class="admin-recent-main">
                            <a href="{{ route('admin.messages.show', $m) }}" class="admin-recent-title">{{ $m->name }} <span class="admin-muted-inline">{{ $m->email }}</span></a>
                            <span class="admin-recent-meta">{{ Str::limit($m->message, 80) }} · {{ $m->created_at->diffForHumans() }}</span>
                        </span>
                        <span class="admin-badge {{ $m->isRead() ? 'admin-badge-off' : 'admin-badge-on' }}">{{ $m->isRead() ? 'Read' : 'Unread' }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
