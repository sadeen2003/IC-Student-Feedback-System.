<?php

// Include functions and database connection
require_once __DIR__ . '/includes/functions.php';


// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Reject forged or expired form submissions before processing any action.
verify_csrf();

// Get the requested action
$action = $_POST['action'] ?? '';


// ==========================================
// 1. REGISTER - Create a new student account
// ==========================================

if ($action === 'register') {

    // Get registration form data
    $name  = trim($_POST['name'] ?? '');
    $id    = trim($_POST['id'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pw    = $_POST['password'] ?? '';

    // Validate registration fields
    if (
        strlen($name) < 3 ||
        !preg_match('/^[A-Za-z0-9-]{4,20}$/', $id) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($pw) < 8
    ) {
        flash(
            'Please check the form fields. Password must be at least 8 characters.',
            'error'
        );

        header('Location: register.php');
        exit;
    }

    // Check if Student ID exists in university records
    $q = $pdo->prepare(
        "SELECT student_id FROM student_registry WHERE student_id=?"
    );

    $q->execute([$id]);

    if (!$q->fetch()) {

        flash(
            'This Student ID was not found in the YIC student records.',
            'error'
        );

        header('Location: register.php');
        exit;
    }

    // Check if Student ID or email is already registered
    $q = $pdo->prepare(
        "SELECT id FROM users WHERE id=? OR email=?"
    );

    $q->execute([$id, $email]);

    if ($q->fetch()) {

        flash(
            'Student ID or email is already registered.',
            'error'
        );

        header('Location: register.php');
        exit;
    }

    // Insert new student account into database
    $q = $pdo->prepare(
        "INSERT INTO users(id,name,email,password_hash,role)
         VALUES(?,?,?,?, 'student')"
    );

    $q->execute([
        $id,
        $name,
        $email,
        password_hash($pw, PASSWORD_DEFAULT)
    ]);

    flash('Account created successfully. Please sign in.');

    header('Location: login.php');
    exit;
}


// ==========================================
// 2. LOGIN - Authenticate user
// ==========================================

if ($action === 'login') {

    // Get login form data
    $identity = trim($_POST['identity'] ?? '');
    $pw = $_POST['password'] ?? '';

    // Find user by email or ID
    $q = $pdo->prepare(
        "SELECT * FROM users WHERE email=? OR id=?"
    );

    $q->execute([$identity, $identity]);

    $u = $q->fetch();

    // Verify user credentials
    if (!$u || !password_verify($pw, $u['password_hash'])) {

        flash('Invalid ID/email or password.', 'error');

        header('Location: login.php');
        exit;
    }

    // Verify student ID in university records
    if ($u['role'] === 'student') {

        $q = $pdo->prepare(
            "SELECT student_id FROM student_registry WHERE student_id=?"
        );

        $q->execute([$u['id']]);

        if (!$q->fetch()) {

            flash(
                'Student ID is not in the university records.',
                'error'
            );

            header('Location: login.php');
            exit;
        }
    }

    // Regenerate session ID for security
    session_regenerate_id(true);

    // Store user information in session
    $_SESSION['user'] = [
        'id'    => $u['id'],
        'name'  => $u['name'],
        'email' => $u['email'],
        'role'  => $u['role']
    ];

    // Redirect to homepage
    header('Location: index.php');
    exit;
}


// ==========================================
// 3. SAVE FEEDBACK - Submit or update feedback
// ==========================================

if ($action === 'save_feedback') {

    // Only students can submit feedback
    require_role('student');

    // Get feedback form data
    $id       = trim($_POST['id'] ?? '');
    $type     = $_POST['type'] ?? '';
    $subject  = trim($_POST['subject'] ?? '');
    $rating   = (int)($_POST['rating'] ?? 0);
    $comments = trim($_POST['comments'] ?? '');

    // Validate feedback fields
    if (
        !in_array($type, ['Course', 'Campus Service'], true) ||
        $subject === '' ||
        $rating < 1 ||
        $rating > 5 ||
        strlen($comments) < 5
    ) {

        flash(
            'Please complete all fields and select a rating from 1 to 5.',
            'error'
        );

        header('Location: submit_feedback.php');
        exit;
    }

    // Check if feedback already exists
    if ($id) {

        // Update existing feedback
        $q = $pdo->prepare(
            "UPDATE feedback
             SET type=?, subject=?, rating=?, comments=?,
                 feedback_date=?, status='Pending'
             WHERE id=? AND student_id=?"
        );

        $q->execute([
            $type,
            $subject,
            $rating,
            $comments,
            date('d M Y'),
            $id,
            current_user()['id']
        ]);

        flash('Feedback updated successfully.');

    } else {

        // Generate unique feedback ID
        $fid = 'FB' . date('YmdHis') . random_int(100, 999);

        // Insert new feedback into database
        $q = $pdo->prepare(
            "INSERT INTO feedback
             (id, student_id, student_name, type, subject,
              rating, comments, feedback_date, status, response)
             VALUES(?,?,?,?,?,?,?,?, 'Pending','')"
        );

        $q->execute([
            $fid,
            current_user()['id'],
            current_user()['name'],
            $type,
            $subject,
            $rating,
            $comments,
            date('d M Y')
        ]);

        flash('Feedback submitted successfully.');
    }

    // Redirect to student feedback page
    header('Location: my_feedback.php');
    exit;
}


// ==========================================
// 4. DELETE FEEDBACK - Delete student feedback
// ==========================================

if ($action === 'delete_feedback') {

    // Only students can delete feedback
    require_role('student');

    // Delete feedback belonging to current student
    $q = $pdo->prepare(
        "DELETE FROM feedback WHERE id=? AND student_id=?"
    );

    $q->execute([
        $_POST['id'] ?? '',
        current_user()['id']
    ]);

    // Display result message
    flash(
        $q->rowCount() ? 'Feedback deleted.' : 'Feedback not found.'
    );

    header('Location: my_feedback.php');
    exit;
}


// ==========================================
// 5. REVIEW FEEDBACK - Admin reviews feedback
// ==========================================

if ($action === 'review_feedback') {

    // Only admins can review feedback
    require_role('admin');

    // Get status and response
    $status = $_POST['status'] ?? 'Pending';
    $response = trim($_POST['response'] ?? '');

    // Validate feedback status
    if (!in_array($status, ['Pending', 'Reviewed', 'Responded'], true)) {

        flash('Invalid status.', 'error');

        header('Location: my_feedback.php');
        exit;
    }

    // Update feedback status and admin response
    $q = $pdo->prepare(
        "UPDATE feedback SET status=?, response=? WHERE id=?"
    );

    $q->execute([
        $status,
        $response,
        $_POST['id'] ?? ''
    ]);

    flash('Feedback status and response saved.');

    // Redirect to feedback details
    header(
        'Location: detail.php?id=' . urlencode($_POST['id'] ?? '')
    );

    exit;
}


// Redirect if action is not recognized
header('Location: index.php');
exit;

