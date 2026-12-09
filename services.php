<?php
/**
 * services.php: the IT services offered by the RossTech group.
 * Static page. The data-tooltip spans show a hover/focus hint (CSS only).
 */
$pageTitle = 'Services';
require __DIR__ . '/includes/header.php';
?>

<div class="page-title">
  <h1>Our Services</h1>
  <p>Cloud, data and network support in one place</p>
</div>

<section>
  <h2>What we offer</h2>
  <div class="card-grid">

    <article class="card">
      <img class="card-img" src="images/cloud.webp" alt="Rows of servers in a data center" width="400" height="250" loading="lazy">
      <h3>Cloud</h3>
      <p>Moving and running your systems on platforms like Azure.</p>
      <ul>
        <li>Cloud migration planning</li>
        <li>
          <span class="tooltip" tabindex="0"
                data-tooltip="Renting servers and storage over the internet">Infrastructure hosting</span>
        </li>
        <li>Cost monitoring and optimisation</li>
      </ul>
    </article>

    <article class="card">
      <img class="card-img" src="images/Data.webp" alt="Analytics dashboard with charts on a screen" width="400" height="250" loading="lazy">
      <h3>Data</h3>
      <p>Keeping your information organised, safe and recoverable.</p>
      <ul>
        <li>Database design and setup</li>
        <li>
          <span class="tooltip" tabindex="0"
                data-tooltip="Automatic copies of your data, stored safely elsewhere">Managed backups</span>
        </li>
        <li>Reporting and dashboards</li>
      </ul>
    </article>

    <article class="card">
      <img class="card-img" src="images/Network.webp" alt="Network cables connected to a switch" width="400" height="250" loading="lazy">
      <h3>Network</h3>
      <p>Fast, secure connections for offices and remote teams.</p>
      <ul>
        <li>Office network setup</li>
        <li>
          <span class="tooltip" tabindex="0"
                data-tooltip="A private, encrypted connection to your company network">VPN access</span>
        </li>
        <li>Monitoring and troubleshooting</li>
      </ul>
    </article>

  </div>
</section>

<section>
  <h2>How we work</h2>
  <ol>
    <li><strong>Listen.</strong> We learn what your systems do and where the problems are.</li>
    <li><strong>Plan.</strong> We agree on a clear scope and a budget you can track.</li>
    <li><strong>Deliver.</strong> We build, migrate or fix, and document what we did.</li>
    <li><strong>Support.</strong> We stay available when something needs attention.</li>
  </ol>
</section>

<div class="back-wrapper">
  <a href="contact.php" class="btn" title="Tell us about your project">Request a service</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>