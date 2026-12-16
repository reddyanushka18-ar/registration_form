# Student Online Registration Form

Built with HTML, CSS, JavaScript, jQuery and PHP. The form validates on the client (jQuery),
posts via AJAX to `submit.php`, which validates and sanitises again on the server and returns
the entered details, shown in a styled card on the page.

## Structure
- `index.html`  - registration form
- `css/style.css`, `js/script.js` - styling and jQuery logic
- `submit.php`  - server-side validation and response
- `Dockerfile`, `render.yaml` - Render deployment (PHP 8.2 + Apache)

## Run locally
    php -S localhost:8000
Open http://localhost:8000

## Deploy to Render
1. Push this folder to a GitHub repository.
2. On https://render.com: New > Web Service > connect the repo.
3. Choose Language: Docker (Render detects the Dockerfile). Pick the Free plan and deploy.
4. Open the generated `https://<name>.onrender.com` URL.
