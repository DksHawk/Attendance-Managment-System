<?php
// edit_attendance.php
include('php/db_connection.php');
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$teacher_id = $_SESSION['username'];
$course_code = $_GET['course_code'];

// Fetch course data
$query_course = "SELECT * FROM courses WHERE courseid = '$course_code'";
$result_course = mysqli_query($conn, $query_course);
$course = mysqli_fetch_assoc($result_course);

// Initialize filter variables
$attendance_date = isset($_POST['attendance_date']) ? $_POST['attendance_date'] : '';
$attendance_slot = isset($_POST['attendance_slot']) ? $_POST['attendance_slot'] : '';

// Fetch attendance data based on selected date and slot (only if a date is provided)
$query_attendance = "SELECT a.std_id, a.date, a.slot, a.attendance, s.name AS student_name 
                     FROM attendance a
                     JOIN student s ON a.std_id = s.`roll-no`
                     WHERE a.course_id = '$course_code'";

if ($attendance_date) {
    $query_attendance .= " AND a.date = '$attendance_date'";
}

if ($attendance_slot) {
    $query_attendance .= " AND a.slot = '$attendance_slot'";
}

$query_attendance .= " ORDER BY a.date DESC";

// Execute the query
if ($attendance_date) {
    $result_attendance = mysqli_query($conn, $query_attendance);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance'])) {
    $attendance_data = $_POST['attendance'];

    foreach ($attendance_data as $student_id => $status) {
        // Ensure the status is one of the allowed values
        if ($status !== 'p' && $status !== 'a') {
            continue; // Skip invalid status
        }

        // Update the attendance for the student
        $query = "UPDATE attendance SET attendance = '$status' 
                  WHERE std_id = '$student_id' 
                  AND course_id = '$course_code'
                  AND date = '$attendance_date' 
                  AND slot = '$attendance_slot' ";

        // Execute the query
        if (!mysqli_query($conn, $query)) {
            echo "Error updating record for student $student_id: " . mysqli_error($conn);
        }
    }

    // Redirect after the update
    header("Location: teacher_dashboard.php");
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Attendance - <?php echo $course['name']; ?></title>
    <!-- Icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" />
  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Custom -->
  <link rel="stylesheet" href="css/style.css" />
</head>
<div class="bg-gray-50 flex flex-col justify-between min-h-screen">

<div>

<!-- Navbar -->
<nav class="bg-blue-700 text-white px-4 py-3 flex justify-between items-center">
    <div class="flex items-center">
      <img src="Assets/numl [Converted].png" alt="Logo" class="h-12 w-12 mr-2" />
      <h1 class="outfit text-2xl font-bold">Edit Attendance - <?php echo $course['name']; ?></h1>
    </div>
    <a href="teacher_dashboard.php" class="outfit btn bg-green-500 rounded-md text-base py-2 px-3 hover:bg-green-700">
    Back to Dashboard
    </a>
  </nav>


    <div class="mx-10 mt-8">
        <!-- Filter Form -->
        <form method="POST" >
            <div class="flex text-left gap-5 rounded-xl shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400 mb-8 px-5 py-5">
                <!-- Date Filter -->
                <div>
                    <label for="attendance_date" class="outfit block text-base font-semibold text-gray-700">Select Date:</label>
                    <input type="date" name="attendance_date" value="<?php echo $attendance_date; ?>" class="outfit w-[250px] border-2 py-2 px-4 rounded-md" required>
                </div>

                <!-- Slot Filter -->
                <div >
                    <label for="attendance_slot" class="outfit block text-base font-semibold text-gray-700">Select Slot:</label>
                    <select name="attendance_slot" class="outfit w-[250px] border-2 py-[10px] px-4 rounded-md" required>
                        <option value="">Select Slot</option>
                        <option value="1" <?php echo $attendance_slot === '1' ? 'selected' : ''; ?>>Slot 1</option>
                        <option value="2" <?php echo $attendance_slot === '2' ? 'selected' : ''; ?>>Slot 2</option>
                        <option value="3" <?php echo $attendance_slot === '3' ? 'selected' : ''; ?>>Slot 3</option>
                        <option value="4" <?php echo $attendance_slot === '4' ? 'selected' : ''; ?>>Slot 4</option>
                        <option value="5" <?php echo $attendance_slot === '5' ? 'selected' : ''; ?>>Slot 5</option>
                    </select>
                </div>

                <button type="submit" class="outfit bg-blue-700 hover:bg-blue-900 text-white px-10 py-2 rounded-lg mt-6">Filter</button>
            </div>
        </form>
        <!-- Show records only if a date is provided -->
        <?php if ($attendance_date): ?>
            <form method="POST" class="text-center">
            <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($attendance_date); ?>">
            <input type="hidden" name="attendance_slot" value="<?php echo htmlspecialchars($attendance_slot); ?>">

                <h3 class="outfit text-2xl font-bold mb-4 text-blue-700 text-left">Edit Attendance Records</h3>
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
                        <?php if (mysqli_num_rows($result_attendance) > 0): ?>
                            <?php while ($attendance = mysqli_fetch_assoc($result_attendance)): ?>
                                <tr class="border-b hover:bg-gray-100">
                                    <td class="outfit py-4 px-6"><?php echo htmlspecialchars($attendance['std_id']); ?></td>
                                    <td class="outfit py-4 px-6"><?php echo htmlspecialchars($attendance['student_name']); ?></td>
                                    <td class="outfit py-4 px-6"><?php echo htmlspecialchars($attendance['date']); ?></td>
                                    <td class="outfit py-4 px-6"><?php echo htmlspecialchars($attendance['slot']); ?></td>
                                    <td class="outfit py-4 px-6">
                                        <select name="attendance[<?php echo $attendance['std_id']; ?>]" class="border py-2 px-4">
                                            <option class="capitalize" value="<?php echo $attendance['attendance'] ?>"> <?php echo $attendance['attendance'] ?></option>
                                            <option value="p" <?php echo $attendance['attendance'] === 'Present' ? 'selected' : ''; ?>>Present</option>
                                            <option value="a" <?php echo $attendance['attendance'] === 'Absent' ? 'selected' : ''; ?>>Absent</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="py-4 px-6 text-center text-red-500">No attendance records found for the selected date and slot.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <button type="submit" class="outfit bg-blue-700 hover:bg-blue-900 mx-auto text-white px-9 py-3 rounded-lg mb-4 mt-8">Update Attendance</button>
            </form>
        <?php else: ?>
            <p class=" outfit text-gray-500 mt-4">Please select a date to view and edit attendance records.</p>
        <?php endif; ?>
    
</div>
</div>
    <!-- Footer -->
    <footer
      class="self-end px-6 sm:px-10 md:px-20 w-full py-4 text-gray-500 text-sm flex flex-col md:flex-row justify-between items-center space-y-2 md:space-y-0"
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
