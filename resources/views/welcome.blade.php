@extends('welcomeapp')

@section('title', 'Dashboard')

@section('content')
			
    <main>
        <section class="welcome relative">
            <div class="hero-section container">




                <div class="orbit-container">
                    <div class="center-text">
                        <h1 class="hero-title-1">
                            <span class="animated-text" data-animate="fadeleft">
                                Welcome to the
                            </span>
                            <br>

                        </h1>
                        <h1 class="hero-title-2  scroll-animate fadeleft">
                            <span class="gradient-text" data-animate="fade-in-right-normal">
                                Genxd.xyz
                            </span>
                        </h1>
                        <p class="hero-subtitle">
                            From financial metrics to sales and marketing data, our dashboard provides you with a holistic view of your business operations.
                        </p>

                        <button class="hero-cta-signin">Get Started</button>

                    </div>

                    <div class="animation-wrapper">
                        <div id="orbit1" class="orbit">
                            <svg class="w-full h-full" viewBox="-16 -16 336 336">
                                <path d="M152,152 m-152,0 a152,152 0 1,0 304,0 a152,152 0 1,0 -304,0" class="dashed-circle" stroke-dasharray="4 4"></path>
                                <g transform="rotate(0 152 152)">
                                    <foreignObject x="110" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                                            <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path>
                                            <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path>
                                            <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(72 152 152)">
                                    <foreignObject x="110" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(144 152 152)">
                                    <foreignObject x="110" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(216 152 152)">
                                    <foreignObject x="110" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(288 152 152)">
                                    <foreignObject x="110" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <circle cx="12" cy="12" r="4"></circle>
                                            <path d="M12 2v2"></path>
                                            <path d="M12 20v2"></path>
                                            <path d="m4.93 4.93 1.41 1.41"></path>
                                            <path d="m17.66 17.66 1.41 1.41"></path>
                                            <path d="M2 12h2"></path>
                                            <path d="M20 12h2"></path>
                                            <path d="m6.34 17.66-1.41 1.41"></path>
                                            <path d="m19.07 4.93-1.41 1.41"></path>
                                        </svg></foreignObject>
                                </g>
                            </svg>
                        </div>
                        <div id="orbit2" class="orbit">
                            <svg class="w-full h-full" viewBox="-16 -16 276 276">
                                <path d="M122,122 m-122,0 a122,122 0 1,0 244,0 a122,122 0 1,0 -244,0" class="dashed-circle" stroke-dasharray="4 4"></path>
                                <g transform="rotate(0 122 122)">
                                    <foreignObject x="85" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(72 122 122)">
                                    <foreignObject x="85" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(144 122 122)">
                                    <foreignObject x="85" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <circle cx="12" cy="12" r="4"></circle>
                                            <path d="M12 2v2"></path>
                                            <path d="M12 20v2"></path>
                                            <path d="m4.93 4.93 1.41 1.41"></path>
                                            <path d="m17.66 17.66 1.41 1.41"></path>
                                            <path d="M2 12h2"></path>
                                            <path d="M20 12h2"></path>
                                            <path d="m6.34 17.66-1.41 1.41"></path>
                                            <path d="m19.07 4.93-1.41 1.41"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(216 122 122)">
                                    <foreignObject x="85" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(288 122 122)">
                                    <foreignObject x="85" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path>
                                        </svg></foreignObject>
                                </g>
                            </svg>
                        </div>
                        <div id="orbit3" class="orbit">
                            <svg class="w-full h-full" viewBox="-16 -16 216 216">
                                <path d="M92,92 m-92,0 a92,92 0 1,0 184,0 a92,92 0 1,0 -184,0" class="dashed-circle" stroke-dasharray="4 4"></path>
                                <g transform="rotate(0 92 92)">
                                    <foreignObject x="58" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <circle cx="12" cy="12" r="4"></circle>
                                            <path d="M12 2v2"></path>
                                            <path d="M12 20v2"></path>
                                            <path d="m4.93 4.93 1.41 1.41"></path>
                                            <path d="m17.66 17.66 1.41 1.41"></path>
                                            <path d="M2 12h2"></path>
                                            <path d="M20 12h2"></path>
                                            <path d="m6.34 17.66-1.41 1.41"></path>
                                            <path d="m19.07 4.93-1.41 1.41"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(72 92 92)">
                                    <foreignObject x="58" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(144 92 92)">
                                    <foreignObject x="58" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(216 92 92)">
                                    <foreignObject x="58" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                                            <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path>
                                            <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path>
                                            <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path>
                                        </svg></foreignObject>
                                </g>
                                <g transform="rotate(288 92 92)">
                                    <foreignObject x="58" y="-8" width="16" height="20"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                                        </svg></foreignObject>
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="mockup-response">
                    <section class="page-bg scroll-animate fade" data-animate="fade-in">
                        <div class="mockup">
                            <picture>
                                <!-- Mobile -->
                                <source srcset="img/mockup/mockup_mobile.png" media="(max-width: 768px)">

                                <!-- Desktop -->
                                <source srcset="img/mockup/mockup.png" media="(min-width: 769px)">

                                <!-- Fallback -->
                                <img src="img/mockup/mockup.png" alt="Responsive Image">
                            </picture>

                            <div class="mockup-container fade-bottom">
                                <!-- your content -->

                            </div>
                        </div>

                        <div class="gradient-overlay"></div>
                    </section>


                </div>

            </div>

        </section>
  <div class="res-icon">
  <!-- Mobile icon -->
  <i data-feather="smartphone" class="icon-mobile"></i>

  <!-- Desktop icon -->
  <i data-feather="monitor" class="icon-desktop"></i>
