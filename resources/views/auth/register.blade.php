<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - RailMate</title>
    <!-- Bootstrap 5 (Admin Panel එකේ භාවිතා කළ නිසා මෙතනත් පාවිච්චි කරමු) -->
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
        <h3 class="text-center"><i class="fas fa-train me-2"></i> RailMate Register</h3>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
 <!-- Role Selection -->
<div class="mb-3">
    <label for="role" class="form-label">I am registering as a:</label>
    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
        <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Passenger (General User)</option>
        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Railway Administrator</option>
    </select>
    @error('role')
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

            <!-- Confirm Password -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Register</button>
            </div>

            <p class="text-center mt-3 mb-0">
                Already have an account? <a href="{{ route('login') }}" class="text-decoration-none">Login here</a>
            </p>
        </form>
    </div>

    <!-- Font Awesome (Icons සඳහා) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></script>
</body>
</html>