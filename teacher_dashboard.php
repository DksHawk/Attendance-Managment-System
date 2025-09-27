<!-- teacher_dashboard.php -->
<?php
include('php/db_connection.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$teacher_id = $_SESSION['username'];

// Prepared statement for teacher data
$query_teacher = "SELECT * FROM teacher WHERE email = ?";
$stmt_teacher = mysqli_prepare($conn, $query_teacher);
mysqli_stmt_bind_param($stmt_teacher, "s", $teacher_id);
mysqli_stmt_execute($stmt_teacher);
$result_teacher = mysqli_stmt_get_result($stmt_teacher);
$teacher = mysqli_fetch_assoc($result_teacher);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <!-- Icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Custom -->
  <link rel="stylesheet" href="css/style.css" />
</head>
<body class="bg-gray-50 min-h-screen flex flex-col justify-between">
  <div>
    
      <!-- Navbar -->
  <nav class="bg-blue-700 text-white px-4 py-3 flex justify-between items-center">
    <div class="flex items-center">
      <img src="Assets/numl [Converted].png" alt="Logo" class="h-12 w-12 mr-2" />
      <h1 class="outfit text-2xl font-bold">Faculty Dashboard</h1>
    </div>
    <a href="php/logout.php" class="outfit btn bg-red-500 rounded-md text-base py-2 px-3 hover:bg-red-700">
      Logout
    </a>
  </nav>

    <!-- Teacher Info Section -->
    <div class="mx-10 mt-8 flex flex-col text-left gap-5 rounded-xl shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400 mb-8 px-5 py-5">
            <h2 class="outfit text-4xl font-semibold text-blue-600">Welcome, <?php echo htmlspecialchars($teacher['name']); ?></h2>
            <p class="outfit text-gray-600"><strong>Email:</strong> <?php echo htmlspecialchars($teacher['email']); ?></p>
            <p class="outfit text-gray-600"><strong>Department:</strong> <?php echo htmlspecialchars($teacher['dept']); ?></p>
    </div>

    <!-- Courses Table -->
    <div class="mx-10 mt-8 ">
        <h3 class="outfit text-2xl font-bold mb-4 text-blue-700">Your Courses</h3>
        <div class="text-center rounded-xl overflow-hidden shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400">
            <table class="min-w-full bg-white ">
                <thead class="bg-blue-700 text-white text-lg">
                    <tr>
                        <th class="outfit py-3 px-6">Course Code</th>
                        <th class="outfit py-3 px-6">Course Name</th>
                        <th class="outfit py-3 px-6">Semester</th>
                        <th class="outfit py-3 px-6">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $query_course = "SELECT * FROM courses WHERE courseid IN (?, ?, ?, ?)";
                    $stmt_course = mysqli_prepare($conn, $query_course);
                    mysqli_stmt_bind_param($stmt_course, "ssss", $teacher['course1'], $teacher['course2'], $teacher['course3'], $teacher['course4']);
                    mysqli_stmt_execute($stmt_course);
                    $result_courses = mysqli_stmt_get_result($stmt_course);
                    
                    while ($course = mysqli_fetch_assoc($result_courses)): ?>
                        <tr class="border-b hover:bg-gray-100 transition-all">
                            <td class="outfit py-4 px-6 text-sm text-gray-700"><?php echo htmlspecialchars($course['courseid']); ?></td>
                            <td class="outfit py-4 px-6 text-sm text-gray-700"><?php echo htmlspecialchars($course['name']); ?></td>
                            <td class="outfit py-4 px-6 text-sm text-gray-700"><?php echo htmlspecialchars($course['sem']); ?></td>
                            <td class="outfit py-4 px-6 space-x-2">
                                <button class="outfit bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-900 text-sm transition-all"
                                        onclick="window.location.href='mark_attendance.php?course_code=<?php echo $course['courseid']; ?>'">
                                    Mark Attendance
                                </button>
                                <button class="outfit bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm transition-all"
                                        onclick="window.location.href='edit_attendance.php?course_code=<?php echo $course['courseid']; ?>'">
                                    Edit Attendance
                                </button>
                                <button class="outfit bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 text-sm transition-all"
                                        onclick="window.location.href='view_attendance.php?course_code=<?php echo $course['courseid']; ?>'">
                                    View Attendance
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

    <!-- Footer -->
    <footer
      class="px-6 sm:px-10 md:px-20 w-full py-4 text-gray-500 text-sm flex flex-col md:flex-row justify-between items-center space-y-2 md:space-y-0"
    >
      <p class="outfit text-center md:text-left outfit">
        © 2024 Attendance Management System. All rights reserved.
      </p>
      <div class="flex gap-4 text-xl">
        <a
          href="https://web.facebook.com/numlhyderabad"
          class="transition-all hover:scale-125"
        >
          <i class="fa-brands fa-facebook"></i>
        </a>
        <a
          href="mailto:info@numl.edu.pk"
          class="transition-all hover:scale-125"
        >
          <i class="fa-solid fa-envelope"></i>
        </a>
        <a
          href="https://www.numl.edu.pk/"
          class="transition-all hover:scale-125"
        >
          <i class="fa-solid fa-globe"></i>
        </a>
      </div>
    </footer>
</body>
</html>
