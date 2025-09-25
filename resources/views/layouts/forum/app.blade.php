<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geek Forum - @yield('title', 'Home')</title>
        <meta name="description" content="@yield('description', 'Join Geek Forum - Discuss coding, bug fixes, and tech topics')">
            <meta name="robots" content="index, follow">
            <meta name="keywords" content="@yield('keywords', 'forum, coding, bug fixes, laravel, php, javascript')">
                
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="canonical" href="{{ url()->current() }}">
    
    
    <meta property="og:title" content="@yield('title', 'Geek Forum')">
<meta property="og:description" content="@yield('description', 'Join Geek Forum - Discuss coding, bug fixes, and tech topics')">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="@yield('og_image', asset('img/default-preview.png'))">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('title', 'Geek Forum')">
<meta name="twitter:description" content="@yield('description', 'Join Geek Forum - Discuss coding, bug fixes, and tech topics')">
<meta name="twitter:image" content="@yield('twitter_image', asset('img/default-preview.png'))">

    <!-- Your main CSS -->
    <link rel="stylesheet" href="{{ asset('css/forum.css') }}">
 <link href="{{ asset('css/app.css') }}" rel="stylesheet">
   <link rel="stylesheet" href="{{ asset('css/authCard.css') }}">
  
  <!-- Vide.js -->
  <link href="https://vjs.zencdn.net/8.9.0/video-js.css" rel="stylesheet" />
<script src="https://vjs.zencdn.net/8.9.0/video.min.js"></script>
<script src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.6.2/dist/dotlottie-wc.js" type="module">
 
    </script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.6/lottie.min.js"></script>

  
<script src="//unpkg.com/alpinejs" defer></script>
@stack('meta')
    @stack('head')
    <style>
    
    
/* ==================== GLOBAL & LAYOUT ==================== */
:root {
    --primary-blue: #9c6bff;
    --light-blue: #e7f3ff;
    --border-color: #e9ecef;
    --text-primary: #212529;
    --text-secondary: #6c757d;
    --bg-light: #f8f9fa;
    --white: #ffffff;
    --online-green: #28a745;
    --offline-pink: #dc3545;
    
    --medium-gray: #e4e6eb;
    --dark-gray: #65676b;

            --card-background: #ffffff;
            --primary-text: #1c1e21;
            --secondary-text: #606770;
         
            --dashed-border-color: #d0d5dd;
            --blue-accent: #4b89e8;
            --green-accent: #34c759;
            --excel-green: #1d6f42;
            --word-blue: #2b579a;
            --ppt-red: #d24726;
            --font-family: 'Poppins', sans-serif;
    --animation-easing: cubic-bezier(0.68, -0.55, 0.27, 1.55);
}
        

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #eff1fd;
    color: var(--text-primary);
}

.container {
    max-width: 100%;
    margin: 0 auto;
    padding: 20px;
}
.collapse{
visibility: visible;
}
        .animate-spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
