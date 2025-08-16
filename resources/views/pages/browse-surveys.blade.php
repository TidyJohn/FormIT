<x-default-layout>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Browse Surveys - Formit</title>
        <!-- Google Fonts: Poppins -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
        <style>
            body {
                font-family: 'Poppins', Arial, sans-serif;
                padding: 2rem;
                background: white;
                margin: 0;
            }

            h1 {
                color: #00BFFF;
                margin-bottom: 2rem;
                font-weight: 600;
                font-size: 2.5rem;
                text-align: center;
            }

            .survey-list {
                list-style: none;
                padding: 0;
                max-width: 600px;
                margin: 0 auto;
            }

            .survey-item {
                background: linear-gradient(135deg, #ffffff, #d0e7ff);
                padding: 1.5rem 2rem;
                margin-bottom: 1.5rem;
                border-radius: 15px;
                box-shadow: 0 8px 20px rgba(0, 191, 255, 0.15);
                cursor: pointer;
                transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
                opacity: 0;
                transform: translateY(20px);
            }

            .survey-item:hover {
                background: linear-gradient(135deg, #00BFFF, #00A0E6);
                color: white;
                box-shadow: 0 12px 30px rgba(0, 191, 255, 0.4);
                transform: translateY(-5px) scale(1.03);
            }

            /* Animation keyframes */
            @keyframes fadeSlideUp {
                0% {
                    opacity: 0;
                    transform: translateY(20px);
                }

                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate {
                animation-fill-mode: forwards;
                animation-name: fadeSlideUp;
                animation-duration: 0.6s;
                animation-timing-function: ease-out;
            }
        </style>
    </head>

    <body>
        <h1>Browse Surveys</h1>

        <div class="search-filter-container">
            <input type="text" id="searchInput" placeholder="Search surveys..." />
            <select id="filterSelect">
                <option value="all">All Surveys</option>
                <option value="customer">Customer</option>
                <option value="product">Product</option>
                <option value="market">Market</option>
                <option value="employee">Employee</option>
            </select>
        </div>

        <ul class="survey-list">
            <li class="survey-item" data-category="customer">
                <div class="survey-title">Survey 1: Customer Satisfaction</div>
                <div class="survey-snippet">Gather feedback on customer experiences and satisfaction levels.</div>
            </li>
            <li class="survey-item" data-category="product">
                <div class="survey-title">Survey 2: Product Feedback</div>
                <div class="survey-snippet">Collect opinions on product features, usability, and improvements.</div>
            </li>
            <li class="survey-item" data-category="market">
                <div class="survey-title">Survey 3: Market Research</div>
                <div class="survey-snippet">Analyze market trends and consumer preferences for strategic planning.</div>
            </li>
            <li class="survey-item" data-category="employee">
                <div class="survey-title">Survey 4: Employee Engagement</div>
                <div class="survey-snippet">Assess employee satisfaction, motivation, and workplace environment.</div>
            </li>
        </ul>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const items = document.querySelectorAll('.survey-item');
                items.forEach((item, index) => {
                    item.style.animationDelay = `${index * 0.15}s`;
                    item.classList.add('animate');
                });

                const searchInput = document.getElementById('searchInput');
                const filterSelect = document.getElementById('filterSelect');

                function filterSurveys() {
                    const searchTerm = searchInput.value.toLowerCase();
                    const filterValue = filterSelect.value;

                    items.forEach(item => {
                        const text = item.textContent.toLowerCase();
                        const category = item.getAttribute('data-category');

                        const matchesSearch = text.includes(searchTerm);
                        const matchesFilter = filterValue === 'all' || category === filterValue;

                        if (matchesSearch && matchesFilter) {
                            item.style.display = '';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                }

                searchInput.addEventListener('input', filterSurveys);
                filterSelect.addEventListener('change', filterSurveys);
            });
        </script>

        <style>
            .search-filter-container {
                max-width: 600px;
                margin: 0 auto 1.5rem auto;
                display: flex;
                gap: 1rem;
                justify-content: center;
            }

            .survey-title {
                font-weight: 600;
                font-size: 1.1rem;
                margin-bottom: 0.3rem;
                color: #00BFFF;
            }

            .survey-snippet {
                font-size: 0.9rem;
                color: #555;
                line-height: 1.3;
            }

            #searchInput {
                flex: 1;
                padding: 0.5rem 1rem;
                border-radius: 8px;
                border: 1px solid #ccc;
                font-size: 1rem;
                transition: border-color 0.3s ease;
            }

            #searchInput:focus {
                outline: none;
                border-color: #00BFFF;
                box-shadow: 0 0 5px rgba(0, 191, 255, 0.5);
            }

            #filterSelect {
                padding: 0.5rem 1rem;
                border-radius: 8px;
                border: 1px solid #ccc;
                font-size: 1rem;
                background: white;
                cursor: pointer;
                transition: border-color 0.3s ease;
            }

            #filterSelect:focus {
                outline: none;
                border-color: #00BFFF;
                box-shadow: 0 0 5px rgba(0, 191, 255, 0.5);
            }

            /* Make the survey list more crowded */
            .survey-list {
                max-width: 600px;
                margin: 0 auto;
                padding: 0;
                list-style: none;
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1rem;
            }

            .survey-item {
                padding: 1rem 1.5rem;
                margin-bottom: 0;
                border-radius: 12px;
                box-shadow: 0 6px 15px rgba(0, 191, 255, 0.15);
                transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
                opacity: 0;
                transform: translateY(20px);
                background: linear-gradient(135deg, #ffffff, #d0e7ff);
                cursor: pointer;
            }

            .survey-item:hover {
                background: linear-gradient(135deg, #00BFFF, #00A0E6);
                color: white;
                box-shadow: 0 10px 25px rgba(0, 191, 255, 0.4);
                transform: translateY(-5px) scale(1.05);
            }
        </style>
    </body>

    </html>
</x-default-layout>