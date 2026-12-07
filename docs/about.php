<?php
/**
 * about.php: describes RossTech and the subsidiary behind the tracker.
 * No database needed. header.php protects the page (login required).
 */
$pageTitle = 'About';
require __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <h1>About RossTech</h1>
  <p>Cloud, data and network expertise, built for clarity</p>
</div>

<section>
  <h2>Who we are</h2>
  <p>
    RossTech Expense Tracker is a subsidiary of <strong>RossTech</strong>, a technology company
    that solves cloud, data and network problems for businesses. We focus on the IT services
    side of the group: helping teams understand where their technology money goes and keeping
    their systems running.
  </p>
</section>

<section>
  <h2>Why an expense tracker?</h2>
  <p>
    IT spending is easy to lose track of. Cloud subscriptions renew quietly, network equipment
    is bought in bulk, and software licences pile up. Our tracker gives every staff member one
    place to log costs by category, so managers can see at a glance how much is going to
    cloud services, hardware, licences and client projects.
  </p>
  <p>
    The same tool is used internally by our service teams, which means we build it the way
    we would want to use it ourselves.
  </p>
</section>

<section>
  <h2>Our values</h2>
  <div class="card-grid">
    <article class="card">
      <h3>Clarity</h3>
      <p>Simple categories and clear totals, so nobody needs a spreadsheet to understand spending.</p>
    </article>
    <article class="card">
      <h3>Security</h3>
      <p>Every account is private. Passwords are hashed and each person only sees their own records.</p>
    </article>
    <article class="card">
      <h3>Reliability</h3>
      <p>Built on a managed cloud database so your data stays available when you need it.</p>
    </article>
  </div>
</section>

<div class="back-wrapper">
  <a href="contact.php" class="btn" title="Send a message to our team">Get in touch</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>