/* UPLOAD CARD STYLE ===============°°=======*/
.upload-attachment{
    background-color: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(8px);
  

    /* Flexbox for centering the card */
    height:10px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
            color: var(--primary-text);
    transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
    opacity: 0;
    opacity: 1;
    visibility: visible;
    pointer-events: auto; 
    /* Transition for the overlay's fade-in/fade-out */

    

}
        .uploader-card {
        
            background-color: var(--card-background);
            border-radius: 20px;
            padding: 20px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.07);
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* --- Card Header --- */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-icons {
            display: flex;
            gap: 16px;
        }

        .header-icons svg, .close-upload svg {
            width: 20px;
            height: 20px;
            color: var(--secondary-text);
            cursor: pointer;
        }

        /* --- Main Content Area --- */
        .card-content {


            text-align: center;
        }

        .card-content h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-text);
        }

        .card-content p {
            font-size: 16px;
            color: var(--secondary-text);
            margin-top: 4px;
        }

        /* --- Drag and Drop Area --- */
        .drag-area {

            margin-top: 24px;
            border: 2px dashed var(--dashed-border-color);
            border-radius: 16px;
            padding: 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        
        .drag-area:hover {
            background-color: #f7f8fa;
            transition: background-color 0.2s ease;
        }

        .drag-area-icon {
            width: 64px;
            height: 64px;
            background-color: #e7f0fe;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        
        .drag-area-icon svg {
            width: 32px;
            height: 32px;
            color: var(--blue-accent);
        }

        .drag-area-icon::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: var(--card-background);
            border-radius: 50%;
            border: 3px solid #e7f0fe;
            bottom: 5px;
            right: 0px;
        }

        .drag-area-text {
            margin-top: 16px;
            font-size: 16px;
            font-weight: 500;
        }

        .drag-area-text span {
            color: var(--blue-accent);
            font-weight: 600;
        }

        .file-size-limit {
            margin-top: 8px;
            font-size: 12px;
            color: var(--secondary-text);
        }

        /* --- File List --- */
        .file-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
max-height: 200px;
overflow-y: auto;
        }

        .file-item {
        height:70px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
        }

        .file-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .file-icon svg {
            width: 20px;
            height: 20px;
            color: white;
        }

        .file-icon.excel { background-color: var(--excel-green); }
        .file-icon.word { background-color: var(--word-blue); }
        .file-icon.powerpoint { background-color: var(--ppt-red); }

        .file-details {
            flex-grow: 1;
            min-width: 0; /* Prevents text overflow issues */
        }

        .file-name {
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-info {
            font-size: 12px;
            color: var(--secondary-text);
        }
        
        .file-info .status-done {
            color: var(--green-accent);
            font-weight: 500;
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background-color: #e9ecef;
            border-radius: 2px;
            margin-top: 6px;
            overflow: hidden;
        }

        .progress {
            height: 100%;
            background-color: var(--green-accent);
            border-radius: 2px;
        }
        
        .file-item[data-status="uploading"] .progress {
            background-color: var(--blue-accent);
        }

        .file-status {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-left: auto;
            padding-left: 16px;
        }

        .status-percent {
            font-size: 14px;
            font-weight: 500;
            color: var(--secondary-text);
        }

        .status-icon svg {
            width: 19px;
            height: 19px;
           
        }
        
        .status-icon .spinner {
            animation: spin 1.5s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .remove-file {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--secondary-text);
            padding: 4px;
        }
        
        .remove-file svg {
            width: 16px;
            height: 16px;
        }

/* ==================== HEADER ==================== */
header {
    
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.logo {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-primary);
}
.container-rl{
display: flex;
justify-content: space-between;
height: 15px;
}

.user-nav {
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 1.4rem;
    color: var(--text-secondary);
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid var(--border-color);
}

/* ==================== MAIN CONTENT GRID ==================== */
.main-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    justify-content: center; /* centers grid within container */
}



/* ==================== LEFT COLUMN: FEED ==================== */
.thread-search-container {
    margin-top: 1.5rem;
    position: relative;
    margin-bottom: 1.5rem;
}

.thread-search-container i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-secondary);
}

.thread-search-container input {
    width: 100%;
    padding: 15px 15px 15px 45px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    font-size: 1rem;
    background-color: #ECEEF1;
}
.thread-search-container input:focus {
    outline: none;
    
}

.feed-nav {
  position: relative;
}

.active-line {
  position: absolute;
  bottom: 0;
  left: 0;
  height: 2px;
  width: 0;
  background-color: var(--primary-blue);
  transition: all 0.3s ease;
}


.feed-nav ul {
   justify-content: flex-start;;
    list-style: none;
    display: flex;
    gap: 20px;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: -0.65rem;
    
}

.feed-nav li {
    margin-left: 10px;
    padding: 10px 5px;
    display:flex;
    font-weight: 500;
    color: var(--text-secondary);
    position: relative;
    transition: color 0.2s;
}
.feed-nav li:hover {
    color: var(--text-primary);
}
.feed-nav li.active {
    color: var(--primary-blue);
    font-weight: 600;
}
.feed-nav li.active::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: var(--primary-blue);
}
.feed-nav li i {
    margin-right: 8px;
}

/* POST CARD STYLING */
.post-card {
    background-color: #EBEFF5;
    padding: 25px;
    
    border-radius: 15px;
    border: 1px solid var(--border-color);
    margin-bottom: 1.5rem;
}
.posts-container {
    background-color: var(--white);
    padding: 15px;
    border-radius: 15px;
    border: 1px solid var(--border-color);
    margin-bottom: 1.5rem;
}

.head-container {
    background-color: var(--white);
    padding: 10px;
    border-radius: 15px;
    border: 1px solid var(--border-color);
    margin-bottom: 1.5rem;
}

.cat-div{
display:flex;
gap:4px;
}
.thread-attach{
margin-bottom:15px;
display: flex;
 gap:5px;  
}
.category-btn{
    display:flex;
    gap:5px;
    width: flex;
    padding: 12px;
    margin-bottom: 15px;
    margin-top: 2px;
    margin-right: 2px;
    bottom: 50px;
    border: none;
    border-radius: 100px;
    background-color: #EBEFF5;
    color: var(--black);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s;
}

.category-btn h5{
    font-weight: 500;
    margin-bottom: 0rem;
}
.category-btn.error {
    border: 2px solid red;
}


.post-category-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    color: var(--text-secondary);
}
.post-category-header h4 {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--text-primary);
}
.category-dot {
    width: 4px;
    height: 15px;
    background-color: var(--primary-blue);
    border-radius: 30%;
}
.post-card h2 {
    font-size: 1.2rem;
    
    font-weight: 600;
    margin-bottom: 0.5rem;
}


