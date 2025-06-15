<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-6 offset-3">
                <h2 class="text-center">Login</h2>
                <form method="POST" action="{{ route('authuser') }}">
                    @csrf
                    <div class="form-group mt-3">
                        <label for="name">Name:</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            class="form-control required {{ $errors->has('name') ? 'border border-danger' : '' }}">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group mt-3">
                        <label for="email">Email:</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="form-control required @error('email') is-invalid  @enderror">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password field -->
                    <div class="form-group mt-3">
                        <label for="password">Password:</label>
                        <input type="password" name="password" id="password"
                            class="form-control required @error('password') is-invalid  @enderror">
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Submit button -->
                    <button type="submit" class="btn btn-primary mt-3" id="adduser">Login</button>
                </form>
                <a href="{{ route('paypal.create') }}" class="btn btn-primary">Pay with PayPal</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.required').on('input', function() {
                $(this).removeClass('border border-danger');
            });
        });
    </script>
</body>
