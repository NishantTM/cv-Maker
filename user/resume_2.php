<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Resume Page</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="logo1.png" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4; /* Light background color */
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px; /* Set a max width for the container */
            margin: 0 auto; /* Center the container */
            padding: 20px; /* Add padding around the container */
        }

        nav {
            background-color: #007BFF; /* Change navbar color */
            padding: 15px;
            color: white;
        }

        .navbar-brand-text {
            color: white; /* Change brand text color */
        }

        .cv-form-blk {
            background-color: white; /* White background for form blocks */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            margin-bottom: 20px; /* Space between form blocks */
            padding: 20px; /* Padding inside form blocks */
        }

        h3 {
            color: #007BFF; /* Change section titles color */
        }

        .form-elem {
            margin-bottom: 15px; /* Space between form elements */
        }

        .form-label {
            font-weight: bold; /* Bold labels */
            color: #333; /* Darker text color for labels */
        }

        .form-control {
            width: 100%; /* Full width for inputs */
            padding: 10px; /* Padding inside inputs */
            border: 1px solid #ccc; /* Border color */
            border-radius: 4px; /* Rounded corners for inputs */
            box-sizing: border-box; /* Include padding in width */
        }

        .save-btn {
            background-color: #28a745; /* Green button color */
            color: white;
            font-size: 18px;
            font-weight: bold;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
            display: block;
            margin: 20px auto;
            width: 200px;
            text-align: center;
        }

        .save-btn:hover {
            background-color: #218838; /* Darker green on hover */
            transform: scale(1.05);
        }

        .print-btn {
            background-color: #007BFF; /* Print button color */
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .print-btn:hover {
            background-color: #0056b3; /* Darker blue on hover */
        }

        .preview-cnt {
            display: flex; /* Flexbox for preview section */
            justify-content: space-between; /* Space between left and right */
            margin-top: 20px; /* Space above preview section */
        }

        .preview-cnt-l, .preview-cnt-r {
            flex: 1; /* Equal width for both sides */
            margin-right: 10px; /* Space between left and right */
        }

        .preview-cnt-r {
            margin-right: 0; /* Remove margin for the last item */
        }

        .preview-blk {
            background-color: #fff; /* White background for preview blocks */
            padding: 15px; /* Padding inside preview blocks */
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            margin-bottom: 20px; /* Space between preview blocks */
        }

        .preview-blk-title {
            color: #007BFF; /* Change title color in preview */
            margin-bottom: 10px; /* Space below title */
        }
    </style>
</head>

<body>

    <nav class="navbar bg-white">
        <div class="container">
            <div class="navbar-content">
                <div class="brand-and-toggler">
                    <a href="dashboard.php" class="navbar-brand">
                        <img src="logo1.png" alt="" class="navbar-brand-icon">
                        <span class="navbar-brand-text">CV<span>Maker.</span></span>
                    </a>
                    <a href="templatePage.php" style="margin-right: 70%;">Templates</a>
                    <button type="button" class="navbar-toggler-btn">
                        <div class="bars">
                            <a href="profile.php" style="font-size: medium;" class="logout">Profile</a>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <section id="about-sc">
        <div class="container">
            <div class="about-cnt">
                <form action="save.php" class="cv-form" id="cv-form" method="post">
                    <div class="cv-form-blk">
                        <h3>About Section</h3>
                        <div class="cv-form-row cv-form-row-about">
                            <div class="cols-3">
                                <div class="form-elem">
                                    <label for="firstname" class="form-label">First Name</label>
                                    <input name="firstname" type="text" class="form-control" placeholder="e.g. John" onkeyup="generateCV()">
                                </div>
                                <div class="form-elem">
                                    <label for="middlename" class="form-label">Middle Name <span class="opt-text">(optional)</span></label>
                                    <input name="middlename" type="text" class="form-control" placeholder="e.g. Herbert" onkeyup="generateCV()">
                                </div>
                                <div class="form-elem">
                                    <label for="lastname" class="form-label">Last Name</label>
                                    <input name="lastname" type="text" class="form-control" placeholder="e.g. Doe" onkeyup="generateCV()">
                                </div>
                            </div>
                            <div class="cols-3">
                                <div class="form-elem">
                                    <label for="image" class="form-label">Your Image</label>
                                    <input name="image" type="file" class="form-control" accept="image/*" onchange="previewImage()">
                                </div>
                                <div class="form-elem">
                                    <label for="designation" class="form-label">Designation</label>
                                    <input name="designation" type="text" class="form-control" placeholder="e.g. Sr. Accountant" onkeyup="generateCV()">
                                </div>
                                <div class="form-elem">
                                    <label for="address" class="form-label">Address</label>
                                    <input name="address" type="text" class="form-control" placeholder="e.g. Lake Street-23" onkeyup="generateCV()">
                                </div>
                            </div>
                            <div class="cols-3">
                                <div class="form-elem">
                                    <label for="email" class="form-label">Email</label>
                                    <input name="email" type="text" class="form-control" placeholder="e.g. johndoe@gmail.com" onkeyup="generateCV()">
                                </div>
                                <div class="form-elem">
                                    <label for="phoneno" class="form-label">Phone No:</label>
                                    <input name="phoneno" type="number" class="form-control" placeholder="e.g. 456-768-798" onkeyup="generateCV()">
                                </div>
                                <div class="form-elem">
                                    <label for="summary" class="form-label">Summary</label>
                                    <input name="summary" type="text" class="form-control" placeholder="e.g. Doe" onkeyup="generateCV()">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cv-form-blk">
                        <h3>Achievements</h3>
                        <div class="row-separator repeater">
                            <div class="repeater" data-repeater-list="group-a">
                                <div class="repeater-item">
                                    <div class="cv-form-row cv-form-row-achievement">
                                        <div class="cols-2">
                                            <div class="form-elem">
                                                <label for="achieve_title" class="form-label">Title</label>
                                                <input name="achieve_title[]" type="text" class="form-control" placeholder="e.g. Award Title" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="achieve_description" class="form-label">Description</label>
                                                <input name="achieve_description[]" type="text" class="form-control" placeholder="e.g. Description" onkeyup="generateCV()">
                                            </div>
                                        </div>
                                        <button data-repeater-delete type="button" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="repeater-add-btn" onclick="addAch()">+</button>
                        </div>
                    </div>

                    <div class="cv-form-blk" id="addExperience">
                        <h3>Experience</h3>
                        <div class="row-separator repeater">
                            <div class="repeater" data-repeater-list="group-b">
                                <div class="repeater_item">
                                    <div class="cv-form-row cv-form-row-experience">
                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="exp_title" class="form-label">Title</label>
                                                <input name="exp_title[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="exp_organization" class="form-label">Company / Organization</label>
                                                <input name="exp_organization[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="exp_location" class="form-label">Location</label>
                                                <input name="exp_location[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                        </div>
                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="exp_start_date" class="form-label">Start Date</label>
                                                <input name="exp_start_date[]" type="date" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="exp_end_date" class="form-label">End Date</label>
                                                <input name="exp_end_date[]" type="date" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="exp_description" class="form-label">Description</label>
                                                <input name="exp_description[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                        </div>
                                        <button data-repeater-delete type="button" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="repeater-add-btn" onclick="addExp()">+</button>
                        </div>
                    </div>

                    <div class="cv-form-blk" id="addEducation">
                        <h3>Education</h3>
                        <div class="row-separator repeater">
                            <div class="repeater" data-repeater-list="group-c">
                                <div class="repeater_item">
                                    <div class="cv-form-row cv-form-row-education">
                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="edu_school" class="form-label">School</label>
                                                <input name="edu_school[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="edu_degree" class="form-label">Degree</label>
                                                <input name="edu_degree[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="edu_city" class="form-label">City</label>
                                                <input name="edu_city[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                        </div>
                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="edu_start_date" class="form-label">Start Date</label>
                                                <input name="edu_start_date[]" type="date" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="edu_graduation_date" class="form-label">End Date</label>
                                                <input name="edu_graduation_date[]" type="date" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="edu_description" class="form-label">Description</label>
                                                <input name="edu_description[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                        </div>
                                        <button data-repeater-delete type="button" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="repeater-add-btn" onclick="addEdu()">+</button>
                        </div>
                    </div>

                    <div class="cv-form-blk">
                        <h3>Projects</h3>
                        <div class="row-separator repeater">
                            <div class="repeater" data-repeater-list="group-d">
                                <div class="repeater-item">
                                    <div class="cv-form-row cv-form-row-project">
                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="proj_title" class="form-label">Project Name</label>
                                                <input name="proj_title[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="proj_link" class="form-label">Project Link</label>
                                                <input name="proj_link[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                            <div class="form-elem">
                                                <label for="proj_description" class="form-label">Description</label>
                                                <input name="proj_description[]" type="text" class="form-control" onkeyup="generateCV()">
                                            </div>
                                        </div>
                                        <button data-repeater-delete type="button" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="repeater-add-btn" onclick="addProj()">+</button>
                        </div>
                    </div>

                    <button type="submit" name="save_cv" class="save-btn">Save CV</button>
                </form>
            </div>
        </div>
    </section>

    <section id="preview-sc" class="print_area">
        <div class="container">
            <div class="preview-cnt">
                <div class="preview-cnt-l bg-green text-white">
                    <div class="preview-blk">
                        <div class="preview-image">
                            <img src="" alt="" id="image_dsp">
                        </div>
                        <div class="preview-item preview-item-name">
                            <span class="preview-item-val fw-6" id="fullname_dsp"></span>
                        </div>
                        <div class="preview-item">
                            <span class="preview-item-val text-uppercase fw-6 ls-1" id="designation_dsp"></span>
                        </div>
                    </div>
                    <div class="preview-blk">
                        <h3>About</h3>
                        <div class="preview-blk-list">
                            <div class="preview-item">
                                <span class="preview-item-val" id="phoneno_dsp"></span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-item-val" id="email_dsp"></span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-item-val" id="address_dsp"></span>
                            </div>
                            <div class="preview-item">
                                <span class="preview-item-val" id="summary_dsp"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="preview-cnt-r bg-white">
                    <div class="preview-blk">
                        <h3>Achievements</h3>
                        <div class="achievements-items preview-blk-list" id="achievements_dsp"></div>
                    </div>
                    <div class="preview-blk">
                        <h3>Education</h3>
                        <div class="educations-items preview-blk-list" id="educations_dsp"></div>
                    </div>
                    <div class="preview-blk">
                        <h3>Experience</h3>
                        <div class="experiences-items preview-blk-list" id="experiences_dsp"></div>
                    </div>
                    <div class="preview-blk">
                        <h3>Projects</h3>
                        <div class="projects-items preview-blk-list" id="projects_dsp"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="print-btn-sc">
        <div class="container">
            <button type="button" class="print-btn btn btn-primary" onclick="printCV()">Print CV</button>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.repeater/1.2.1/jquery.repeater.js"></script>
    <script src="script.js"></script>
    <script src="app.js"></script>
</body>

</html>