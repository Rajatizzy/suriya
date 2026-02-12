<?php include 'inside/header.php' ?>

<section class="abou-t">
    <div class="">

        <div class="about-sec1">
            <div class="bg-zoom1" style="background-image: url('./assets/img/career\ \(1\).jpg');"></div>

            <div class="container">
                <div class="ban-cont1">
                    <h1 class="hero-h1">Career</h1>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="career-why">
    <div class="container">
        <h2 class="title text-conatiner text-center">Why Work With Suriya</h2>

        <div class="career-grid">
            <div class="career-card">
                <i class="fa-solid fa-people-group"></i>
                <h4>Collaborative Culture</h4>
                <p>
                    Work with a supportive team that believes in collaboration,
                    transparency, and shared success.
                </p>
            </div>

            <div class="career-card">
                <i class="fa-solid fa-chart-line"></i>
                <h4>Growth Opportunities</h4>
                <p>
                    We invest in our people with continuous learning,
                    skill development, and career advancement.
                </p>
            </div>

            <div class="career-card">
                <i class="fa-solid fa-lightbulb"></i>
                <h4>Innovative Environment</h4>
                <p>
                    Be part of a forward-thinking organization where ideas
                    are valued and innovation is encouraged.
                </p>
            </div>

            <div class="career-card">
                <i class="fa-solid fa-briefcase"></i>
                <h4>Professional Stability</h4>
                <p>
                    Join a trusted brand offering stability,
                    ethical practices, and long-term vision.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="career-openings">
    <div class="container">
        <h2 class="title text-conatiner text-center">Current Openings</h2>

        <div class="job-list">
            <div class="job-card">
                <div>
                    <h4>Sales Executive</h4>
                    <span>Location: Kolkata</span>
                </div>
                <a href="#carrer-fr" class="btn-animated btn-light mt-4 mt-md-0">
                    <div class="btn-text-wrap">
                        <div class="btn-text">Apply Now</div>
                        <div class="btn-text-hover">Apply Now</div>
                    </div>
                    <div class="btn-icon-wrap">
                        <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
                        <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
                    </div>
                </a>
            </div>

            <div class="job-card">
                <div>
                    <h4>Marketing Manager</h4>
                    <span>Location: Kolkata</span>
                </div>
                <a href="#carrer-fr" class="btn-animated btn-light mt-4 mt-md-0">
                    <div class="btn-text-wrap">
                        <div class="btn-text">Apply Now</div>
                        <div class="btn-text-hover">Apply Now</div>
                    </div>
                    <div class="btn-icon-wrap">
                        <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
                        <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
                    </div>
                </a>
            </div>

            <div class="job-card">
                <div>
                    <h4>Site Engineer</h4>
                    <span>Location: Project Sites</span>
                </div>
                <a href="#carrer-fr" class="btn-animated btn-light mt-4 mt-md-0">
                    <div class="btn-text-wrap">
                        <div class="btn-text">Apply Now</div>
                        <div class="btn-text-hover">Apply Now</div>
                    </div>
                    <div class="btn-icon-wrap">
                        <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
                        <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>



<section class="career-apply">
    <div class="container">

        <h2 class="title text-container text-center">Apply for This Position</h2>
        <p class="para text-container text-center">
            Fill in your details and upload your resume. Our HR team will get back to you.
        </p>

        <form class="apply-form" action="#" method="post" enctype="multipart/form-data" id="carrer-fr">

            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="Enter your phone number" required>
                </div>

                <div class="form-group">
                    <label>Applying For</label>
                    <select name="position" required>
                        <option value="">Select Position</option>
                        <option>Sales Executive</option>
                        <option>Marketing Manager</option>
                        <option>Site Engineer</option>
                        <option>Customer Support</option>
                    </select>
                </div>
            </div>

            <div class="form-group full">
                <label>Upload Resume (PDF / DOC)</label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
            </div>

            <div class="form-group full">
                <label>Message (Optional)</label>
                <textarea name="message" rows="4" placeholder="Tell us briefly about yourself"></textarea>
            </div>

            <div class="form-submit text-center">

                <button type="submit" class="btn-animated btn-light mt-0">
                    <div class="btn-text-wrap">
                        <div class="btn-text">Submit Application</div>
                        <div class="btn-text-hover">Submit Application</div>
                    </div>
                    <div class="btn-icon-wrap">
                        <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon">
                        <img src="https://cdn.prod.website-files.com/68e0f069e7077842f6665fd3/68e254fc5b4fb72c7d7f2407_icon-white-arrow-up.svg" alt="Arrow" class="btn-icon-hover">
                    </div>
                </button>
            </div>

        </form>

    </div>
</section>



<?php include 'inside/footer.php' ?>