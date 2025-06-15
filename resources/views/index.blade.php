@extends('layout')

@section('content')
    <div class="container mt-4">
        <h2>User Management</h2>

        <button class="btn btn-success mb-3" data-toggle="modal" data-target="#userModal" id="createUser">Create User</button>

        <!-- User Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <button class="btn btn-primary editUser" data-id="{{ $user->id }}"
                                data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-toggle="modal"
                                data-target="#userModal">Edit</button>
                            <button class="btn btn-danger ms-3 deleteUser" data-id="{{ $user->id }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Modal -->
        <div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="userModalLabel">Create User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="userForm">
                            @csrf
                            <input type="hidden" id="userId">
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" id="name" class="form-control required" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" class="form-control required" required>
                            </div>
                            <div class="form-group" id="passwordField">
                                <label for="password">Password</label>
                                <input type="password" id="password" class="form-control required" required>
                            </div>
                            <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#createUser').on('click', function() {
                $('#userModalLabel').text('Create User');
                $('#userForm')[0].reset();
                $('#passwordField').show();
                $('#userId').val('');
                $('#saveBtn').text('Create');
            });

            // Edit user
            $('.editUser').click(function() {
                $('#userModalLabel').text('Edit User');
                $('#userForm')[0].reset();
                $('#passwordField').hide(); // Hide password field when editing
                $('#userId').val($(this).data('id'));
                $('#name').val($(this).data('name'));
                $('#email').val($(this).data('email'));
                $('#saveBtn').text('Update');
            });

            $('.btn-close').on('click', function() {
                $('.required').removeClass('border-danger');
            });

            $('#saveBtn').on('click', function(e) {
                e.preventDefault();
                var isValid = true;
                var errorMessage = '';
                $('.required').each(function() {
                    var $input = $(this);
                    if ($input.val().trim() === "") {
                        $input.addClass('border-danger');
                        isValid = false;
                        errorMessage = 'Please fill all required fields.';
                    }
                });

                if (!isValid) {
                    Swal.fire({
                        title: 'Validation Error!',
                        text: errorMessage,
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                $('.required, #phone').on('input', function() {
                    var $input = $(this);
                    if ($input.val().trim() !== "") {
                        $input.removeClass('border-danger');
                    }
                });


                let id = $('#userId').val();
                let url = id ? `/users/${id}` : '/users';
                let method = id ? 'PUT' : 'POST';

                let data = {
                    '_token': $('input[name=_token]').val(),
                    'name': $('#name').val(),
                    'email': $('#email').val(),
                };

                // Only send password if creating a new user
                if (!id) {
                    data.password = $('#password').val();
                }

                $.ajax({
                    url: url,
                    method: method,
                    data: data,
                    success: function(response) {
                        swal("Success!", response.success, "success");
                        $('#userModal').modal('hide');
                        $('#userForm')[0].reset();
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors) {
                            let errorMessage = '';
                            $.each(errors, function(key, value) {
                                errorMessage += value[0] +
                                    '\n';
                            });
                            swal("Error!", errorMessage, "error");
                        }
                    }
                });
            });

            $(document).on('click', '.deleteUser', function() {
                var userId = $(this).data('id');
                Swal.fire({
                    title: 'Recycle!',
                    text: "Once deleted, you will not be able to recover this user!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Delete it!',
                    cancelButtonText: 'Cancel',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `users/${userId}`,
                            method: 'GET',
                            success: function(response) {
                                console.log(response);
                                Swal.fire({
                                    title: 'Delete!',
                                    text: 'The user has been deleted.',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function() {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Something went wrong.',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        });
                    }
                });
            });

        });
    </script>
@endsection
