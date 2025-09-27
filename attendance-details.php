<!-- Attendence_details.php -->
<?php
// Include database connection
include 'php/db_connection.php';

// Check if roll number is provided
if (!isset($_GET['roll_no']) || empty($_GET['roll_no'])) {
    echo "No roll number provided!";
    exit;
}

$roll_no = mysqli_real_escape_string($conn, $_GET['roll_no']); // Sanitize input

// Fetch student details
$studentQuery = "SELECT * FROM student WHERE `roll-no` = '$roll_no'";
$studentResult = mysqli_query($conn, $studentQuery);

if (!$studentResult || mysqli_num_rows($studentResult) === 0) {
    echo "Student not found!";
    exit;
}

$student = mysqli_fetch_assoc($studentResult);

// Fetch detailed attendance records
$attendanceQuery = "SELECT course_id, date, slot, attendance 
                    FROM attendance 
                    WHERE std_id = '$roll_no'";
$attendanceResult = mysqli_query($conn, $attendanceQuery);

// Group attendance by course
$attendanceByCourse = [];
while ($row = mysqli_fetch_assoc($attendanceResult)) {
    $courseCode = $row['course_id'];

    if (!isset($attendanceByCourse[$courseCode])) {
        // Fetch course name from the course table
        $courseQuery = "SELECT name FROM courses WHERE courseid = '$courseCode'";
        $courseResult = mysqli_query($conn, $courseQuery);
        $courseName = $courseResult && mysqli_num_rows($courseResult) > 0 
            ? mysqli_fetch_assoc($courseResult)['name'] 
            : $courseCode; // Use code if name not found

        $attendanceByCourse[$courseCode] = [
            'course_name' => $courseName,
            'total' => 0,
            'present' => 0,
            'records' => [],
        ];
    }
    $attendanceByCourse[$courseCode]['total']++;
    if (strtolower($row['attendance']) === 'p') {
        $attendanceByCourse[$courseCode]['present']++;
    }
    $attendanceByCourse[$courseCode]['records'][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance Details</title>
     <!-- Icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Custom -->
  <link rel="stylesheet" href="css/style.css" />
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col justify-between ">
<div>
<!-- Navbar -->
<nav class="bg-blue-700 text-white px-6 py-4 flex justify-between items-center shadow-md">
    <div class="flex items-center">
        <img src="Assets/numl [Converted].png" alt="Logo" class="h-12 w-12 mr-3">
        <h1 class="outfit text-2xl font-bold">Attendance System</h1>
    </div>
    <a href="attendance.php" class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">Back</a>
</nav>

<!-- Student Information -->
<div class="mx-8 mt-6 rounded-xl shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400 px-5 py-5">
    <!-- <div class="bg-white p-8 rounded-lg shadow-lg hover-shadow"> -->
        <h2 class="outfit text-3xl font-bold text-blue-700 mb-6">Student Details</h2>
        <div class="outfit grid grid-cols-1 md:grid-cols-2 gap-4 text-lg">
            <p><strong>Roll No:</strong> <?php echo htmlspecialchars($student['roll-no']); ?></p>
            <p><strong>Name:</strong> <?php echo ucfirst(htmlspecialchars($student['name'])); ?></p>
            <p><strong>Semester:</strong> <?php echo htmlspecialchars($student['sem']); ?></p>
            <p><strong>Department:</strong> <?php echo ucfirst(htmlspecialchars($student['dept'])); ?></p>
        </div>
    <!-- </div> -->
</div>

<!-- Attendance Table -->
<div class="mx-8 mt-12">
          <table class="w-full table-auto overflow-hidden text-center rounded-xl shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400 px-5 py-5">
            <thead class="outfit bg-blue-700 text-xl text-white">
                <tr>
                    <th class="px-4 py-3 text-lg">Course Name</th>
                    <th class="px-4 py-3 text-lg">Total Classes</th>
                    <th class="px-4 py-3 text-lg">Present</th>
                    <th class="px-4 py-3 text-lg">Attendance (%)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($attendanceByCourse as $courseCode => $data): ?>
                <tr class="bg-gray-100 border-b hover:bg-gray-200 transition">
                    <td class="outfit px-4 py-3"><?php echo ucfirst(htmlspecialchars($data['course_name'])); ?></td>
                    <td class="outfit px-4 py-3"><?php echo $data['total']; ?></td>
                    <td class="outfit px-4 py-3"><?php echo $data['present']; ?></td>
                    <td class="outfit px-4 py-3"><?php echo round(($data['present'] / $data['total']) * 100, 2); ?>%</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
</div>

<!-- Detailed Attendance Records -->
<div class="mx-8 mt-12">
    <div class="bg-white overflow-hidden rounded-xl shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400 px-5 py-5">
        <h2 class="outfit text-3xl font-bold text-blue-700 mb-6">Detailed Attendance Records</h2>
        <?php foreach ($attendanceByCourse as $courseCode => $data): ?>
        <h3 class="outfit text-xl font-semibold text-gray-700 mb-4"><?php echo ucfirst(htmlspecialchars($data['course_name'])); ?></h3>
        <table class="w-full table-auto mb-6 text-center">
            <thead class="bg-gray-300">
                <tr>
                    <th class="outfit px-4 py-2">Date</th>
                    <th class="outfit px-4 py-2">Slot</th>
                    <th class="outfit px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['records'] as $record): ?>
                <tr class="bg-gray-100 border-b hover:bg-gray-200 transition">
                    <td class="outfit px-4 py-2"><?php echo htmlspecialchars($record['date']); ?></td>
                    <td class="outfit px-4 py-2"><?php echo htmlspecialchars($record['slot']); ?></td>
                    <td class="outfit px-4 py-2">
                        <span class="<?php echo strtolower($record['attendance']) === 'p' ? 'text-green-600 font-bold' : 'text-red-600 font-bold'; ?>">
                            <?php echo strtoupper($record['attendance']) === 'P' ? 'Present' : 'Absent'; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endforeach; ?>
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
