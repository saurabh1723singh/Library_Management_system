@extends('studentlayouts.layouts')


@section('title')
    Date page
@endsection


@section('content')
    <div class="cntainer my-4">
        <div class="row">
            <div class="col-4">
                <div class="d-flex justify-content-center">
                    <form action="{{ route('student.datestore') }}" method="POST" class="border border-5 p-4 my-4">
                        @csrf
                        <div class="mb-3">
                            <label for="issue_date" class="form-label">Issue Date</label>
                            <input type="text" class="form-control" id="issue_date" name="issue_date"
                                placeholder="Enter Issue date">
                            @error('issue_date')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="return_date" class="form-label">Return date</label>
                            <input type="text" class="form-control" id="return_date" name="return_date"
                                placeholder="Enter Return date">
                            @error('return_date')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>

                </div>
            </div>

            <div class="col-6">
                <img src="{{ asset('/library.jpg') }}" width="800" height="500">
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                flatpickr("#issue_date", {
                    minDate: "today",
                    dateFormat: "Y-m-d"
                });

                flatpickr('#return_date', {
                    minDate: "today",
                    dateFormat: "Y-m-d"
                    // maxDate: new Date().fp_incr(30)
                });
            });
        </script>
    @endpush
@endsection
