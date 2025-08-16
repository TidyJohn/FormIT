<x-default-layout>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact Us - Formit</title>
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
                padding: 3rem 2rem;
            }

            .page-header h1 {
                font-size: 2.5rem;
                font-weight: bold;
                margin-bottom: 1rem;
            }

            .page-header p {
                font-size: 1.2rem;
                opacity: 0.9;
                max-width: 600px;
                margin: 0 auto;
            }

            /* Contact Section */
            .contact-section {
                padding: 4rem 2rem;
                max-width: 1200px;
                margin: 0 auto;
            }

            .contact-container {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 4rem;
                align-items: start;
            }

            /* Contact Info */
            .contact-info h2 {
                font-size: 2rem;
                margin-bottom: 1.5rem;
                color: #333;
            }

            .contact-info p {
                font-size: 1.1rem;
                color: #666;
                margin-bottom: 2rem;
                line-height: 1.8;
            }

            .contact-details {
                display: flex;
                flex-direction: column;
                gap: 1.5rem;
            }

            .contact-item {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 1rem;
                background: #f8f9fa;
                border-radius: 10px;
                transition: transform 0.3s;
            }

            .contact-item:hover {
                transform: translateY(-2px);
            }

            .contact-icon {
                font-size: 1.5rem;
                color: #00BFFF;
                width: 40px;
                text-align: center;
            }

            .contact-text h3 {
                font-size: 1.1rem;
                margin-bottom: 0.5rem;
                color: #333;
            }

            .contact-text p {
                color: #666;
                margin: 0;
                font-size: 1rem;
            }

            /* Contact Form */
            .contact-form {
                background: white;
                padding: 2rem;
                border-radius: 15px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            }

            .contact-form h2 {
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
                color: #333;
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-group label {
                display: block;
                margin-bottom: 0.5rem;
                color: #333;
                font-weight: 500;
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                width: 100%;
                padding: 0.8rem;
                border: 2px solid #e1e5e9;
                border-radius: 8px;
                font-size: 1rem;
                transition: border-color 0.3s;
            }

            .form-group input:focus,
            .form-group textarea:focus,
            .form-group select:focus {
                outline: none;
                border-color: #00BFFF;
            }

            .form-group textarea {
                resize: vertical;
                min-height: 120px;
            }

            .form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1rem;
            }

            .submit-btn {
                background: #00BFFF;
                color: white;
                padding: 1rem 2rem;
                border: none;
                border-radius: 30px;
                cursor: pointer;
                font-size: 1.1rem;
                font-weight: 600;
                transition: all 0.3s;
                width: 100%;
            }

            .submit-btn:hover {
                background: #0099CC;
                transform: translateY(-2px);
            }

            /* Office Hours */
            .office-hours {
                background: #f8f9fa;
                padding: 3rem 2rem;
                text-align: center;
            }

            .office-hours h2 {
                font-size: 2rem;
                margin-bottom: 1rem;
                color: #333;
            }

            .office-hours p {
                font-size: 1.1rem;
                color: #666;
                margin-bottom: 2rem;
            }

            .hours-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 2rem;
                max-width: 800px;
                margin: 0 auto;
            }

            .hours-card {
                background: white;
                padding: 2rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .hours-card h3 {
                font-size: 1.3rem;
                margin-bottom: 1rem;
                color: #00BFFF;
            }

            .hours-card p {
                color: #666;
                margin-bottom: 0.5rem;
            }

            /* FAQ Section */
            .faq-section {
                padding: 4rem 2rem;
                max-width: 800px;
                margin: 0 auto;
            }

            .faq-section h2 {
                font-size: 2rem;
                text-align: center;
                margin-bottom: 2rem;
                color: #333;
            }

            .faq-item {
                background: white;
                margin-bottom: 1rem;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                overflow: hidden;
            }

            .faq-question {
                background: #f8f9fa;
                padding: 1.5rem;
                cursor: pointer;
                font-weight: 600;
                color: #333;
                transition: background 0.3s;
            }

            .faq-question:hover {
                background: #e9ecef;
            }

            .faq-answer {
                padding: 1.5rem;
                color: #666;
                line-height: 1.6;
                border-top: 1px solid #e1e5e9;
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
                    font-size: 2rem;
                }

                .contact-container {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                }

                .form-row {
                    grid-template-columns: 1fr;
                }

                .hours-grid {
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
            <h1 class="text-light">Contact Us</h1>
            <p>Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </section>

        <!-- Contact Section -->
        <section class="contact-section">
            <div class="contact-container">
                <!-- Contact Information -->
                <div class="contact-info">
                    <h2>Get in Touch</h2>
                    <p>Whether you have questions about our platform, need technical support, or want to explore partnership
                        opportunities, our team is here to help.</p>

                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">📧</div>
                            <div class="contact-text">
                                <h3>Email Us</h3>
                                <p>support@formit.com</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">📞</div>
                            <div class="contact-text">
                                <h3>Call Us</h3>
                                <p>+1 (555) 123-4567</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div class="contact-text">
                                <h3>Visit Us</h3>
                                <p>123 Survey Street<br>Research City, RC 12345</p>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">💬</div>
                            <div class="contact-text">
                                <h3>Live Chat</h3>
                                <p>Available 24/7 on our website</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form">
                    <h2>Send us a Message</h2>
                    <form action="#" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="firstName" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="lastName" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="support">Technical Support</option>
                                <option value="billing">Billing Question</option>
                                <option value="partnership">Partnership</option>
                                <option value="feedback">Feedback</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" placeholder="Tell us how we can help you..."
                                required></textarea>
                        </div>

                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Office Hours -->
        <section class="office-hours">
            <h2>Office Hours</h2>
            <p>Our support team is available during the following hours</p>
            <div class="hours-grid">
                <div class="hours-card">
                    <h3>Customer Support</h3>
                    <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM EST</p>
                    <p><strong>Saturday:</strong> 10:00 AM - 4:00 PM EST</p>
                    <p><strong>Sunday:</strong> Closed</p>
                </div>
                <div class="hours-card">
                    <h3>Technical Support</h3>
                    <p><strong>Monday - Friday:</strong> 8:00 AM - 8:00 PM EST</p>
                    <p><strong>Weekend:</strong> 10:00 AM - 6:00 PM EST</p>
                    <p><strong>Emergency:</strong> 24/7 Available</p>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="faq-section">
            <h2>Frequently Asked Questions</h2>

            <div class="faq-item">
                <div class="faq-question">How quickly do you respond to inquiries?</div>
                <div class="faq-answer">We typically respond to all inquiries within 24 hours during business days. For
                    urgent technical issues, our response time is usually within 2-4 hours.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Do you offer phone support?</div>
                <div class="faq-answer">Yes! Phone support is available for all paid plan users during our business hours.
                    Free users can access our comprehensive help center and email support.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Can I schedule a demo or consultation?</div>
                <div class="faq-answer">We offer personalized demos and consultations for teams and organizations. Contact
                    us to schedule a session that works for your schedule.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">What information should I include in my support request?</div>
                <div class="faq-answer">Please include your account email, a detailed description of the issue, any error
                    messages you're seeing, and steps you've already tried. Screenshots are also very helpful!</div>
            </div>
        </section>

        <!-- Footer -->
        @include('partials.footer')

        <script>
            // Simple form validation and submission
            document.querySelector('form').addEventListener('submit', function(e) {
                e.preventDefault();

                // Get form data
                const formData = new FormData(this);
                const data = Object.fromEntries(formData);

                // Simple validation
                if (!data.firstName || !data.lastName || !data.email || !data.subject || !data.message) {
                    alert('Please fill in all required fields.');
                    return;
                }

                // Simulate form submission
                alert('Thank you for your message! We\'ll get back to you within 24 hours.');
                this.reset();
            });

            // FAQ toggle functionality
            document.querySelectorAll('.faq-question').forEach(question => {
                question.addEventListener('click', function() {
                    const answer = this.nextElementSibling;
                    const isVisible = answer.style.display === 'block';

                    // Hide all answers
                    document.querySelectorAll('.faq-answer').forEach(ans => {
                        ans.style.display = 'none';
                    });

                    // Show clicked answer if it wasn't visible
                    if (!isVisible) {
                        answer.style.display = 'block';
                    }
                });
            });
        </script>
    </body>

    </html>
</x-default-layout>