.post-actions {
    display: flex;
    gap: 15px;
    font-size: 18px;
    align-items: center;
    cursor: pointer;
}

.post-actions i {
    transition: color 0.3s;
}

           .content-image {
        flex: 1;
        min-width: 50%;
        height: 400px; /* Ensure container has height */
    }

    .get-intouch {
        width: 100%;
        height: 100%;
        margin: 0 auto;
        display: block;
        position: relative;
        z-index: 99999;
    }



.like-btn i.active,
.dislike-btn i.active {
    color: #9c6bff;
    animation: wobble 0.6s;
}

.reply-link{
color:var(--text-secondary);
}

.reply-link:hover {
        /* Darker on hover */
    transform: translateY(-2px) scale(1.03);
    color:#9c6bff;
    
}

.reply-link i {
    transition: transform 0.3s ease;
}

.reply-link:hover i {
    transform: rotate(-10deg) scale(1.1);
}


@keyframes wobble {
    0%   { transform: rotate(0deg); }
    25%  { transform: rotate(-15deg); }
    50%  { transform: rotate(15deg); }
    75%  { transform: rotate(-10deg); }
    100% { transform: rotate(0deg); }
}



.post-meta {
    margin-bottom: 1rem;
}
.post-meta .tag {
    display: inline-block;
    background-color: var(--bg-light);
    color: var(--text-secondary);
    padding: 3px 10px;
    border-radius: 15px;
    font-size: 0.8rem;
    margin-right: 5px;
}
.content-lim .meta-info {
    font-size: 0.9rem;
    color: var(--text-secondary);
    
    margin-left: 10px;
}
.text-p{
text-indent: 15px;
    max-height: 100%;         /* adjust to how much you want to show */
    overflow: hidden;
    position: relative;
    
}

.text-p .read-more-btn{
opacity:0.5;
}
.top-lim {
    max-height: 90px;         /* adjust to how much you want to show */
    overflow: hidden;
    position: relative;
}


/* Optional: fade-out effect at the bottom */



.post-actions {
     width: flex;
    display: flex;
    align-items: center;
    gap: 20px;
    color: var(--text-secondary);
    font-size: 0.9rem;
    font-weight: 500;
    padding-bottom: 0rem;
    position: relative;
}
.thread-actions{
   margin-top: 15px;
   margin-bottom: -15px;
   margin-left:5px;
   
   justify-content: center;
   
}
.post-actions span {
    cursor: pointer;
}
.post-actions span i {
    margin-right: 5px;
}
.post-views {
    margin-left: auto;
    background: conic-gradient(red, yellow, lime, aqua, blue, magenta, red);
    color: var(--text-primary);
    font-weight: 600;
    width: 70px;
    height: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 20px;
    font-size: 0.9rem;
    gap: 5px;
}

/* TOP ANSWER & POLL */
.top-answer {
    background-color: var(--bg-light);
    border-radius: 8px;
    padding: 15px;
    margin-top: 1.5rem;
}
.author-answer-card {
    background-color: var(--bg-light);
    border-radius: 15px;
    padding: 15px;
    margin-top: 1.5rem;
}
.thread-post-card{
padding:-10px;

}
.top-answer h5 {
    font-weight: 600;
    margin-bottom: 1rem;
}
.top-answer strong {
    font-weight: 600;
    margin-bottom: 0.1rem;
}
.answer-author {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 0.4rem;
}

.author-coment span{
   font-size: 0.8rem;
   align-items: right ;
}
.answer-author img {
    width: 30px;
    height: 30px;
    border-radius: 50%;
}
.answer-author div {
    line-height: 1.2;
}
.answer-author small {
    color: var(--text-secondary);
    font-size: 0.8rem;
}
.top-answer p {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin-bottom: 1rem;
}
.read-all-btn {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background-color: var(--white);
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s;
}
.read-all-btn:hover {
    background-color: #f1f1f1;
}

