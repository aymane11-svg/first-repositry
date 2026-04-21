<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Colaimo Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background: linear-gradient(135deg, #f0fdf4 0%, #f5faf8 50%, #ecfdf5 100%);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            position: relative;
            overflow: hidden;
        }

        /* Login page dairy decorations */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 15% 85%, rgba(34, 197, 94, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 85% 15%, rgba(34, 197, 94, 0.03) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(34, 197, 94, 0.02) 0%, transparent 40%);
            pointer-events: none;
        }

        /* Floating milk elements on login */
        .login-milk-drop {
            position: absolute;
            width: 24px;
            height: 32px;
            background: radial-gradient(ellipse at top, rgba(255, 255, 255, 0.9) 0%, rgba(34, 197, 94, 0.2) 100%);
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            animation: loginFloat 8s ease-in-out infinite;
            opacity: 0.7;
        }

        .login-milk-drop:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .login-milk-drop:nth-child(2) {
            top: 60%;
            right: 15%;
            animation-delay: 3s;
            width: 18px;
            height: 24px;
        }

        .login-milk-drop:nth-child(3) {
            top: 40%;
            left: 80%;
            animation-delay: 6s;
            width: 20px;
            height: 28px;
        }

        @keyframes loginFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(8deg); }
        }

        /* Cow silhouette for login */
        .login-cow {
            position: absolute;
            bottom: 10%;
            right: 8%;
            width: 100px;
            height: 75px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 75'%3E%3Cpath d='M20 50 Q15 45 15 35 Q15 25 25 20 Q35 15 45 20 Q55 25 55 35 Q55 45 50 50 L55 55 Q60 60 65 55 L70 50 Q75 45 75 40 Q75 35 70 30 L65 25 Q60 20 55 25 L50 30 Q45 35 40 30 L35 25 Q30 20 25 25 L20 30 Q15 35 15 40 Q15 45 20 50 Z' fill='%23374151' opacity='0.1'/%3E%3Ccircle cx='25' cy='35' r='3' fill='%23374151' opacity='0.1'/%3E%3Ccircle cx='45' cy='35' r='3' fill='%23374151' opacity='0.1'/%3E%3Cpath d='M15 45 Q10 50 15 55 Q20 60 25 55' stroke='%23374151' stroke-width='2' fill='none' opacity='0.1'/%3E%3Cpath d='M55 45 Q60 50 55 55 Q50 60 45 55' stroke='%23374151' stroke-width='2' fill='none' opacity='0.1'/%3E%3C/svg%3E") no-repeat center;
            background-size: contain;
            opacity: 0.1;
            pointer-events: none;
        }

        .login-container {
            backdrop-filter: blur(20px);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(240, 253, 250, 0.95) 100%);
            box-shadow: 0 20px 60px rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.15);
        }

        .logo-wrapper {
            animation: slideDown 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-group {
            animation: slideUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .input-field {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(240, 253, 250, 0.5);
            border: 2px solid rgba(34, 197, 94, 0.15);
        }

        .input-field:focus {
            background: rgba(240, 253, 250, 0.8);
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
            outline: none;
        }

        .btn-submit {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(34, 197, 94, 0.3);
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .input-icon {
            color: #22c55e;
            transition: all 0.3s ease;
        }

        .input-field:focus ~ .input-icon {
            color: #16a34a;
            transform: scale(1.1);
        }

        .divider {
            border-color: rgba(34, 197, 94, 0.2);
        }

        .checkbox-custom {
            accent-color: #22c55e;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #dc2626;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <!-- Login page dairy decorations -->
        <div class="login-milk-drop"></div>
        <div class="login-milk-drop"></div>
        <div class="login-milk-drop"></div>
        <div class="login-cow"></div>

        <!-- Logo & Header -->
        <div class="logo-wrapper text-center mb-8">
            <div class="inline-flex items-center justify-center w-28 h-28 rounded-[32px] bg-gradient-to-br from-green-100 to-green-50 mb-6 shadow-2xl border border-white/80 p-4">
                <img src="{{ asset('images/Colaimo.webp') }}" alt="Colaimo" class="h-20 w-auto object-contain" />
            </div>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-green-600 to-emerald-700 bg-clip-text text-transparent">
                Colaimo
            </h1>
            <p class="text-gray-600 mt-2 font-medium">Smart Milk Industry Dashboard</p>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="login-container rounded-2xl p-8 space-y-5">
            @csrf

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" class="block text-sm font-semibold text-gray-900 mb-2.5">Email Address</label>
                <div class="relative group">
                    <input
                        type="email"
                        name="email"
                        id="email"
                        required
                        autofocus
                        class="input-field w-full px-4 py-3 pl-11 rounded-xl focus:ring-0 transition-all"
                        placeholder="name@colaimo.test"
                        value="{{ old('email') }}"
                    />
                    <i class="fas fa-envelope absolute left-3.5 top-3.5 input-icon"></i>
                </div>
                @error('email')
                    <div class="error-message mt-2 px-3 py-2 text-xs flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label for="password" class="block text-sm font-semibold text-gray-900 mb-2.5">Password</label>
                <div class="relative group">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        class="input-field w-full px-4 py-3 pl-11 rounded-xl focus:ring-0 transition-all"
                        placeholder="Enter your password"
                    />
                    <i class="fas fa-lock absolute left-3.5 top-3.5 input-icon"></i>
                </div>
                @error('password')
                    <div class="error-message mt-2 px-3 py-2 text-xs flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="form-group flex items-center">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    class="checkbox-custom w-4 h-4 rounded cursor-pointer"
                />
                <label for="remember" class="ml-2.5 text-sm text-gray-700 cursor-pointer font-medium">
                    Remember me for 30 days
                </label>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="form-group btn-submit w-full py-3 px-4 rounded-xl text-white font-semibold flex items-center justify-center gap-2 mt-6"
            >
                <i class="fas fa-sign-in-alt"></i>
                Sign In
            </button>

            <!-- Footer Note -->
            <div class="divider border-t pt-5 text-center">
                <p class="text-xs text-gray-600">
                    <i class="fas fa-shield-alt text-green-600 mr-1"></i>
                    Secured by industry-standard encryption
                </p>
            </div>
        </form>

        <!-- Help Text -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <p>Need help? <span class="text-green-600 font-semibold cursor-pointer hover:text-green-700 transition-colors">Contact Support</span></p>
        </div>
    </div>
</body>
</html>
