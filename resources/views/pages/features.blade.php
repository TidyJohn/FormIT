<x-default-layout>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Features - Formit</title>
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

            /* Hero Section */
            .features-hero {
                background: linear-gradient(135deg, #00BFFF, #00A0E6);
                color: white;
                text-align: center;
                padding: 4rem 2rem;
            }

            .features-hero h1 {
                font-size: 3rem;
                font-weight: bold;
                margin-bottom: 1rem;
            }

            .features-hero p {
                font-size: 1.2rem;
                opacity: 0.9;
                max-width: 600px;
                margin: 0 auto;
            }

            /* Features Grid */
            .features-section {
                padding: 4rem 2rem;
                background: #f8f9fa;
            }

            .features-container {
                max-width: 1200px;
                margin: 0 auto;
            }

            .section-title {
                text-align: center;
                font-size: 2.5rem;
                margin-bottom: 1rem;
                color: #333;
            }

            .section-subtitle {
                text-align: center;
                font-size: 1.2rem;
                color: #666;
                margin-bottom: 3rem;
            }

            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
                gap: 2rem;
                margin-bottom: 4rem;
            }

            .feature-card {
                background: white;
                padding: 2.5rem;
                border-radius: 15px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s;
                border-left: 4px solid #00BFFF;
                position: relative;
            }

            .feature-card:hover {
                transform: translateY(-5px);
            }

            .feature-header {
                display: flex;
                align-items: center;
                margin-bottom: 1.5rem;
            }

            .feature-icon {
                font-size: 2.5rem;
                margin-right: 1rem;
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, #00BFFF, #00A0E6);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .feature-card h3 {
                font-size: 1.4rem;
                color: #333;
                font-weight: 600;
            }

            .feature-card p {
                color: #666;
                line-height: 1.7;
                margin-bottom: 1rem;
            }

            .feature-list {
                list-style: none;
                padding: 0;
            }

            .feature-list li {
                color: #555;
                margin-bottom: 0.5rem;
                padding-left: 1.5rem;
                position: relative;
            }

            .feature-list li:before {
                content: "✓";
                color: #00BFFF;
                font-weight: bold;
                position: absolute;
                left: 0;
            }

            /* Interactive Demo Buttons */
            .demo-btn {
                background: #00BFFF;
                color: white;
                border: none;
                padding: 0.7rem 1.5rem;
                border-radius: 25px;
                cursor: pointer;
                font-size: 0.9rem;
                font-weight: 500;
                margin-top: 1rem;
                transition: all 0.3s;
            }

            .demo-btn:hover {
                background: #0099CC;
                transform: translateY(-2px);
            }

            /* Modal Styles */
            .modal {
                display: none;
                position: fixed;
                z-index: 1000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
            }

            .modal-content {
                background-color: white;
                margin: 5% auto;
                padding: 2rem;
                border-radius: 15px;
                width: 90%;
                max-width: 800px;
                max-height: 80vh;
                overflow-y: auto;
                position: relative;
            }

            .close {
                color: #aaa;
                float: right;
                font-size: 28px;
                font-weight: bold;
                cursor: pointer;
                position: absolute;
                right: 1rem;
                top: 1rem;
            }

            .close:hover {
                color: #000;
            }

            /* Survey Builder Demo */
            .survey-builder {
                border: 2px dashed #ddd;
                min-height: 300px;
                padding: 2rem;
                border-radius: 10px;
                margin: 1rem 0;
            }

            .question-types {
                display: flex;
                gap: 1rem;
                margin-bottom: 2rem;
                flex-wrap: wrap;
            }

            .question-type {
                background: #f0f8ff;
                padding: 0.5rem 1rem;
                border-radius: 20px;
                cursor: grab;
                border: 1px solid #00BFFF;
                font-size: 0.9rem;
            }

            .question-type:hover {
                background: #00BFFF;
                color: white;
            }

            .survey-question {
                background: white;
                border: 1px solid #ddd;
                padding: 1rem;
                margin: 1rem 0;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            }

            /* Analytics Demo */
            .analytics-demo {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 2rem;
                margin: 2rem 0;
            }

            .chart-container {
                background: #f8f9fa;
                padding: 1.5rem;
                border-radius: 10px;
                text-align: center;
            }

            .chart {
                width: 100%;
                height: 200px;
                background: linear-gradient(45deg, #00BFFF, #00A0E6);
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 2rem;
                margin: 1rem 0;
            }

            .metric {
                font-size: 2rem;
                font-weight: bold;
                color: #00BFFF;
                margin: 0.5rem 0;
            }

            /* Question Logic Demo */
            .logic-demo {
                background: #f8f9fa;
                padding: 2rem;
                border-radius: 10px;
                margin: 1rem 0;
            }

            .logic-question {
                margin: 1rem 0;
                padding: 1rem;
                background: white;
                border-radius: 8px;
            }

            .logic-options {
                margin: 1rem 0;
            }

            .logic-options input {
                margin-right: 0.5rem;
            }

            .conditional-question {
                display: none;
                background: #e8f4fd;
                padding: 1rem;
                margin: 1rem 0;
                border-radius: 8px;
                border-left: 4px solid #00BFFF;
            }

            /* Sharing Demo */
            .sharing-options {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
                margin: 2rem 0;
            }

            .sharing-option {
                background: #f8f9fa;
                padding: 1.5rem;
                border-radius: 10px;
                text-align: center;
                cursor: pointer;
                transition: all 0.3s;
                border: 2px solid transparent;
            }

            .sharing-option:hover {
                background: #00BFFF;
                color: white;
                border-color: #0099CC;
            }

            .sharing-option .icon {
                font-size: 2rem;
                margin-bottom: 0.5rem;
            }

            /* Team Collaboration Demo */
            .team-demo {
                background: #f8f9fa;
                padding: 2rem;
                border-radius: 10px;
                margin: 1rem 0;
            }

            .team-members {
                display: flex;
                gap: 1rem;
                margin: 1rem 0;
                flex-wrap: wrap;
            }

            .team-member {
                background: white;
                padding: 1rem;
                border-radius: 8px;
                text-align: center;
                min-width: 120px;
            }

            .avatar {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                background: linear-gradient(45deg, #00BFFF, #00A0E6);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: bold;
                margin: 0 auto 0.5rem;
            }

            .permission-controls {
                margin: 1rem 0;
            }

            .permission-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.5rem;
                margin: 0.5rem 0;
                background: white;
                border-radius: 5px;
            }

            /* Security Demo */
            .security-demo {
                background: #f8f9fa;
                padding: 2rem;
                border-radius: 10px;
                margin: 1rem 0;
            }

            .security-features {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
                margin: 1rem 0;
            }

            .security-feature {
                background: white;
                padding: 1rem;
                border-radius: 8px;
                text-align: center;
            }

            .security-status {
                color: #28a745;
                font-weight: bold;
                margin-top: 0.5rem;
            }

            /* Detailed Features */
            .detailed-features {
                padding: 4rem 2rem;
                background: white;
            }

            .detailed-container {
                max-width: 1200px;
                margin: 0 auto;
            }

            .feature-detail {
                display: flex;
                align-items: center;
                margin-bottom: 4rem;
                gap: 3rem;
            }

            .feature-detail:nth-child(even) {
                flex-direction: row-reverse;
            }

            .feature-content {
                flex: 1;
            }

            .feature-content h3 {
                font-size: 2rem;
                margin-bottom: 1rem;
                color: #333;
            }

            .feature-content p {
                font-size: 1.1rem;
                color: #666;
                line-height: 1.7;
                margin-bottom: 1.5rem;
            }

            .feature-visual {
                flex: 0 0 400px;
                height: 250px;
                background: linear-gradient(135deg, #8B5CF6, #A855F7);
                border-radius: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 3rem;
            }

            /* CTA Section */
            .cta-section {
                background: linear-gradient(135deg, #00BFFF, #00A0E6);
                color: white;
                text-align: center;
                padding: 4rem 2rem;
            }

            .cta-section h2 {
                font-size: 2.5rem;
                margin-bottom: 1rem;
            }

            .cta-section p {
                font-size: 1.2rem;
                margin-bottom: 2rem;
                opacity: 0.9;
            }

            .cta-button {
                background: white;
                color: #00BFFF;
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

            .cta-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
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

                .features-hero h1 {
                    font-size: 2.2rem;
                }

                .features-grid {
                    grid-template-columns: 1fr;
                }

                .feature-detail {
                    flex-direction: column !important;
                    text-align: center;
                }

                .feature-visual {
                    flex: none;
                    width: 100%;
                    max-width: 400px;
                }

                .footer-content {
                    flex-direction: column;
                    gap: 2rem;
                    text-align: center;
                }

                .modal-content {
                    margin: 10% auto;
                    width: 95%;
                }

                .question-types {
                    justify-content: center;
                }

                .analytics-demo {
                    grid-template-columns: 1fr;
                }

                .sharing-options {
                    grid-template-columns: 1fr;
                }

                .team-members {
                    justify-content: center;
                }
            }
        </style>
    </head>

    <body>

        <!-- Features Hero -->
        <section class="features-hero">
            <h1 class="text-light">Powerful Survey Features</h1>
            <p>Discover all the tools and capabilities that make Formit the perfect platform for creating, distributing, and
                analyzing surveys</p>
        </section>

        <!-- Core Features -->
        <section class="features-section">
            <div class="features-container">
                <h2 class="section-title">Core Features</h2>
                <p class="section-subtitle">Everything you need to create professional surveys and gather valuable insights
                </p>

                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-header">
                            <div class="feature-icon">🚀</div>
                            <h3>Quick Survey Builder</h3>
                        </div>
                        <p>Create professional surveys in minutes with our intuitive drag-and-drop interface. No coding or
                            design skills required.</p>
                        <ul class="feature-list">
                            <li>Drag-and-drop question builder</li>
                            <li>15+ question types available</li>
                            <li>Pre-built survey templates</li>
                            <li>Custom branding options</li>
                            <li>Mobile-responsive design</li>
                        </ul>
                        <button class="demo-btn" onclick="openModal('surveyBuilderModal')">Try Survey Builder</button>
                    </div>

                    <div class="feature-card">
                        <div class="feature-header">
                            <div class="feature-icon">🎯</div>
                            <h3>Advanced Targeting</h3>
                        </div>
                        <p>Reach the right audience with precision targeting and our built-in respondent network of verified
                            users.</p>
                        <ul class="feature-list">
                            <li>Demographic targeting</li>
                            <li>Geographic filtering</li>
                            <li>Behavioral segmentation</li>
                            <li>Custom screening questions</li>
                            <li>Quality control measures</li>
                        </ul>
                        <button class="demo-btn" onclick="openModal('targetingModal')">See Targeting Options</button>
                    </div>

                    <div class="feature-card">
                        <div class="feature-header">
                            <div class="feature-icon">📊</div>
                            <h3>Real-time Analytics</h3>
                        </div>
                        <p>Get instant insights with powerful analytics, beautiful visualizations, and comprehensive
                            reporting tools.</p>
                        <ul class="feature-list">
                            <li>Live response tracking</li>
                            <li>Interactive charts & graphs</li>
                            <li>Statistical analysis tools</li>
                            <li>Export to multiple formats</li>
                            <li>Custom dashboard creation</li>
                        </ul>
                        <button class="demo-btn" onclick="openModal('analyticsModal')">View Analytics Demo</button>
                    </div>

                    <div class="feature-card">
                        <div class="feature-header">
                            <div class="feature-icon">🔒</div>
                            <h3>Security & Privacy</h3>
                        </div>
                        <p>Enterprise-grade security ensures your data and respondent information remain protected and
                            compliant.</p>
                        <ul class="feature-list">
                            <li>SSL encryption</li>
                            <li>GDPR compliance</li>
                            <li>Anonymous responses</li>
                            <li>Data backup & recovery</li>
                            <li>Access control management</li>
                        </ul>
                        <button class="demo-btn" onclick="openModal('securityModal')">Security Dashboard</button>
                    </div>

                    <div class="feature-card">
                        <div class="feature-header">
                            <div class="feature-icon">🤝</div>
                            <h3>Team Collaboration</h3>
                        </div>
                        <p>Work together seamlessly with team members, share surveys, and collaborate on analysis and
                            insights.</p>
                        <ul class="feature-list">
                            <li>Multi-user access</li>
                            <li>Role-based permissions</li>
                            <li>Shared survey libraries</li>
                            <li>Comment & feedback system</li>
                            <li>Version control</li>
                        </ul>
                        <button class="demo-btn" onclick="openModal('collaborationModal')">Team Management</button>
                    </div>

                    <div class="feature-card">
                        <div class="feature-header">
                            <div class="feature-icon">🔗</div>
                            <h3>Integration & API</h3>
                        </div>
                        <p>Connect Formit with your existing tools and workflows through our comprehensive API and
                            integrations.</p>
                        <ul class="feature-list">
                            <li>REST API access</li>
                            <li>Webhook notifications</li>
                            <li>CRM integrations</li>
                            <li>Email platform sync</li>
                            <li>Third-party app connections</li>
                        </ul>
                        <button class="demo-btn" onclick="openModal('integrationModal')">API Documentation</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Detailed Features -->
        <section class="detailed-features">
            <div class="detailed-container">
                <div class="feature-detail">
                    <div class="feature-content">
                        <h3>Smart Question Logic</h3>
                        <p>Create dynamic surveys that adapt based on respondent answers. Use skip logic, branching, and
                            piping to create personalized survey experiences that increase completion rates and gather more
                            relevant data.</p>
                        <p>Our intelligent question flow ensures respondents only see relevant questions, making surveys
                            shorter and more engaging while maintaining data quality.</p>
                        <button class="demo-btn" onclick="openModal('logicModal')">Try Question Logic</button>
                    </div>
                    <div class="feature-visual">
                        🧠
                    </div>
                </div>

                <div class="feature-detail">
                    <div class="feature-content">
                        <h3>Multi-Channel Distribution</h3>
                        <p>Share your surveys across multiple channels with ease. Generate shareable links, embed surveys on
                            websites, send via email, or use QR codes for offline distribution.</p>
                        <p>Track performance across different channels and optimize your distribution strategy based on
                            response rates and completion data.</p>
                        <button class="demo-btn" onclick="openModal('distributionModal')">Sharing Options</button>
                    </div>
                    <div class="feature-visual">
                        📡
                    </div>
                </div>

                <div class="feature-detail">
                    <div class="feature-content">
                        <h3>Advanced Analytics Dashboard</h3>
                        <p>Transform raw survey data into actionable insights with our comprehensive analytics suite. Create
                            custom reports, perform cross-tabulation analysis, and identify trends and patterns in your
                            data.</p>
                        <p>Export results in multiple formats including PDF, Excel, and PowerPoint for easy sharing with
                            stakeholders.</p>
                        <button class="demo-btn" onclick="startAnalyticsDemo()">Live Analytics Demo</button>
                    </div>
                    <div class="feature-visual">
                        📈
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <h2 class="text-light">Ready to Experience These Features?</h2>
            <p>Start creating professional surveys today with our comprehensive feature set</p>
            <a href="#signup" class="cta-button">Start Free Trial</a>
        </section>

        <!--Footer-->
        @include('partials.footer')
        <!-- Modals -->

        <!-- Survey Builder Modal -->
        <div id="surveyBuilderModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('surveyBuilderModal')">&times;</span>
                <h2>Interactive Survey Builder</h2>
                <p>Drag question types from the palette below to build your survey:</p>

                <div class="question-types">
                    <div class="question-type" draggable="true" data-type="multiple-choice">📋 Multiple Choice</div>
                    <div class="question-type" draggable="true" data-type="text">📝 Text Input</div>
                    <div class="question-type" draggable="true" data-type="rating">⭐ Rating Scale</div>
                    <div class="question-type" draggable="true" data-type="yes-no">✅ Yes/No</div>
                    <div class="question-type" draggable="true" data-type="dropdown">📋 Dropdown</div>
                </div>

                <div class="survey-builder" id="surveyBuilder">
                    <p style="text-align: center; color: #666; font-style: italic;">Drop question types here to build your
                        survey</p>
                </div>

                <button class="demo-btn" onclick="clearSurvey()">Clear Survey</button>
                <button class="demo-btn" onclick="previewSurvey()">Preview Survey</button>
            </div>
        </div>

        <!-- Analytics Modal -->
        <div id="analyticsModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('analyticsModal')">&times;</span>
                <h2>Real-time Analytics Dashboard</h2>
                <p>Live survey response data and insights:</p>

                <div class="analytics-demo">
                    <div class="chart-container">
                        <h4>Total Responses</h4>
                        <div class="metric" id="totalResponses">1,247</div>
                        <p>↑ 23% from last week</p>
                    </div>
                    <div class="chart-container">
                        <h4>Completion Rate</h4>
                        <div class="metric" id="completionRate">87%</div>
                        <p>↑ 5% improvement</p>
                    </div>
                    <div class="chart-container">
                        <h4>Response Chart</h4>
                        <div class="chart">📊</div>
                    </div>
                    <div class="chart-container">
                        <h4>Geographic Data</h4>
                        <div class="chart">🗺️</div>
                    </div>
                </div>

                <button class="demo-btn" onclick="refreshAnalytics()">Refresh Data</button>
                <button class="demo-btn" onclick="exportData()">Export Report</button>
            </div>
        </div>

        <!-- Question Logic Modal -->
        <div id="logicModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('logicModal')">&times;</span>
                <h2>Smart Question Logic Demo</h2>
                <p>See how questions adapt based on responses:</p>

                <div class="logic-demo">
                    <div class="logic-question">
                        <h4>1. How satisfied are you with our service?</h4>
                        <div class="logic-options">
                            <label><input type="radio" name="satisfaction" value="very-satisfied"
                                    onchange="handleLogicChange(this)"> Very Satisfied</label><br>
                            <label><input type="radio" name="satisfaction" value="satisfied"
                                    onchange="handleLogicChange(this)"> Satisfied</label><br>
                            <label><input type="radio" name="satisfaction" value="neutral"
                                    onchange="handleLogicChange(this)"> Neutral</label><br>
                            <label><input type="radio" name="satisfaction" value="dissatisfied"
                                    onchange="handleLogicChange(this)"> Dissatisfied</label><br>
                            <label><input type="radio" name="satisfaction" value="very-dissatisfied"
                                    onchange="handleLogicChange(this)"> Very Dissatisfied</label>
                        </div>
                    </div>

                    <div id="followUpPositive" class="conditional-question">
                        <h4>2. What did you like most about our service?</h4>
                        <textarea placeholder="Please share your positive experience..."
                            style="width: 100%; padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd;"></textarea>
                    </div>

                    <div id="followUpNegative" class="conditional-question">
                        <h4>2. How can we improve our service?</h4>
                        <textarea placeholder="Please tell us what went wrong..."
                            style="width: 100%; padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd;"></textarea>
                    </div>

                    <div id="followUpNeutral" class="conditional-question">
                        <h4>2. What would make you more satisfied with our service?</h4>
                        <textarea placeholder="Please share your suggestions..."
                            style="width: 100%; padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd;"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Distribution Modal -->
        <div id="distributionModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('distributionModal')">&times;</span>
                <h2>Multi-Channel Distribution</h2>
                <p>Choose how to share your survey:</p>

                <div class="sharing-options">
                    <div class="sharing-option" onclick="generateLink()">
                        <div class="icon">🔗</div>
                        <h4>Direct Link</h4>
                        <p>Generate shareable URL</p>
                    </div>
                    <div class="sharing-option" onclick="generateEmbed()">
                        <div class="icon">💻</div>
                        <h4>Website Embed</h4>
                        <p>Embed code for websites</p>
                    </div>
                    <div class="sharing-option" onclick="generateEmail()">
                        <div class="icon">📧</div>
                        <h4>Email Campaign</h4>
                        <p>Send via email</p>
                    </div>
                    <div class="sharing-option" onclick="generateQR()">
                        <div class="icon">📱</div>
                        <h4>QR Code</h4>
                        <p>For offline distribution</p>
                    </div>
                    <div class="sharing-option" onclick="generateSocial()">
                        <div class="icon">📢</div>
                        <h4>Social Media</h4>
                        <p>Share on social platforms</p>
                    </div>
                </div>

                <div id="shareResult"
                    style="margin-top: 2rem; padding: 1rem; background: #f8f9fa; border-radius: 8px; display: none;">
                    <h4>Generated Share Content:</h4>
                    <p id="shareContent"></p>
                    <button class="demo-btn" onclick="copyToClipboard()">Copy to Clipboard</button>
                </div>
            </div>
        </div>

        <!-- Team Collaboration Modal -->
        <div id="collaborationModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('collaborationModal')">&times;</span>
                <h2>Team Collaboration</h2>
                <p>Manage team members and permissions:</p>

                <div class="team-demo">
                    <h4>Team Members</h4>
                    <div class="team-members">
                        <div class="team-member">
                            <div class="avatar">JD</div>
                            <div>John Doe</div>
                            <small>Admin</small>
                        </div>
                        <div class="team-member">
                            <div class="avatar">SM</div>
                            <div>Sarah Miller</div>
                            <small>Editor</small>
                        </div>
                        <div class="team-member">
                            <div class="avatar">MJ</div>
                            <div>Mike Johnson</div>
                            <small>Viewer</small>
                        </div>
                    </div>

                    <h4>Permission Settings</h4>
                    <div class="permission-controls">
                        <div class="permission-item">
                            <span>Create Surveys</span>
                            <input type="checkbox" checked>
                        </div>
                        <div class="permission-item">
                            <span>Edit Surveys</span>
                            <input type="checkbox" checked>
                        </div>
                        <div class="permission-item">
                            <span>View Analytics</span>
                            <input type="checkbox" checked>
                        </div>
                        <div class="permission-item">
                            <span>Export Data</span>
                            <input type="checkbox">
                        </div>
                        <div class="permission-item">
                            <span>Manage Team</span>
                            <input type="checkbox">
                        </div>
                    </div>

                    <button class="demo-btn" onclick="inviteTeamMember()">Invite Team Member</button>
                </div>
            </div>
        </div>

        <!-- Security Modal -->
        <div id="securityModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('securityModal')">&times;</span>
                <h2>Security & Privacy Dashboard</h2>
                <p>Your data protection status:</p>

                <div class="security-demo">
                    <div class="security-features">
                        <div class="security-feature">
                            <h4>🔒 SSL Encryption</h4>
                            <div class="security-status">✅ Active</div>
                        </div>
                        <div class="security-feature">
                            <h4>🛡️ GDPR Compliance</h4>
                            <div class="security-status">✅ Compliant</div>
                        </div>
                        <div class="security-feature">
                            <h4>🔐 Data Backup</h4>
                            <div class="security-status">✅ Daily</div>
                        </div>
                        <div class="security-feature">
                            <h4>👤 Anonymous Mode</h4>
                            <div class="security-status">✅ Enabled</div>
                        </div>
                    </div>

                    <h4>Recent Security Events</h4>
                    <div style="background: white; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
                        <p>✅ Security scan completed - No issues found</p>
                        <small>2 hours ago</small>
                    </div>
                    <div style="background: white; padding: 1rem; border-radius: 8px; margin: 1rem 0;">
                        <p>🔄 Data backup completed successfully</p>
                        <small>6 hours ago</small>
                    </div>

                    <button class="demo-btn" onclick="runSecurityScan()">Run Security Scan</button>
                </div>
            </div>
        </div>

        <!-- Targeting Modal -->
        <div id="targetingModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('targetingModal')">&times;</span>
                <h2>Advanced Targeting Options</h2>
                <p>Define your target audience:</p>

                <div style="background: #f8f9fa; padding: 2rem; border-radius: 10px; margin: 1rem 0;">
                    <h4>Demographics</h4>
                    <div style="margin: 1rem 0;">
                        <label>Age Range:</label>
                        <select style="margin-left: 1rem; padding: 0.5rem;">
                            <option>18-24</option>
                            <option>25-34</option>
                            <option>35-44</option>
                            <option>45-54</option>
                            <option>55+</option>
                        </select>
                    </div>
                    <div style="margin: 1rem 0;">
                        <label>Gender:</label>
                        <select style="margin-left: 1rem; padding: 0.5rem;">
                            <option>All</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Non-binary</option>
                        </select>
                    </div>

                    <h4>Geographic</h4>
                    <div style="margin: 1rem 0;">
                        <label>Country:</label>
                        <select style="margin-left: 1rem; padding: 0.5rem;">
                            <option>United States</option>
                            <option>Canada</option>
                            <option>United Kingdom</option>
                            <option>Australia</option>
                        </select>
                    </div>

                    <h4>Behavioral</h4>
                    <div style="margin: 1rem 0;">
                        <label><input type="checkbox"> Online shoppers</label><br>
                        <label><input type="checkbox"> Mobile users</label><br>
                        <label><input type="checkbox"> Social media active</label><br>
                        <label><input type="checkbox"> Business decision makers</label>
                    </div>

                    <button class="demo-btn" onclick="estimateAudience()">Estimate Audience Size</button>
                    <div id="audienceEstimate" style="margin-top: 1rem; font-weight: bold; color: #00BFFF;"></div>
                </div>
            </div>
        </div>

        <!-- Integration Modal -->
        <div id="integrationModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal('integrationModal')">&times;</span>
                <h2>Integrations & API</h2>
                <p>Connect Formit with your favorite tools:</p>

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 2rem 0;">
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; text-align: center;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">📧</div>
                        <h4>Mailchimp</h4>
                        <p>Sync survey responses</p>
                        <button class="demo-btn" style="margin-top: 1rem;">Connect</button>
                    </div>
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; text-align: center;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">📊</div>
                        <h4>Google Sheets</h4>
                        <p>Export data automatically</p>
                        <button class="demo-btn" style="margin-top: 1rem;">Connect</button>
                    </div>
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; text-align: center;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">💼</div>
                        <h4>Salesforce</h4>
                        <p>CRM integration</p>
                        <button class="demo-btn" style="margin-top: 1rem;">Connect</button>
                    </div>
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 10px; text-align: center;">
                        <div style="font-size: 2rem; margin-bottom: 0.5rem;">💬</div>
                        <h4>Slack</h4>
                        <p>Response notifications</p>
                        <button class="demo-btn" style="margin-top: 1rem;">Connect</button>
                    </div>
                </div>

                <h4>API Documentation</h4>
                <div
                    style="background: #f8f9fa; padding: 1rem; border-radius: 8px; font-family: monospace; margin: 1rem 0;">
                    <p><strong>GET</strong> /api/surveys</p>
                    <p><strong>POST</strong> /api/surveys</p>
                    <p><strong>GET</strong> /api/responses/{survey_id}</p>
                    <p><strong>POST</strong> /api/webhooks</p>
                </div>

                <button class="demo-btn" onclick="generateAPIKey()">Generate API Key</button>
            </div>
        </div>

        <script>
            // Modal functions
            function openModal(modalId) {
                document.getElementById(modalId).style.display = 'block';
            }

            function closeModal(modalId) {
                document.getElementById(modalId).style.display = 'none';
            }

            // Close modal when clicking outside
            window.onclick = function(event) {
                if (event.target.classList.contains('modal')) {
                    event.target.style.display = 'none';
                }
            }

            // Survey Builder functionality
            let questionCounter = 0;

            function initializeDragAndDrop() {
                const questionTypes = document.querySelectorAll('.question-type');
                const surveyBuilder = document.getElementById('surveyBuilder');

                questionTypes.forEach(type => {
                    type.addEventListener('dragstart', function(e) {
                        e.dataTransfer.setData('text/plain', this.dataset.type);
                    });
                });

                surveyBuilder.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.style.background = '#e8f4fd';
                });

                surveyBuilder.addEventListener('dragleave', function(e) {
                    this.style.background = '';
                });

                surveyBuilder.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.style.background = '';
                    const questionType = e.dataTransfer.getData('text/plain');
                    addQuestion(questionType);
                });
            }

            function addQuestion(type) {
                questionCounter++;
                const surveyBuilder = document.getElementById('surveyBuilder');
                const questionDiv = document.createElement('div');
                questionDiv.className = 'survey-question';

                let questionHTML = '';
                switch (type) {
                    case 'multiple-choice':
                        questionHTML = `
                        <h4>Question ${questionCounter}: Multiple Choice Question</h4>
                        <input type="text" placeholder="Enter your question..." style="width: 100%; margin: 0.5rem 0; padding: 0.5rem;">
                        <div>
                            <input type="text" placeholder="Option 1" style="margin: 0.2rem 0; padding: 0.3rem;"><br>
                            <input type="text" placeholder="Option 2" style="margin: 0.2rem 0; padding: 0.3rem;"><br>
                            <input type="text" placeholder="Option 3" style="margin: 0.2rem 0; padding: 0.3rem;">
                        </div>
                    `;
                        break;
                    case 'text':
                        questionHTML = `
                        <h4>Question ${questionCounter}: Text Input</h4>
                        <input type="text" placeholder="Enter your question..." style="width: 100%; margin: 0.5rem 0; padding: 0.5rem;">
                        <textarea placeholder="Respondent will type their answer here..." style="width: 100%; height: 60px; padding: 0.5rem;" disabled></textarea>
                    `;
                        break;
                    case 'rating':
                        questionHTML = `
                        <h4>Question ${questionCounter}: Rating Scale</h4>
                        <input type="text" placeholder="Enter your question..." style="width: 100%; margin: 0.5rem 0; padding: 0.5rem;">
                        <div>Rating: ⭐⭐⭐⭐⭐ (1-5 scale)</div>
                    `;
                        break;
                    case 'yes-no':
                        questionHTML = `
                        <h4>Question ${questionCounter}: Yes/No Question</h4>
                        <input type="text" placeholder="Enter your question..." style="width: 100%; margin: 0.5rem 0; padding: 0.5rem;">
                        <div>
                            <label><input type="radio" name="q${questionCounter}" disabled> Yes</label>
                            <label><input type="radio" name="q${questionCounter}" disabled> No</label>
                        </div>
                    `;
                        break;
                    case 'dropdown':
                        questionHTML = `
                        <h4>Question ${questionCounter}: Dropdown</h4>
                        <input type="text" placeholder="Enter your question..." style="width: 100%; margin: 0.5rem 0; padding: 0.5rem;">
                        <select disabled style="padding: 0.5rem;">
                            <option>Select an option...</option>
                            <option>Option 1</option>
                            <option>Option 2</option>
                        </select>
                    `;
                        break;
                }

                questionHTML += `<button onclick="removeQuestion(this)" style="background: #dc3545; color: white; border: none; padding: 0.3rem 0.8rem; border-radius: 5px; margin-top: 0.5rem; cursor: pointer;">Remove</button>`;
                questionDiv.innerHTML = questionHTML;

                if (surveyBuilder.children.length === 1 && surveyBuilder.children[0].tagName === 'P') {
                    surveyBuilder.innerHTML = '';
                }

                surveyBuilder.appendChild(questionDiv);
            }

            function removeQuestion(button) {
                button.parentElement.remove();
                const surveyBuilder = document.getElementById('surveyBuilder');
                if (surveyBuilder.children.length === 0) {
                    surveyBuilder.innerHTML = '<p style="text-align: center; color: #666; font-style: italic;">Drop question types here to build your survey</p>';
                }
            }

            function clearSurvey() {
                const surveyBuilder = document.getElementById('surveyBuilder');
                surveyBuilder.innerHTML = '<p style="text-align: center; color: #666; font-style: italic;">Drop question types here to build your survey</p>';
                questionCounter = 0;
            }

            function previewSurvey() {
                alert('Survey preview would open in a new window. This is a demo version.');
            }

            // Analytics functions
            function refreshAnalytics() {
                const totalResponses = document.getElementById('totalResponses');
                const completionRate = document.getElementById('completionRate');

                // Simulate data refresh
                const newResponses = Math.floor(Math.random() * 100) + 1200;
                const newRate = Math.floor(Math.random() * 20) + 80;

                totalResponses.textContent = newResponses.toLocaleString();
                completionRate.textContent = newRate + '%';

                // Add animation effect
                totalResponses.style.color = '#28a745';
                completionRate.style.color = '#28a745';

                setTimeout(() => {
                    totalResponses.style.color = '#00BFFF';
                    completionRate.style.color = '#00BFFF';
                }, 1000);
            }

            function exportData() {
                alert('Data export started! You would receive a download link via email.');
            }

            function startAnalyticsDemo() {
                openModal('analyticsModal');
                // Start auto-refresh demo
                setInterval(refreshAnalytics, 5000);
            }

            // Question Logic functions
            function handleLogicChange(radio) {
                // Hide all conditional questions first
                document.getElementById('followUpPositive').style.display = 'none';
                document.getElementById('followUpNegative').style.display = 'none';
                document.getElementById('followUpNeutral').style.display = 'none';

                // Show appropriate follow-up based on selection
                if (radio.value === 'very-satisfied' || radio.value === 'satisfied') {
                    document.getElementById('followUpPositive').style.display = 'block';
                } else if (radio.value === 'dissatisfied' || radio.value === 'very-dissatisfied') {
                    document.getElementById('followUpNegative').style.display = 'block';
                } else if (radio.value === 'neutral') {
                    document.getElementById('followUpNeutral').style.display = 'block';
                }
            }

            // Distribution functions
            function generateLink() {
                showShareResult('Direct Link', 'https://formit.com/survey/abc123');
            }

            function generateEmbed() {
                showShareResult('Embed Code', '<iframe src="https://formit.com/embed/abc123" width="100%" height="500"></iframe>');
            }

            function generateEmail() {
                showShareResult('Email Template', 'Subject: Please take our survey\n\nHi there! We\'d love your feedback: https://formit.com/survey/abc123');
            }

            function generateQR() {
                showShareResult('QR Code', '📱 QR Code generated! (In real app, this would show an actual QR code image)');
            }

            function generateSocial() {
                showShareResult('Social Media Post', 'Help us improve! Take our quick survey: https://formit.com/survey/abc123 #feedback #survey');
            }

            function showShareResult(type, content) {
                document.getElementById('shareResult').style.display = 'block';
                document.getElementById('shareContent').textContent = content;
                window.currentShareContent = content;
            }

            function copyToClipboard() {
                if (window.currentShareContent) {
                    navigator.clipboard.writeText(window.currentShareContent).then(() => {
                        alert('Copied to clipboard!');
                    });
                }
            }

            // Team collaboration functions
            function inviteTeamMember() {
                const email = prompt('Enter team member email:');
                if (email) {
                    alert(`Invitation sent to ${email}!`);
                }
            }

            // Security functions
            function runSecurityScan() {
                alert('Security scan initiated... Results will be available in 2-3 minutes.');
            }

            // Targeting functions
            function estimateAudience() {
                const estimate = Math.floor(Math.random() * 50000) + 10000;
                document.getElementById('audienceEstimate').textContent = `Estimated audience: ${estimate.toLocaleString()} people`;
            }

            // Integration functions
            function generateAPIKey() {
                const apiKey = 'formit_' + Math.random().toString(36).substr(2, 16);
                alert(`Your API Key: ${apiKey}\n\n(This would be securely generated in the real app)`);
            }

            // Initialize drag and drop when page loads
            document.addEventListener('DOMContentLoaded', function() {
                initializeDragAndDrop();
            });

            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });
        </script>
    </body>

    </html>
</x-default-layout>