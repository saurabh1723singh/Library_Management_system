@extends('studentlayouts.layouts')

@section('title')
    Student dashboard
@endsection
{{-- {{ dd($booking) }} --}}
@section('content')
    <div class="container my-4">
        @if (session('msg'))
            <div class="alert alert-success" id="upmsg" role="alert">
                {{ session('msg') }}
            </div>
        @endif
        <div class="row border border-3">
            <table class="display border" id="myTable">
                <thead>
                    <tr>
                        <th scope="col">Book image</th>
                        <th scope="col">Book name</th>
                        <th scope="col">Author</th>
                        <th scope="col">ISBN</th>
                        <th scope="col">Issue Date</th>
                        <th scope="col">Return Date</th>
                        <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($booking as $book)
                        <tr>
                            <td>
                                <img src="{{ asset('/storage/' . $book->book->image ?? '') }}" height="160"
                                    width="100">
                            </td>
                            <td>{{ $book->book->title }}</td>
                            <td>{{ $book->book->author }}</td>
                            <td>{{ $book->book->isbn }}</td>
                            <td>{{ $book->issue_date }}</td>
                            <td>{{ $book->return_date }}</td>
                            <td>
                                <form action="{{ route('studnet.booking.delete', $book->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#myTable').DataTable();
            });

            setTimeout(() => {
                document.getElementById('upmsg').style.display = "none";
            }, 3000);
        </script>
    @endpush
@endsection