</div>

        </div>
        <section class="about-section">
            <div class="section-body">
                <div class="section-header">
                    <span class="about-span">Features</span>
                    <h2>Features offered by GenxD</h2>
                </div>

                <div class="category-container">
                    <div class="card-grid">
                        <span href="#" class="card scroll-animate fade" data-animate="fade-in">
                            <div class="card-title-section">
                                <div class="card-icon icon-bg-purple">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>
                                </div>
                                <h3 class="card-title">Community Driven</h3>
                            </div>
                            <p class="card-description">A hub for developers, learners, and tech enthusiasts to share knowledge and tools.</p>
                            <span class="card-arrow">→</span>
                        </span>

                        <span href="#" class="card scroll-animate fade">
                            <div class="card-title-section">
                                <div class="card-icon icon-bg-cyan">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </div>
                                <h3 class="card-title">Custom Tools</h3>
                            </div>
                            <p class="card-description">Discover unique tools created by members, tailored for real-world use cases.</p>
                            <span class="card-arrow">→</span>
                        </span>

                        <span href="#" class="card scroll-animate fade">
                            <div class="card-title-section">
                                <div class="card-icon icon-bg-red">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                                        <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                                    </svg>
                                </div>
                                <h3 class="card-title">Q&A Support</h3>
                            </div>
                            <p class="card-description">Ask questions on any topic and get expert responses from the community.</p>
                            <span class="card-arrow">→</span>
                        </span>

                        <span href="#" class="card scroll-animate fade">
                            <div class="card-title-section">
                                <div class="card-icon icon-bg-blue">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                        <circle cx="12" cy="13" r="4"></circle>
                                    </svg>
                                </div>
                                <h3 class="card-title">Open Collaboration</h3>
                            </div>
                            <p class="card-description">Work together on projects and learn faster through collective efforts.</p>
                            <span class="card-arrow">→</span>
                        </span>

                        <span href="#" class="card scroll-animate fade">
                            <div class="card-title-section">
                                <div class="card-icon icon-bg-green">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="23 7 16 12 23 17 23 7"></polygon>
                                        <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                                    </svg>
                                </div>
                                <h3 class="card-title">Learning Resources</h3>
                            </div>
                            <p class="card-description">Access curated tutorials, guides, and references to enhance your skills.</p>
                            <span class="card-arrow">→</span>
                        </span>

                        <span href="#" class="card scroll-animate fade">
                            <div class="card-title-section">
                                <div class="card-icon icon-bg-orange">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                                    </svg>
                                </div>
                                <h3 class="card-title">Future Ready</h3>
                            </div>
                            <p class="card-description">Stay updated with the latest innovations and technologies shaping tomorrow.</p>
                            <span class="card-arrow">→</span>
                        </span>

                        <span href="#" class="card scroll-animate fade">
                            <div class="card-title-section">
                                <div class="card-icon icon-bg-pink">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </div>

                                <h3 class="card-title">Filming & Operating</h3>
                            </div>
                            <p class="card-description">Some description about business analytic and why it's important.</p>
                            <span class="card-arrow">→</span>
                        </span>

                        <span href="#" class="card scroll-animate fade">
                            <div class="card-title-section">
                                <div class="card-icon icon-bg-lightblue">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h4v18H4Z"></path>
                                        <path d="M15 2v5l-3-3-3 3V2"></path>
                                    </svg>
                                </div>
                                <h3 class="card-title">Bookkeeping & Accountancy</h3>
                            </div>
                            <p class="card-description">Here has to be short description of this course.</p>
                            <span class="card-arrow">→</span>
                        </span>
                    </div>
                </div>




            </div>

        </section>
        <section class="how-it-works">
            <div class="section-body">
                <div class="section-header">
                    <span class="about-span">WorkFlow</span>
                    <h2>How Everything Works To-gether</h2>
                </div>
                <div class="workflow-content">
                    <div class="solution-content-card rightside">

       <!-- Section 1: Ask Questions -->
