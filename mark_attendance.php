<?php
// mark_attendance.php
include('php/db_connection.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$teacher_id = $_SESSION['username'];
$course_code = $_GET['course_code'];

// Fetch course and student data
$query_course = "SELECT * FROM courses WHERE courseid = '$course_code'";
$result_course = mysqli_query($conn, $query_course);
$course = mysqli_fetch_assoc($result_course);

$query_students = "SELECT * FROM student WHERE course1 = '$course_code' or course2 = '$course_code' or course3 = '$course_code' or course4 = '$course_code' or course5 = '$course_code' or course6 = '$course_code'";
$result_students = mysqli_query($conn, $query_students);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form values
    $attendance_date = $_POST['attendance_date'];
    $attendance_slot = $_POST['attendance_slot'];
    echo $attendance_date;
    echo $attendance_slot;
    
    
    // Debugging output to check $_POST data
    echo '<pre>';
    var_dump($_POST);  // This will help debug what is being submitted
    echo '</pre>';

    // Check if attendance data exists
    if (isset($_POST['attendance']) && !empty($_POST['attendance'])) {
        $attendance_data = $_POST['attendance'];

        // Loop through all student attendance data and insert each record
        foreach ($attendance_data as $student_id => $attendance_status) {
            // Prepare the insert query
            $query = "INSERT INTO attendance (std_id, course_id, date, slot, attendance) 
                      VALUES ('$student_id', '$course_code', '$attendance_date', '$attendance_slot', '$attendance_status')";

            // Execute the query
            $result = mysqli_query($conn, $query);

            if (!$result) {
                // If query fails, display an error
                echo "Error: " . mysqli_error($conn);
            }
        }

        // Redirect to another page (e.g., teacher dashboard) after submission
        header("Location: teacher_dashboard.php");
        exit();
    } else {
        echo "No attendance data submitted.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance - <?php echo $course['name']; ?></title>
    <!-- Icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Custom -->
  <link rel="stylesheet" href="css/style.css" />
</head>
<body class="bg-gray-100">


<!-- Navbar -->
<nav class="bg-blue-700 text-white px-4 py-3 flex justify-between items-center">
    <div class="flex items-center">
      <img src="Assets/numl [Converted].png" alt="Logo" class="h-12 w-12 mr-2" />
      <h1 class="outfit text-2xl font-bold">Mark Attendance - <?php echo $course['name']; ?></h1>
    </div>
    <a href="teacher_dashboard.php" class="outfit btn bg-green-500 rounded-md text-base py-2 px-3 hover:bg-green-700">
    Back to Dashboard
    </a>
  </nav>






    <div class="mx-10 mt-8">
        <form method="POST" class="text-center">
            <h3 class="text-xl font-semibold mb-4 text-blue-600">Mark Attendance for Students</h3>
            <div class="flex text-left gap-5 rounded-xl shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400 mb-8 px-5 pt-5">
                <!-- Display System Date -->
                <div class="mb-6">
                    <label for="attendance_date" class="outfit block text-base font-medium text-gray-700">Attendance Date</label>
                    <input type="text" name="attendance_date" id="attendance_date" value="<?php echo date('Y-m-d'); ?>"
                        class="outfit border-2 py-2 px-4 mt-2 w-[200px] rounded-md text-gray-700">
                </div>
                
                <!-- Select Slot (1 to 5) -->
                <div class="mb-6">
                    <label for="attendance_slot" class="block text-base font-medium text-gray-700">Attendance Slot</label>
                    <select name="attendance_slot" id="attendance_slot" required class="outfit border-2 py-2 px-4 mt-2 w-[200px] rounded-md">
                        <option value="1">Slot 1</option>
                        <option value="2">Slot 2</option>
                        <option value="3">Slot 3</option>
                        <option value="4">Slot 4</option>
                        <option value="5">Slot 5</option>
                    </select>
                </div>
            </div>

            <!-- Table for Students -->
            <table class="min-w-full bg-white rounded-xl overflow-hidden shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400">
                <thead class="bg-blue-700 text-white text-lg">
                    <tr>
                        <th class="outfit py-3 px-6 text-center">Roll no</th>
                        <th class="outfit py-3 px-6 text-center">Student Name</th>
                        <th class="outfit py-3 px-6 text-center">Department</th>
                        <th class="outfit py-3 px-6 text-center">Semester</th>
                        <th class="outfit py-3 px-6 text-center">Attendance Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($student = mysqli_fetch_assoc($result_students)): ?>
                        <tr class="border-b hover:bg-gray-100">
                            <td class="outfit py-4 px-6"><?php echo htmlspecialchars($student['roll-no']); ?></td>
                            <td class="outfit py-4 px-6"><?php echo htmlspecialchars($student['name']); ?></td>
                            <td class="outfit py-4 px-6"><?php echo htmlspecialchars($student['dept']); ?></td>
                            <td class="outfit py-4 px-6"><?php echo htmlspecialchars($student['sem']); ?></td>
                            <td class="outfit py-4 px-6">
                                <select name="attendance[<?php echo $student['roll-no']; ?>]" class="border py-2 px-4">
                                    <option value="p">Present</option>
                                    <option value="a">Absent</option>
                                </select>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <button type="submit" class="outfit bg-blue-700 hover:bg-blue-900 mx-auto text-white px-9 py-3 rounded-lg mb-4 mt-8">Submit Attendance</button>
        </form>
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
