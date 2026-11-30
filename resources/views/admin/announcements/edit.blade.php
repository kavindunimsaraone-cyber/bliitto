@extends('layouts.admin')

@section('title', 'Edit announcement')
@section('subtitle', \Illuminate\Support\Str::limit($announcement->text, 60))

@section('content')
    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="admin-form">
        @method('PUT')
        @include('admin.announcements._form')
    </form>
@endsection
