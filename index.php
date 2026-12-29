<?php

require_once 'session_config.php';
require_once 'functions.php';
require_once 'connect.php';
require_once 'blade.php';

// Search and filter values
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

// Pagination settings
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 2;

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(Course.CourseName LIKE :searchTitle
                 OR Course.Description LIKE :searchDescription)';

    $params['searchTitle'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Course.LevelID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// Count total courses
$countStmt = $pdo->prepare(
    'SELECT COUNT(*)
     FROM Course
     INNER JOIN CourseLevel
     ON Course.LevelID = CourseLevel.LevelID'
     . $whereSql
);

$countStmt->execute($params);
$totalRecords = (int)$countStmt->fetchColumn();

// Calculate total pages
$totalPages = max(1, (int)ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Fetch courses
$stmt = $pdo->prepare(
    'SELECT Course.CourseID, Course.CourseName, Course.Description,
            Course.Image, Course.AltText, Course.DurationWeeks,
            Course.LevelID, CourseLevel.LevelName
     FROM Course
     INNER JOIN CourseLevel
     ON Course.LevelID = CourseLevel.LevelID'
     . $whereSql .
    ' ORDER BY Course.CourseID DESC
      LIMIT :limit OFFSET :offset'
);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Convert database rows into array
$courses = [];

foreach ($rows as $row) {
    $courses[] = [
        "id" => $row["CourseID"],
        "title" => $row["CourseName"],
        "description" => $row["Description"],
        "image" => $row["Image"],
        "alt" => $row["AltText"],
        "category" => [
            "Level" => $row["LevelName"],
            "Length" => $row["DurationWeeks"] . " weeks"
        ]
    ];
}

// Existing functions
$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);

// Get course levels for filter
$levelStmt = $pdo->query(
    'SELECT LevelID, LevelName
     FROM CourseLevel
     ORDER BY LevelID'
);

$levels = $levelStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch learning resources
$resourceStmt = $pdo->query(
    'SELECT ResourceID, CourseID, ResourceTitle,
            ResourceType, ResourceURL
     FROM Resource
     ORDER BY ResourceID DESC'
);

$resources = $resourceStmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare pagination links
$paginationLinks = [];

for ($i = 1; $i <= $totalPages; $i++) {

    $linkParams = ['page' => $i];

    if ($search !== '') {
        $linkParams['q'] = $search;
    }

    if ($filter !== '') {
        $linkParams['filter'] = $filter;
    }

    $paginationLinks[] = [
        'number' => $i,
        'url' => 'index.php?' . http_build_query($linkParams),
        'active' => ($page == $i)
    ];
}

// Send data to Blade
echo $blade->run('index', [
    'courses' => $courses,
    'beginnerCourses' => $beginnerCourses,
    'courseSummaries' => $courseSummaries,
    'totalWeeks' => $totalWeeks,
    'levels' => $levels,
    'resources' => $resources,
    'search' => $search,
    'filter' => $filter,
    'totalRecords' => $totalRecords,
    'totalPages' => $totalPages,
    'page' => $page,
    'paginationLinks' => $paginationLinks
]);

