<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Resume Page</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- custom css -->
    <link rel="stylesheet" href="styles.css">
    <link rel="shortcut icon" href="logo1.png" />
    <style>
        body {
            background-color: #f0f0f0; /* Change this to your desired color */
        }

        .save-btn {
            background-color: #4CAF50;
            /* Green */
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
            /* Center the button */
            width: 200px;
            text-align: center;
        }

        .save-btn:hover {
            background-color: #45a049;
            transform: scale(1.05);
        }

        .save-btn:active {
            background-color: #3e8e41;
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
                        <span class="navbar-brand-text">CV<span>Maker.</span>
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

    <section id="about-sc" class="">
        <div class="container">
            <div class="about-cnt">
                <form action="save.php" class="cv-form" id="cv-form" method="post">
                    <div class="cv-form-blk">
                        <div class="cv-form-row-title">
                            <h3>about section</h3>
                        </div>
                        <div class="cv-form-row cv-form-row-about">
                            <div class="cols-3">
                                <div class="form-elem">
                                    <label for="" class="form-label">First Name</label>
                                    <input name="firstname" type="text" class="form-control firstname" id="" onkeyup="generateCV()" placeholder="">
                                    <span class="form-text"></span>
                                </div>
                                <div class="form-elem">
                                    <label for="" class="form-label">Middle Name <span class="opt-text">(optional)</span></label>
                                    <input name="middlename" type="text" class="form-control middlename" id="" onkeyup="generateCV()" placeholder="">
                                    <span class="form-text"></span>
                                </div>
                                <div class="form-elem">
                                    <label for="" class="form-label">Last Name</label>
                                    <input name="lastname" type="text" class="form-control lastname" id="" onkeyup="generateCV()" placeholder="">
                                    <span class="form-text"></span>
                                </div>
                            </div>

                            <div class="cols-3">
                                <div class="form-elem">
                                    <label for="" class="form-label">Your Image</label>
                                    <input name="image" type="file" class="form-control image" id="" accept="image/*" onchange="previewImage()">
                                </div>
                                <div class="form-elem">
                                    <label for="" class="form-label">Designation</label>
                                    <input name="designation" type="text" class="form-control designation" id="" onkeyup="generateCV()" placeholder="">
                                    <span class="form-text"></span>
                                </div>
                                <div class="form-elem">
                                    <label for="" class="form-label">Address</label>
                                    <input name="address" type="text" class="form-control address" id="" onkeyup="generateCV()" placeholder="">
                                    <span class="form-text"></span>
                                </div>
                            </div>

                            <div class="cols-3">
                                <div class="form-elem">
                                    <label for="" class="form-label">Email</label>
                                    <input name="email" type="text" class="form-control email" id="" onkeyup="generateCV()" placeholder="">
                                    <span class="form-text"></span>
                                </div>
                                <div class="form-elem">
                                    <label for="" class="form-label">Phone No:</label>
                                    <input name="phoneno" type="number" class="form-control phoneno" id="" onkeyup="generateCV()" placeholder="">
                                    <span class="form-text"></span>
                                </div>
                                <div class="form-elem">
                                    <label for="" class="form-label">Summary</label>
                                    <input name="summary" type="text" class="form-control summary" id="" onkeyup="generateCV()" placeholder="">
                                    <span class="form-text"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cv-form-blk" id="addExperience">
                        <div class="cv-form-row-title">
                            <h3>experience</h3>
                        </div>

                        <div class="row-separator repeater ">
                            <div class="repeater repeater_item_q" data-repeater-list="group-b">
                                <div class="repeater_item">
                                    <div class="cv-form-row cv-form-row-experience">
                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="" class="form-label">Title</label>
                                                <input name="exp_title[]" type="text" class="form-control exp_title" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">Company / Organization</label>
                                                <input name="exp_organization[]" type="text" class="form-control exp_organization" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">Location</label>
                                                <input name="exp_location[]" type="text" class="form-control exp_location" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                        </div>

                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="" class="form-label">Start Date</label>
                                                <input name="exp_start_date[]" type="date" class="form-control exp_start_date" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">End Date</label>
                                                <input name="exp_end_date[]" type="date" class="form-control exp_end_date" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">Description</label>
                                                <input name="exp_description[]" type="text" class="form-control exp_description" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                        </div>


                                        <button data-repeater-delete type="button" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" value="Add" class="repeater-add-btn" onclick="addExp()">+</button>
                        </div>
                    </div>
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            document.querySelectorAll(".exp_start_date, .exp_end_date").forEach(input => {
                                input.addEventListener("change", validateExperienceDates);
                            });
                        });

                        function validateExperienceDates() {
                            const experienceRows = document.querySelectorAll(".cv-form-row-experience");

                            experienceRows.forEach(row => {
                                const startDateInput = row.querySelector(".exp_start_date");
                                const endDateInput = row.querySelector(".exp_end_date");
                                const startDate = new Date(startDateInput.value);
                                const endDate = new Date(endDateInput.value);
                                const errorText = row.querySelector(".form-text");

                                // Clear previous error message
                                errorText.textContent = "";
                                errorText.style.color = "red";

                                if (startDateInput.value === "") {
                                    errorText.textContent = "Start date is required.";
                                } else if (endDateInput.value && endDate < startDate) {
                                    errorText.textContent = "End date cannot be earlier than the start date.";
                                    endDateInput.value = ""; // Reset end date field
                                }
                            });
                        }
                    </script>

                    <div class="cv-form-blk" id="addEducation">
                        <div class="cv-form-row-title">
                            <h3>education</h3>
                        </div>

                        <div class="row-separator repeater" id="educationFields">
                            <div class="repeater repeater_item_p" data-repeater-list="group-c">
                                <div class="repeater_item">
                                    <div class="cv-form-row cv-form-row-education ">
                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="" class="form-label">School</label>
                                                <input name="edu_school[]" type="text" class="form-control edu_school" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">Degree</label>
                                                <input name="edu_degree[]" type="text" class="form-control edu_degree" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">City</label>
                                                <input name="edu_city[]" type="text" class="form-control edu_city" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                        </div>

                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="" class="form-label">Start Date</label>
                                                <input name="edu_start_date[]" type="date" class="form-control edu_start_date" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">End Date</label>
                                                <input name="edu_graduation_date[]" type="date" class="form-control edu_graduation_date" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">Description</label>
                                                <input name="edu_description[]" type="text" class="form-control edu_description" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                        </div>

                                        <button data-repeater-delete type="button" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" value="Add" class="repeater-add-btn" onclick="addEdu()">+</button>
                        </div>
                    </div>
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            document.querySelectorAll(".edu_start_date, .edu_graduation_date").forEach(input => {
                                input.addEventListener("change", validateEducationDates);
                            });
                        });

                        function validateEducationDates() {
                            const educationRows = document.querySelectorAll(".cv-form-row-education");

                            educationRows.forEach(row => {
                                const startDateInput = row.querySelector(".edu_start_date");
                                const endDateInput = row.querySelector(".edu_graduation_date");
                                const startDate = new Date(startDateInput.value);
                                const endDate = new Date(endDateInput.value);
                                const errorText = row.querySelector(".form-text");

                                // Clear previous error message
                                errorText.textContent = "";
                                errorText.style.color = "red";

                                if (startDateInput.value === "") {
                                    errorText.textContent = "Start date is required.";
                                } else if (endDateInput.value && endDate < startDate) {
                                    errorText.textContent = "Graduation date cannot be earlier than the start date.";
                                    endDateInput.value = ""; // Reset end date field
                                }
                            });
                        }
                    </script>

                    <script>
                        document.getElementById('addEducation').addEventListener('click', function() {
                            const educationDiv = document.querySelector('#educationFields .entry').cloneNode(true);
                            document.getElementById('educationFields').appendChild(educationDiv);
                        });

                        document.getElementById('addExperience').addEventListener('click', function() {
                            const experienceDiv = document.querySelector('#experienceFields .entry').cloneNode(true);
                            document.getElementById('experienceFields').appendChild(experienceDiv);
                        });

                        function addEdu() {
                            new_div = $('.repeater_item_p').html();
                            $('.repeater_item_p').append(new_div);
                            console.log(new_div);
                        }

                        function addExp() {
                            new_div = $('.repeater_item_q').html();
                            $('.repeater_item_q').append(new_div);
                            console.log(new_div);
                        }

                        function addAch() {
                            new_div = $('.repeater_item_r').html();
                            $('.repeater_item_r').append(new_div);
                            console.log(new_div);
                        }

                        function addProj() {
                            new_div = $('.repeater_item_s').html();
                            $('.repeater_item_s').append(new_div);
                            console.log(new_div);
                        }

                        function addSkill() {
                            new_div = $('.repeater_item_t').html();
                            $('.repeater_item_t').append(new_div);
                            console.log(new_div);
                        }
                    </script>

