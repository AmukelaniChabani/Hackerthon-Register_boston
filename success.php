<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boston Success</title>
    <link rel="stylesheet" href="style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
          <link rel="stylesheet" href="style.css">
    <!-- Confetti JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.2/dist/confetti.browser.min.js"></script>
    
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="logo"><i class="fa fa-graduation-cap"></i> Boston Hackerthon</div>
    <nav class="navbar" id="navbar">
        <ul>
            <li><a href="#home" class="active">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#projects">Register</a></li>
            <li><a href="#certifications">Certifications</a></li>
        </ul>
    </nav>
    <div class="menu-toggle" id="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
</header>

<!-- Success Section -->
<section id="projects" class="section project-section">
    <h1>🎉 Registration Successful!</h1>
    <p>You will receive an email soon.</p>
    <div class="projects-container">
        
            <div class="Register">
                <img src="img/949645226946855.68383fe14088d.gif" alt="Success Celebration">
            </div>
        
    </div>
</section>

<!-- Confetti Animation -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    // Run confetti for 3 seconds
    const duration = 3 * 1000;
    const animationEnd = Date.now() + duration;

    (function frame() {
        // burst confetti particles from both sides
        confetti({
            particleCount: 5,
            startVelocity: 30,
            spread: 360,
            ticks: 60,
            origin: { x: Math.random(), y: Math.random() - 0.2 }
        });
        if (Date.now() < animationEnd) {
            requestAnimationFrame(frame);
        }
    })();
});
        function redirectToAnotherScreen() {
            // Change the current window location to the new page
            window.location.href = "index.php";
        }

        // Set a timeout to call the function after 5000 milliseconds (5 seconds)
        // setTimeout(function, milliseconds)
        setTimeout(redirectToAnotherScreen, 9000);

</script>

</body>
</html>
