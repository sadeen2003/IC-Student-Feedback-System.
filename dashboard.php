<?php

// Include functions and database connection
require_once __DIR__ . '/includes/functions.php';


// Check that the user is a Student
require_role('student');


// Get feedback records for the current student
$rows = feedback_rows();


// Calculate total feedback
$total = count($rows);


// Count pending feedback
$pending = count(
    array_filter($rows, fn($r) => $r['status'] === 'Pending')
);


// Count responded feedback
$responded = count(
    array_filter($rows, fn($r) => $r['status'] === 'Responded')
);


// Set page title
$pageTitle = 'Student Dashboard';


// Include page header
require __DIR__ . '/includes/header.php';

?>

<!-- Student Dashboard Title -->
<h1>
    Welcome, <?= e(current_user()['name']) ?>
</h1>

<p class="sub">
    Your student feedback overview.
</p>


<!-- Dashboard Statistics -->
<section class="grid">

    <!-- Total Feedback -->
    <div class="card">

        <div class="label">Total Feedback</div>

        <div class="stat">
            <?= $total ?>
        </div>

    </div>


    <!-- Pending Feedback -->
    <div class="card">

        <div class="label">Pending</div>

        <div class="stat">
            <?= $pending ?>
        </div>

    </div>


    <!-- Responded Feedback -->
    <div class="card">

        <div class="label">Responded</div>

        <div class="stat">
            <?= $responded ?>
        </div>

    </div>

</section>


<!-- Recent Feedback Section -->
<section class="card">

    <div class="actions" style="justify-content:space-between">

        <h2>Recent Feedback</h2>

        <a class="btn" href="submit_feedback.php">
            Submit Feedback
        </a>

    </div>


    <!-- Display the latest 5 feedback records -->
    <?php

    render_feedback_table(
        array_slice($rows, 0, 5)
    );

    ?>

</section>


<?php

// Include page footer
require __DIR__ . '/includes/footer.php';

?>
