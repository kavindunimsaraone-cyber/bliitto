@extends('layouts.admin')

@section('title', 'Message')
@section('subtitle', $message->name . ' · ' . $message->email)

@section('topbar_actions')
    <a href="{{ route('admin.messages.index') }}" class="admin-btn admin-btn-ghost">Back to inbox</a>
@endsection

@section('content')
    <div class="admin-detail">
        <div class="admin-detail-head">
            <div>
                <h2 class="admin-detail-title">{{ $message->name }}</h2>
                <p class="admin-detail-meta">
                    <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                    &middot; {{ $message->created_at->format('M d, Y H:i') }}
                    &middot; <span class="admin-badge {{ $message->isRead() ? 'admin-badge-off' : 'admin-badge-on' }}">{{ $message->isRead() ? 'Read' : 'Unread' }}</span>
                </p>
            </div>
            <div class="admin-detail-actions">
                <a href="mailto:{{ $message->email }}?subject=Re: Your message to BLII-TTO" class="btn btn-primary admin-btn-sm">Reply via email</a>
            </div>
        </div>

        <div class="admin-message-body">{!! nl2br(e($message->message)) !!}</div>

        <div class="admin-form-actions">
            <form method="POST" action="{{ route('admin.messages.toggleRead', $message) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="admin-btn admin-btn-ghost">{{ $message->isRead() ? 'Mark as unread' : 'Mark as read' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="admin-link-danger">Delete message</button>
            </form>
        </div>
    </div>
@endsection
