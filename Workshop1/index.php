<?php
require_once 'functions.php';
require_once 'functions.php'; // safe to call twice with require_once

$featuredCourses = [
    [
        "badge" => "01",
        "title" => "HTML Structure & Page Layouts",
        "description" => "Notes on semantic tags, putting sections in order, and using Flexbox and Grid without making the layout messy.",
        "image" => "https://placehold.co/660x290/DCE7E4/1E292B?text=Web+Basics",
        "alt" => "Sketch of webpage sections, header, sidebar, and cards",
        "category" => [
            "Topic" => "Web",
            "Level" => "Beginner",
            "Length" => formatDuration(4)
        ],
        "link" => "#study-tips",
        "linkText" => "Go to tips",
        "featured" => true
    ],
    [
        "badge" => "02",
        "title" => "Uploading Files & Testing Links",
        "description" => "Quick reminders on folder paths, checking live pages in the browser, and spotting broken links.",
        "image" => "https://placehold.co/440x250/F3E5D8/3A2A1D?text=Servers",
        "alt" => "Simple diagram showing a laptop connecting to a server",
        "category" => [
            "Topic" => "Servers",
            "Level" => "Beginner",
            "Length" => formatDuration(2)
        ],
        "link" => "#study-tips",
        "linkText" => "Go to tips",
        "featured" => false
    ],
    [
        "badge" => "03",
        "title" => "Basic Tables & Keys",
        "description" => "Short notes on how tables connect and how to write clear queries without overcomplicating things.",
        "image" => "https://placehold.co/440x250/E2E8F0/1E293B?text=Databases",
        "alt" => "Rows and columns of a simple table",
        "category" => [
            "Topic" => "Data",
            "Level" => "Intermediate",
            "Length" => formatDuration(5)
        ],
        "link" => "#study-tips",
        "linkText" => "Go to tips",
        "featured" => false
    ],
    [
        "badge" => "04",
        "title" => "Saving Versions & Branches",
        "description" => "Basic commands I use when saving progress and keeping track of changes as I go.",
        "image" => "https://placehold.co/440x250/E8E2F4/2E2344?text=Git+Notes",
        "alt" => "Timeline lines representing branches and saves",
        "category" => [
            "Topic" => "Git",
            "Level" => "Beginner",
            "Length" => formatDuration(1)
        ],
        "link" => "#media",
        "linkText" => "Check media",
        "featured" => false
    ],
    [
        "badge" => "05",
        "title" => "Short Revision Summaries",
        "description" => "Key points written in plain words so I can review fast instead of re-reading long pages.",
        "image" => "https://placehold.co/440x250/F7E3E8/4A1D2B?text=Revision",
        "alt" => "Highlighted study summary and practice notes",
        "category" => [
            "Topic" => "Exam Prep",
            "Level" => "Intermediate",
            "Length" => formatDuration(3)
        ],
        "link" => "#sidebar-info",
        "linkText" => "See reminders",
        "featured" => false
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EktaBTM — Study Notes &amp; Resources</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <div class="nav-wrap">
      <a href="#" class="site-logo">EktaBTM</a>
      <nav aria-label="Main navigation">
        <ul class="nav-list">
          <li><a href="#notes">Notes</a></li>
          <li><a href="#study-tips">Study Tips</a></li>
          <li><a href="#media">Media</a></li>
          <li><a href="#sidebar-info">Reminders</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="page-grid">

    <div class="main-col">

      <section class="intro-banner">
        <div class="intro-text">
          <p class="small-label">My Study Hub</p>
          <h1>EktaBTM</h1>
          <p>A simple place where I keep my class notes, revision sheets, and quick media guides so I don't lose track of things before exams or labs.</p>
          <div class="btn-row">
            <a href="#notes" class="btn-main">See Study Notes</a>
            <a href="#study-tips" class="btn-ghost">Study Tips</a>
          </div>
        </div>
        <figure class="intro-photo">
          <img src="https://placehold.co/540x360/2B3A42/F5F2EB?text=Desk+Notes" alt="Notebook, pen, and study sheets on a desk">
          <figcaption>Keeping my weekly notes in one spot makes revising much easier.</figcaption>
        </figure>
      </section>

      <section class="block" id="notes">
        <h2>Study Notes &amp; Topics</h2>

        <div class="cards-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="note-card<?= $course["featured"] ? " featured-note" : "" ?>">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="note-body">
                <div class="note-top">
                  <span class="badge"><?= $course["badge"] ?></span>
                  <span class="topic-tag"><?= $course["category"]["Topic"] ?> · <?= $course["category"]["Level"] ?> · <?= $course["category"]["Length"] ?></span>
                </div>
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <a href="<?= $course["link"] ?>" class="more-link"><?= $course["linkText"] ?> &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="block" id="beginner-notes">
        <h2>Beginner Topics</h2>

        <div class="cards-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="note-card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="note-body">
                <div class="note-top">
                  <span class="badge"><?= $course["badge"] ?></span>
                  <span class="topic-tag"><?= $course["category"]["Level"] ?> · <?= $course["category"]["Length"] ?></span>
                </div>
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <a href="<?= $course["link"] ?>" class="more-link"><?= $course["linkText"] ?> &rarr;</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="block" id="study-tips">
        <h2>How I Check My Work</h2>

        <figure class="tip-figure">
          <img src="https://placehold.co/800x300/E6ECEA/1E292B?text=Screen+Sizes+Check" alt="Phone, tablet, and laptop screen outlines side by side">
          <figcaption>Figure 1: Checking smaller and larger screen widths helps catch squished text early.</figcaption>
        </figure>

        <div class="tip-box">
          <h3>Topics at a Glance</h3>
          <ul class="tip-list">
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= $summary ?></li>
            <?php endforeach; ?>
          </ul>
          <p style="margin-top: 0.75rem; margin-bottom: 0;"><strong>Total study time: <?= $totalWeeks ?> weeks</strong></p>
        </div>

        <div class="tip-box" style="margin-top: 1rem;">
          <h3>Simple Habits That Help</h3>
          <ul class="tip-list">
            <li>Write plain, clear notes I can actually understand two weeks later.</li>
            <li>Resize the browser window to check how things stack on smaller screens.</li>
            <li>Keep styles tidy so fixing one color or spacing rule doesn't break five other things.</li>
          </ul>
        </div>
      </section>

      <section class="block" id="media">
        <h2>Video &amp; Audio</h2>

        <div class="media-row">
          <article class="note-card">
            <div class="note-body">
              <div class="note-top">
                <span class="badge">A</span>
                <span class="topic-tag">Video</span>
              </div>
              <h3>Quick Screen Walkthrough</h3>
              <p>Sample video clip with controls enabled for testing media playback.</p>
              <video controls>
                <source src="public/study-video.mp4" type="video/mp4">
                Your browser does not support video playback.
              </video>
            </div>
          </article>

          <article class="note-card">
            <div class="note-body">
              <div class="note-top">
                <span class="badge">B</span>
                <span class="topic-tag">Audio</span>
              </div>
              <h3>Study Audio Track</h3>
              <p>Sample audio clip with controls enabled for listening while reviewing notes.</p>
              <audio controls>
                <source src="audio/coding-audio.wav" type="audio/wav">
                Your browser does not support audio playback.
              </audio>
            </div>
          </article>
        </div>
      </section>

    </div>

    <aside class="side-box" id="sidebar-info">
      <p class="small-label">Reminders</p>
      <h2>Study Notes Sidebar</h2>

      <figure class="side-figure">
        <img src="https://placehold.co/400x220/F5E6C4/3B2D12?text=Study+Plan" alt="Small notebook and reminder sticky note">
        <figcaption>Figure 2: Breaking study time into short chunks beats cramming.</figcaption>
      </figure>

      <p>Extra study reminders and weekly goals so everything stays organized in one place.</p>

      <h3>Daily Routine</h3>
      <dl class="routine-list">
        <dt>Daytime</dt>
        <dd>Read class notes and mark confusing parts</dd>
        <dt>Evening</dt>
        <dd>Practice exercises and test my work</dd>
        <dt>Before Bed</dt>
        <dd>Quick 10-minute recap of main ideas</dd>
      </dl>

      <a href="#notes" class="btn-ghost side-btn">Back to Notes</a>
    </aside>

  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <div>
        <p class="footer-title">EktaBTM</p>
        <p class="footer-note">Student learning notes &amp; study resources (HTML &amp; PHP/CSS).</p>
      </div>
      <div class="footer-nav">
        <a href="#notes">Notes</a>
        <a href="#study-tips">Study Tips</a>
        <a href="#media">Media</a>
        <a href="#sidebar-info">Reminders</a>
      </div>
    </div>
  </footer>

</body>
</html>