@extends('studentlayouts.layouts')

@section('title')
    Login
@endsection

@section('content')
    <div class="container my-4">
        <div class="row">
            <div class="col-4 mx-auto border p-4">
                @if (session('errmsg'))
                    <div class="alert alert-success" id="succmsg">{{ session('errmsg') }}</div>
                @endif

                <form action="{{ route('login.authenticate') }}" method="POST">
                    @csrf
                    <h1 class="text-center">Sign In</h1>
                    <div class="my-3">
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

                    <button type="submit" class="btn btn-primary">Login</button>
                    <a href="{{ route('register') }}" class="btn btn-info">Register</a>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            setTimeout(() => {
                document.getElementById('succmsg').style.display = "none";
            }, 3000);
        </script>
    @endpush
@endsection
