@extends('admin.adminlayout')

@section('title')
    All Books
@endsection


@section('content')
    <div class="container my-4">
        <div class="row">
            <div class="col-8 mx-auto">
                <div id="upmsg"></div>
                <table class="table border border-4">
                    <thead>
                        <tr>
                            <th scope="col">Book Image</th>
                            <th scope="col">Book Name(title)</th>
                            <th scope="col">Author</th>
                            <th scope="col">ISBN</th>
                            <th scope="col">Total Quanity</th>
                            <th scope="col">Quanity available</th>
                            <th scope="col">Update</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <tbody id="tableData">


                    </tbody>
                </table>
                <div id="pagination" class="mt-3"></div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <form id="updateBook">
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control" id="image" name="image"
                                    placeholder="Enter image" accept="image/*">
                                <span class="text-danger error-message" id="image-error"></span>
                            </div>
                            <div id="imageDiv"></div>
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="Enter title" value="{{ old('title') }}">
                                <span class="text-danger error-message" id="title-error"></span>
                            </div>
                            <div class="mb-3">
                                <label for="author" class="form-label">Author</label>
                                <input type="text" class="form-control" id="author" name="author"
                                    placeholder="Enter author" value="{{ old('author') }}">
                                <span class="text-danger error-message" id="author-error"></span>
                            </div>
                            <div class="mb-3">
                                <label for="isbn" class="form-label">isbn</label>
                                <input type="number" class="form-control" id="isbn" name="isbn"
                                    placeholder="Enter isbn" value="{{ old('isbn') }}">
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


                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary updateBtn">Save changes</button>
                    </div>
                </div>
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

                function fetchbooks(page_url = "{{ route('admin.fetchbook') }}") {

                    $('#tableData').empty();
                    $('#pagination').empty();

                    $.ajax({
                        type: "GET",
                        url: page_url,
                        success: function(response) {

                            $.each(response.books.data, function(key, value) {
                                $('#tableData').append(
                                    `<tr>
                        <td><img src="{{ asset('/storage/${value.image}') }}" width="100" height="160" ></td>
                        <td>${value.title}</td>
                        <td>${value.author}</td>
                        <td>${value.isbn}</td>
                        <td>${value.quantity_total}</td>
                        <td>${value.quantity_available}</td>
                        <td><button class="btn btn-success editBtn" data-id="${value.id}" 
                          data-bs-toggle="modal" data-bs-target="#exampleModal">Edit</button></td>
                        <td><button class="btn btn-danger deleteBtn" data-id="${value.id}">Delete</button></td>
                         </tr>`
                                );
                            });

                            // PAGINATION BUTTONS
                            $.each(response.books.links, function(key, link) {
                                let activeClass = link.active ? 'btn-primary' : 'btn-light';

                                $('#pagination').append(
                                    `<button class="btn ${activeClass} pageBtn" 
                        data-url="${link.url}" 
                        ${link.url == null ? "disabled" : ""}>
                        ${link.label}
                    </button>`
                                );
                            });
                        }
                    });
                }

                fetchbooks();

                $(document).on('click', '.pageBtn', function() {
                    let url = $(this).data('url');
                    if (url) {
                        fetchbooks(url);
                    }
                });

                //     $(document).ready(function() {
                //         $.ajaxSetup({
                //             headers: {
                //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                //             }
                //         });


                //         function fetchbooks() {

                //             $('#tableData').empty(); //Puarana data clear ho jaye

                //             $.ajax({
                //                 type: "GET",
                //                 url: "{{ route('admin.fetchbook') }}",
                //                 success: function(response) {
                //                     console.log(response)

                //                     $.each(response.books, function(key, value) {
                //                         $('#tableData').append(
                //                             `<tr>
        //                         <td><img src="{{ asset('/storage/${value.image}') }}" width="100" height="160" ></td>
        //                         <td>${value.title}</td>
        //                         <td>${value.author}</td>
        //                         <td>${value.isbn}</td>
        //                         <td>${value.quantity_total}</td>
        //                         <td>${value.quantity_available}</td>
        //                         <td><button  class="btn btn-success editBtn " data-id=${value.id} 
        //                             data-bs-toggle="modal" data-bs-target="#exampleModal">Edit</button></td>
        //                         <td><button  class="btn btn-danger deleteBtn" data-id=${value.id}>Delete</button></td>
        //                     </tr>`);
                //                     });
                //                 },
                //             });

                // }
                // fetchbooks();

                $(document).on('click', '.editBtn', function() {
                    $('.error-message').text('');
                    let id = $(this).data('id');
                    $.ajax({
                        type: "GET",
                        url: '/admin/editbook/' + id,
                        success: function(response) {
                            let book = response.book;
                            // console.log(book)
                            $("#imageDiv").html(`<img src = "{{ asset('/storage/${book.image}') }}"
                                                                width = "80"
                                                                height = "120" > `);
                            $('#title').val(book.title);
                            $('#author').val(book.author);
                            $("#isbn").val(book.isbn);
                            $("#quantity_total").val(book.quantity_total);
                            $("#quantity_available").val(book.quantity_available);
                            $('.updateBtn').attr('data-id', book.id);
                        }
                    });
                });


                $(document).on('click', '.updateBtn', function() {
                    let id = $(this).data('id');
                    $('#upmsg').empty();
                    let formdata = new FormData($('#updateBook')[0]);

                    $.ajax({
                        type: "POST",
                        url: '/admin/updatebook/' + id,
                        processData: false,
                        contentType: false,
                        data: formdata,
                        success: function(response) {
                            $('.error-message').text('');
                            // $('#upmsg').empty();
                            $('#upmsg').html(`<div class="alert alert-success" role="alert">` +
                                response.message + `</div>`).show();

                            fetchbooks();

                            $("#exampleModal").modal('hide');

                            setTimeout(() => {
                                document.getElementById('upmsg').style.display = "none";
                            }, 3000);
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


                $(document).on('click', '.deleteBtn', function() {
                    let id = $(this).data('id');

                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {

                            $.ajax({
                                type: "DELETE",
                                url: '/admin/deletebook/' + id,
                                success: function(response) {

                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Your file has been deleted.",
                                        icon: "success"
                                    });


                                    // $('#upmsg').html(
                                    //     `<div class="alert alert-success role="alert">` +
                                    //     response.message + `</div>`);

                                    fetchbooks();

                                    setTimeout(() => {
                                        document.getElementById('upmsg').style
                                            .display = "none";
                                    }, 3000);
                                },
                                error: function(xhr) {
                                    let errors = xhr.responseJSON.errors;

                                    if (xhr.status = 404) {
                                        alert(errors.message);
                                    }
                                }
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
