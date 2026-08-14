<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RailMate</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .auth-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        .auth-card h3 {
            color: #1a1a2e;
            margin-bottom: 30px;
        }
        .btn-primary {
            background-color: #1a1a2e;
            border-color: #1a1a2e;
            width: 100%;
            padding: 10px;
        }
        .btn-primary:hover {
            background-color: #2a2a4e;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <h3 class="text-center"><i class="fas fa-train me-2"></i> RailMate Login</h3>
        
        {{-- Login Form එක. Action එක login.submit විය යුතුයි --}}
        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember Me</label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>

            <p class="text-center mt-3 mb-0">
                Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none">Register here</a>
            </p>
        </form>
    </div>

    <!-- Font Awesome (Icons සඳහා) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.js"></script>
</body>
</html>