.poll-results {
    margin-top: 1rem;
}
.poll-option {
    margin-bottom: 10px;
}
.poll-bar {
    background-color: var(--light-blue);
    padding: 10px 15px;
    border-radius: 8px;
    font-size: 0.9rem;
    color: var(--text-primary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.poll-bar span {
    font-weight: 600;
    margin-right: 10px;
}
        dotlottie-wc {
            width: 33px;
            height: 33px;
            margin-left:-8px;
            margin-bottom:-7px;
            margin-top:-7px;
        }
/*====================navLIST Thread====================*/
.menu-container {
  position: relative; /* 👈 THIS makes the absolute menu stick to the button */
  display: inline-block; /* keeps it wrapped neatly */
}
        .options-menu {
            position: absolute;
            top: 10;
            right: 0;
            z-index: 11;
            background-color: #ffffff;
            border-radius: 12px;
            margin-right:-20px;
            padding: 4px;
            margin-top: 8px;
            min-width: 150px;
            list-style: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid #eee;
            
            /* 1. Set initial (hidden) state */
            opacity: 0;
            visibility: hidden;
            transform: scale(0.95);
            transform-origin: top right; /* Matches the original animation's origin */
            pointer-events: none; /* Prevents interaction while hidden */

            /* 2. Define a single transition for smooth open and close */
            transition: opacity 0.15s ease-in-out, transform 0.15s cubic-bezier(0.390, 0.575, 0.565, 1.000), visibility 0.15s;
        }
        


        .options-menu.show {
            /* 3. Set final (visible) state */
            opacity: 1;
            visibility: visible;
            transform: scale(1);
            pointer-events: auto; /* Allow interaction when visible */
        }
        /* --- OPTIMIZATION END --- */


        .options-menu li div {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 7px 10px;
            text-decoration: none;
            color: var(--secondary-text);
            font-size: 0.80rem;
            font-weight: 500;
            border-radius: 8px;
            
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .options-menu li div .icon {
            width: 20px;
            height: 20px;
            stroke-width: 1.5;
            margin-right:5px;
            margin-left:5px;
            
        }

        .options-menu li div:hover {
            background-color: #f1f3f5;
            color: var(--primary-text);
        }

        .options-menu .separator {
            height: 1px;
            background-color: #e9ecef;
            margin: 1px 0;
        }
        
        .options-menu li div.destructive {
            color: #e53e3e;
        }

        .options-menu li div.destructive:hover {
            background-color: #fff5f5;
            color: #c53030;
        }
        
/* ==================== RIGHT COLUMN: SIDEBAR ==================== */

.sidebar-widget {
    
    background-color: var(--white);
    padding: 20px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    margin-bottom: 1.5rem;
}
.sidebar-widget h3 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--border-color);
}

.contributor-list, .question-list {
    list-style: none;
}
.contributor-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 1rem;
}
.contributor-list li:last-child {
    margin-bottom: 0;
}
.contributor-list .rank {
    font-weight: 600;
    color: var(--text-secondary);
    width: 25px;
}
.contributor-list img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
}
.contributor-info {
    line-height: 1.3;
    flex-grow: 1;
}
.contributor-info small {
    color: var(--text-secondary);
    font-size: 0.8rem;
}
.status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}
.status-dot.online { background-color: var(--online-green); }
.status-dot.offline { background-color: var(--offline-pink); }

.question-list li {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 1rem;
    padding-left: 1.5rem;
    position: relative;
}
.question-list li:last-child {
    margin-bottom: 0;
}
.question-list li::before {
    content: counter(list-item);
    position: absolute;
    left: 0;
    color: var(--text-secondary);
    font-weight: 600;
}
.question-list {
    counter-reset: list-item;
}
.question-list li {
    counter-increment: list-item;
}
.question-list a {
    text-decoration: none;
    color: var(--text-primary);
    font-weight: 500;
    font-size: 0.9rem;
    transition: color 0.2s;
}
.question-list a:hover {
    color: var(--primary-blue);
}
.question-list small {
    color: var(--text-secondary);
    font-size: 0.8rem;
    white-space: nowrap;
}

/* ==================== FLOATING ACTION BUTTON ==================== */
.fab {
    position: fixed;
    bottom: 30px;
    right: 20px;
    width: 60px;
    height: 60px;
    background-color: var(--primary-blue);
    color: var(--white);
    border-radius: 50%;
    border: none;
    font-size: 1.5rem;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    z-index: 1000;
    transition: transform 0.2s ease-in-out;
}
.fab:hover {
    transform: scale(1.1);
}


/* ==================== POST MODAL ==================== */
#post-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    z-index: 1001;
    display: flex;
    justify-content: center;
    align-items: flex-end; /* Aligns the modal to the bottom */

    /* Animation */
    visibility: hidden;
    opacity: 0;
    transition: opacity 0.3s ease, visibility 0s 0.3s;
}

#post-modal-overlay.active {
    visibility: visible;
    opacity: 1;
    transition-delay: 0s;
}

.post-modal-content {
    background-color: var(--white);
    width: 100%;
    max-width: 700px;
    padding: 30px;
    border-radius: 16px 16px 0 0;
    box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.15);
    position: relative;
    
    /* Animation */
    transform: translateY(100%);
    transition: transform 0.3s ease-out;
}

#post-modal-overlay.active .post-modal-content {
    transform: translateY(0);
}


.post-modal-content h2 {
    margin-bottom: 20px;
}





.content-wrapper-thread{
overflow: hidden;
    display: flex;
    position: relative;
}
.close-btn {
    position: absolute;
    top: 15px;
    right: 20px;
    background: none;
    border: none;
    font-size: 2rem;
    color: var(--text-secondary);
    cursor: pointer;
}

