@extends('admin.adminlayout')

@section('title')
    Add Book
@endsection

@section('content')
    <div class="container my-4">
        <div class="row">
            <div class="col-6 mx-auto">
                <div id="upmsg"></div>
                <form id="addBook">
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" placeholder="Enter image"
                            accept="image/*">
                        <span class="text-danger error-message" id="image-error"></span>
                    </div>
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Enter title"
                            value="{{ old('title') }}">
                        <span class="text-danger error-message" id="title-error"></span>
                    </div>
                    <div class="mb-3">
                        <label for="author" class="form-label">Author</label>
                        <input type="text" class="form-control" id="author" name="author" placeholder="Enter author"
                            value="{{ old('author') }}">
                        <span class="text-danger error-message" id="author-error"></span>
                    </div>
                    <div class="mb-3">
                        <label for="isbn" class="form-label">isbn</label>
                        <input type="number" class="form-control" id="isbn" name="isbn" placeholder="Enter isbn"
                            value="{{ old('isbn') }}">
                        <span class="text-danger error-message" id="isbn-error"></span>
                    </div>
                    <div class="mb-3">
                        <label for="quantity_total" class="form-label">Quantity total</label>
                        <input type="number" class="form-control" id="quantity_total" name="quantity_total"
                            placeholder="Enter quantity total" value="{{ old('quantity_total') }}">
                        <span class="text-danger error-message" id="quantity_total-error"></span>
                    </div>
                    <div class="mb-3">
                        <label for="quantity_available" class="form-label">Quantity available</label>
                        <input type="number" class="form-control" id="quantity_available" name="quantity_available"
                            placeholder="Enter quantity available" value="{{ old('quantity_available') }}">
                        <span class="text-danger error-message" id="quantity_available-error"></span>
                    </div>

                    <button type="submit" class="btn btn-primary addBookBtn">Add book</button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('.addBookBtn').click(function(e) {
                    e.preventDefault();
                    let formdata = new FormData($('#addBook')[0]);

                    // console.log([formdata]);

                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.storebook') }}",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#upmsg').html(`<div class="alert alert-success role="alert">` +
                                response.message + `</div>`).show();

                            setTimeout(() => {
                                document.getElementById('upmsg').style.display = "none";
                            }, 3000);

                            $('.error-message').text('');

                            $('#addBook')[0].reset();
                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;
                            // console.log(errors);
                            $('.error-message').text('');

                            if (xhr.status == 422) {
                                $.each(errors, function(key, value) {
                                    $('#' + key + '-error').text(value[0]);
                                });
                            }
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
