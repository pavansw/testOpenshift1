
<?php
$eventName = "Build with AI (Gemini)";
$eventSeries = "Pre DevFest Pune 28th Nov 2026";
$organizer = "Hewlett Packard Enterprise (HPE)";
$community = "Google Developer Groups";
$location = "Pune, India";
$year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Build with AI | PHP Demo</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    background: #0b0b10;
    color: white;
    overflow-x: hidden;
}

/* Background glow */

body::before {
    content: "";
    position: fixed;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(66,133,244,0.18), transparent 70%);
    top: -200px;
    right: -200px;
    z-index: -1;
}

/* Navigation */

nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 8%;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 20px;
    font-weight: bold;
}

.logo-icon {
    width: 25px;
    height: 25px;
    border-radius: 6px;
    background: linear-gradient(135deg,#4285F4,#34A853,#FBBC05,#EA4335);
    transform: rotate(45deg);
}

nav ul {
    display: flex;
    gap: 30px;
    list-style: none;
}

nav ul li {
    color: #b9b9c5;
    font-size: 14px;
}

nav ul li:hover {
    color: white;
}

/* Main content */

.container {
    width: 84%;
    max-width: 1300px;
    margin: 60px auto;
}

/* Hero banner */

.hero {
    position: relative;
    min-height: 330px;
    background: #202124;
    border-radius: 22px;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.08);
}

.hero::before {
    content: "";
    position: absolute;
    width: 450px;
    height: 450px;
    border-radius: 50%;
    background: radial-gradient(circle,
        rgba(66,133,244,0.35),
        rgba(138,43,226,0.15),
        transparent 70%);
    animation: pulse 5s infinite alternate;
}

@keyframes pulse {
    from {
        transform: scale(0.8);
        opacity: 0.6;
    }
    to {
        transform: scale(1.3);
        opacity: 1;
    }
}

.bracket {
    position: absolute;
    font-size: 250px;
    font-weight: 200;
    color: rgba(255,255,255,0.9);
    top: 10px;
    animation: float 4s ease-in-out infinite;
}

.left-bracket {
    left: 7%;
}

.right-bracket {
    right: 7%;
}

@keyframes float {
    0%,100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-15px);
    }
}

.hero-content {
    z-index: 2;
}

.hero-content small {
    font-size: 16px;
    color: #ddd;
    letter-spacing: 3px;
}

.ai-title {
    margin-top: 25px;
    font-size: 65px;
    font-weight: bold;
    line-height: 1.1;
}

.ai-title span {
    background: linear-gradient(90deg,#4285F4,#00C9A7,#A855F7,#FF7043);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.subtitle {
    margin-top: 20px;
    color: #c6c6d0;
    font-size: 18px;
}

/* Event information */

.event-title {
    margin-top: 40px;
    font-size: 42px;
    line-height: 1.25;
    font-weight: bold;
}

.event-title .highlight {
    color: #4285F4;
}

.description {
    margin-top: 20px;
    max-width: 850px;
    color: #b4b4c0;
    line-height: 1.8;
    font-size: 17px;
}

/* Cards */

.cards {
    margin-top: 40px;
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 25px;
}

.card {
    background: linear-gradient(145deg,#17171f,#101016);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 18px;
    padding: 30px;
    transition: 0.4s;
}

.card:hover {
    transform: translateY(-10px);
    border-color: #4285F4;
    box-shadow: 0 15px 40px rgba(66,133,244,0.15);
}

.card-icon {
    font-size: 35px;
    margin-bottom: 20px;
}

.card h3 {
    font-size: 20px;
    margin-bottom: 12px;
}

.card p {
    color: #a6a6b3;
    line-height: 1.7;
}

/* Button */

.button {
    display: inline-block;
    margin-top: 30px;
    padding: 16px 32px;
    border-radius: 50px;
    text-decoration: none;
    color: white;
    background: linear-gradient(90deg,#4285F4,#8B5CF6);
    font-weight: bold;
    transition: 0.3s;
    box-shadow: 0 5px 25px rgba(66,133,244,0.25);
}

.button:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 35px rgba(66,133,244,0.5);
}

/* Footer */

footer {
    margin-top: 70px;
    padding: 30px;
    text-align: center;
    border-top: 1px solid rgba(255,255,255,0.1);
    color: #777;
}

.clock {
    margin-top: 20px;
    color: #34A853;
    font-size: 14px;
}

/* Responsive */

@media(max-width: 900px) {
    .ai-title {
        font-size: 48px;
    }

    .bracket {
        font-size: 150px;
    }

    .event-title {
        font-size: 32px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    nav ul {
        display: none;
    }
}

@media(max-width: 500px) {
    .container {
        width: 92%;
    }

    .hero {
        min-height: 260px;
    }

    .ai-title {
        font-size: 36px;
    }

    .subtitle {
        font-size: 14px;
    }

    .bracket {
        font-size: 100px;
    }
}
</style>
</head>

<body>

<nav>
    <div class="logo">
        <div class="logo-icon"></div>
        <?= $community ?>
    </div>

    <ul>
        <li>About GDG</li>
        <li>Chapters</li>
        <li>Upcoming Events</li>
        <li>AI Community</li>
    </ul>
</nav>

<div class="container">

    <!-- Hero Section -->

    <section class="hero">

        <div class="bracket left-bracket">[</div>
        <div class="bracket right-bracket">]</div>

        <div class="hero-content">

            <small>GOOGLE CLOUD</small>

            <div class="ai-title">
                BUILD <span>WITH</span><br>
                <span>GEMINI</span>
            </div>

            <div class="subtitle">
                EXPLORE • EXPERIMENT • INNOVATE
            </div>

        </div>

    </section>

    <!-- Event heading -->

    <h1 class="event-title">
        <?= $eventName ?> -
        <span class="highlight"><?= $eventSeries ?></span>
        Workshop Series 7.0 |
        <?= $organizer ?>
    </h1>

    <p class="description">
        Discover the power of Generative AI. Explore Gemini, experiment
        with AI-powered applications, and transform ideas into innovative
        solutions. Join the developer community and build the future with AI.
    </p>

    <a href="#workshop" class="button">
        🚀 Explore the Workshop
    </a>

    <!-- Cards -->

    <div class="cards" id="workshop">

        <div class="card">
            <div class="card-icon">🤖</div>
            <h3>Generative AI</h3>
            <p>
                Explore the next generation of AI technologies
                and understand how intelligent models are
                changing the world.
            </p>
        </div>

        <div class="card">
            <div class="card-icon">✨</div>
            <h3>Build with Gemini</h3>
            <p>
                Experiment with Gemini and create powerful
                AI applications using modern developer tools.
            </p>
        </div>

        <div class="card">
            <div class="card-icon">🚀</div>
            <h3>Innovate Together</h3>
            <p>
                Connect with developers, exchange ideas and
                transform creative ideas into real solutions.
            </p>
        </div>

    </div>

    <div class="clock">
        🌐 PHP Server Generated | Current Server Time:
        <span id="clock"></span>
    </div>

</div>

<footer>
    <?= $community ?> |
    <?= $location ?> |
    &copy; <?= $year ?>
    <br><br>
    Powered by PHP &amp; Creativity
</footer>

<script>
function updateClock() {
    document.getElementById("clock").innerHTML =
        new Date().toLocaleTimeString();
}

updateClock();
setInterval(updateClock, 1000);
</script>

</body>
</html>
