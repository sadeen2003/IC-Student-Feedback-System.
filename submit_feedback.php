<?php

// Include functions and database connection
require_once __DIR__ . '/includes/functions.php';


// Allow only students to access this page
require_role('student');


// Initialize old feedback data
$old = null;


// Check if the student wants to edit existing feedback
if (!empty($_GET['edit'])) {

    // Retrieve feedback that belongs to the current student
    $q = $pdo->prepare("
        SELECT *
        FROM feedback
        WHERE id = ? AND student_id = ?
    ");

    $q->execute([
        $_GET['edit'],
        current_user()['id']
    ]);

    // Fetch the existing feedback record
    $old = $q->fetch();

}


// Set page title based on the operation
$pageTitle = $old
    ? 'Edit Feedback'
    : 'Submit Feedback';


// Include page header
require __DIR__ . '/includes/header.php';

?>


<!-- Page Title -->
<h1><?= e($pageTitle) ?></h1>

<p class="sub">
    Share your opinion about a course or campus service.
</p>


<!-- Feedback Form -->
<section class="card">

    <form method="post" action="actions.php">
<?= csrf_field() ?>


        <!-- Form Action -->
        <input
            type="hidden"
            name="action"
            value="save_feedback"
        >


        <!-- Feedback ID -->
        <input
            type="hidden"
            name="id"
            value="<?= e($old['id'] ?? '') ?>"
        >


        <!-- Feedback Type and Subject -->
        <div class="row">


            <!-- Feedback Type -->
            <div>

                <label>Feedback Type</label>

                <select name="type">

                    <option
                        <?= ($old['type'] ?? '') === 'Course' ? 'selected' : '' ?>
                    >
                        Course
                    </option>

                    <option
                        <?= ($old['type'] ?? '') === 'Campus Service' ? 'selected' : '' ?>
                    >
                        Campus Service
                    </option>

                </select>

            </div>


            <!-- Course or Service Name -->
            <div>

                <label>Course / Service</label>

                <input
                    name="subject"
                    required
                    maxlength="150"
                    value="<?= e($old['subject'] ?? '') ?>"
                    placeholder="Enter course or service name"
                >

            </div>

        </div>


        <!-- Rating Selection -->
        <div>

            <label>Rating (1 to 5)</label>

            <select name="rating" required>

                <option value="">Choose rating</option>


                <!-- Generate Rating Options -->
                <?php for ($i = 1; $i <= 5; $i++): ?>

                    <option
                        value="<?= $i ?>"
                        <?= (int)($old['rating'] ?? 0) === $i ? 'selected' : '' ?>
                    >

                        <?= $i ?> - <?= str_repeat('★', $i) ?>

                    </option>

                <?php endfor; ?>

            </select>

        </div>


        <!-- Student Comments -->
        <div>

            <label>Comments</label>

            <textarea
                name="comments"
                required
                minlength="5"
            ><?= e($old['comments'] ?? '') ?></textarea>

        </div>


        <!-- Form Buttons -->
        <div class="actions">


            <!-- Submit or Save Changes -->
            <button>
                <?= $old ? 'Save Changes' : 'Submit Feedback' ?>
            </button>


            <!-- Cancel Button -->
            <a
                class="btn secondary"
                href="my_feedback.php"
            >
                Cancel
            </a>

        </div>

    </form>

</section>


<?php

// Include page footer
require __DIR__ . '/includes/footer.php';

?>
