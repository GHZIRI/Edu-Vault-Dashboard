<?php
class CourseManager {
    private $pdo;

    public function __construct($host = 'localhost', $user = 'root', $password = '') {
        try {
            // First connect without database context to create it if it doesn't exist
            $this->pdo = new PDO("mysql:host=$host", $user, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Create database
            $this->pdo->exec("CREATE DATABASE IF NOT EXISTS edu_vault CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            // Connect to the specific database
            $this->pdo->exec("USE edu_vault");

            // Create courses table
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS courses (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(255) NOT NULL,
                    category VARCHAR(255) NOT NULL,
                    link VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    }

    public function addCourse($title, $category, $link) {
        $stmt = $this->pdo->prepare("INSERT INTO courses (title, category, link) VALUES (:title, :category, :link)");
        return $stmt->execute([
            'title' => $title,
            'category' => $category,
            'link' => $link
        ]);
    }

    public function getCourses() {
        $stmt = $this->pdo->query("SELECT * FROM courses ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteCourse($id) {
        $stmt = $this->pdo->prepare("DELETE FROM courses WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
