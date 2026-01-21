{{-- {{ dd($booking) }} --}}
@extends('studentlayouts.layouts')


@section('title')
    Booking Book
@endsection


@section('content')
    <div class="container my-4">
        <div class="row ">
            <div class="card text-center mb-3 m-4" style="width: 18rem;">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Book name</th>
                            <th scope="col">Issue Date</th>
                            <th scope="col">Return Date</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @foreach ($booking as $data)
                                <td>{{ $data->book_id }}</td>
                                <td>{{ $data->user_id }}</td>
                                <td>{{ $data->issue_date }}</td>
                                <td>{{ $data->return_date }}</td>
                            @endforeach
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
