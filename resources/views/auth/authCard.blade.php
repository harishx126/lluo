<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentication Card</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            
        }

        /* Full-screen blurred background */
        .auth-overlay {
            position: fixed;
            inset: 0;
            backdrop-filter: blur(8px);
            background-color: rgba(10, 10, 10, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.3s ease;
            display:none;
        }
        .auth-overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }

        @keyframes auth-fade-in-top {
            0% { transform: translateY(-50px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1;}
        }
        .auth-fade-in-top {
            animation: auth-fade-in-top 0.6s cubic-bezier(0.215, 0.610, 0.355, 1.000) forwards;
        }
@keyframes auth-fade-out {
  0% { transform: translateY(0); opacity: 1; }
  100% { transform: translateY(-50px); opacity: 0; }
}

.auth-fade-out {
  animation: auth-fade-out 0.4s ease forwards;
}
        .auth-card {
        
            width: 90%;
            max-width: 500px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            margin: 0 auto;
            overflow: hidden;
            position: relative;
        }

        .auth-card-header {
            background-color: #ffffff;
            color: #343a40;
            padding: 18px 25px;
            border-bottom: 1px solid #e9ecef;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .auth-card-body {
            padding: 25px 30px;
            text-align: center;
        }

        .auth-card-body p {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 25px;
            line-height: 1.5;
            font-weight: 400;
        }

        .auth-btn {
            background-color: #007bff;
            border-color: #007bff;
            color: #fff;
            padding: 12px 35px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
            display: inline-block;
        }
        .auth-btn:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3);
        }
        .auth-btn:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }

        /* Close button (top-right corner of card) */
        .auth-close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #888;
            cursor: pointer;
        }
        .auth-close:hover {
            color: #000;
        }

        /* Mobile tweaks */
        @media (max-width: 576px) {
            .auth-card {
                width: 95%;
                border-radius: 8px;
            }
            .auth-card-body {
                padding: 20px 15px;
            }
            .auth-btn {
                padding: 9px 14px;
                font-size: 0.85rem;
            }
            .auth-card-body p {
                font-size: 0.9rem;
                margin-bottom: 15px;
            }
            .auth-card-header {
                padding: 14px 20px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>

    <!-- Authentication Overlay -->
    <div class="auth-overlay" id="authOverlay">
        <div class="auth-card auth-fade-in-top">
            <span class="auth-close" id="authClose">&times;</span>
            <div class="auth-card-header">
                Authentication Required
            </div>
            <div class="auth-card-body">
                <p>To continue using this feature, please sign in to your account. 
                   Your session may have expired, or this content requires elevated permissions.</p>
                <a href="/login" class="auth-btn">Proceed to Sign In</a>
            </div>
        </div>
    </div>

    <script>
function closeAuthOverlay(overlay) {
  // add fade-out class
  overlay.querySelector('.auth-card').classList.add('auth-fade-out');

  // wait for animation to finish, then remove
  overlay.addEventListener('animationend', () => {
    overlay.remove();
  }, { once: true });
}

// Example usage:
const overlay = document.getElementById('authOverlay');
const closeBtn = document.getElementById('authClose');

closeBtn.addEventListener('click', () => closeAuthOverlay(overlay));
overlay.addEventListener('click', (e) => {
  if (e.target === overlay) closeAuthOverlay(overlay);
});
document.addEventListener('keydown', (e) => {
  if (e.key === "Escape") closeAuthOverlay(overlay);
});

    </script>

</body>
</html>
