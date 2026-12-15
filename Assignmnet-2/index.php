<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StudentPortal | Online Registration</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js" defer></script>
</head>
<body>
  <header class="site-header">
    <div class="brand"><span class="brand-mark">S</span><div><strong>StudentPortal</strong><small>ONLINE REGISTRATION</small></div></div>
  </header>
  <main class="container">
    <section class="intro">
      <p class="eyebrow">APPLICATION FORM</p>
      <h1>Student Registration</h1>
      <p class="subtitle">Please complete the form below to submit your application.</p>
    </section>
    <form action="process.php" method="POST" id="registrationForm" novalidate>
      <section class="form-section">
        <div class="section-heading"><span>01</span><div><h2>Personal Information</h2><p>Enter your basic personal details.</p></div></div>
        <div class="form-grid">
          <label>Full Name <b>*</b><input type="text" name="full_name" placeholder="Enter your full name" required></label>
          <label>Date of Birth <b>*</b><input type="date" name="dob" id="dob" required></label>
          <label>Gender <b>*</b><select name="gender" required><option value="">Select gender</option><option>Female</option><option>Male</option><option>Other</option></select></label>
        </div>
      </section>
      <section class="form-section">
        <div class="section-heading"><span>02</span><div><h2>Contact Information</h2><p>Provide details so we can contact you.</p></div></div>
        <div class="form-grid">
          <label>Email Address <b>*</b><input type="email" name="email" placeholder="name@example.com" required></label>
          <label>Phone Number <b>*</b><input type="tel" name="phone" id="phone" maxlength="10" inputmode="numeric" placeholder="10-digit mobile number" required></label>
          <label class="full">Address <b>*</b><textarea name="address" rows="3" placeholder="Enter your address" required></textarea></label>
        </div>
      </section>
      <section class="form-section">
        <div class="section-heading"><span>03</span><div><h2>Academic Details</h2><p>Tell us about your education.</p></div></div>
        <div class="form-grid">
          <label>College Name <b>*</b><input type="text" name="college" placeholder="Enter college name" required></label>
          <label>Course <b>*</b><input type="text" name="course" placeholder="e.g. B.E. Computer Science" required></label>
          <label>Year of Study <b>*</b><select name="year" required><option value="">Select year</option><option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option><option>Postgraduate</option></select></label>
        </div>
      </section>
      <p class="required-note"><b>*</b> Required fields</p>
      <div class="form-actions">
        <button type="reset" class="btn btn-light">Clear Form</button>
        <button type="submit" class="btn btn-primary">Submit Registration <span>→</span></button>
      </div>
      <p id="formMessage" class="form-message" aria-live="polite"></p>
    </form>
    <footer>© 2026 StudentPortal · Online Student Registration</footer>
  </main>
</body>
</html>
