{{-- resources/views/auth/verify-email.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    
    <title>Verify Your Email</title>
    <!-- Google Font Import -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F9FAFB;
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .verification-card {
            background-color: #FFFFFF;
            border-radius: 1rem;
           
            padding: 2rem;
            max-width: 24rem;
            width: 100%;
            text-align: center;
            border: 1px solid #E5E7EB;
        }
        .icon-container { margin-bottom: 1.5rem; display: flex; justify-content: center; align-items: center; height: 3rem; }
        .icon-spinner { animation: spin 3s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg);} to { transform: rotate(360deg);} }
        .card-heading { font-size: 1.25rem; font-weight: 600; color: #3F3F46; margin-bottom: 0.5rem; }
        .card-subtext { color: #71717A; font-size: 0.875rem; line-height: 1.5rem; margin-bottom: 2rem; }
        .card-subtext span { font-weight: 500; color: #3F3F46; }
        .button-container { display: flex; flex-direction: column; gap: 0.75rem; }
        .btn {
            width: 100%; font-weight: 600; font-size: 0.875rem;
            padding: 0.625rem 1.5rem; border-radius: 0.5rem;
            transition: background-color 300ms, color 300ms, border-color 300ms;
            cursor: pointer; border: 1px solid transparent;
        }
        .btn-primary { background-color: #b98aff; color: #FFFFFF; }
        .btn-primary:hover { background-color: #27272A; }
        .btn-secondary { border: 1px solid #D4D4D8; color: #3F3F46; background-color: transparent; }
        .btn-secondary:hover { background-color: #F4F4F5; }
        @media (min-width: 640px) {
            .verification-card { padding: 2.5rem; }
            .button-container { flex-direction: row; }
        }
    </style>
</head>
<body>
    <div class="verification-card">
        <!-- Icon -->
        <div class="icon-container">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none"
                 xmlns="http://www.w3.org/2000/svg" class="icon-spinner">
                <circle cx="24" cy="24" r="10" stroke="#18181b" stroke-width="2"/>
                <circle cx="34" cy="14" r="3" fill="#4A90E2"/>
                <circle cx="24" cy="24" r="3" fill="#18181b"/>
            </svg>
        </div>

        <!-- Heading -->
        <h1 class="card-heading">Please verify your email</h1>

        <!-- Subtext -->
        <p class="card-subtext">
            We just sent an email to 
            <span>{{ auth()->user()->email }}</span>.
            <br>
            Click the link in the email to verify your account.
        </p>

        <!-- Action Buttons -->
        <div class="button-container">
            <!-- Resend Verification -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Resend email</button>
            </form>

            <!-- Update Email -->
            <a href="{{ route('sign-in') }}" class="btn btn-secondary">
                Edit email
            </a>
        </div>
    </div>
    
    <script>
        async function checkVerification() {
            try {
                let res = await fetch("{{ route('api.check-verification') }}", {
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json"
                    }
                });
                let data = await res.json();

                if (data.verified) {
                    window.location.href = "/";
                }
            } catch (err) {
                console.error(err);
            }
        }

        // Check every 5 seconds
        setInterval(checkVerification, 5000);
    </script>
</body>
</html>