<div class="cv-form-blk">
                        <div class="cv-form-row-title">
                            <h3>achievements</h3>
                        </div>

                        <div class="row-separator repeater">
                            <div class="repeater repeater_item_r" data-repeater-list="group-a">
                                <div class="repeater-item">
                                    <div class="cv-form-row cv-form-row-achievement">
                                        <div class="cols-2">
                                            <div class="form-elem">
                                                <label for="" class="form-label">Title</label>
                                                <input name="achieve_title[]" type="text" class="form-control achieve_title" id="" onkeyup="generateCV()" placeholder="">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">Description</label>
                                                <input name="achieve_description[]" type="text" class="form-control achieve_description" id="" onkeyup="generateCV()" placeholder="">
                                                <span class="form-text"></span>
                                            </div>
                                        </div>
                                        <button data-repeater-delete type="button" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" value="Add" class="repeater-add-btn" onclick="addAch()">+</button>
                        </div>
                    </div>

                    <div class="cv-form-blk">
                        <div class="cv-form-row-title">
                            <h3>projects</h3>
                        </div>

                        <div class="row-separator repeater">
                            <div class="repeater repeater_item_s" data-repeater-list="group-d">
                                <div class="repeater-item">
                                    <div class="cv-form-row cv-form-row-experience">
                                        <div class="cols-3">
                                            <div class="form-elem">
                                                <label for="" class="form-label">Project Name</label>
                                                <input name="proj_title[]" type="text" class="form-control proj_title" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">Project link</label>
                                                <input name="proj_link[]" type="text" class="form-control proj_link" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                            <div class="form-elem">
                                                <label for="" class="form-label">Description</label>
                                                <input name="proj_description[]" type="text" class="form-control proj_description" id="" onkeyup="generateCV()">
                                                <span class="form-text"></span>
                                            </div>
                                        </div>
                                        <button data-repeater-delete type="button" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" value="Add" class="repeater-add-btn" onclick="addProj()">+</button>
                        </div>
                    </div>

                    <div class="cv-form-blk">
                        <div class="cv-form-row-title">
                            <h3>skills</h3>
                        </div>

                        <div class="row-separator repeater">
                            <div class="repeater repeater_item_t" data-repeater-list="group-e">
                                <div class="repaeter-item">
                                    <div class="cv-form-row cv-form-row-skills">
                                        <div class="form-elem">
                                            <label for="" class="form-label">Skill</label>
                                            <input name="skills[]" type="text" class="form-control skill" id="" onkeyup="generateCV()">
                                            <span class="form-text"></span>
                                        </div>

                                        <div class="form-elem">
                                            <label for="" class="form-label">Description</label>
                                            <input name="skill_description[]" type="text" class="form-control description" id="" onkeyup="generateCV()">
                                            <span class="form-text"></span>
                                        </div>

                                        <button data-repeater-delete type="button" id="hideButton" class="repeater-remove-btn">-</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" value="Add" class="repeater-add-btn" onclick="addSkill()">+</button>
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
                <div class="preview-cnt-l bg-blue text-white">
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
                        <div class="preview-blk-title">
                            <h3>about</h3>
                        </div>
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

                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>skills</h3>
                        </div>
                        <div class="skills-items preview-blk-list" id="skills_dsp">
                        </div>
                    </div>
                </div>

                <div class="preview-blk">
    <div class="preview-blk-title">
        <h3>Achievements</h3>
    </div>
    <table id="achievements_dsp" class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <!-- Achievements will be populated here -->
        </tbody>
    </table>
</div>

                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>educations</h3>
                        </div>
                        <div class="educations-items preview-blk-list" id="educations_dsp"></div>
                    </div>

                    <div class="preview-blk">
    <div class="preview-blk-title">
        <h3>Experiences</h3>
    </div>
    <table id="experiences_dsp" class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Organization</th>
                <th>Location</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            <!-- Experiences will be populated here -->
        </tbody>
    </table>
</div>

                    <div class="preview-blk">
                        <div class="preview-blk-title">
                            <h3>projects</h3>
                        </div>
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

    <!-- jquery cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.js"></script>
    <!-- jquery repeater cdn -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.repeater/1.2.1/jquery.repeater.js"></script>
    <!-- custom js -->
    <script src="script.js"></script>
    <!-- app js -->
    <script src="app.js"></script>

</body>

</html>