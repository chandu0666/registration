<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="title"><span class="logo">&#127891;</span><h1>Student Registration</h1></div>
    <p>Complete your details below to generate your verified Student ID Pass.</p>
</header>

<main class="card">
    <div class="steps">
        <span class="step"><b class="dot on">1</b> Registration Form</span>
        <span class="line"></span>
        <span class="step muted"><b class="dot">2</b> Student ID Pass</span>
        <span class="progress"><small id="count">0 of 9 completed</small><i><u id="bar"></u></i></span>
    </div>

    <form id="regForm" action="process.php" method="POST" novalidate>
        <section>
            <h2><b class="num">1</b><span>Personal Details<small>Identity information shown on your Student ID Pass.</small></span></h2>
            <div class="grid">
                <div class="field">
                    <label for="name">Student Name *</label>
                    <input type="text" id="name" name="name" placeholder="Enter full name">
                    <small class="error"></small>
                </div>
                <div class="field">
                    <label for="usn">USN * <em id="usnCount">0/10</em></label>
                    <input type="text" id="usn" name="usn" placeholder="e.g. 2JH24CS039" maxlength="10">
                    <small class="error"></small>
                </div>
                <div class="field">
                    <label for="dob">Date of Birth *</label>
                    <input type="date" id="dob" name="dob">
                    <small class="error"></small>
                </div>
                <div class="field">
                    <span class="label">Gender *</span>
                    <div class="seg">
                        <label><input type="radio" name="gender" value="Male"><span>Male</span></label>
                        <label><input type="radio" name="gender" value="Female"><span>Female</span></label>
                    </div>
                    <small class="error"></small>
                </div>
            </div>
        </section>

        <section>
            <h2><b class="num alt">2</b><span>Contact Details<small>Used for official college notices and enrollment records.</small></span></h2>
            <div class="grid">
                <div class="field">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="name@example.com">
                    <small class="error"></small>
                </div>
                <div class="field">
                    <label for="mobile">Mobile Number * <em id="mobCount">0/10</em></label>
                    <div class="phone"><span>+91</span><input type="tel" id="mobile" name="mobile" placeholder="10-digit number" maxlength="10"></div>
                    <small class="error"></small>
                </div>
                <div class="field full">
                    <label for="address">Address *</label>
                    <textarea id="address" name="address" rows="3" placeholder="House no., street, city, PIN code"></textarea>
                    <small class="error"></small>
                </div>
            </div>
        </section>

        <section>
            <h2><b class="num alt">3</b><span>Academic Details<small>Select your enrolled branch and current semester.</small></span></h2>
            <div class="grid">
                <div class="field">
                    <label for="course">Course *</label>
                    <select id="course" name="course">
                        <option value="">Select course</option>
                        <option value="CSE">CSE — Computer Science &amp; Engineering</option>
                        <option value="AIML">AIML — Artificial Intelligence &amp; ML</option>
                        <option value="ECE">ECE — Electronics &amp; Communication</option>
                        <option value="ISE">ISE — Information Science &amp; Engineering</option>
                    </select>
                    <small class="error"></small>
                </div>
                <div class="field">
                    <label for="semester">Semester *</label>
                    <select id="semester" name="semester">
                        <option value="">Select semester</option>
                        <option>1st Semester</option><option>2nd Semester</option>
                        <option>3rd Semester</option><option>4th Semester</option>
                        <option>5th Semester</option><option>6th Semester</option>
                        <option>7th Semester</option><option>8th Semester</option>
                    </select>
                    <small class="error"></small>
                </div>
            </div>
        </section>

        <div class="footer">
            <p>Fields marked * are required &middot; Generates Student ID Pass on submit</p>
            <div class="buttons">
                <button type="reset" class="btn secondary">Reset</button>
                <button type="submit" class="btn primary">Submit Registration &rarr;</button>
            </div>
        </div>
    </form>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>
</body>
</html>
