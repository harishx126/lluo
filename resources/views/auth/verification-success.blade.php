<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success Message</title>
    <!-- Tailwind CDN removed, using custom styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 90vh;
            margin: 0;
            padding: 1rem;
        }
        .card {
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            max-width: 24rem;
            width: 100%;
            text-align: center;
        }
        @media (min-width: 768px) {
            .card { padding: 2.5rem; }
        }
        .svg-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .icon-svg { width: 10rem; height: 10rem; }
        .text-content { display: flex; flex-direction: column; align-items: center; }
        .title {
            font-size: 1.875rem;
            line-height: 2.25rem;
            font-weight: 700;
            color: #C084FC;
            margin-bottom: 0.75rem;
        }
        .description {
            color: #6b7280;
            font-size: 1rem;
            line-height: 1.625;
        }
        .continue {
            color: #C084FC;
            font-weight: bold;
            margin-top: 1rem;
            display: inline-block;
            text-decoration: none;
        }
        @keyframes scale-in { from { transform: scale(0); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes draw-check { to { stroke-dashoffset: 0; } }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes fade-in { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        #main-circle { transform-origin: center; animation: scale-in 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55) forwards; }
        #checkmark-path { stroke-dasharray: 40; stroke-dashoffset: 40; animation: draw-check 0.4s 0.5s ease-out forwards; }
        #outer-ring-1 { transform-origin: center; animation: spin 10s linear infinite; animation-delay: 0.5s; }
        #outer-ring-2 { transform-origin: center; animation: spin 12s linear infinite reverse; animation-delay: 0.5s; }
        #particle-1, #particle-2 { animation: float 4s ease-in-out infinite; animation-delay: 1s; }
        .content-text { animation: fade-in 0.6s 0.9s ease-out forwards; opacity: 0; }
    </style>
</head>
<body>

    <div class="card">
        <div class="svg-container">
            <svg class="icon-svg" width="160" height="160" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g id="outer-ring-1">
                    <circle cx="80" cy="80" r="75" stroke="#E5E7EB" stroke-width="2"/>
                </g>
                <g id="outer-ring-2">
                    <circle cx="80" cy="80" r="68" stroke="#E5E7EB" stroke-width="2" stroke-dasharray="4 4"/>
                </g>
                <path d="M50 50 L65 35" stroke="#E5E7EB" stroke-width="2" />
                <path d="M110 110 L125 125" stroke="#E5E7EB" stroke-width="2" />
                <path d="M45 80 H60" stroke="#E5E7EB" stroke-width="2" stroke-dasharray="2 4" stroke-linecap="round"/>
                <circle id="particle-1" cx="120" cy="45" r="8" fill="#f2e7fe" fill-opacity="0.8"/>
                <circle id="particle-2" cx="40" cy="115" r="10" fill="#f2e7fe" fill-opacity="0.7"/>
                <g id="main-circle">
                    <defs>
                        <filter id="dropshadow" x="-20%" y="-20%" width="140%" height="140%">
                            <feGaussianBlur in="SourceAlpha" stdDeviation="4"/>
                            <feOffset dx="0" dy="4" result="offsetblur"/>
                            <feComponentTransfer>
                                <feFuncA type="linear" slope="0.3"/>
                            </feComponentTransfer>
                            <feMerge>
                                <feMergeNode/>
                                <feMergeNode in="SourceGraphic"/>
                            </feMerge>
                        </filter>
                    </defs>
                    <circle cx="80" cy="80" r="40" fill="#b98aff" style="filter:url(#dropshadow);"/>
                </g>
                <path id="checkmark-path" d="M68 82 L78 92 L95 75" stroke="white" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            </svg>
        </div>
        
        <div class="text-content content-text">
            <h1 class="title">Successful!</h1>
            <p class="description">
                Your email has been verified and your account is now active.<br>
                You can safely continue to explore all features of <strong>{{ config('app.name') }}</strong>.
            </p>
            <a class="continue" href="{{ url('/') }}">Continue here</a>
        </div>
    </div>

</body>
</html>
