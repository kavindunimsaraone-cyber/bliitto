@extends('layouts.admin')

@section('title', 'New announcement')
@section('subtitle', 'Add an announcement to the home page strip')

@section('content')
    <form method="POST" action="{{ route('admin.announcements.store') }}" class="admin-form">
        @include('admin.announcements._form')
    </form>
@endsection
