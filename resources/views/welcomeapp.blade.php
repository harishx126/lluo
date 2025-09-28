<!-- resources/views/layouts/welcomeapp.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>@yield('title', 'Welcome to GenxD - Share & Solve Together')</title>
	    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
	<meta name="viewport" content="width=device-width, initial-scale=1">
	


  <!-- Basic Meta -->
  <meta charset="UTF-8">
  <meta name="description" content="GenxD is a community-driven platform where you can post threads, share problems, and get solutions from people all around the world.">
  <meta name="keywords" content="GenxD, forum, community, discussions, threads, solutions">
  <meta name="author" content="Team GenxD">

  <!-- Open Graph / Facebook / LinkedIn -->
  <meta property="og:title" content="GenxD - Share & Solve Together">
  <meta property="og:description" content="Post your threads, get responses from people worldwide, and connect with others who’ve faced similar challenges.">
  <meta property="og:image" content="{{ asset('img/default-preview.png') }}"> <!-- Replace with your image URL -->
  <meta property="og:url" content="https://www.genxd.xyz/">
  <meta property="og:type" content="website">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="GenxD - Share & Solve Together">
  <meta name="twitter:description" content="A global forum to post threads, find solutions, and share experiences.">
  <meta name="twitter:image" content="{{ asset('img/default-preview.png') }}"> <!-- Replace with same/other image -->




	<link rel="shortcut icon" href="{{ asset('img/icons/genxd.png') }}" />
	<link href="{{ asset('css/app.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.6/lottie.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.6.2/dist/dotlottie-wc.js" type="module"></script>
        @stack('head')
    <style>
            :root {
            --bg-color: #eff1fd;
            --grid-color: rgba(228, 222, 246, 0.5);
            --primary-purple: #7F56D9;
            --gradient-start: #7F56D9;
            --gradient-end: #C084FC;
            --text-dark: #1D2939;
            --text-light: #667085;
            --white: #FFFFFF;
            --border-color: #E4E7EC;
            --light-blue-bg: #f3eafb;
               --primary-text: #1c1e21;
            --secondary-text: #606770;
        }

        /* --- Base & Reset --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
        }

        .welcome {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);

            /* Grid background only here */
            background-image:
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 20px 20px;

            pointer-events: none;

            /* fade effect */
            mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 90%, rgba(0, 0, 0, 0) 100%);
            -webkit-mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 1) 90%, rgba(0, 0, 0, 0) 100%);

        }

        .thankyou {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);

            /* Grid background only here */
            background-image:
                linear-gradient(var(--grid-color) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-color) 1px, transparent 1px);
            background-size: 20px 20px;
            align-items: center;
            pointer-events: none;

            /* fade effect */
            mask-image: linear-gradient(to top, rgba(0, 0, 0, 1) 100%, rgba(0, 0, 0, 0) 100%);
            -webkit-mask-image: linear-gradient(to top, rgba(0, 0, 0, 1) 60%, rgba(0, 0, 0, 0) 100%);

        }

        /* --- Layout Container --- */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* --- Header / Navigation --- */
        .main-header {
            padding: 20px 0;
            position: sticky;
            top: 10px;
            z-index: 10;
        }



        /* --- Hero Section --- */
        .hero-section {
            position: relative;
            /* creates stacking context */
            z-index: 1;
            /* keeps text above the glow */
            padding: 100px 0;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }


        .hero-title-1 {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.1;
            color: var(--text-dark);

            max-width: 800px;
        }

        .hero-title-2 {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.1;
            color: var(--text-dark);
            margin-bottom: 24px;
            max-width: 800px;
        }

        /* The key to the gradient text effect */
        .gradient-text {
            background: linear-gradient(90deg, var(--gradient-start), var(--gradient-end));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.125rem;
            color: var(--text-light);
            max-width: 600px;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .orbit-container {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .hero-cta-signup {
            background-color: var(--white);
            color: var(--text-light);
            border: 1px solid var(--border-color);
            padding: 12px 26px;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hero-cta-signin {
            background-color: var(--primary-purple);
            color: var(--white);
            border: none;
            padding: 12px 26px;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(127, 86, 217, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hero-cta-signin:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(127, 86, 217, 0.4);
        }



        /* --- Dashboard Preview --- */




        /* --- Responsive Design --- */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                /* Hide links on smaller screens for simplicity */
            }

            .hero-title-1 {
                font-size: 1.7rem;
            }

            .hero-title-2 {
                font-size: 1.7rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .hero-section {
                padding: 60px 0;
            }
        }


        h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 2rem;
        }

        /* --- Main Container --- */
        .category-container {
            width: 100%;

            margin: 0 auto;
        }

        /* --- Card Grid Layout --- */
        .card-grid {
            display: grid;

            /* On large screens, 4 columns */
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            /* Space between cards */
        }

        /* --- Individual Card Styling --- */
        .card {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1rem;
            max-width: 30rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            text-decoration: none;
            /* Removes underline from the link */
            color: inherit;
            display: flex;
            flex-direction: column;
            position: relative;
            /* ✨ The magic for the smooth animation! */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
.res-icon {
  display: flex;
  justify-content: center; /* centers horizontally */
  align-items: center;     /* centers vertically if height is set */
  color: var(--secondary-text);
  height: 60px;       
  margin-top:-15px;  
  opacity :0.7; /* optional, gives vertical centering room */
}
/* Show mobile, hide desktop by default */
.icon-mobile { display: inline-block; }
.icon-desktop { display: none; }

/* Switch on desktop */
@media (min-width: 769px) {
  .icon-mobile { display: none; }
  .icon-desktop { display: inline-block; }
}

        /* --- HOVER ANIMATION --- */
        .card:hover {
            /* Scale up the card */
            transform: translateY(-8px) scale(1.05);
            /* Make the shadow more pronounced */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .card-title-section {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .card-title-section h3 {
            font-size: 1rem;
            /* adjust as needed */
        }

        /* Fade from bottom */
        /* Initial hidden state */


        /* Animation classes */
        .fade-in {
            animation: fade-in-bottom 0.8s ease-out forwards;
        }

        .slide-in {
            animation: slide-in-bck-bottom 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        /* Keyframes */
        @keyframes fade-in-bottom {
            0% {
                transform: translateY(50px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fade-in-top {
            10% {
                transform: translateY(-30px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes slide-in-bck-bottom {
            0% {
                transform: translateZ(700px) translateY(300px);
                opacity: 0;
            }

            100% {
                transform: translateZ(0) translateY(0);
                opacity: 1;
            }
        }

        .scroll-animateX {
            opacity: 0;
            transform: translateX(-50px);
            /* shifted left */
        }

        /* Fade-in from left */
        .fade-in-left {
            animation: fade-in-left 0.8s ease-out forwards;
        }

        @keyframes fade-in-left {
            0% {
                transform: translateX(-50px);
                opacity: 0;
            }

            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animated-text {

            /* Hide the original text before JS processing */
            visibility: hidden;
        }

        .animated-text span {
            display: inline-block;
            opacity: 0;
            transform: translateY(30px) scale(0.9);
            /* The animation that will be applied by JS */
            animation: reveal 1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* The keyframe animation for each word */
        @keyframes reveal {
            1% {
                opacity: 0;
                transform: translateY(30px) scale(1);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* --- Card Content --- */
        .card-title {
            font-size: 1rem;
            /* 30px */
            font-weight: 550;
            color: #2c3e50;
            margin: 0 0 0.5rem 0;
        }

        .card-description {
            font-size: 0.875rem;
            color: rgba(33, 47, 39, 0.7);
            line-height: 1.5;
            margin: 0;
            flex-grow: 1;
            /* Pushes the arrow to the bottom */
        }

        .card-arrow {
            position: absolute;
            bottom: 1.5rem;
            right: 1.5rem;
            font-size: 1.2rem;
            color: #bdc3c7;
            transition: color 0.3s ease;
        }

        .card:hover .card-arrow {
            color: #3498db;
        }

        /* --- Icon Styling --- */
        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1rem;
            flex-shrink: 0;
        }

        .card-icon svg {
            width: 24px;
            height: 24px;
        }


        /* --- Icon Color Variations --- */
        .icon-bg-purple {
            background-color: #f2e7fe;
            color: #9b59b6;
        }

        .icon-bg-cyan {
            background-color: #e0f7fa;
            color: #00bcd4;
        }

        .icon-bg-red {
            background-color: #ffebee;
            color: #e57373;
        }

        .icon-bg-blue {
            background-color: #e3f2fd;
            color: #64b5f6;
        }

        .icon-bg-green {
            background-color: #e8f5e9;
            color: #81c784;
        }

        .icon-bg-orange {
            background-color: #fff3e0;
            color: #ffb74d;
        }

        .icon-bg-pink {
            background-color: #fce4ec;
            color: #f06292;
        }

        .icon-bg-lightblue {
            background-color: #e1f5fe;
            color: #4fc3f7;
        }
        @media (max-width: 1024px) {
            .card-grid {
                grid-template-columns: repeat(3, 1fr);
            }

        }

        /* For smaller tablets and large phones */
        @media (max-width: 768px) {
            .card-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            h2 {
                text-align: center;
            }
        }

        .card {
            margin: 0 auto;
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 1rem;
            max-width: 20rem;
        }

        .animation-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 600px;
            height: 600px;

            mask-image: linear-gradient(to bottom,
                    black 45%,
                    transparent 60%);
            -webkit-mask-image: linear-gradient(to bottom,
                    black 45%,
                    transparent 60%);
        }

        /* Styling for the central text */
        .center-text {
            position: absolute;
            text-align: center;
            background-clip: text;
            color: transparent;
            z-index: 10;
        }

        /* Base styles for each orbiting circle */
        .orbit {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Individual orbit sizes */
        #orbit1 {
            width: 100%;
            height: 100%;
            will-change: transform;
        }

        #orbit2 {
            width: 80%;
            height: 80%;
            will-change: transform;
        }

        #orbit3 {
            width: 60%;
            height: 60%;
            will-change: transform;
        }

        /* Dashed circle path */
        .dashed-circle {
            stroke: rgba(60, 60, 60, 0.2);
            fill: none;
        }

        /* Icon styling */
        .icon {
            color: grey;
            opacity: 0.6;
        }

        /* For mobile phones */

        .gradient-overlay {
            position: absolute;
            top: 0%;
            left: 50%;
            transform: translate(-50%, -50%);
            /* Center the gradient */
            width: 100%;
            /* Make it slightly wider than the text for spread */
            height: 50%;
            /* Make it slightly taller than the text */
            border-radius: 50%;
            /* Make it circular */
            z-index: -1;
            /* Position it behind the text (h1) but above other content */
            filter: blur(70px);
            /* Apply a heavy blur to create the soft glow */

            /* The EXACT gradient you asked for! */
            background: radial-gradient(circle,
                    rgba(140, 102, 255, 0.4),
                    /* Central color: a vibrant purple with 40% opacity */
                    rgba(140, 102, 255, 0) 70%
                    /* Fades to transparent purple at 70% radius */
                );
            /* Alternative gradient if the above is too subtle and you want more white-fade:
    background: radial-gradient(
        circle,
        var(--apex-gradient-center-color),
        var(--apex-gradient-outer-color) 70%
    );
    */
        }

        .gradient-overlay-thankyou {
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translate(-50%, -50%);
            /* Center the gradient */
            width: 100%;
            /* Make it slightly wider than the text for spread */
            height: 50%;
            /* Make it slightly taller than the text */
            border-radius: 50%;
            /* Make it circular */
            z-index: -1;
            /* Position it behind the text (h1) but above other content */
            filter: blur(70px);
            /* Apply a heavy blur to create the soft glow */

            /* The EXACT gradient you asked for! */
            background: radial-gradient(circle,
                    rgba(140, 102, 255, 0.4),
                    /* Central color: a vibrant purple with 40% opacity */
                    rgba(140, 102, 255, 0) 70%
                    /* Fades to transparent purple at 70% radius */
                );
            /* Alternative gradient if the above is too subtle and you want more white-fade:
    background: radial-gradient(
        circle,
        var(--apex-gradient-center-color),
        var(--apex-gradient-outer-color) 70%
    );
    */
        }




        /* Page background (target color to fade into) */
        .page-bg {
            position: relative;
            /* keeps children positioned relative */

            background: #f9fafb;
            padding: 16px 16px;
            border-radius: 15px;
            background: rgba(249, 250, 251, 0.5);
        }

        /* Layout */
        .mockup {
            background: #f9fafb;
            width: 90rem;
            height: 20rem;
            max-width: 800px;
            margin: 0 auto;

        }


        /* The fade */
        .section-body {
            font-family: 'Poppins', sans-serif;
            padding: 15px;
            padding-top: 30px;
        }

        .section-header {
            padding: 10px;
            margin: auto;
            gap: 100px;
        }

        .section-header span {
            font-weight: 100rem;
            display: block;
            margin: 10 auto;
            margin-bottom: 15px;
            text-align: center;

        }

        .section-header h2 {
            font-size: 1.6rem;
            display: block;
            margin: 0 auto;
            max-width: 700px;
            text-align: center;
            margin-bottom:10px;
        }

        .about-span {
            font-weight: 500;
            display: block;
            /* makes it behave like <p> */
            text-align: center;
            color: var(--gradient-end);
        }

        .mockup img {
            display: flex;

            border-radius: 16px;


            max-width: 100%;
            height: auto;

        }




        .solution-content-card {
            display: flex;
            align-items: center;
            overflow: hidden;
            /* This is crucial for clipping the image's corners */
            text-align: left;
        }

        .workflow-content {
            background-color: var(--card-bg);
            border-radius: 20px;
            border: 1px solid var(--border-color);

            padding: 15px;
        }

        .leftside {
            flex-direction: row-reverse;
        }

        .rightside {

            flex-direction: row;
        }

        .sec-txt {
            flex: 1;
            color: rgba(33, 47, 39, 0.7);
        }

        .content-text h2 {
            font-size: 1rem;
            /* 30px */
            font-weight: 600;
            margin: 0 0 5px 0;
        }

        .content-text {
            padding: 15px;
        }

        .content-text p {
            color: color: rgba(33, 47, 39, 0.7);
            ;
            line-height: 1.6;
            margin: 0 0 32px 0;
        }

        /* --- Features Checklist --- */
        .features-list {
            list-style: none;
            padding: 0;
            margin: 0 0 32px 0;
        }

        .features-list li {
            display: flex;
            align-items: center;
            font-weight: 500;
            margin-bottom: 16px;
            color: var(--dark-text);
        }

        .features-list svg {
            min-width: 24px;
            color: var(--primary-purple);
            background-color: var(--light-blue-bg);
            border-radius: 50%;
            padding: 4px;
            margin-right: 12px;
        }

        /* --- Learn More Link --- */
        .learn-more-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: transform 0.2s ease;
        }

        .learn-more-link:hover {
            transform: translateX(4px);
        }

        .learn-more-link svg {
            transition: transform 0.2s ease;
        }

        .learn-more-link:hover svg {
            transform: translateX(2px);
        }


        /* --- Image Section --- */
        .content-image {
            flex: 1;
            min-width: 50%;
  pointer-events: none;  /* Don’t block clicks/scroll */
  touch-action: none;
            /* Ensures the image doesn't shrink too much */
        }

        .get-intouch {
            width: 100%;
            height: 100%;
            object-fit: cover;
            margin: 0 auto;
              pointer-events: none;  /* Don’t block clicks/scroll */
  touch-action: none;
            /* Ensures the image covers the area without distortion */
        }

        .separator {
            height: 2px;
            width: 100%;
            background-color: var(--border-color);
            border-radius: 50%;
            margin: 10px;

        }


        .thankyou-text {
            margin-top: 100px;
        }

        .genxd-footer {
            background: var(--bg-color);
            color: var(--text-light);
            padding: 60px 20px 30px;


        }

        .footer-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 40px;
        }

        .footer-brand {
            flex: 1 1 250px;
        }

        .footer-brand img {

            width: auto;
            height: 20px;
            bottom: -10px;
            margin: 0 auto;
        }

        .footer-logo {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 12px;
            color: var(--text-light);
        }

        .footer-tagline {
            font-size: 0.9rem;
            opacity: 0.8;
            max-width: 260px;
        }

        .footer-links {
            display: flex;
            flex: 2 1 500px;
            justify-content: space-between;
            gap: 30px;
            flex-wrap: wrap;
        }

        .link-group h4 {
            font-size: 0.9rem;
            margin-bottom: 9px;
            color: var(--text-dark);
            font-weight: 00px;
        }

        .link-group a {
            display: block;
            font-size: 0.8rem;
            margin: 6px 0;
            color: var(--text-light);
            opacity: 0.75;
            text-decoration: none;
            transition: color 0.3s, opacity 0.3s;
        }

        .link-group a:hover {
            opacity: 1;
            color: var(--text-dark);
        }

        .footer-bottom {
            margin-top: 40px;
            text-align: center;
            font-size: 0.85rem;
            opacity: 0.6;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
        }

        @media (max-width: 480px) {
            .card-grid {
                grid-template-columns: 1fr;
            }

            body {

                background-color: #fff;
            }

            .animation-wrapper {
                width: 420px;
                height: 420px;
            }

            .center-text {
                margin-bottom: -110px;

            }

            .hero-subtitle {
                padding: 10px;

            }


            .hero-title-2 {

                margin-bottom: 10px;
            }

            .hero-cta-signin {
                margin-top: -20px;
                background-color: var(--primary-purple);
                color: var(--white);
                border: none;
                padding: 10px 19px;
                font-size: 1rem;
                font-weight: 700;
                border-radius: 8px;
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(127, 86, 217, 0.3);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .page-bg {
                position: relative;
                /* keeps children positioned relative */

                background: #f9fafb;
                padding: 15px 15px;
                border-radius: 15px;
                background: rgba(249, 250, 251, 0.5);
            }

            /* Layout */
            .mockup {
                background: #f9fafb;
                width: 22rem;
                height: 30rem;
                max-width: 800px;
                border-radius: 15px;
                padding: 10px;
                margin: 0 auto;

            }

            .mockup img {
                display: flex;

                border-radius: 16px;


                max-width: 100%;
                height: auto;

            }
                        .gradient-overlay {
                position: absolute;
                top: 0%;
                left: 50%;
                transform: translate(-50%, -50%);
                /* Center the gradient */
                width: 100%;
                /* Make it slightly wider than the text for spread */
                height: 50%;
                /* Make it slightly taller than the text */
                border-radius: 50%;
                /* Make it circular */
                z-index: -1;
                /* Position it behind the text (h1) but above other content */
                filter: blur(40px);
                /* Apply a heavy blur to create the soft glow */

                /* The EXACT gradient you asked for! */
                background: radial-gradient(circle,
                        rgba(140, 102, 255, 0.4),
                        /* Central color: a vibrant purple with 40% opacity */
                        rgba(140, 102, 255, 0) 70%
                        /* Fades to transparent purple at 70% radius */
                    );
                /* Alternative gradient if the above is too subtle and you want more white-fade:
    background: radial-gradient(
        circle,
        var(--apex-gradient-center-color),
        var(--apex-gradient-outer-color) 70%
    );
    */
            }

            .section-header h2 {
                font-size: 1.2rem;
            }

            .solution-content-card {
                padding: 1px;
                display: flex;
                flex-direction: column;
                overflow: hidden;
                /* This is crucial for clipping the image's corners */
                text-align: left;
                align-items: center;
            }

            .content-text {
                flex: 1;
                padding: 20px;
            }

            .workflow-content {
                background-color: var(--card-bg);
                border-radius: 20px;
                border: 1px solid var(--border-color);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.07);
                padding: 10px;
            }

            .thankyou-text h2 {
                font-size: 1.5rem;

            }


            .footer-brand {
                text-align: center;
                margin: 0 auto;
                /* centers the block */
            }

            .footer-tagline {
                margin: 0 auto;
                /* centers the text block */
            }
        }


        /* gradient text reused */
    </style>
    </head>
<body>

	<div class="wrapper">
		@include('partials.sidebar')
		<div class="main">
			@include('partials.navbar')
			
				<div class="container-fluid p-0">
					@yield('content')
				</div>
			
		</div>
	</div>

	<script src="{{ asset('js/app.js') }}"></script>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
			feather.replace();
		});
	</script>
	@stack('scripts')
	<!-- Fade transition overlay -->
<div id="theme-fader"></div>

</body>
</html>
