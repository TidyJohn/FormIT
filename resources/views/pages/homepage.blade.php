<x-default-layout>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Formit - Homepage</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Arial', sans-serif;
                line-height: 1.6;
                color: #333;
            }

            /* Header Styles */
            .header {
                background: white;
                padding: 1rem 2rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                position: sticky;
                top: 0;
                z-index: 100;
            }

            .logo {
                font-size: 1.8rem;
                font-weight: bold;
                color: #00BFFF;
            }

            .nav {
                display: flex;
                list-style: none;
                gap: 2rem;
            }

            .nav a {
                text-decoration: none;
                color: #333;
                font-weight: 500;
                transition: color 0.3s;
            }

            .nav a:hover {
                color: #00BFFF;
            }

            .auth-buttons {
                display: flex;
                gap: 1rem;
                align-items: center;
            }

            .login-btn {
                background: transparent;
                color: #00BFFF;
                padding: 0.5rem 1.5rem;
                border: 2px solid #00BFFF;
                border-radius: 25px;
                cursor: pointer;
                font-size: 0.9rem;
                font-weight: 500;
                transition: all 0.3s;
                text-decoration: none;
                display: inline-block;
            }

            .login-btn:hover {
                background: #00BFFF;
                color: white;
            }

            .signup-btn {
                background: #00BFFF;
                color: white;
                padding: 0.5rem 1.5rem;
                border: none;
                border-radius: 25px;
                cursor: pointer;
                font-size: 0.9rem;
                font-weight: 500;
                transition: background 0.3s;
                text-decoration: none;
                display: inline-block;
            }

            .signup-btn:hover {
                background: #0099CC;
            }

            /* Hero Section */
            .hero {
                background: linear-gradient(135deg, #00BFFF, #00A0E6);
                color: white;
                text-align: center;
                padding: 5rem 2rem;
            }

            .hero h1 {
                font-size: 3.5rem;
                font-weight: bold;
                margin-bottom: 1rem;
                letter-spacing: 1px;
            }

            .hero p {
                font-size: 1.3rem;
                opacity: 0.9;
                margin-bottom: 2rem;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }

            .hero-cta {
                display: flex;
                gap: 1rem;
                justify-content: center;
                flex-wrap: wrap;
            }

            .hero-btn {
                background: white;
                color: #00BFFF;
                padding: 1rem 2rem;
                border: none;
                border-radius: 30px;
                cursor: pointer;
                font-size: 1.1rem;
                font-weight: 600;
                transition: all 0.3s;
                text-decoration: none;
                display: inline-block;
            }

            .hero-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            }

            .hero-btn.secondary {
                background: transparent;
                color: white;
                border: 2px solid white;
            }

            .hero-btn.secondary:hover {
                background: white;
                color: #00BFFF;
            }

            /* Features Section */
            .features {
                padding: 4rem 2rem;
                background: #f8f9fa;
            }

            .features-container {
                max-width: 1200px;
                margin: 0 auto;
                text-align: center;
            }

            .features h2 {
                font-size: 2.5rem;
                margin-bottom: 1rem;
                color: #333;
            }

            .features-subtitle {
                font-size: 1.2rem;
                color: #666;
                margin-bottom: 3rem;
            }

            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
                margin-top: 3rem;
            }

            .feature-card {
                background: white;
                padding: 2rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s;
            }

            .feature-card:hover {
                transform: translateY(-5px);
            }

            .feature-icon {
                font-size: 3rem;
                margin-bottom: 1rem;
            }

            .feature-card h3 {
                font-size: 1.3rem;
                margin-bottom: 1rem;
                color: #333;
            }

            .feature-card p {
                color: #666;
                line-height: 1.6;
            }

            /* Main Content */
            .main-content {
                display: flex;
                align-items: center;
                padding: 4rem 2rem;
                max-width: 1200px;
                margin: 0 auto;
                gap: 3rem;
            }

            .content-text {
                flex: 1;
            }

            .content-text h2 {
                font-size: 2.2rem;
                margin-bottom: 1.5rem;
                color: #333;
            }

            .content-text p {
                font-size: 1.1rem;
                line-height: 1.8;
                color: #555;
                margin-bottom: 2rem;
            }

            .content-illustration {
                flex: 0 0 300px;
                height: 200px;
                background: linear-gradient(135deg, #8B5CF6, #A855F7);
                border-radius: 20px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 2rem;
                position: relative;
            }

            .form-elements {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .form-row {
                display: flex;
                align-items: center;
                gap: 0.8rem;
            }

            .form-checkbox {
                width: 16px;
                height: 16px;
                background: white;
                border-radius: 50%;
                flex-shrink: 0;
            }

            .form-line {
                height: 3px;
                background: white;
                border-radius: 2px;
                flex: 1;
            }

            .form-line.short {
                flex: 0.7;
            }

            .form-line.medium {
                flex: 0.8;
            }

            /* Review Section */
            .review-section {
                text-align: center;
                padding: 4rem 2rem;
                background: white;
            }

            .review-section h2 {
                font-size: 2.5rem;
                margin-bottom: 1rem;
                color: #333;
            }

            .review-subtitle {
                font-size: 1.2rem;
                color: #666;
                margin-bottom: 3rem;
            }

            .reviews {
                background: #f8f9fa;
                padding: 3rem 2rem;
                border-radius: 15px;
                max-width: 900px;
                margin: 0 auto;
            }

            .review {
                margin-bottom: 2rem;
                font-style: italic;
                color: #555;
                font-size: 1.1rem;
            }

            .review:last-child {
                margin-bottom: 0;
            }

            .review-author {
                font-weight: 600;
                color: #00BFFF;
            }

            /* Get Started Section */
            .get-started {
                background: linear-gradient(to bottom, #e3f2fd, #bbdefb);
                padding: 5rem 2rem;
                text-align: center;
            }

            .get-started h2 {
                font-size: 2.5rem;
                margin-bottom: 1rem;
                color: #333;
                font-weight: bold;
            }

            .get-started-subtitle {
                font-size: 1.2rem;
                color: #666;
                margin-bottom: 3rem;
            }

            .options {
                display: flex;
                justify-content: center;
                gap: 3rem;
                max-width: 900px;
                margin: 0 auto;
            }

            .option {
                background: white;
                padding: 2.5rem 2rem;
                border-radius: 20px;
                flex: 1;
                max-width: 350px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                border: 3px solid #00BFFF;
                transition: transform 0.3s;
            }

            .option:hover {
                transform: translateY(-5px);
            }

            .option h3 {
                font-size: 1.4rem;
                margin-bottom: 1rem;
                color: #333;
                font-weight: bold;
            }

            .option-icon {
                font-size: 4rem;
                margin-bottom: 1.5rem;
                color: #00BFFF;
            }

            .option p {
                color: #666;
                margin-bottom: 2rem;
                font-size: 1rem;
                line-height: 1.6;
            }

            .option-button {
                background: #00BFFF;
                color: white;
                padding: 1rem 2.5rem;
                border: none;
                border-radius: 30px;
                cursor: pointer;
                font-size: 1.1rem;
                font-weight: 600;
                transition: all 0.3s;
                text-decoration: none;
                display: inline-block;
            }

            .option-button:hover {
                background: #0099CC;
                transform: translateY(-2px);
            }

            /* Footer */
            .footer {
                background: #00BFFF;
                color: white;
                padding: 3rem 2rem 2rem;
            }

            .footer-content {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: start;
            }

            .footer-logo {
                font-size: 2rem;
                font-weight: bold;
                margin-bottom: 1rem;
            }

            .footer-description {
                max-width: 300px;
                opacity: 0.9;
                line-height: 1.6;
            }

            .footer-section h3 {
                margin-bottom: 1rem;
                font-size: 1.2rem;
            }

            .footer-links {
                list-style: none;
            }

            .footer-links li {
                margin-bottom: 0.5rem;
            }

            .footer-links a {
                color: white;
                text-decoration: none;
                opacity: 0.8;
                transition: opacity 0.3s;
            }

            .footer-links a:hover {
                opacity: 1;
            }

            .social-links {
                display: flex;
                gap: 1rem;
                margin-top: 1rem;
            }

            .social-icon {
                width: 35px;
                height: 35px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                text-decoration: none;
                transition: background 0.3s;
            }

            .social-icon:hover {
                background: rgba(255, 255, 255, 0.3);
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .header {
                    flex-direction: column;
                    gap: 1rem;
                    padding: 1rem;
                }

                .nav {
                    gap: 1rem;
                }

                .auth-buttons {
                    gap: 0.5rem;
                }

                .hero h1 {
                    font-size: 2.5rem;
                }

                .hero-cta {
                    flex-direction: column;
                    align-items: center;
                }

                .main-content {
                    flex-direction: column;
                    text-align: center;
                }

                .options {
                    flex-direction: column;
                    align-items: center;
                }

                .footer-content {
                    flex-direction: column;
                    gap: 2rem;
                    text-align: center;
                }

                .features-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </head>

    <body>
        <!-- Hero Section -->
        <section class="hero">
            <h1 class="text-light">Welcome to Formit</h1>
            <p>Create, distribute, and analyze surveys with ease. Reach your target audience quickly and affordably with our powerful survey platform.</p>
        </section>

        <!-- Features Section -->
        <section class="features" id="features">
            <div class="features-container">
                <h2>Why Choose Formit?</h2>
                <p class="features-subtitle">Everything you need to create professional surveys and gather valuable insights</p>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">🚀</div>
                        <h3>Quick & Easy</h3>
                        <p>Create professional surveys in minutes with our intuitive drag-and-drop builder. No technical skills required.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🎯</div>
                        <h3>Target Audience</h3>
                        <p>Reach the right people with our advanced targeting options and built-in respondent network.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Real-time Analytics</h3>
                        <p>Get instant insights with powerful analytics and beautiful visualizations of your survey results.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <section class="main-content" id="about">
            <div class="content-text">
                <h2>Powerful Survey Platform</h2>
                <p>Formit is a comprehensive platform that helps you create and distribute surveys easily while reaching your target audience quickly and affordably. Whether you're conducting research, gathering feedback, or collecting opinions, Formit makes the process seamless and efficient.</p>
                <p>Join thousands of researchers, businesses, and organizations who trust Formit for their survey needs.</p>
            </div>
            <div class="content-illustration">
                <div class="form-elements">
                    <div class="form-row">
                        <div class="form-checkbox"></div>
                        <div class="form-line"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-checkbox"></div>
                        <div class="form-line medium"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-checkbox"></div>
                        <div class="form-line short"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Review Section -->
        <section class="review-section">
            <h2>What Our Users Say</h2>
            <p class="review-subtitle">Join thousands of satisfied users who have transformed their research with Formit</p>
            <div class="reviews">
                <div class="review">
                    "Formit helped me finish my final project survey in just a few days! The interface is so intuitive and the response rate was amazing."<br>
                    — <span class="review-author">Dina, University Student</span>
                </div>
                <div class="review">
                    "A great way to monetize my spare time by answering surveys. The platform is user-friendly and payments are always on time."<br>
                    — <span class="review-author">Rizky, Survey Respondent</span>
                </div>
                <div class="review">
                    "I found high-quality respondents without breaking my budget. The targeting features are incredibly precise and effective."<br>
                    — <span class="review-author">Amanda, Market Researcher</span>
                </div>
            </div>
        </section>

        <!-- Get Started Section -->
        <section class="get-started">
            <h2>Ready to Get Started?</h2>
            <p class="get-started-subtitle">Choose how you want to begin your Formit journey</p>
            <div class="options">
                <div class="option">
                    <div class="option-icon">🔍</div>
                    <h3>BROWSE & PARTICIPATE</h3>
                    <p>Explore existing surveys from our community and earn rewards by sharing your opinions on topics that matter to you.</p>
                    <a href="{{ route('forms.index') }}" class="option-button">Start Browsing</a>
                </div>
                <div class="option">
                    <div class="option-icon">📝</div>
                    <h3>CREATE YOUR SURVEY</h3>
                    <p>Build professional surveys with our easy-to-use tools and reach your target audience in minutes, not days.</p>
                    <a href="{{ route('forms.create') }}" class="option-button">Create Survey</a>
                </div>
            </div>
        </section>

        @include('partials.footer')
    </body>

    </html>
</x-default-layout>