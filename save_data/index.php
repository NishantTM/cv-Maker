<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Maker</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .form-container { max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .nav-btn { cursor: pointer; padding: 10px; background: #007bff; color: white; border: none; margin-top: 10px; }
        .nav-btn:hover { background: #0056b3; }
    </style>
</head>
<body>

    <div id="content">
        <?php include './insert/about.php'; ?>
    </div>

    <script>
        $(document).on("submit", "#aboutForm", function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: "save_cv.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    alert(response); // Show success message
                    $("#content").load("education.php"); // Load education section
                }
            });
        });

        $(document).on("submit", "#educationForm", function(e) {
            e.preventDefault();
            $.post("save_cv.php", $(this).serialize(), function(response) {
                alert(response); // Show success message
                // You can load the next section, e.g., experience.php
            });
        });
    </script>

</body>
</html>
