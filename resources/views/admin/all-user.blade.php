@extends('admin.adminlayout')

@section('title')
    All Users
@endsection

@section('content')
    <div class="container my-4">
        <div class="row">
            <div class="col-8 mx-auto">
                <div class="my-2 d-inline">
                    <div class="d-flex flex-row mb-3">
                        <div class="p-2"><input type="search" class="form-control" id="namesearch" name="namesearch"
                                placeholder="Search by name"></div>
                        <div class="p-2"> <input type="search" class="form-control" id="addresssearch"
                                name="addresssearch" placeholder="Search by address"></div>
                    </div>
                </div>
                <div id="upmsg"></div>
                <table class="table border border-5" id="myTable">
                    <thead>
                        <tr>
                            <th scope="col">Sr No.</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Role</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Address</th>
                        </tr>
                    </thead>
                    <tbody id="studentTable">


                    </tbody>


                </table>
                <div class="pagination-wrapper ">
                    <button type="btn" class="btn btn-success" id="prevBtn">Pre</button>
                    <button type="btn" class="btn btn-success" id="nextBtn">Next</button>
                </div>
            </div>
        </div>

        <!-- Modal -->

    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                function fetchuser(namesearch = '', addresssearch = '', pageUrl = null) {
                    $('#studentTable').html('');

                    $.ajax({
                        type: "GET",
                        url: pageUrl ?? "{{ route('admin.fetchuser') }}",
                        data: {
                            name: namesearch,
                            address: addresssearch
                        },
                        success: function(response) {

                            $('#studentTable').empty();

                            $.each(response.users.data, function(key, value) {
                                $('#studentTable').append(`
                        <tr>
                        <td>${key+1}</td>
                        <td>${value.name}</td>
                        <td>${value.role=='2'?'student':'admin' }</td>
                        <td>${value.email}</td>
                        <td>${value.phone}</td>
                        <td>${value.address}</td>
                         </tr>
                         `);
                            });

                            $('#nextBtn').attr('data-url', response.users.next_page_url);
                            $('#prevBtn').attr('data-url', response.users.prev_page_url);
                        }
                    });
                }

                fetchuser();

                $(document).on('click', '#nextBtn', function() {
                    let url = $(this).data('url');
                    if (url !== null) {
                        fetchuser($('#nameSearch').val(), $('#addressSearch').val(), url);
                    }
                });

                $(document).on('click', '#prevBtn', function() {
                    let url = $(this).data('url');
                    if (url !== null) {
                        fetchuser($('#nameSearch').val(), $('#addressSearch').val(), url);
                    }
                });



                $(document).on('input', '#namesearch', function(e) {
                    e.preventDefault();
                    let username = $(this).val();
                    // let useraddress = $('#addresssearch').val();
                    if (username == "") {
                        fetchuser();
                        return;
                    }
                    fetchuser(username);
                });


                $(document).on('keyup', '#addresssearch', function(e) {
                    e.preventDefault();
                    let useraddress = $(this).val();
                    let username = $('#namesearch').val();
                    if (useraddress == "") {
                        fetchuser();
                    }

                    fetchuser(username, useraddress);
                });



            });
        </script>
    @endpush
@endsection
