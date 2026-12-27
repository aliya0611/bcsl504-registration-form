<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Registration Form — BCSL504</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrapper">
        <section class="glass-card" aria-labelledby="form-title">
            <header class="card-header">
                <span class="badge">BCSL504 • Web Technology Lab</span>
                <h1 id="form-title">Online Event Registration</h1>
                <p class="subtitle">Fill in your academic and contact details to register for upcoming department events.</p>
            </header>

            <form id="registrationForm" action="process.php" method="POST" novalidate>
                <div class="form-grid">
                    <!-- Full Name -->
                    <div class="form-group">
                        <label for="fullName">Full Name <span class="req">*</span></label>
                        <input
                            type="text"
                            id="fullName"
                            name="full_name"
                            placeholder="e.g., Aarav Sharma"
                            autocomplete="name"
                            required
                        >
                        <span class="error-msg" id="err-fullName" role="alert"></span>
                    </div>

                    <!-- USN / Student ID -->
                    <div class="form-group">
                        <label for="usn">USN / Student ID <span class="req">*</span></label>
                        <input
                            type="text"
                            id="usn"
                            name="usn"
                            placeholder="e.g., 1AB22CS001"
                            required
                        >
                        <span class="error-msg" id="err-usn" role="alert"></span>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="e.g., aarav@example.edu"
                            autocomplete="email"
                            required
                        >
                        <span class="error-msg" id="err-email" role="alert"></span>
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="req">*</span></label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="10-digit mobile number"
                            inputmode="numeric"
                            maxlength="10"
                            required
                        >
                        <span class="error-msg" id="err-phone" role="alert"></span>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group">
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <input
                            type="date"
                            id="dob"
                            name="dob"
                            required
                        >
                        <span class="error-msg" id="err-dob" role="alert"></span>
                    </div>

                    <!-- Department / Track -->
                    <div class="form-group">
                        <label for="department">Department / Track <span class="req">*</span></label>
                        <select id="department" name="department" required>
                            <option value="">-- Select Department --</option>
                            <option value="Computer Science & Engineering">Computer Science &amp; Engineering</option>
                            <option value="Information Science & Engineering">Information Science &amp; Engineering</option>
                            <option value="AI & Machine Learning">AI &amp; Machine Learning</option>
                            <option value="Electronics & Communication">Electronics &amp; Communication</option>
                        </select>
                        <span class="error-msg" id="err-department" role="alert"></span>
                    </div>

                    <!-- Gender (Radio Buttons) -->
                    <div class="form-group full-width">
                        <span class="field-label">Gender <span class="req">*</span></span>
                        <div class="choice-group" role="radiogroup" aria-label="Gender">
                            <label class="choice-pill">
                                <input type="radio" name="gender" value="Female" required>
                                <span>Female</span>
                            </label>
                            <label class="choice-pill">
                                <input type="radio" name="gender" value="Male">
                                <span>Male</span>
                            </label>
                            <label class="choice-pill">
                                <input type="radio" name="gender" value="Other">
                                <span>Other</span>
                            </label>
                        </div>
                        <span class="error-msg" id="err-gender" role="alert"></span>
                    </div>

                    <!-- Event Interests (Checkboxes) -->
                    <div class="form-group full-width">
                        <span class="field-label">Event Interests <span class="req">*</span></span>
                        <div class="choice-group" role="group" aria-label="Event Interests">
                            <label class="choice-pill">
                                <input type="checkbox" name="interests[]" value="Hackathon">
                                <span>Hackathon</span>
                            </label>
                            <label class="choice-pill">
                                <input type="checkbox" name="interests[]" value="Coding Contest">
                                <span>Coding Contest</span>
                            </label>
                            <label class="choice-pill">
                                <input type="checkbox" name="interests[]" value="Workshop">
                                <span>Workshop</span>
                            </label>
                            <label class="choice-pill">
                                <input type="checkbox" name="interests[]" value="Paper Presentation">
                                <span>Paper Presentation</span>
                            </label>
                        </div>
                        <span class="error-msg" id="err-interests" role="alert"></span>
                    </div>

                    <!-- Address / City -->
                    <div class="form-group full-width">
                        <label for="address">Address / City <span class="req">*</span></label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="Enter your street address and city"
                            required
                        ></textarea>
                        <span class="error-msg" id="err-address" role="alert"></span>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="form-group full-width">
                        <label class="terms-label">
                            <input type="checkbox" id="terms" name="terms" value="Accepted" required>
                            <span>I agree to the <a href="#terms-note" class="inline-link" onclick="return false;">Terms &amp; Conditions</a> and confirm that the information provided is accurate. <span class="req">*</span></span>
                        </label>
                        <span class="error-msg" id="err-terms" role="alert"></span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" id="resetBtn" class="btn btn-secondary">Reset Form</button>
                    <button type="submit" id="submitBtn" class="btn btn-primary">Submit Registration</button>
                </div>
            </form>
        </section>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>
</html>
