<?php
  $server = "localhost";
  $username = "root";
  $password = "";
  
  $con = mysqli_connect($server, $username, $password, "cyberwolvesai");

  if(!$con){
    die("connection to the databse failed due to " .mysqli_connect_error());
  }
  
  if($_SERVER['REQUEST_METHOD']==='POST'){
    if(empty($_POST['firstname'])){
      echo "First name is required";
    }
    else if(empty($_POST['lastname'])){
      echo "Last name is required";
    }
    else if(empty($_POST['email'])){
      echo "Email is required";
    }
    else if(empty($_POST['phoneno'])){
      echo "Phone no is required";
    }
    else if(empty($_POST['requirement'])){
      echo "Write the requirement";
    }
    else{

      $firstname = $_POST['firstname'];
      $lastname = $_POST['lastname'];
      $email = $_POST['email'];
      $phoneno = $_POST['phoneno'];
      $requirement = $_POST['requirement'];
      $sql = "INSERT INTO `contact`(`firstname`,`lastname`,`email`,`phoneno`,`requirement`,`dt`) VALUES (
      '$firstname','$lastname','$email','$phoneno','$requirement', current_timestamp());";
      
      $con ->query($sql);
      $con->close();



      


    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CYBERWOLVES AI</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            neon: "#00E5FF",
            cyber: "#9D4DFF",
            neonGreen: "#00FF9D",
          },
          animation: {
            fadeIn: "fadeIn 0.25s ease-out forwards",
          },
          keyframes: {
            fadeIn: {
              "0%": { opacity: 0, transform: "scale(0.95)" },
              "100%": { opacity: 1, transform: "scale(1)" },
            },
          },
        },
      },
    };
  </script>

  <style>
    .input-style {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      background: rgba(255,255,255,0.05);
      border: 1px solid rgba(0,255,255,0.3);
      color: #f0f0fa;
      outline: none;
    }

    .input-style::placeholder {
      color: rgba(240,240,250,0.6);
    }

    .input-style:focus {
      border-color: #00e5ff;
      box-shadow: 0 0 15px rgba(0,229,255,0.4);
    }
  </style>
</head>

<body class="bg-black text-white">

<section class="relative min-h-screen flex items-center justify-center
  bg-gradient-to-b from-[#041C2C] via-[#041C2C] to-[#010308]">

  <!-- OPEN MODAL BUTTON -->
  <button onclick="openModal()"
    class="px-8 py-3 rounded-lg bg-gradient-to-r from-cyan-400 to-purple-500
           text-black font-semibold hover:opacity-90 shadow-lg">
    Contact Us
  </button>

  <!-- CONTACT MODAL -->
  <div id="contactModal"
    class="fixed inset-0 z-50 hidden flex items-center justify-center
           bg-black/70 backdrop-blur-sm">

    <!-- Modal Box -->
    <div class="bg-[#020617] border border-cyan-400/30 rounded-xl
                w-full max-w-lg p-6 relative animate-fadeIn
                shadow-[0_0_40px_rgba(0,255,255,0.25)]">

      <!-- Close Button -->
      <button onclick="closeModal()"
        class="absolute top-3 right-3 text-cyan-400 hover:text-white text-xl">
        ✕
      </button>

      <!-- Title -->
      <h2 class="text-2xl font-bold text-cyan-400 mb-6 text-center">
        Contact Us
      </h2>

      <!-- Form -->
      <form action="contactphp" method="post" class="space-y-4">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <input type="text" placeholder="First Name" name="firstname" id="firstname" class="input-style">
          <input type="text" placeholder="Last Name" name="lastname" id="lastname" class="input-style">
        </div>

        <input type="email" placeholder="Email" name="email" id="email" class="input-style">
        <input type="tel" placeholder="Phone Number" name="phoneno" id="phoneno" class="input-style">

        <textarea rows="4" placeholder="Your Requirement" name="requirement" id="requirement"
          class="input-style resize-none"></textarea>

        <button type="submit"
          class="w-full py-2 rounded-lg bg-gradient-to-r from-cyan-400 to-purple-500
                 text-black font-semibold hover:opacity-90">
          Submit
        </button>

      </form>
    </div>
  </div>

</section>

<script>
  function openModal() {
    document.getElementById("contactModal").classList.remove("hidden");
  }

  function closeModal() {
    document.getElementById("contactModal").classList.add("hidden");
  }

  // Close modal on ESC key
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeModal();
  });
</script>

</body>
</html>
