@extends('layout.login')

@section('content')

@section('scripts')


    <div class="container mt-4">
        <h3>Reset Password</h3>
        <hr>

        <form method="POST" action="{{ url('/reset-pass') }}">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Confirm Password</label>
                <input type="password" name="new_password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Reset Password</button>
        </form>
    </div>
@endsection

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert"
        style="position: fixed; top: 10px; right: 10px; z-index: 9999;">
        {!! implode('<br>', $errors->all()) !!}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert"
        style="position: fixed; top: 10px; right: 10px; z-index: 9999;">
        {{ session('error') }}
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert"
        style="position: fixed; top: 10px; right: 10px; z-index: 9999;">
        {{ session('success') }}
    </div>
@endif
<script>
    setTimeout(() => {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500); // remove after fade
        });
    }, 1000); // 3 seconds
</script>
