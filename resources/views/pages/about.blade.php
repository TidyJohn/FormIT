<x-default-layout>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>About Us - Formit</title>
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

            .nav a:hover,
            .nav a.active {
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

            /* Page Header */
            .page-header {
                background: linear-gradient(135deg, #00BFFF, #00A0E6);
                color: white;
                text-align: center;
                padding: 4rem 2rem 3rem;
            }

            .page-header h1 {
                font-size: 3rem;
                font-weight: bold;
                margin-bottom: 1rem;
            }

            .page-header p {
                font-size: 1.2rem;
                opacity: 0.9;
                max-width: 600px;
                margin: 0 auto;
            }

            /* About Content */
            .about-content {
                max-width: 1200px;
                margin: 0 auto;
                padding: 4rem 2rem;
            }

            .about-section {
                margin-bottom: 4rem;
            }

            .about-section h2 {
                font-size: 2.2rem;
                color: #333;
                margin-bottom: 1.5rem;
                text-align: center;
            }

            .about-section p {
                font-size: 1.1rem;
                line-height: 1.8;
                color: #555;
                margin-bottom: 1.5rem;
                text-align: center;
                max-width: 800px;
                margin-left: auto;
                margin-right: auto;
            }

            /* Mission Vision Values */
            .mvv-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
                margin-top: 3rem;
            }

            .mvv-card {
                background: white;
                padding: 2.5rem 2rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                text-align: center;
                border-top: 4px solid #00BFFF;
            }

            .mvv-card h3 {
                font-size: 1.5rem;
                color: #00BFFF;
                margin-bottom: 1rem;
            }

            .mvv-card p {
                color: #666;
                line-height: 1.6;
            }

            /* Stats Section */
            .stats-section {
                background: #f8f9fa;
                padding: 4rem 2rem;
                text-align: center;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 2rem;
                max-width: 800px;
                margin: 2rem auto 0;
            }

            .stat-item {
                background: white;
                padding: 2rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .stat-number {
                font-size: 2.5rem;
                font-weight: bold;
                color: #00BFFF;
                display: block;
            }

            .stat-label {
                font-size: 1rem;
                color: #666;
                margin-top: 0.5rem;
            }

            /* Team Section */
            .team-section {
                padding: 4rem 2rem;
                background: white;
            }

            .team-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 2rem;
                max-width: 1000px;
                margin: 3rem auto 0;
            }

            .team-member {
                text-align: center;
                background: #f8f9fa;
                padding: 2rem;
                border-radius: 15px;
                transition: transform 0.3s;
            }

            .team-member:hover {
                transform: translateY(-5px);
            }

            .member-avatar {
                width: 100px;
                height: 100px;
                background: linear-gradient(135deg, #00BFFF, #00A0E6);
                border-radius: 50%;
                margin: 0 auto 1rem;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
                color: white;
            }

            .member-name {
                font-size: 1.3rem;
                font-weight: bold;
                color: #333;
                margin-bottom: 0.5rem;
            }

            .member-role {
                color: #00BFFF;
                font-weight: 500;
                margin-bottom: 1rem;
            }

            .member-bio {
                color: #666;
                font-size: 0.9rem;
                line-height: 1.5;
            }

            /* Contact Section */
            .contact-section {
                background: linear-gradient(to bottom, #e3f2fd, #bbdefb);
                padding: 4rem 2rem;
                text-align: center;
            }

            .contact-info {
                max-width: 600px;
                margin: 2rem auto 0;
                background: white;
                padding: 2rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .contact-item {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 1rem;
                margin-bottom: 1rem;
                font-size: 1.1rem;
            }

            .contact-item:last-child {
                margin-bottom: 0;
            }

            .contact-icon {
                font-size: 1.5rem;
                color: #00BFFF;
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

                .page-header h1 {
                    font-size: 2.5rem;
                }

                .mvv-grid,
                .stats-grid,
                .team-grid {
                    grid-template-columns: 1fr;
                }

                .footer-content {
                    flex-direction: column;
                    gap: 2rem;
                    text-align: center;
                }
            }
        </style>
    </head>

    <body>

        <!-- Page Header -->
        <section class="page-header">
            <h1 class="text-light">About Formit</h1>
            <p>Empowering researchers, businesses, and individuals to gather meaningful insights through innovative survey solutions</p>
        </section>

        <!-- About Content -->
        <div class="about-content">
            <!-- Our Story -->
            <section class="about-section">
                <h2>Our Story</h2>
                <p>Founded in 2025, Formit was born from a simple observation: creating and distributing surveys shouldn't be complicated or expensive. Our founders, experienced researchers and tech entrepreneurs, recognized the need for a platform that could bridge the gap between survey creators and respondents efficiently.</p>
                <p>What started as a small project to help university students with their research has grown into a comprehensive platform serving thousands of users worldwide. Today, Formit continues to innovate, making survey research accessible to everyone from students working on their thesis to Fortune 500 companies conducting market research.</p>
            </section>

            <!-- Mission, Vision, Values -->
            <section class="about-section">
                <h2>Our Mission, Vision & Values</h2>
                <div class="mvv-grid">
                    <div class="mvv-card">
                        <h3>🎯 Mission</h3>
                        <p>To democratize survey research by providing an intuitive, affordable, and powerful platform that connects survey creators with their target audience seamlessly.</p>
                    </div>
                    <div class="mvv-card">
                        <h3>🔮 Vision</h3>
                        <p>To become the world's leading survey platform, enabling data-driven decisions for individuals, businesses, and organizations of all sizes.</p>
                    </div>
                    <div class="mvv-card">
                        <h3>💎 Values</h3>
                        <p>Innovation, accessibility, reliability, and user-centricity guide everything we do. We believe in the power of data to drive positive change.</p>
                    </div>
                </div>
            </section>
        </div>

        <!-- Stats Section -->
        <section class="stats-section">
            <h2>Formit by the Numbers</h2>
            <p>Our platform's growth reflects the trust our users place in us</p>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">50K+</span>
                    <div class="stat-label">Active Users</div>
                </div>
                <div class="stat-item">
                    <span class="stat-number">2M+</span>
                    <div class="stat-label">Surveys Created</div>
                </div>
                <div class="stat-item">
                    <span class="stat-number">25M+</span>
                    <div class="stat-label">Responses Collected</div>
                </div>
                <div class="stat-item">
                    <span class="stat-number">150+</span>
                    <div class="stat-label">Countries Reached</div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="team-section">
            <div class="about-content">
                <h2>Meet Our Team</h2>
                <p>The passionate individuals behind Formit's success</p>
                <div class="team-grid">
                    <div class="team-member">
                        <div class="member-avatar">A</div>
                        <div class="member-name">Antonio</div>
                        <div class="member-role">CEO & Co-Founder</div>
                        <div class="member-bio">Former researcher with 10+ years in data analytics. Passionate about making research accessible to everyone.</div>
                    </div>
                    <div class="team-member">
                        <div class="member-avatar">R</div>
                        <div class="member-name">Rendy</div>
                        <div class="member-role">CTO & Co-Founder</div>
                        <div class="member-bio">Tech veteran with expertise in scalable platforms. Leads our engineering team with innovation at heart.</div>
                    </div>
                    <div class="team-member">
                        <div class="member-avatar">AJ</div>
                        <div class="member-name">Arkan</div>
                        <div class="member-role">Head of Product</div>
                        <div class="member-bio">UX expert focused on creating intuitive experiences. Ensures Formit remains user-friendly and powerful.</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact-section">
            <h2>Get in Touch</h2>
            <p>Have questions or want to learn more? We'd love to hear from you!</p>
            <div class="contact-info">
                <div class="contact-item">
                    <span class="contact-icon">📧</span>
                    <span>hello@formit.com</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">📞</span>
                    <span>+1 (555) 123-4567</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">📍</span>
                    <span>123 Innovation Street, Tech City, TC 12345</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">🕒</span>
                    <span>Monday - Friday, 9:00 AM - 6:00 PM EST</span>
                </div>
            </div>
        </section>

        <!-- Footer -->
        @include('partials.footer')
    </body>

    </html>
</x-default-layout>