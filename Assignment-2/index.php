<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Online Registration</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js" defer></script>
</head>
<body>
  <header class="site-header">
    <div class="brand">Student<span>Portal</span></div>
    <div class="header-note">ONLINE REGISTRATION</div>
  </header>

  <main class="container">
    <section class="intro">
      <p class="eyebrow">WELCOME</p>
      <h1>Student Registration Form</h1>
      <p>Enter your details below to complete your registration.</p>
    </section>

    <form id="registrationForm" action="process.php" method="POST">
      <section class="form-card">
        <div class="section-heading"><span>01</span><div><h2>Personal Information</h2><p>Tell us about yourself.</p></div></div>
        <div class="form-grid">
          <div class="field full"><label for="full_name">Full Name <b>*</b></label><input id="full_name" name="full_name" type="text" placeholder="Enter your full name" required maxlength="80"></div>
          <div class="field"><label for="dob">Date of Birth <b>*</b></label><input id="dob" name="dob" type="date" required></div>
          <div class="field"><label>Gender <b>*</b></label><div class="radio-row"><label><input type="radio" name="gender" value="Female" required> Female</label><label><input type="radio" name="gender" value="Male"> Male</label><label><input type="radio" name="gender" value="Other"> Other</label></div></div>
        </div>
      </section>

      <section class="form-card">
        <div class="section-heading"><span>02</span><div><h2>Contact Information</h2><p>How can we reach you?</p></div></div>
        <div class="form-grid">
          <div class="field"><label for="email">Email Address <b>*</b></label><input id="email" name="email" type="email" placeholder="name@example.com" required maxlength="120"></div>
          <div class="field"><label for="phone">Mobile Number <b>*</b></label><input id="phone" name="phone" type="tel" placeholder="10-digit mobile number" pattern="[0-9]{10}" required></div>
          <div class="field full"><label for="address">Address <b>*</b></label><textarea id="address" name="address" rows="3" placeholder="Enter your address" required maxlength="300"></textarea></div>
        </div>
      </section>

      <section class="form-card">
        <div class="section-heading"><span>03</span><div><h2>Academic Information</h2><p>Provide your educational details.</p></div></div>
        <div class="form-grid">
          <div class="field"><label for="qualification">Current Qualification <b>*</b></label><select id="qualification" name="qualification" required><option value="">Select qualification</option><option>PUC / 12th</option><option>Diploma</option><option>Undergraduate</option><option>Postgraduate</option><option>Other</option></select></div>
          <div class="field"><label for="college">College / Institution <b>*</b></label><input id="college" name="college" type="text" placeholder="Enter institution name" required maxlength="120"></div>
          <div class="field full"><label for="course">Course / Department <b>*</b></label><input id="course" name="course" type="text" placeholder="e.g. Computer Science and Engineering" required maxlength="100"></div>
        </div>
      </section>

      <p class="required-note"><b>*</b> Required fields</p>
      <div class="form-actions"><button type="reset" class="btn btn-light">Clear Form</button><button type="submit" class="btn btn-primary">Submit Registration <span>→</span></button></div>
      <p id="formMessage" class="form-message" aria-live="polite"></p>
    </form>
    <footer>© 2026 Student Portal · Online Registration</footer>
  </main>
</body>
</html>