.form-group {
    margin-bottom: 0px;
}
.form-group-title {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 5px;
}
.form-group input, .form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-size: 1rem;
    font-family: 'Poppins', sans-serif;
}
.form-group textarea {
    resize: vertical;
}

.submit-btn {
    display: flex;
    align-items: center;   /* vertically center both spinner and text */
    justify-content: center; /* optional: center content horizontally */
    gap: 0.5rem;           /* space between spinner and text */
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background-color: var(--primary-blue);
    color: var(--white);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s;
}

.submit-btn:hover {
    background-color: #9938fa;


}
/* ==================== RESPONSIVE - MOBILE VIEW ==================== */
@media (max-width: 768px) {
    /* Change the main layout from a 2-column grid to a single column */
    .main-content {
        grid-template-columns: 1fr;
        
    }
    .feed-nav ul {
    justify-content: space-between;
    list-style: none;
    margin-left:-30px;
    display: flex;
    gap: 20px;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: -0.65rem;
    
}

.feed-nav li {
    margin-left: 10px;
    padding: 10px 0px;
    
    font-weight: 500;
    color: var(--text-secondary);
    position: relative;
    transition: color 0.2s;
}

    /* Hide the entire right sidebar column */
    .sidebar-column {
        display: none;
        
    }

    /* Optional: reduce padding on the main container for smaller screens */
  
  .container {
        padding: 0px;
        margin-right: 0px;
    }
   header{
display: none;
}
.head-container header{
display: block;
}

  .modal-card {
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 100%;
        border-radius: 0;
    }
  
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    display: none; /* Hidden by default */
    justify-content: center;
    align-items: center;
    z-index: 10009;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.modal-overlay.active {
    display: flex;
    opacity: 1;
}

.modal-card {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    width: 90%;
    max-width: 700px;
    max-height: 80vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transform: scale(0.95);
    transition: transform 0.3s ease;
}

.modal-overlay.active .modal-card {
    transform: scale(1);
}


.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--medium-gray);
}

.modal-header h3 {
    margin: 0;
    font-size: 1.25rem;
}

.close-cat-btn {
    background: none;
    border: none;
    font-size: 2rem;
    font-weight: 300;
    color: var(--dark-gray);
    cursor: pointer;
    line-height: 1;
}

.modal-search {
    display: flex;
    align-items: center;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--medium-gray);
    gap: 0.75rem;
    color: var(--dark-gray);
}

#search-input {
    border: none;
    outline: none;
    width: 100%;
    font-size: 1rem;
    background: transparent;
}

.category-list {
    padding: 1.5rem;
    overflow-y: auto;
}

.category-block {
    margin-bottom: 1.5rem;
}

.category-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.category-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.category-item-btn {
    background-color: var(--light-gray);
    border: 1px solid var(--medium-gray);
    border-radius: 20px;
    padding: 8px 16px;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.category-item-btn:hover {
    background-color: var(--primary-color);
    color: #fff;
    border-color: var(--primary-color);
}

/*add attachment btns and animation*/
       .options-container {
       margin-top:3px;
            display: flex;
            align-items: top;
        }
        .toggle-btn {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #EBEFF5;
            background-color: #EBEFF5;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .toggle-btn:hover {
            border-color: var(--dark-gray);
        }

        .toggle-btn .icon-line {
            position: absolute;
            background-color: var(--dark-gray);
            height: 2px;
            width: 16px;
            border-radius: 10px;
            transition: transform 0.4s var(--animation-easing);
        }
        
        .toggle-btn .icon-line.horizontal {
            transform: rotate(90deg);
        }
        
        
        
        
                .main-indicator, .item-indicator {
            position: absolute;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #9c6bff;
            color: white;
            font-size: 11px;
            font-weight: bold;
            border-radius: 50%;
                        opacity: 0;
            transform: scale(0);
            transition: transform 0.3s var(--animation-easing), opacity 0.3s ease;
        }

        .main-indicator {
            top: -10px;
            right: -10px;
            width: 16px;
            height: 16px;
        }

        .item-indicator {
            top: -10px;
            right: 0;
            width: 15px;
            height: 15px;
            font-size: 10px;
        }

        .main-indicator.visible, .item-indicator.visible {
            opacity: 1;
            transform: scale(1);
        }
        
        
        
        .options-container.active .toggle-btn .icon-line.vertical {
            transform: rotate(45deg);
        }
        .options-container.active .toggle-btn .icon-line.horizontal {
            transform: rotate(-45deg);
        }
        
.options-drawer {
    display: flex;
    align-items: center;
    justify-content: space-between; /* or center */
    background-color: #EBEFF5;
    margin-left:-15px;
    border-radius: 0 20px 20px 0;
    padding: 0 20px;
    height: 40px;
    width: auto;     /* auto instead of fixed */
    /* make sure it fits children */
    transform-origin: left;
    transform: scaleX(0);
    transition: transform 0.5s cubic-bezier(0.250, 0.460, 0.450, 0.940);
}



        .options-container.active .options-drawer {
            transform: scaleX(1.02);
        }
        
        /* --- SVG Option Icons (MODIFIED) --- */
        .option-icon {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 7.8px;
            cursor: pointer;

            /* --- THE MAGIC: New fade-in-bottom initial state --- */
            opacity: 0;
            transform: translateY(5px); /* Start slightly lower */
            transition: opacity 0.4s ease, transform 0.4s cubic-bezier(0.390, 0.575, 0.565, 1.000);
        }
        
        /* --- THE MAGIC: New active state to trigger the transition --- */
        .options-container.active .option-icon {
            opacity: 1;
            transform: translateY(0); /* Move to final position */
        }
        
        /* Stagger the animation delays */
        .options-container.active .option-icon:nth-child(1) { transition-delay: 0.20s; }
        .options-container.active .option-icon:nth-child(2) { transition-delay: 0.25s; }
        .options-container.active .option-icon:nth-child(3) { transition-delay: 0.30s; }
        .options-container.active .option-icon:nth-child(4) { transition-delay: 0.35s; }
        
        .option-icon svg {
            width: 22px;
            height: 22px;
            stroke: var(--dark-gray);
            transition: transform 0.2s ease, stroke 0.2s ease;
        }

        .option-icon:hover svg {
            transform: scale(1.2) translateY(-3px);
            stroke: #000;
        }
        
        .option-icon::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 140%;
            left: 50%;
            transform: translateX(-50%);
            background-color: #000;
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transform: translateX(-50%) translateY(5px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
        }

        .option-icon:hover::after {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }
/* Utility class to hide elements */
.hidden {
    display: none !important;
}

        #attachment {
            display: none; /* hidden by default */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
             /* semi-transparent background */
            z-index: 999; /* make sure it stays on top */
            justify-content: center;
            align-items: center;
        }

