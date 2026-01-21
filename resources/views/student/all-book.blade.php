@extends('studentlayouts.layouts')

@section('title')
    All Books
@endsection

@section('content')
    <div class="container my-4">

        {{-- SEARCH BAR --}}
        <div class="d-flex justify-content-end mb-4">
            <form action="{{ route('student.searchbook') }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="search" class="form-control" name="search" placeholder="Search your book...">
                <button type="submit" class="btn btn-primary">
                    Search
                </button>
            </form>
        </div>

        {{-- BOOKS GRID --}}
        <div class="row g-4">
            @foreach ($availablebooks as $book)
                <div class="col-md-4 col-lg-3 col-sm-6">
                    <div class="card shadow-sm border-0 h-100">

                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 260px;">
                            <img src="{{ asset('/storage/' . $book->image) }}" class="img-fluid p-2"
                                style="max-height: 250px; object-fit: contain;">
                        </div>

                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold text-truncate">{{ $book->title }}</h5>
                            <p class="text-muted mb-1">{{ $book->author }}</p>
                            <p class="text-secondary">{{ $book->isbn }}</p>

                            <a href="{{ route('student.booking', $book->id) }}" class="btn btn-outline-primary w-100 mt-2">
                                Issue Book
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $availablebooks->links('pagination::bootstrap-4') }}
        </div>

    </div>
@endsection
