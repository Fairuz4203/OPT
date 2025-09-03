<!DOCTYPE html>
<html>
<head>
    <title>OTP Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            {{-- Alerts --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>OTP Login</h4>
                </div>
                <div class="card-body">

                    {{-- Send OTP Form --}}
                    <form action="{{ route('send.otp') }}" method="POST" class="mb-3">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Send OTP</button>
                        </div>
                    </form>

                    {{-- Countdown for OTP Expiry --}}
                    @if(session('otp_sent'))
                        <p id="countdown" class="mt-2 text-danger">
                            This OTP will expire in 5:00 minutes
                        </p>
                    @endif

                    {{-- Verify OTP Form --}}
                    <form action="{{ route('verify.otp') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">OTP</label>
                            <input type="text" name="otp" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Verify OTP</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- JavaScript countdown --}}
@if(session('otp_sent'))
<script>
    let time = 5 * 60; // 5 minutes in seconds
    const countdownElement = document.getElementById('countdown');

    const timer = setInterval(() => {
        let minutes = Math.floor(time / 60);
        let seconds = time % 60;
        countdownElement.textContent = `This OTP will expire in ${minutes}:${seconds < 10 ? '0' + seconds : seconds} minutes`;

        if (time <= 0) {
            clearInterval(timer);
            countdownElement.textContent = 'OTP has expired!';
        }

        time--;
    }, 1000);
</script>
@endif

</body>
</html>


