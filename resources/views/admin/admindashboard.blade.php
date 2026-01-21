@extends('admin.adminlayout')

@section('title')
    Admin Dashboard
@endsection
{{-- {{ dd($booking) }} --}}
@section('content')
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-6 mt-4 mx-auto">
                <div class="card bg-warning" style="height: 260px;">
                    <div class="card-title">
                        <h1 class="text-center">Live Book Data</h1>
                    </div>
                    <div class="card-body">
                        <h3>Book: <span id="Book"></span></h3>
                        <br>
                        <h3>Total Quantity: <span id="totalBook"></span></h3>
                        <br>
                        <h3>Available Quantity: <span id="availableBook"></span></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card my-4">
            <div class="card-header">
                <h3 class="text-center">Latest Bookings</h3>
            </div>
            <div id="messageSection"></div>
            <div class="card-body">
                <table id="datatablesSimple" class="display text-center">
                    <thead>
                        <tr>
                            <th>User Name</th>
                            <th>Book Name</th>
                            <th>Author Name</th>
                            <th>ISBN</th>
                            <th>Issue date</th>
                            <th>Return date</th>
                            <th>Delete Record</th>
                            <th>Update Record</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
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
                        <form id="updateBookingForm">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">User Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Enter Name">
                                <span class="text-danger error-message" id="name-error"></span>
                            </div>
                            <div class="mb-3">
                                <label for="title" class="form-label">Book name</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="Enter Book name">
                                <span class="text-danger error-message" id="title-error"></span>
                            </div>
                            <div class="mb-3">
                                <label for="author" class="form-label">Author name</label>
                                <input type="text" class="form-control" id="author" name="author"
                                    placeholder="Enter author">
                                <span class="text-danger error-message" id="author-error"></span>
                            </div>

                            <div class="mb-3">
                                <label for="isbn" class="form-label">isbn</label>
                                <input type="number" class="form-control" id="isbn" name="isbn"
                                    placeholder="Enter isbn">
                                <span class="text-danger error-message" id="isbn-error"></span>
                            </div>

                            <div class="mb-3">
                                <label for="issue_date" class="form-label">Issue Date</label>
                                <input type="text" class="form-control" id="issue_date" name="issue_date"
                                    placeholder="Enter Issue date">
                                <span class="text-danger error-message" id="issue_date-error"></span>
                            </div>
                            <div class="mb-3">
                                <label for="return_date" class="form-label">Return date</label>
                                <input type="text" class="form-control" id="return_date" name="return_date"
                                    placeholder="Enter Return date">
                                <span class="text-danger error-message" id="return_date-error"></span>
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


                let table = $('#datatablesSimple').DataTable();


                function fetchdetail() {

                    $('.error-message').text('');

                    $.ajax({
                        url: "{{ route('admin.fetchdetail') }}",
                        type: "GET",
                        success: function(response) {
                            console.log(response);
                            table.clear();
                            $('#totalBook').empty();
                            $('#availableBook').empty();
                            $('#book').empty();
                            $('#totalBook').append(response.totalbook);
                            $('#availableBook').append(response.availablebook);
                            $('#Book').append(response.book);

                            // console.log(response.booking);

                            response.booking.forEach(function(item) {
                                console.log(item);

                                table.row.add([
                                    item.user.name,
                                    item.book.title,
                                    item.book.author,
                                    item.book.isbn,
                                    item.issue_date,
                                    item.return_date,

                                    `<button class="btn btn-danger btn-sm delete-btn" data-id="${item.id}">Delete</button>`,
                                    `<button class="btn btn-success btn-sm edit-btn" data-bs-toggle="modal" data-bs-target="#exampleModal" data-id="${item.id}"> Edit </button>`
                                ]);
                            });

                            table.draw(); // Redraw table
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching bookings:', error);
                        }
                    });
                }

                fetchdetail();


                $('#datatablesSimple').on('click', '.delete-btn', function() {
                    let id = $(this).data('id');

                    Swal.fire({
                        title: "Are you sure you want to delete this booking?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {

                            $.ajax({
                                url: `/admin/deletebooking/` + id,
                                type: 'DELETE',
                                data: {
                                    _token: "{{ csrf_token() }}"
                                },
                                success: function() {

                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Your file has been deleted.",
                                        icon: "success"
                                    });
                                    fetchdetail();

                                },
                                error: function(xhr, status, error) {
                                    console.error('Error deleting booking:', error);
                                }
                            });
                        }
                    });


                });


                $(document).on('click', '.edit-btn', function() {
                    let id = $(this).data('id');

                    $.ajax({
                        type: "GET",
                        url: "/admin/fetchrecords/" + id,
                        success: function(response) {
                            // console.log(response.bookings);
                            $('.error-message').text('');
                            let booking = response.bookings;

                            $('#name').val(booking.user.name),
                                $('#title').val(booking.book.title),
                                $('#author').val(booking.book.author),
                                $('#isbn').val(booking.book.isbn),
                                $('#issue_date').val(booking.issue_date),
                                $('#return_date').val(booking.return_date),

                                $(".updateBtn").attr('data-id', booking.id);
                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;
                            $('.error-message').text('');
                            // console.log(errors);
                            if (xhr.status == 404) {
                                alert(errors);
                            }
                        }
                    });
                });

                $(document).on('click', '.updateBtn', function() {
                    let id = $(this).data('id');
                    // console.log(id);
                    $.ajax({
                        type: "POST",
                        url: "/admin/updaterecords/" + id,
                        data: new FormData($('#updateBookingForm')[0]),
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('.error-message').text('');
                            // console.log(reponse);
                            $('#messageSection').html(
                                `<div class="alert alert-success" role="alert">` + response
                                .message + `</div>`);

                            setTimeout(() => {
                                document.getElementById('messageSection').style.display =
                                    "none";
                            }, 3000);

                            fetchdetail();
                            $('#exampleModal').modal('hide');

                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;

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
