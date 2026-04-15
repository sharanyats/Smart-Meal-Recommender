Smart Meal Recommender System
A simple, dynamic, and visually appealing web application that acts as your personal digital food assistant. It recommends perfectly matched meals based on your current preferences and mood!
Features
Smart Filtering: Get accurate food recommendations by selecting 4 core filters: `Meal Time`, `Diet Type`, `Cuisine`, and `Mood`.
Strict Scoring Algorithm:The PHP backend uses strict requirement matching so you never get recommended the wrong diet (e.g., getting Non-Veg when you asked for Veg).
Modern UI Design: Built with a beautiful "Glassmorphism" effect, smooth hover animations, and a rich color palette.
Database-Free Architecture: Uses a lightweight `XML` file to store food data instead of a heavy SQL database, making it 100% portable and easy to run anywhere.
Technologies Used
Frontend:HTML5, Vanilla CSS3 (Custom Gradients, Flexbox, Animations)
Backend: Core PHP 
Data Storage: XML (`food.xml` containing 26 curated food entries)
How to Run Locally
1. Download and install [XAMPP](https://www.apachefriends.org/index.html).
2. Clone or download this repository.
3. Move the downloaded folder into the XAMPP `htdocs` directory (usually `C:\xampp\htdocs\`).
4. Start the Apache module from the XAMPP Control Panel.
5. Open your web browser and go to: `http://localhost/meal_recommender/index.html`