<div class="content-text scroll-animate fadeleft" data-animate="fade-in-left-normal">
    <h2>Engage with the Community</h2>
    <p class="sec-txt">Post your queries and start meaningful discussions with technology enthusiasts, learners, and professionals from around the world.</p>
    <ul class="features-list">
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Ask technical and non-technical questions across diverse fields
        </li>
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Receive answers from experienced developers and students alike
        </li>
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Build knowledge collaboratively with open discussions
        </li>
    </ul>
    <a href="#" class="learn-more-link">
        Explore Community Discussions
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    </a>
</div>
                        <div class="content-image  scroll-animate fade">
                            <dotlottie-wc src="https://lottie.host/3b89f2a7-c245-42ab-a4ab-d30110d5cd8e/XkmCK13Xwi.lottie"  speed="1" autoplay loop></dotlottie-wc>
                        </div>
                    </div>
                    <div class="separator"></div>

                    <div class="solution-content-card leftside">

                       <!-- Section 2: Meet People -->
<div class="content-text scroll-animate fadeleft" data-animate="fade-in-left-normal">
    <h2>Connect with Experts & Peers</h2>
    <p class="sec-txt">Expand your professional network by meeting like-minded people, mentors, and industry experts who share your passion for technology.</p>
    <ul class="features-list">
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Join discussions with industry professionals and peers
        </li>
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Collaborate on projects, ideas, and innovations
        </li>
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Build lasting connections within the tech community
        </li>
    </ul>
    <a href="#" class="learn-more-link">
        Start Networking Today
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    </a>
</div>
                        <div class="content-image  scroll-animate fade">
                            <div class="get-intouch" id="get-intouch"></div>


                        </div>
                    </div>
                    <div class="separator"></div>

                    <div class="solution-content-card">

       <div class="content-text scroll-animate fadeleft" data-animate="fade-in-left-normal">
    <h2>Find Reliable Solutions</h2>
    <p class="sec-txt">Access practical tools, verified answers, and innovative solutions contributed by experts and the wider community.</p>
    <ul class="features-list">
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Access ready-to-use tools and scripts shared by developers
        </li>
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Get step-by-step solutions tailored to your needs
        </li>
        <li>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            Rely on expert-reviewed solutions for accuracy and quality
        </li>
    </ul>
    <a href="#" class="learn-more-link">
        Discover Verified Solutions
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
        </svg>
    </a>
