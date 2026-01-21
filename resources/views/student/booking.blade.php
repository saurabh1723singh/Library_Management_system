@extends('studentlayouts.layouts')

{{-- {{ dd($book, $availablebook) }} --}}

@section('title')
    Booking Book
@endsection


@section('content')
    <div class="container my-4">
        <div class="row ">
            <div class="card text-center mb-3 m-4 col-4" style="width: 26rem;">
                <form id="finalBookingForm" action="{{ route('student.finalbooking', $book->id) }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <img src="{{ asset('/storage/' . $book->image) }}" height="400" width="300" class="mb-4">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text">{{ $book->author }}</p>
                        <p class="card-text">{{ $book->isbn }}</p>
                        @if (!$availablebook)
                            <button type="submit" class="btn btn-success finalBtn">Final Issue</a>
                            @else
                                <p class="btn btn-danger">Book is already issued to you </p>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-6 m-4 p-4 " id="bookDetail">
                <div class="d-flex align-items-start justify-content-center vh-50">
                    <div class="p-4 bg-light border rounded">
                        <h1> If You have finally issued the book then you can check it in the dashboard!!!</h1>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                $('.finalBtn').on('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: "Congratulations! You have issued the book",
                        icon: "success",
                        draggable: true,
                        width: 600,
                        color: "#716add",
                        padding: "3em",
                        backdrop: `rgba(0,0,123,0.4)
                                url("{{ asset('celebration.gif') }}")
                                center top
                                no-repeat`
                    }).then(() => {
                        $('#finalBookingForm')[0].submit();
                        $('.finalBtn').prop("disabled", true);
                    });
                });
            });
        </script>
    @endpush
@endsection
