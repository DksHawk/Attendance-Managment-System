<!-- attendance.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Attendance Page</title>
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
      <h1 class="outfit text-2xl font-bold">Attendance System</h1>
    </div>
    <a href="login.php" class="outfit btn bg-green-500 rounded-md text-base py-2 px-3 hover:bg-green-700">
      Faculty Login
    </a>
  </nav>

  <!-- Filter Section -->
  <div class="p-8">
    <form method="GET" action="attendance.php" class="bg-white rounded-xl shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400 px-5 py-5">
      <h2 class="outfit text-2xl font-bold mb-4 text-blue-700">Filter Attendance</h2>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Semester Filter -->
        <div>
          <label for="semester" class="outfit block text-gray-700 font-semibold mb-2">Filter by Semester:</label>
          <select name="semester" id="semester" class="outfit w-full p-3 border border-gray-300 rounded-lg">
            <option disabled selected>Select Semester</option>
            <option>1</option>
            <option>2</option>
            <option>3</option>
            <option>4</option>
            <option>5</option>
            <option>6</option>
            <option>7</option>
            <option>8</option>
          </select>
        </div>
        <!-- Department Filter -->
        <div>
          <label for="dept" class="outfit block text-gray-700 font-semibold mb-2">Filter by Department:</label>
          <select name="dept" id="dept" class="outfit w-full p-3 border border-gray-300 rounded-lg">
            <option disabled selected>Select Department</option>
            <option>English</option>
            <option>BBA</option>
            <option>Computer Science</option>
            <option>Mass Communication</option>
          </select>
        </div>
        <!-- Registration Number Filter -->
        <div>
          <label for="reg" class="outfit block text-gray-700 font-semibold mb-2">Filter by Roll Number:</label>
          <input
            type="text"
            name="reg"
            id="reg"
            placeholder="Enter Roll Number"
            class="outfit w-full p-3 border border-gray-300 rounded-lg"
          />
        </div>
        <div class="flex flex-col justify-end">
          <button
            type="submit"
            class="outfit w-full bg-blue-700 text-white px-2 py-3 rounded-lg hover:bg-blue-900 transition duration-300"
          >
            Search
          </button>
        </div>
      </div>
    </form>
  </div>

  <!-- Attendance Table -->
  <div class="px-8">
    <!-- <div class="bg-white rounded-lg shadow-lg overflow-x-auto"> -->
      <table class="w-full table-auto rounded-xl overflow-hidden shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-gray-400">
        <thead class="bg-blue-700 text-xl text-white">
          <tr>
            <th class="px-4 py-2">Roll No</th>
            <th class="px-4 py-2">Name</th>
            <th class="px-4 py-2">Department</th>
            <th class="px-4 py-2">Semester</th>
            <th class="px-4 py-2">Overall Attendance</th>
          </tr>
        </thead>
        <tbody>
          <?php
          include 'php/db_connection.php';
          
          // Retrieve filter values
          $semester = isset($_GET['semester']) ? $_GET['semester'] : '';
          $dept = isset($_GET['dept']) ? $_GET['dept'] : '';
          $reg_no = isset($_GET['reg']) ? $_GET['reg'] : '';

          // Build query
          $query = "SELECT * FROM student WHERE 1";
          if ($semester) $query .= " AND sem = '$semester'";
          if ($dept) $query .= " AND dept = '$dept'";
          if ($reg_no) $query .= " AND `roll-no` LIKE '%$reg_no%'";

          $result = mysqli_query($conn, $query);
          while ($row = mysqli_fetch_assoc($result)) {
            // Calculate percentage
            $roll_no = $row['roll-no'];
            $attendanceQuery = "SELECT attendance FROM attendance WHERE std_id = '$roll_no'";
            $attendanceResult = mysqli_query($conn, $attendanceQuery);

            $total = 0;
            $present = 0;
            while ($attendanceRow = mysqli_fetch_assoc($attendanceResult)) {
              $total++;
              if (strtolower($attendanceRow['attendance']) == 'p') {
                $present++;
              }
            }
            $percentage = $total > 0 ? ceil(($present / $total) * 100) : 0;

            echo "<tr onclick=\"window.location='attendance-details.php?roll_no=$roll_no'\" class='hover:bg-gray-200 cursor-pointer'>";
            echo "<td class='px-4 py-2 capitalize text-center'>{$row['roll-no']}</td>";
            echo "<td class='px-4 py-2 capitalize text-center'>{$row['name']}</td>";
            echo "<td class='px-4 py-2 capitalize text-center'>{$row['dept']}</td>";
            echo "<td class='px-4 py-2 capitalize text-center'>{$row['sem']}</td>";
            echo "<td class='px-4 py-2 capitalize text-center'>{$percentage}%</td>";
            echo "</tr>";
          }
          ?>
        </tbody>
      </table>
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
