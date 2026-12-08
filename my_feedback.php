<?php

// Include functions and database connection
require_once __DIR__ . '/includes/functions.php';


// Check if user is logged in
require_login();


// Check if current user is Admin
$admin = current_user()['role'] === 'admin';


// Get feedback records based on user role
$rows = feedback_rows($admin);


// Set page title based on user role
$pageTitle = $admin
    ? 'All Student Feedback'
    : 'My Feedback History';


// Include page header
require __DIR__ . '/includes/header.php';

?>


<!-- Page Title -->
<h1><?= e($pageTitle) ?></h1>

<p class="sub">
    Search and filter submitted feedback.
</p>


<!-- Feedback Section -->
<section class="card">


    <!-- Search and Filter Controls -->
    <div class="filters">


        <!-- Search Input -->
        <input
            id="q"
            placeholder="Search subject, comments or student"
        >


        <!-- Status Filter -->
        <select id="st">

            <option value="">All statuses</option>

            <option>Pending</option>

            <option>Reviewed</option>

            <option>Responded</option>

        </select>


        <!-- Feedback Type Filter -->
        <select id="ty">

            <option value="">All types</option>

            <option>Course</option>

            <option>Campus Service</option>

        </select>

    </div>


    <!-- Feedback Table -->
    <div class="tablewrap">

        <table id="feedbackTable">


            <!-- Table Headers -->
            <thead>

                <tr>

                    <th>Date</th>


                    <!-- Show Student Column for Admin -->
                    <?php if ($admin): ?>

                        <th>Student</th>

                    <?php endif; ?>


                    <th>Type</th>

                    <th>Subject</th>

                    <th>Rating</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>


            <!-- Table Data -->
            <tbody>


                <!-- Loop Through Feedback Records -->
                <?php foreach ($rows as $f): ?>

                    <tr
                        data-search="<?= e(strtolower(
                            $f['subject'] . ' ' .
                            $f['comments'] . ' ' .
                            $f['student_name']
                        )) ?>"

                        data-status="<?= e($f['status']) ?>"

                        data-type="<?= e($f['type']) ?>"
                    >


                        <!-- Feedback Date -->
                        <td>
                            <?= e($f['feedback_date']) ?>
                        </td>


                        <!-- Student Name for Admin -->
                        <?php if ($admin): ?>

                            <td>
                                <?= e($f['student_name']) ?>
                            </td>

                        <?php endif; ?>


                        <!-- Feedback Type -->
                        <td>
                            <?= e($f['type']) ?>
                        </td>


                        <!-- Feedback Subject -->
                        <td>
                            <?= e($f['subject']) ?>
                        </td>


                        <!-- Feedback Rating -->
                        <td>
                            <?= str_repeat('★', (int)$f['rating']) ?>
                        </td>


                        <!-- Feedback Status -->
                        <td>
                            <?= status_badge($f['status']) ?>
                        </td>


                        <!-- View Details Link -->
                        <td>

                            <a href="detail.php?id=<?= urlencode($f['id']) ?>">
                                View
                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>


            </tbody>

        </table>

    </div>

</section>


<?php

// Include page footer
require __DIR__ . '/includes/footer.php';

?>