</style>
    <style>
        /* CSS STYLES */
        :root {
            --swiper-theme-color: #ffffff;
            --dot-size: 8px;
            --dot-small-size: 5px;
            --dot-inactive-color: rgba(255, 255, 255, 0.4);
            --animation-speed: 0.5s;
        }

.media-post {
    margin-top: 10px;
    margin-bottom:5px;

    background-color: #EBEFF5;
    border-radius: 15px;
    padding: 1px;
        overflow: hidden;
        max-width: 500px;
        width: 100%;
}
.post-media {
position: relative;
max-height: 40rem;
    width: 100%;
    max-width: 500px; /* limit width for large screens */
    margin: 0 auto 0px;
    overflow: hidden;
    border-radius: 15px;
}

.post-media img,
.post-media video {

    width: 100%;
    max-height: 500px; /* keeps original aspect ratio */
    display: block;
    object-fit: cover; /* fills container without black bars */
    pointer-events: auto
}

.video-mute {
    position: absolute;
    background-color:#000;
    bottom: 0;
    right: 0;
    margin-bottom:8px;
    padding:6px;
    margin-right:8px;
    display: flex;
    align-items: center;
    border-radius: 50%;
    justify-content: center;
    color: white;
    opacity: 50%;
    transition: opacity 0.3s;
    z-index: 10;
}
.video-mute.active {
    opacity: 1;
    color: #ff0; /* highlight unmuted */
}

.video-playpause {
    position: absolute; /* still overlayed on video */
    background-color: #000;
    padding: 20px;

    display: inline-flex; /* shrink to content */
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    color: white;
    opacity: 0;
    transition: opacity 0.3s;

    z-index: 10;

    /* optional: center on video */
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
.video-playpause.visible {
    opacity: 0.5;
}
.video-playpause .pause{
transform: scale(1.5); /* 1.5x bigger */
    transform-origin: center; 
}

    /* Ensure landscape videos have min height */
    .post-media video.landscape {
        min-height: 250px;
        
    }

        .swiper-container {
        
            width: 100%;
            max-width: 400px;
            aspect-ratio: 2 / 2;
            margin: auto;
            margin-bottom:5px;
            margin-top:10px;
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            border: 2px solid var(--border-color);
            -webkit-user-select: none; /* Disable text selection */
            user-select: none;
            background-color: #EBEFF5;
        }


        .image-slider {
            display: flex;
            height: 100%;
            
            transition: transform var(--animation-speed) ease-in-out;
        }

        .slide {
            flex: 0 0 100%;
            width: 100%;
            height: 100%;
            position: relative;
        }
        
        /* Style for both images and videos */
        .slide img,
        .slide video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            pointer-events: none; /* Prevents media drag */
        }

        .slide-text {
            position: absolute;
            bottom: 40px;
            left: 20px;
            right: 20px;
            color: white;
            text-align: center;
            text-shadow: 0 2px 4px rgba(0,0,0,0.7);
        }

        .slide-text h2 {
        color: white;
            margin: 0 0 5px;
            font-size: 1.8rem;
        }
        
        .slide-text p {
            margin: 0;
            font-size: 1rem;
        }

        /* Navigation Buttons */
        .nav-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.3);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            transition: background-color 0.2s;
        }

        .nav-button:hover {
            background-color: rgba(0, 0, 0, 0.6);
        }

        .prev { left: 10px; }
        .next { right: 10px; }

        /* Dynamic Dot Pagination */
        .dots-container {
        position:fixed;
        background-color:#000;
        background-color: rgba(0, 0, 0, 0.5); /* half transparent background */

        padding:5px;
        border-radius:50px;
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 10;
        }

