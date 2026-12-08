<?php

// Include functions and database connection
require_once __DIR__ . '/includes/functions.php';

// Allow only admins to access this page
require_role('admin');


// Retrieve all feedback records
$rows = feedback_rows(true);


// Calculate total feedback count
$n = count($rows);


// Calculate average rating
$avg = $n
    ? number_format(
        array_sum(array_column($rows, 'rating')) / $n,
        1
    )
    : '0.0';


// Set page title
$pageTitle = 'Summary Report';


// Include page header
require __DIR__ . '/includes/header.php';

?>


<!-- Page Title -->
<h1>Summary Report</h1>

<p class="sub">
    Overview of feedback ratings and status distribution.
</p>


<!-- Main Statistics Cards -->
<section class="grid">


    <!-- Total Feedback -->
    <div class="card">

        <div class="label">Total Feedback</div>

        <div class="stat">
            <?= $n ?>
        </div>

    </div>


    <!-- Average Rating -->
    <div class="card">

        <div class="label">Average Rating</div>

        <div class="stat">
            <?= $avg ?>/5
        </div>

    </div>


    <!-- Five-star Ratings -->
    <div class="card">

        <div class="label">Five-star Ratings</div>

        <div class="stat">
            <?= count(
                array_filter(
                    $rows,
                    fn($r) => (int)$r['rating'] === 5
                )
            ) ?>
        </div>

    </div>


</section>


<!-- Feedback Status and Ratings Charts -->
<section class="two">


    <!-- Feedback by Status -->
    <div class="card">

        <h2>Feedback by Status</h2>


        <?php foreach (['Pending', 'Reviewed', 'Responded'] as $status): ?>

            <?php

            // Count feedback records for the current status
            $count = count(
                array_filter(
                    $rows,
                    fn($r) => $r['status'] === $status
                )
            );


            // Calculate status percentage
            $pct = $n
                ? round($count / $n * 100)
                : 0;

            ?>


            <div class="chartrow">

                <span>
                    <?= e($status) ?>
                </span>


                <!-- Status Progress Bar -->
                <div class="bar">

                    <span style="width:<?= $pct ?>%"></span>

                </div>


                <!-- Status Count -->
                <b>
                    <?= $count ?>
                </b>

            </div>


        <?php endforeach; ?>


    </div>


    <!-- Ratings Distribution -->
    <div class="card">

        <h2>Ratings Distribution</h2>


        <?php foreach ([5, 4, 3, 2, 1] as $rating): ?>

            <?php

            // Count feedback records for the current rating
            $count = count(
                array_filter(
                    $rows,
                    fn($r) => (int)$r['rating'] === $rating
                )
            );


            // Calculate rating percentage
            $pct = $n
                ? round($count / $n * 100)
                : 0;

            ?>


            <div class="chartrow">

                <span>
                    <?= $rating ?> Stars
                </span>


                <!-- Rating Progress Bar -->
                <div class="bar">

                    <span style="width:<?= $pct ?>%"></span>

                </div>


                <!-- Rating Count -->
                <b>
                    <?= $count ?>
                </b>

            </div>


        <?php endforeach; ?>


    </div>


</section>


<!-- Feedback by Course or Campus Service -->
<section class="card">

    <h2>Feedback by Course / Service</h2>


    <?php

    // Initialize groups array
    $groups = [];


    // Group feedback ratings by subject
    foreach ($rows as $r) {

        $groups[$r['subject']][] = (int)$r['rating'];

    }


    ?>


    <?php if (!$groups): ?>


        <!-- Display message when there is no feedback -->
        <div class="empty">
            No data available.
        </div>


    <?php else: ?>


        <!-- Subject Statistics Table -->
        <div class="tablewrap">

            <table>

                <tr>

                    <th>Subject</th>

                    <th>Count</th>

                    <th>Average Rating</th>

                </tr>


                <?php foreach ($groups as $subject => $ratings): ?>

                    <tr>


                        <!-- Subject Name -->
                        <td>
                            <?= e($subject) ?>
                        </td>


                        <!-- Total Feedback for Subject -->
                        <td>
                            <?= count($ratings) ?>
                        </td>


                        <!-- Average Subject Rating -->
                        <td>
                            <?= number_format(
                                array_sum($ratings) / count($ratings),
                                1
                            ) ?>
                        </td>


                    </tr>

                <?php endforeach; ?>


            </table>

        </div>


    <?php endif; ?>


</section>


<?php

// Include page footer
require __DIR__ . '/includes/footer.php';

?>
