<?php

// Include functions and database connection
require_once __DIR__ . '/includes/functions.php';


// Check that the user is an Admin
require_role('admin');


// Get all feedback records from database
$rows = feedback_rows(true);


// Calculate average feedback rating
$avg = $rows
    ? number_format(
        array_sum(array_column($rows, 'rating')) / count($rows),
        1
    )
    : '0.0';


// Count feedback that needs action
$pending = count(
    array_filter($rows, fn($r) => $r['status'] === 'Pending')
);


// Set page title
$pageTitle = 'Admin Dashboard';


// Include page header
require __DIR__ . '/includes/header.php';

?>

<!-- Admin Dashboard Title -->
<h1>Admin Dashboard</h1>

<p class="sub">
    Review student feedback and follow up on issues.
</p>


<!-- Dashboard Statistics -->
<section class="grid">

    <!-- Total Feedback -->
    <div class="card">

        <div class="label">Total Feedback</div>

        <div class="stat">
            <?= count($rows) ?>
        </div>

    </div>


    <!-- Average Rating -->
    <div class="card">

        <div class="label">Average Rating</div>

        <div class="stat">
            <?= $avg ?>/5
        </div>

    </div>


    <!-- Pending Feedback -->
    <div class="card">

        <div class="label">Needs Action</div>

        <div class="stat">
            <?= $pending ?>
        </div>

    </div>

</section>


<!-- Recent Feedback Section -->
<section class="card">

    <div class="actions" style="justify-content:space-between">

        <h2>Recent Feedback</h2>

        <a class="btn" href="my_feedback.php">
            View All
        </a>

    </div>


    <!-- Display the latest 8 feedback records -->
    <?php

    render_feedback_table(
        array_slice($rows, 0, 8),
        true
    );

    ?>

</section>


<?php

// Include page footer
require __DIR__ . '/includes/footer.php';

?>