</div>
                        <div class="content-image scroll-animate fade">
                            <div id="get-ideas" class="get-intouch" style="max-width:35rem;max-height:35rem;"></div>



                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="thankyou">
            <div class="hero-section container">

                <div class="gradient-overlay-thankyou" aria-hidden="true"></div>
                <div class="thankyou-text">
                    <h2> <span class="gradient-text">kickstart </span>Your Journey <br> in <span class="gradient-text">Genxd</span></h2>
                    <button class="hero-cta-signin">Get Started</button>

                </div>
            </div>

        </section>
        <footer class="genxd-footer">
            <div class="footer-container">
                <!-- Branding -->
                <div class="footer-brand">
                    <img class="footer-logo" src="img/icons/Genxd.png" alt="Genxd">
                    <p class="footer-tagline">A hub for tech enthusiasts, creators, and learners.</p>
                </div>

                <!-- Navigation -->
                <div class="footer-links">
                    <div class="link-group">
                        <h4>Explore</h4>
                        <a href="#">About</a>
                        <a href="#">Work Flow</a>
                        <a href="#">Why GenxD</a>
                    </div>
                    <div class="link-group">
                        <h4>Community</h4>
                        <a href="#">Forum</a>
                        <a href="#">Projects</a>
                        <a href="#">Q&A</a>
                    </div>
                    <div class="link-group">
                        <h4>Resources</h4>
                        <a href="#">Docs</a>
                        <a href="#">Blog</a>
                        <a href="#">Support</a>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom">
                <p>© <span id="year"></span> GenxD. All rights reserved.</p>
            </div>
        </footer>



    </main>
		
@endsection

@push('scripts')


<script>

    document.addEventListener("DOMContentLoaded", () => {
        // Lottie animations
        lottie.loadAnimation({
            container: document.getElementById('get-intouch'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: 'vectors/get_in_touch.json'
        });


        lottie.loadAnimation({
            container: document.getElementById('get-ideas'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: 'vectors/get_ideas.json'
        });

        lottie.loadAnimation({
            container: document.getElementById('chat-animation'),
            renderer: 'svg',
            loop: true,
            autoplay: true,
            path: 'vectors/chat_animation.json'
        });

        // Orbit animations
      const orbits = [
  { el: document.getElementById("orbit1"), angle: 0, speed: 0.03 },
  { el: document.getElementById("orbit2"), angle: 0, speed: -0.05 },
  { el: document.getElementById("orbit3"), angle: 0, speed: 0.07 }
];

let lastTime = performance.now();

function animate(now) {
  const delta = now - lastTime;
  lastTime = now;

  for (const orbit of orbits) {
    orbit.angle += orbit.speed * delta; // speed stays consistent
    orbit.el.style.transform = `rotate(${orbit.angle}deg)`;
  }

  requestAnimationFrame(animate);
}

if (window.innerWidth > 800) {
  requestAnimationFrame(animate);
}

    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const elements = document.querySelectorAll(".scroll-animate");

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active"); // trigger animation
                    // pick correct animation type
                    if (entry.target.classList.contains("fade")) {
                        entry.target.style.animation = "fade-in-bottom 0.8s ease-out both";
                    } else if (entry.target.classList.contains("slide")) {
                        entry.target.style.animation = "slide-in-bck-bottom 0.8s cubic-bezier(0.25,0.46,0.45,0.94) both";
                    } else if (entry.target.classList.contains("fadeleft")) {
                        entry.target.style.animation = "fade-in-left 0.8s cubic-bezier(0.25,0.46,0.45,0.94) both";
                    } else if (entry.target.classList.contains("fadetop")) {
                        entry.target.style.animation = "fade-in-top 0.8s cubic-bezier(0.25,0.46,0.45,0.94) both";
                    }
                    observer.unobserve(entry.target); // ensure runs once
                }
            });
        }, {
            threshold: 0.2
        });

        elements.forEach(el => observer.observe(el));
    });
</script>
<script>
    // Wait for the entire page to load before running the script
    window.addEventListener('load', () => {
        const animatedText = document.querySelector('.animated-text');
        const textContent = animatedText.textContent.trim();

        // Clear the original text
        animatedText.textContent = '';

        // Make the container visible again
        animatedText.style.visibility = 'visible';

        // 1. Split text into an array of words
        const words = textContent.split(' ');

        // 2. Wrap each word in a span
        words.forEach((word, index) => {
            const wordSpan = document.createElement('span');
            wordSpan.textContent = word;

            // 3. Add a staggered delay to each word's animation
            // The delay is longer than the letter-by-letter version
            wordSpan.style.animationDelay = `${index * 0.15}s`;

            animatedText.appendChild(wordSpan);

            // 4. Add a space after each word
            if (index < words.length - 1) {
                animatedText.appendChild(document.createTextNode(' '));
            }
        });
    });
</script>








	@endpush
	