.dot {
  width: var(--dot-small-size, 8px);
  height: var(--dot-small-size, 8px);
  background-color: var(--dot-inactive-color, #bbb);
  border-radius: 50%;
  cursor: pointer;
  transition: width var(--animation-speed, 0.3s) ease,
              height var(--animation-speed, 0.3s) ease,
              background-color var(--animation-speed, 0.3s) ease;
}

.dot.active {
  background-color: var(--swiper-theme-color, #333);
}

.dot.small {
  width: var(--dot-small-size, 8px);
  height: var(--dot-small-size, 8px);
}

.dot.large {
  width: var(--dot-size, 12px);
  height: var(--dot-size, 12px);
}


/*================== attachment cache cards===========*/

.uploads-area-xyz {
    display: flex;
    flex-wrap: nowrap;   /* Keep cards in one row */
    gap: 10px;
    align-items: center;
    overflow: hidden;    /* Prevents overflow */
    padding-bottom:10px;
}

.controls-xyz {
    display: flex;
    gap: 10px;
    
    padding-bottom: 0px;
    
}


.uploads-area-xyz {
    display: flex;
    flex-wrap: wrap;
    gap: 10px; /* This creates space between the cards */
    align-items: center;
}

/* The upload card style */
.upload-card-xyz {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #e9ecef;
    padding-top: 3px;
    padding-bottom: 3px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    color: #495057;
    border: 1px solid #dee2e6;
    white-space: nowrap; /* Prevents text wrapping during animation */
    overflow: hidden;

    /* --- NEW ANIMATION PROPERTIES --- */
    opacity: 0;
    transform: translateX(-20px); /* Animate from the left */
    max-width: 0; /* Animate width instead of height */
    padding-left: 0;
    padding-right: 0;
    
    transition:
        opacity 0.4s ease,
        transform 0.4s ease,
        max-width 0.5s ease-in-out,
        padding 0.5s ease-in-out;
}

/* Class to show the card */
.upload-card-xyz.show {
    opacity: 1;
    transform: translateX(0);
    max-width: 250px; /* Set to a value larger than the card's expected width */
    padding-left: 8px; /* Restore horizontal padding */
    padding-right: 6px;
}

/* Remove button and icons styling */
.upload-card-xyz > svg { flex-shrink: 0; }
.card-label-xyz { margin-right: 8px; }
.remove-card-btn-xyz {
    background-color: #ced4da;
    border: none;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: background-color 0.2s ease-in-out;
}
.remove-card-btn-xyz:hover { background-color: #adb5bd; }
.remove-card-btn-xyz svg { color: #495057; }

/*=======================Sort button menu ====================== */

        .sort-by-container {
            position: relative; /* Crucial for positioning the dropdown menu */
            width: 100px;

        }

        /* --- The Main Button --- */
        .sort-by-button {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 12px 16px;
            background-color: #fff;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            cursor: pointer;
            transition: box-shadow 0.2s ease-in-out;
            font-size: 16px;
            font-weight: 500;
        }

        .sort-by-button:hover,
        .sort-by-button.active {
            box-shadow: 0 4px 12px var(--shadow-color), 0 0 0 3px rgba(74, 144, 226, 0.2);
            border-color: var(--primary-color);
        }

        .sort-by-text-wrapper {
             display: flex;
             align-items: center;
             gap: 8px;
        }
        
        .sort-by-button .material-symbols-outlined {
            color: var(--primary-color);
        }

        /* --- The Chevron Icon --- */
        .sort-by-icon {
            transition: transform 0.3s cubic-bezier(0.25, 0.1, 0.25, 1); /* Smooth rotation */
        }
        
        .sort-by-icon.active {
            transform: rotate(180deg);
        }

        /* --- The Submenu --- */
        .sort-by-menu {
            position: absolute;
            top: calc(100% + -8px); /* Position it below the button with a small gap */
            left: -90px;
            width: 100%;
            list-style: none;
            padding: 8px;
            margin: 0;
            background-color: #fff;
            border: 1px solid var(--border-color);
            border-radius: 15px;
            box-shadow: 0 8px 24px var(--shadow-color);
            z-index: 10;
            
            /* Animation properties */
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
        }

        .sort-by-menu.active {
        width: 200px;
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* --- Menu Options --- */
        .sort-by-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        
 

        .sort-by-option:hover {
            background-color: var(--hover-color);
        }
        
                /*==============code-container==========*/
            .cardx-container {
      
      display: none; /* hide initially */
    }

    .cardx {
    margin-top:5px;
      background-color: #E9eef6;
      border: none;
      border-radius: 1rem;
      padding: 1rem;
      padding-left: 1.5rem;
      padding-right: 1.5rem;
    }

    .cardx-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
    }

    .cardx-icon {
      flex-shrink: 0;
    }
.cardx-codeeditor{
display:flex;

}
.cardx-codeeditor .cardx-svg{
margin-top:1px;
margin-right:6px;
}
    .cardx-svg {
      height: 1.5rem;
      width: 1.5rem;
      color: #4b5563;
    }
    .cardx-svg-delete {
      height: 1.5rem;
      width: 1.5rem;
      color: #4b5563;
    }
    
 .cardx-svg-delete:hover {

      color: var(--ppt-red); 
    }
    .cardx-title {
      font-size: 1rem;
      line-height: 1.5rem;
      font-weight: 550;
      color: #1f2937;
      margin-bottom: 0rem;
    }

    .cardx-subtitle {
      font-size: 0.875rem;
      line-height: 1.25rem;
      color: #6b7280;
      margin-bottom: 0;
    }

    .cardx-center {
      text-align: center;
      flex-grow: 1;
      margin: 0 0rem;
    }
    /*========================breadcrumb nav path====================*/
    .bx12q-container {
      background: #fff;
      border-radius: 0.5rem;
      box-shadow: 0 1px 2px rgba(0,0,0,0.05);
      padding: 0.75rem 0rem;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .bx12q-back {
      width: 2rem;
      height: 2rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: none;
      background: transparent;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }
    .bx12q-back:hover {
      background-color: #f1f5f9;
    }

    .bx12q-nav {
      display: flex;
      align-items: center;
      gap: 0.25rem;
      margin: 0;
      padding-left:10px;
      list-style: none;
      cursor: pointer;
      font-size: 1rem;
    }

    .bx12q-item {
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }

    .bx12q-item a {
      color: #6b7280;
      font-weight: 500;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      transition: color 0.2s ease;
    }
    .bx12q-item a:hover {
      color: #1f2937;
    }

    .bx12q-active {
      color: #1f2937;
      font-weight: 600;
    }

    .bx12q-separator {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      width: 1rem;
      height: 1rem;
      color: #9ca3af;
      margin-bottom:2px;
    }

    .bx12q-item svg {
      width: 1rem;
      height: 1rem;
      color: #9ca3af;
      transition: color 0.2s ease;
    }
    .bx12q-item a:hover svg {
      color: #4b5563;
    }

    .bx12q-home-icon {
      width: 16px;
      height: 16px;
      fill: currentColor;
      margin-bottom:3px;
    }

    .bx12q-back-icon {
      width: 20px;
      height: 20px;
      stroke: currentColor;
      stroke-width: 1.5;
      color: #6b7280;
    }
    

    </style>
</head>
<body>
    	<div class="wrapper">
		@include('partials.sidebar')
		<div class="main">
			@include('partials.navbar')
	
				<div class="container-fluid p-0"  x-data="{ showAuth: false }" @close-auth.window="showAuth = false" @open-auth.window="showAuth = true" 
    @close-auth.window="showAuth = false">
					@yield('content')
					
				</div>
			
			
		</div>
	</div>


    <!-- Global scripts -->
    <script>
    function showLoading() {
    document.getElementById("loading").classList.remove("hidden");
}

function hideLoading() {
    document.getElementById("loading").classList.add("hidden");
}
const threadContainerprofile = document.getElementById('thread-container');

if (threadContainerprofile) {
  threadContainerprofile.addEventListener('click', (e) => {
    let btn = e.target;
    // if clicked inside the SVG/text, climb to the button
    if (!btn.classList.contains('answer-author')) {
      btn = btn.closest('.answer-author');
    }

    if (btn) {
      const usernameTag = btn.dataset.username;
      if (usernameTag) {
        window.location.href = `/profile/${encodeURIComponent(usernameTag)}`;
      }
    }
  });
}

</script>
    <script src="{{ asset('js/forum.js') }}"></script>
      <script src="{{ asset('js/Delete_listener.js') }}"></script>
   <script src="{{ asset('js/file_uploader.js') }}?v={{ filemtime(public_path('js/file_uploader.js')) }}"></script>

      <script src="{{ asset('js/app.js') }}"></script>
         <script src="{{ asset('js/AuthCard.js') }}"></script>

    @stack('scripts')
</body>
</html>
