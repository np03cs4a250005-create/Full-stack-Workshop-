<?php
require __DIR__ . '/connect.php';

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS wp2_Level (
        LevelID INT UNSIGNED NOT NULL AUTO_INCREMENT,
        LevelName VARCHAR(50) NOT NULL,
        PRIMARY KEY (LevelID),
        UNIQUE KEY uq_wp2_level_name (LevelName)
    ) ENGINE=InnoDB'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS wp2_Course (
        CourseID INT UNSIGNED NOT NULL AUTO_INCREMENT,
        Title VARCHAR(100) NOT NULL,
        Description VARCHAR(5000) NOT NULL,
        ImagePath VARCHAR(255) DEFAULT NULL,
        ImageAlt VARCHAR(255) DEFAULT NULL,
        DurationWeeks INT UNSIGNED NOT NULL,
        Tag VARCHAR(100) DEFAULT NULL,
        IconText VARCHAR(50) DEFAULT NULL,
        IconClass VARCHAR(100) DEFAULT NULL,
        IsFeatured TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
        LinkText VARCHAR(100) DEFAULT NULL,
        LinkHref VARCHAR(255) DEFAULT NULL,
        LevelID INT UNSIGNED NOT NULL,
        PRIMARY KEY (CourseID),
        CONSTRAINT fk_wp2_course_level
            FOREIGN KEY (LevelID) REFERENCES wp2_Level(LevelID)
    ) ENGINE=InnoDB'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS wp2_Topic (
        TopicID INT UNSIGNED NOT NULL AUTO_INCREMENT,
        CourseID INT UNSIGNED NOT NULL,
        TopicText VARCHAR(255) NOT NULL,
        PRIMARY KEY (TopicID),
        CONSTRAINT fk_wp2_topic_course
            FOREIGN KEY (CourseID) REFERENCES wp2_Course(CourseID)
            ON DELETE CASCADE
    ) ENGINE=InnoDB'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS wp2_Announcement (
        AnnouncementID INT UNSIGNED NOT NULL AUTO_INCREMENT,
        CourseID INT UNSIGNED NOT NULL,
        AnnouncementDate DATE NOT NULL,
        Title VARCHAR(100) NOT NULL,
        Message VARCHAR(255) NOT NULL,
        PRIMARY KEY (AnnouncementID),
        CONSTRAINT fk_wp2_announcement_course
            FOREIGN KEY (CourseID) REFERENCES wp2_Course(CourseID)
            ON DELETE CASCADE
    ) ENGINE=InnoDB'
);

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS wp2_Resource (
        ResourceID INT UNSIGNED NOT NULL AUTO_INCREMENT,
        CourseID INT UNSIGNED NOT NULL,
        Title VARCHAR(150) NOT NULL,
        ResourceType VARCHAR(50) NOT NULL,
        ResourceURL VARCHAR(500) NOT NULL,
        ThumbnailFile VARCHAR(255) NULL,
        PRIMARY KEY (ResourceID),
        CONSTRAINT fk_wp2_resource_course
            FOREIGN KEY (CourseID) REFERENCES wp2_Course(CourseID)
            ON DELETE CASCADE
    ) ENGINE=InnoDB'
);

$resourceColumns = $pdo->query(
    "SHOW COLUMNS FROM wp2_Resource LIKE 'ThumbnailFile'"
)->fetchAll();
if (!$resourceColumns) {
    $pdo->exec(
        'ALTER TABLE wp2_Resource ADD ThumbnailFile VARCHAR(255) NULL'
    );
}

$levelInsert = $pdo->prepare('INSERT IGNORE INTO wp2_Level (LevelName) VALUES (:name)');
foreach (['Beginner', 'Intermediate', 'Advanced'] as $levelName) {
    $levelInsert->execute(['name' => $levelName]);
}

if ((int) $pdo->query('SELECT COUNT(*) FROM wp2_Course')->fetchColumn() === 0) {
    $levelIds = $pdo->query(
        'SELECT LevelName, LevelID FROM wp2_Level'
    )->fetchAll(PDO::FETCH_KEY_PAIR);

    $courseInsert = $pdo->prepare(
        'INSERT INTO wp2_Course
            (Title, Description, ImagePath, ImageAlt, DurationWeeks, Tag, IconText, IconClass,
             IsFeatured, LinkText, LinkHref, LevelID)
         VALUES
            (:title, :description, :image_path, :image_alt, :duration_weeks, :tag,
             :icon_text, :icon_class, :is_featured, :link_text, :link_href, :level_id)'
    );

    $courses = [
        ['HTML & CSS Fundamentals', 'Build accessible, responsive web pages with semantic HTML and modern CSS.', 'Beginner', 6, 1],
        ['JavaScript Essentials', 'Learn JavaScript fundamentals, DOM interaction, and asynchronous programming.', 'Beginner', 8, 1],
        ['PHP and MySQL', 'Create dynamic applications using PHP, PDO, and relational databases.', 'Intermediate', 8, 1],
        ['Full Stack Project', 'Design and build a complete responsive web application from front to back.', 'Advanced', 10, 1],
    ];

    foreach ($courses as [$title, $description, $levelName, $duration, $featured]) {
        $courseInsert->execute([
            'title' => $title,
            'description' => $description,
            'image_path' => 'images/fullstack.svg',
            'image_alt' => $title,
            'duration_weeks' => $duration,
            'tag' => $levelName,
            'icon_text' => '',
            'icon_class' => '',
            'is_featured' => $featured,
            'link_text' => 'View Learning Materials',
            'link_href' => 'resources.php',
            'level_id' => $levelIds[$levelName],
        ]);

        $courseId = (int) $pdo->lastInsertId();
        $topicInsert = $pdo->prepare(
            'INSERT INTO wp2_Topic (CourseID, TopicText) VALUES (:course_id, :topic)'
        );

        foreach ([
            'Core concepts and terminology',
            'Hands-on guided practice',
            'Assignment and review',
        ] as $topic) {
            $topicInsert->execute(['course_id' => $courseId, 'topic' => $topic]);
        }

        $resourceInsert = $pdo->prepare(
            'INSERT INTO wp2_Resource (CourseID, Title, ResourceType, ResourceURL)
             VALUES (:course_id, :title, :resource_type, :resource_url)'
        );
        $resourceInsert->execute([
            'course_id' => $courseId,
            'title' => $title . ' reference',
            'resource_type' => 'Documentation',
            'resource_url' => 'https://developer.mozilla.org/',
        ]);
    }
}

echo "Database '$db' and project tables are ready.\n";
