@extends('layouts.admin')

@section('title', 'New news item')
@section('subtitle', 'Create a news card for the home page')

@section('content')
    <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="admin-form">
        @include('admin.news._form')
    </form>
@endsection
