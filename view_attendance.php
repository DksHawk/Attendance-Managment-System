<?php
// view_attendance.php
include('php/db_connection.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$teacher_id = $_SESSION['username'];
$course_code = $_GET['course_code'];

// Initialize filter variables
$student_filter = isset($_POST['student_filter']) ? $_POST['student_filter'] : '';

// Fetch course data
$query_course = "SELECT * FROM courses WHERE courseid = '$course_code'";
$result_course = mysqli_query($conn, $query_course);
$course = mysqli_fetch_assoc($result_course);

// Fetch attendance data with optional filter by student
$query_attendance = "SELECT a.*, s.name AS student_name
                     FROM attendance a
                     JOIN student s ON a.std_id = s.`roll-no`
                     WHERE a.course_id = '$course_code'";

if ($student_filter) {
    $query_attendance .= " AND (s.name LIKE '%$student_filter%' OR s.`roll-no` LIKE '%$student_filter%')";
}

$query_attendance .= " ORDER BY a.date DESC";
$result_attendance = mysqli_query($conn, $query_attendance);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance - <?php echo $course['name']; ?></title>
    <!-- Icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Custom -->
  <link rel="stylesheet" href="css/style.css" />
  <style>
    .present { 
  color: green !important; 
  font-weight: bold; 
}
.absent { 
  color: red !important; 
  font-weight: bold; 
}
  </style>
   
</head>
<body class="bg-gray-50 flex flex-col justify-between min-h-screen">
    <div>

<!-- Navbar -->
<nav class="bg-blue-700 text-white px-4 py-3 flex justify-between items-center">
    <div class="flex items-center">
      <img src="Assets/numl [Converted].png" alt="Logo" class="h-12 w-12 mr-2" />
      <h1 class="outfit text-2xl font-bold">View Attendance - <?php echo $course['name']; ?></h1>
    </div>
    <a href="teacher_dashboard.php" class="outfit btn bg-green-500 rounded-md text-base py-2 px-3 hover:bg-green-700">
    Back to Dashboard
    </a>
  </nav>




    <div class="mx-10 mt-8">
        <!-- Filter Form -->
        <div class="flex text-left gap-5 rounded-xl shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400 mb-8 px-5 py-5">
        <form method="POST" class="flex gap-5">
                <!-- Student Filter -->
                <div>
                    <label for="student_filter" class="outfit block text-base pb-2 font-semibold text-gray-700">Search by Student Name or Roll Number:</label>
                    <input type="text" name="student_filter" value="<?php echo htmlspecialchars($student_filter); ?>" 
                        class="outfit border py-2 px-4 rounded-md w-[400px]" placeholder="Enter student name or roll number">
                </div>
                <button type="submit" class="outfit bg-blue-700 hover:bg-blue-900 text-white px-8 py-2 rounded-lg mt-8">Filter</button>
            </form>
        </div>

        <h3 class="outfit text-2xl font-bold mb-4 text-blue-700">Attendance Records</h3>

        <!-- Show attendance records if available -->
        <?php if (mysqli_num_rows($result_attendance) > 0): ?>
            <table class="min-w-full text-center bg-white rounded-xl overflow-hidden shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400">
                <thead class="bg-blue-700 text-white text-lg">
                    <tr>
                        <th class="outfit py-3 px-6">Roll no</th>
                        <th class="outfit py-3 px-6">Student Name</th>
                        <th class="outfit py-3 px-6">Date</th>
                        <th class="outfit py-3 px-6">Slot</th>
                        <th class="outfit py-3 px-6">Attendance Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($attendance = mysqli_fetch_assoc($result_attendance)): ?>
                        <tr class="border-b hover:bg-gray-100">
                            <td class="outfit py-4 px-6"><?php echo htmlspecialchars($attendance['std_id']); ?></td>
                            <td class="outfit py-4 px-6"><?php echo htmlspecialchars($attendance['student_name']); ?></td>
                            <td class="outfit py-4 px-6"><?php echo htmlspecialchars($attendance['date']); ?></td>
                            <td class="outfit py-4 px-6"><?php echo htmlspecialchars($attendance['slot']); ?></td>
                            <td class="outfit py-4 px-6">
                                <?php
                                    // Display attendance status with colors
                                    if ($attendance['attendance'] === 'p') {
                                        echo "<span class='present'>Present</span>";
                                    } else if ($attendance['attendance'] === 'a') {
                                        echo "<span class='absent'>Absent</span>";
                                    }
                                ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="outfit text-gray-500 mt-4">No attendance records found. Please apply a filter or check the data.</p>
        <?php endif; ?>
    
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
