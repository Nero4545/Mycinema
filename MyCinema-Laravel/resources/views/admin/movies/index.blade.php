@extends('admin.layout')

@section('title', 'Movies')

@section('content')
<h1 class="page-title">{{ $editMovie ? 'Edit Movie' : 'Movies' }}</h1>
<p class="page-subtitle">Add, edit and remove films</p>

<div class="admin-form">
    <h3>{{ $editMovie ? '✏️ Edit Movie' : '➕ Add New Movie' }}</h3>
    <form method="POST" enctype="multipart/form-data"
          action="{{ $editMovie ? route('admin.movies.update', $editMovie) : route('admin.movies.store') }}">
        @csrf
        @if ($editMovie) @method('PUT') @endif

        <div class="form-row cols-2">
            <div>
                <label class="form-label" for="title">Title *</label>
                <input class="form-control" id="title" name="title" required value="{{ old('title', $editMovie?->title) }}">
            </div>
            <div>
                <label class="form-label" for="genre">Genre (comma separated)</label>
                <input class="form-control" id="genre" name="genre" placeholder="comedy, action" value="{{ old('genre', $editMovie?->genre) }}">
            </div>
        </div>
        <div class="form-row">
            <div>
                <label class="form-label" for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $editMovie?->description) }}</textarea>
            </div>
        </div>
        <div class="form-row cols-3">
            <div>
                <label class="form-label" for="duration">Duration (min) *</label>
                <input class="form-control" type="number" min="1" id="duration" name="duration" required value="{{ old('duration', $editMovie?->duration) }}">
            </div>
            <div>
                <label class="form-label" for="release_date">Release date</label>
                <input class="form-control" type="date" id="release_date" name="release_date" value="{{ old('release_date', $editMovie?->release_date?->toDateString()) }}">
            </div>
            <div>
                <label class="form-label" for="poster">Poster (jpg/png/webp/avif, max 4 MB)</label>
                <input class="form-control" type="file" id="poster" name="poster" accept="image/*">
            </div>
        </div>

        <div style="display:flex;gap:10px;align-items:center">
            <button class="btn-primary-admin" type="submit">{{ $editMovie ? 'Save changes' : 'Add movie' }}</button>
            @if ($editMovie)
                <a href="{{ route('admin.movies.index') }}" class="btn-cancel-admin">Cancel</a>
                <img src="{{ $editMovie->poster_url }}" alt="" style="height:60px;border-radius:4px;margin-left:auto">
            @endif
        </div>
    </form>
</div>

<div class="section-card">
    <div class="section-card-header"><h3>🎬 All Movies ({{ $movies->count() }})</h3></div>
    <div class="section-card-body">
        <table class="admin-table">
            <thead>
                <tr><th>Poster</th><th>Title</th><th>Genre</th><th>Duration</th><th>Release</th><th>Sessions</th><th></th></tr>
            </thead>
            <tbody>
            @foreach ($movies as $m)
                <tr>
                    <td><img src="{{ $m->poster_url }}" width="40" height="56" alt=""></td>
                    <td><strong>{{ $m->title }}</strong></td>
                    <td>{{ $m->genre }}</td>
                    <td>{{ $m->duration }} min</td>
                    <td>{{ $m->release_date?->format('d.m.Y') }}</td>
                    <td>{{ $m->screenings_count }}</td>
                    <td style="white-space:nowrap">
                        <a href="{{ route('admin.movies.edit', $m) }}" class="btn-sm-edit">Edit</a>
                        <form method="POST" action="{{ route('admin.movies.destroy', $m) }}" style="display:inline"
                              onsubmit="return confirm('Delete this movie together with all its sessions and bookings?')">
                            @csrf @method('DELETE')
                            <button class="btn-sm-delete" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
