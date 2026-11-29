@extends('layouts.admin')

@section('title', 'Edit news item')
@section('subtitle', $news->title)

@section('content')
    <form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data" class="admin-form">
        @method('PUT')
        @include('admin.news._form')
    </form>
@endsection
