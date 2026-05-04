<?php
require_once 'CourseManager.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $manager = new CourseManager();
    $manager->deleteCourse($_GET['id']);
}

header("Location: index.php");
exit;
