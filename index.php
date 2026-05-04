<?php
require_once 'CourseManager.php';

$manager = new CourseManager();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $link = trim($_POST['link'] ?? '');

    if (!empty($title) && !empty($category) && !empty($link)) {
        $manager->addCourse($title, $category, $link);
        header("Location: index.php");
        exit;
    }
}

$courses = $manager->getCourses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edu-Vault Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="overlay"></div>
    <div class="container">
        <header>
            <h1>Edu-Vault Dashboard</h1>
            <p>Manage your learning resources easily</p>
        </header>

        <section class="form-section glass">
            <h2>Add New Course</h2>
            <form action="index.php" method="POST">
                <div class="form-group">
                    <label for="title">Course Title</label>
                    <input type="text" id="title" name="title" required placeholder="e.g. Master PHP OOP">
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" required placeholder="e.g. Programming">
                </div>
                <div class="form-group">
                    <label for="link">Link</label>
                    <input type="url" id="link" name="link" required placeholder="https://...">
                </div>
                <button type="submit" class="btn-primary">Add Course</button>
            </form>
        </section>

        <section class="table-section glass">
            <h2>Your Courses</h2>
            <?php if (count($courses) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Link</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $course): ?>
                            <tr>
                                <td data-label="Title"><?= htmlspecialchars($course['title']) ?></td>
                                <td data-label="Category"><span class="badge"><?= htmlspecialchars($course['category']) ?></span></td>
                                <td data-label="Link">
                                    <a href="<?= htmlspecialchars($course['link']) ?>" target="_blank" class="course-link">View Course</a>
                                </td>
                                <td data-label="Action">
                                    <a href="delete_course.php?id=<?= $course['id'] ?>" class="btn-danger" onclick="return confirm('Are you sure you want to delete this course?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data">No courses found. Start adding some!</p>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
