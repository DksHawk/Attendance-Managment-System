<!-- login.php -->
<?php
session_start();
if (isset($_SESSION['username'])) {
    if ($_SESSION['role'] == 'teacher') {
        header("Location: teacher_dashboard.php");
        exit();
    } elseif ($_SESSION['role'] == 'hod') {
        header("Location: hod_dashboard.php");
        exit();
    }
}
?>

<?php
// Check if there is an error message in the URL
$error_message = '';
if (isset($_GET['error']) && $_GET['error'] == 'invalid_credentials') {
    $error_message = 'Invalid username or password. Please try again.';
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Page</title>
    <link rel="preload" href="Assets/bg-img.jpg" as="image" />
    <!-- Icon -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
    />
    <!-- font -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <!-- tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom -->
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body
    style="background-image: url('Assets/bg-img.jpg')"
    class="flex items-center justify-center w-screen h-screen overflow-hidden bg-cover bg-center bg-zinc-900/90 bg-blend-overlay"
  >
  <!-- error dialog -->
  <?php if ($error_message): ?>
    <div class="bg-red-500 text-white text-center py-3 rounded-full px-5 fixed top-3 mx-auto">
      <?php echo htmlspecialchars($error_message); ?>
    </div>
    <?php endif;?>
  <!-- error dialog -->


    <div class="flex items-center">
      <div id="left-box"
        class="rounded-3xl bg-zinc-100/10 w-[400px] h-[450px] translate-x-4 z-10 backdrop-blur-md px-5 py-14 text-center shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-blue-700"
      >
      <div id="left-content" class="opacity-0">

        <h3 class="outfit text-3xl text-blue-700 font-bold capitalize mb-2">
          Welcome Back, Faculty!
        </h3>
        <h4 class="outfit text-base text-zinc-400 font-normal capitalize">
          Please log in to access your account.
        </h4>
        <!-- form -->
        <form
          action="php/authenticate.php"
          method="POST"
          class="pt-14 flex flex-col gap-6"
        >
          <div
            class="w-full bg-zinc-50/5 text-zinc-300 backdrop-blur-sm border rounded-full overflow-hidden"
          >
            <input
              type="text"
              name="username"
              placeholder="Username"
              class="outfit px-4 py-2 bg-transparent backdrop-blur-sm focus:outline-none w-full"
              required
            />
          </div>
          <input
            type="password"
            name="password"
            placeholder="Password"
            class="outfit w-full bg-zinc-50/5 text-zinc-300 backdrop-blur-sm px-4 py-2 border rounded-full focus:outline-none"
            required
          />
          <p class="outfit text-left text-zinc-400 capitalize">forget password?</p>
          <button
            type="submit"
            class="outfit w-full bg-blue-700 text-zinc-300 px-4 py-2 rounded-full hover:bg-blue-900"
          >
            Login
          </button>
        </form>
      </div>
      </div>

      <div id="right-box"
        class="rounded-3xl bg-blue-700/35 w-[300px] h-[350px] -translate-x-4 backdrop-blur-md shadow-[0px_0px_20px_0px_rgba(0,0,0,1)] shadow-blue-700"
      >
      <div id="right-content" class=" flex flex-col justify-center items-center h-full opacity-0">

        <div class="my-4">
          <img src="Assets/numl [Converted].png" alt="" class="w-[170px]" />
        </div>
        <a
        href="attendance.php"
        class="outfit bg-blue-700 text-zinc-300 px-4 py-2 rounded-full hover:bg-blue-900"
        >Attendance Records</a
        >
      </div>
    </div>
    </div>
    <!-- Footer -->
    <footer
    class="absolute bottom-0 px-6 sm:px-10 md:px-20 w-full py-4 text-gray-500 text-sm flex flex-col md:flex-row justify-between items-center space-y-2 md:space-y-0"
    >
      <p class="outfit text-center md:text-left">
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
    <!-- GSAP -->
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"
      integrity="sha512-7eHRwcbYkK4d9g/6tD/mhkf++eoTHwpNM9woBxtPUBWm67zeAfFC+HrdoE2GanKeocly/VxeLvIqwvCdk7qScg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>
    <!-- main js file -->
    <script src="js/login.js"></script>
  </body>
</html>
