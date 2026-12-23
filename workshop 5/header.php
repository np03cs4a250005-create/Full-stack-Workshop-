<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'SoloLearn - Student Learning Resource Platform') ?></title>

    <link rel="icon" href="favicon.ico">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body<?= !empty($bodyClass) ? ' class="' . htmlspecialchars($bodyClass) . '"' : '' ?>>

    <header class="navbar">
        <div class="branding">
            <h1 class="logo"><a href="index.php">Solo<span>Learn</span></a></h1>
            <p class="tagline">Student Learning Resource Platform</p>
        </div>

        <nav class="nav-menu">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="modules.php">Modules</a></li>
                <li><a href="multimedia.php">Multimedia</a></li>
                <li><a href="quiz.php">Daily Quiz</a></li>
                <li><a href="resources.php">Resources</a></li>
                <li><a href="add.php">Add Resource</a></li>
                <li><a href="announcements.php">Announcements</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="user-stats">
            <img src="images/profile.jpg" alt="Student Profile Avatar" class="profile-thumb">
        </div>
    </header>
