@extends('studentlayouts.layouts')

@section('title')
    Register
@endsection

@section('content')
    <div class="container my-4">
        <div class="row">
            <div class="col-md-6 mx-auto p-4 border">
                @if (session('msg'))
                    <div class="alert alert-success" id="msg" role="alert">{{ session('msg') }}</div>
                @endif
                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <h1 class="text-center">Sign Up</h1>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                            placeholder="Enter Name">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <input type="hidden" class="form-control" id="role" name="role" value="2">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                            placeholder="Enter Email">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            value="{{ old('password') }}" placeholder="Enter Password">
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}"
                            placeholder="Enter phone">
                        @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Address</label>
                        <input type="text" class="form-control" id="address" name="address"
                            value="{{ old('address') }}" placeholder="Enter address">
                        @error('address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>


                    <button type="submit" class="btn btn-primary">Register</button>
                    <a href="{{ route('login') }} " class="btn btn-danger">Login</a>
                </form>

            </div>
            @push('scripts')
                <script>
                    setTimeout(() => {
                        document.getElementById('msg').style.display = "none";
                    }, 3000);
                </script>
            @endpush
        </div>
    </div>
@endsection
