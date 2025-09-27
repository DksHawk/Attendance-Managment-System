# Attendance Management System

The Attendance Management System is a web-based application designed to simplify and automate the process of tracking student attendance. The system provides an intuitive interface for administrators, teachers, and students to view and manage attendance records efficiently.

---

## Features

### General Features:

- **Responsive Design**: Optimized for all devices with a modern and clean UI using Tailwind CSS.
- **Centralized Database**: Secure and organized database for managing student and attendance records.

### Student Features:

- View personal attendance records.
- Access detailed attendance by course.
- Track attendance percentages for each subject.

### Teacher Features:

- Secure login to access the teacher dashboard.
- View and update attendance for their courses.

### HOD Features:

- Access department-wide attendance records.
- Manage teacher and student information.

---

## Pages Overview

1. **Landing Page**:

   - Provides quick access to view attendance and login options.
   - Features a clean design with navigation links.

2. **Attendance Page**:

   - Filters attendance records by semester, department, or registration number.
   - Displays an attendance table with clickable rows for detailed views.

3. **Login Page**:

   - Authenticates teachers and HODs, redirecting them to their respective dashboards.

4. **Teacher Dashboard**:

   - Allows teachers to view, add, and manage attendance for their courses.

5. **HOD Dashboard**:

   - Provides an overview of departmental attendance and allows administrative actions.

6. **Detailed Attendance Page**:

   - Displays student details, course-wise attendance summary, and detailed records.
   - Shows attendance percentage and status (Present/Absent) for each entry.

---

## Technologies Used

### Front-End:

- **HTML**
- **Tailwind CSS**
- **JavaScript**

### Back-End:

- **PHP**
- **MySQL** for database management

### Additional Libraries and Tools:

- FontAwesome for icons
- Google Fonts (Outfit font)
- GSAP for animations 

---

## Project Structure

```
|-- attendance_system/
    |-- index.php              // Landing Page
    |-- login.php              // Login Page
    |-- attendance.php         // Attendance Page
    |-- teacher_dashboard.php  // Teacher Dashboard
    |-- hod_dashboard.php      // HOD Dashboard
    |-- attendance_details.php // Detailed Attendance Page
    |-- css/
        |-- style.css          // Custom Styles
    |-- php/
        |-- db_connection.php  // Centralized Database Connection
    |-- Assets/
        |-- [Images and Logos]
    |-- README.md              // Documentation
```

---

## Database Schema

### Tables:

1. **Student**:

   - `roll-no`: Unique identifier for each student.
   - `name`: Name of the student.
   - `sem`: Current semester.
   - `dept`: Department name.

2. **Courses**:

   - `courseid`: Unique identifier for each course.
   - `name`: Course name.

3. **Attendance**:

   - `id`: Unique identifier for each record.
   - `std_id`: Student roll number (foreign key).
   - `course_id`: Course ID (foreign key).
   - `date`: Date of attendance.
   - `slot`: Class slot.
   - `attendance`: Status (Present/Absent).

---

## Installation

1. **Clone the Repository**:

   ```bash
   git clone https://github.com/yourusername/attendance-management-system.git
   ```

2. **Set Up the Database**:

   - Import the `database.sql` file into your MySQL database.

3. **Configure Database Connection**:

   - Update the `php/db_connection.php` file with your database credentials.

4. **Run the Application**:

   - Host the project on a local server (e.g., XAMPP, WAMP) or deploy to a web server.
   - Access the application via your browser.

---

## Future Enhancements

- Role-based access for administrators, teachers, and students.
- Integration with email and SMS notifications.
- Export attendance records as CSV or PDF.
- Support for biometric or QR-based attendance.

---

## License

This project is licensed under the MIT License.
