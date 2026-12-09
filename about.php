<?php
/**
 * about.php: describes RossTech and the subsidiary behind the tracker.
 * Layout: hero, feature grid, team quotes, FAQ and a call-to-action band.
 * No database needed. header.php protects the page (login required).
 */
$pageTitle = 'About';
require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section>
  <div class="hero">
    <div>
      <h1>Cloud, data and network expertise, built for clarity</h1>
      <p>
        RossTech Expense Tracker is a subsidiary of <strong>RossTech</strong>, a technology
        company that solves cloud, data and network problems for businesses. We help teams
        understand where their technology money goes and keep their systems running.
      </p>
      <p><a href="contact.php" class="btn" title="Send a message to our team">Get in touch</a></p>
    </div>

    <!-- Simple preview card (sample figures only) -->
    <aside class="preview" aria-label="Example of the spending summary">
      <p class="preview-title">Example January</p>
      <div class="preview-row"><span>Cloud Services</span><strong>$1,240.00</strong></div>
      <div class="preview-row"><span>Network Equipment</span><strong>$865.50</strong></div>
      <div class="preview-row"><span>Software Licences</span><strong>$420.00</strong></div>
      <div class="preview-row total"><span>Total</span><strong>$2,525.50</strong></div>
    </aside>
  </div>
</section>

<!-- Why RossTech -->
<section>
  <h2>Why RossTech?</h2>
  <div class="card-grid">
    <article class="card">
      <h3>Easy to use</h3>
      <p>A simple interface for logging costs, so nobody needs a spreadsheet.</p>
    </article>
    <article class="card">
      <h3>Clear insights</h3>
      <p>Totals, monthly spending and a category breakdown on your dashboard.</p>
    </article>
    <article class="card">
      <h3>Daily tracking</h3>
      <p>Add, edit and search expenses as they happen, so nothing gets forgotten.</p>
    </article>
    <article class="card">
      <h3>Private by default</h3>
      <p>Passwords are hashed and each person only ever sees their own records.</p>
    </article>
    <article class="card">
      <h3>Built for IT costs</h3>
      <p>Categories for cloud, network, data, hardware, licences and client projects.</p>
    </article>
    <article class="card">
      <h3>Always available</h3>
      <p>Runs on a managed cloud database, so your data is there when you need it.</p>
    </article>
  </div>
</section>

<!-- Team quotes (sample content for the fictional company) -->
<section>
  <h2>What our team says</h2>
  <div class="card-grid">
    <blockquote class="quote">
      <p>Logging a purchase now takes seconds instead of a spreadsheet hunt.</p>
      <footer>Service desk lead</footer>
    </blockquote>
    <blockquote class="quote">
      <p>I can finally see how much our network equipment really costs each month.</p>
      <footer>Network engineer</footer>
    </blockquote>
    <blockquote class="quote">
      <p>Month-end reporting is much quicker with everything grouped by category.</p>
      <footer>Finance coordinator</footer>
    </blockquote>
  </div>
</section>

<!-- Frequently asked questions (native details/summary, no JavaScript) -->
<section>
  <h2>Frequently asked questions</h2>

  <details>
    <summary>What is RossTech Expense Tracker?</summary>
    <p>A tool for IT service teams to log and review spending on cloud, data and network work.</p>
  </details>
  <details>
    <summary>How do I get started?</summary>
    <p>Register an account, log in, and add your first expense from the Expenses page.</p>
  </details>
  <details>
    <summary>Is my data safe?</summary>
    <p>Yes. Passwords are stored as hashes, every database query is parameterised, and each user can only see their own expenses.</p>
  </details>
  <details>
    <summary>Can I add my own categories?</summary>
    <p>Administrators can add, rename and remove categories. Ask your administrator through the Contact page.</p>
  </details>
</section>

<!-- Call to action -->
<section class="cta-band">
  <h2>Ready to take control?</h2>
  <p>Add your first expense and watch your dashboard fill in.</p>
  <a href="expense-form.php" class="btn" title="Add an expense now">Add an expense</a>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>