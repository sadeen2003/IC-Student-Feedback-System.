<?php

// Include functions and database connection
require_once __DIR__ . '/includes/functions.php';


// Check if user is logged in
require_login();


// Get feedback ID from URL
$id = $_GET['id'] ?? '';


// Search for feedback in database
$q = $pdo->prepare(
    "SELECT * FROM feedback WHERE id=?"
);

$q->execute([$id]);

$f = $q->fetch();


// Check if feedback exists and user has permission to view it
if (
    !$f ||
    (
        current_user()['role'] !== 'admin' &&
        $f['student_id'] !== current_user()['id']
    )
) {

    header('Location: my_feedback.php');
    exit;
}


// Check if current user is Admin
$admin = current_user()['role'] === 'admin';


// Set page title
$pageTitle = 'Feedback Details';


// Include page header
require __DIR__ . '/includes/header.php';

?>


<!-- Feedback Details Title -->
<h1>Feedback Details</h1>

<p class="sub">
    Review the submitted feedback and its current status.
</p>


<!-- Feedback Information -->
<section class="card">

    <div class="row">

        <!-- Student Information -->
        <div>

            <p>
                <b>Student:</b>
                <?= e($f['student_name']) ?>
            </p>

            <p>
                <b>Type:</b>
                <?= e($f['type']) ?>
            </p>

            <p>
                <b>Subject:</b>
                <?= e($f['subject']) ?>
            </p>

        </div>


        <!-- Feedback Information -->
        <div>

            <p>
                <b>Date:</b>
                <?= e($f['feedback_date']) ?>
            </p>

            <p>
                <b>Rating:</b>
                <?= str_repeat('★', (int)$f['rating']) ?>
            </p>

            <p>
                <b>Status:</b>
                <?= status_badge($f['status']) ?>
            </p>

        </div>

    </div>


    <!-- Student Comments -->
    <h2>Comments</h2>

    <p>
        <?= nl2br(e($f['comments'])) ?>
    </p>


    <!-- Display Admin Response -->
    <?php if ($f['response']): ?>

        <div class="notice success">

            <b>Admin response:</b>

            <br>

            <?= nl2br(e($f['response'])) ?>

        </div>

    <?php endif; ?>


    <!-- Admin Section -->
    <?php if ($admin): ?>

        <form method="post" action="actions.php">
<?= csrf_field() ?>

            <!-- Action Type -->
            <input
                type="hidden"
                name="action"
                value="review_feedback"
            >


            <!-- Feedback ID -->
            <input
                type="hidden"
                name="id"
                value="<?= e($f['id']) ?>"
            >


            <!-- Update Feedback Status -->
            <div>

                <label>Update Status</label>

                <select name="status">

                    <?php foreach (
                        ['Pending', 'Reviewed', 'Responded'] as $v
                    ): ?>

                        <option
                            <?= $f['status'] === $v ? 'selected' : '' ?>
                        >
                            <?= $v ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <!-- Admin Response -->
            <div>

                <label>Admin Response</label>

                <textarea name="response"><?= e($f['response']) ?></textarea>

            </div>


            <!-- Save Changes -->
            <button>
                Save Response & Status
            </button>

        </form>


    <?php else: ?>


        <!-- Student Actions -->
        <div class="actions">


            <!-- Edit Feedback -->
            <a
                class="btn"
                href="submit_feedback.php?edit=<?= urlencode($f['id']) ?>"
            >
                Edit Feedback
            </a>


            <!-- Delete Feedback -->
            <form
                method="post"
                action="actions.php"
                onsubmit="return confirm('Delete this feedback?')"
            >
<?= csrf_field() ?>

                <input
                    type="hidden"
                    name="action"
                    value="delete_feedback"
                >

                <input
                    type="hidden"
                    name="id"
                    value="<?= e($f['id']) ?>"
                >

                <button class="danger">
                    Delete Feedback
                </button>

            </form>


            <!-- Back Button -->
            <a
                class="btn secondary"
                href="my_feedback.php"
            >
                Back
            </a>

        </div>

    <?php endif; ?>

</section>


<?php

// Include page footer
require __DIR__ . '/includes/footer.php';

?>
