<?php include 'header.php'; ?>

<div class="container" style="text-align: center; margin-top: 50px;">
    <h1>Welcome to CV Maker</h1>
    <p>Click the button below to enter a random page.</p>

    <!-- Button to go to a random page -->
    <button onclick="redirectToRandomPage()" class="random-btn">Enter Random Page</button>

    <!-- Loader (Initially Hidden) -->
    <div id="loading" class="loading-spinner" style="display: none;"></div>
</div>

<style>
    /* Button Styling */
    .random-btn {
        background-color: #007bff;
        color: white;
        padding: 12px 24px;
        font-size: 18px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .random-btn:hover {
        background-color: #0056b3;
    }

    /* Loading Animation */
    .loading-spinner {
        margin-top: 20px;
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<script>
    function redirectToRandomPage() {
        // Define possible pages
        var pages = ["login.php", "signup.php", "dashboard.php"];

        // Select a random page
        var randomPage = pages[Math.floor(Math.random() * pages.length)];

        // Show loading animation
        document.getElementById("loading").style.display = "block";

        // Delay for 2 seconds before redirecting
        setTimeout(function () {
            window.location.href = randomPage;
        }, 100);
    }
</script>

<?php include 'footer.php'; ?>
