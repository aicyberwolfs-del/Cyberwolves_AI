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
            float: "float 6s ease-in-out infinite",
            floatSlow: "floatSlow 7s ease-in-out infinite",
            glowPulse: "glowPulse 4s ease-in-out infinite",
            auraShift: "auraShift 8s ease-in-out infinite",
            glow: "glow 3s ease-in-out infinite",
            breathe: "breathe 4s ease-in-out infinite",
            borderFlow: "borderFlow 4s linear infinite",
            typewriter: "typewriter 1.8s steps(30) forwards",
            fadeIn: "fadeIn 0.5s ease-out forwards"
          },
          keyframes: {
            float: {
              "0%,100%": { transform: "translateY(0px)" },
              "50%": { transform: "translateY(-14px)" },
            },
            floatSlow: {
              "0%,100%": { transform: "translateY(0px)" },
              "50%": { transform: "translateY(-10px)" },
            },
            glowPulse: {
              "0%,100%": {
                filter:
                  "drop-shadow(0 0 70px rgba(0,229,255,.45)) drop-shadow(0 0 30px rgba(157,77,255,.25))",
              },
              "50%": {
                filter:
                  "drop-shadow(0 0 110px rgba(157,77,255,.55)) drop-shadow(0 0 50px rgba(0,229,255,.4))",
              },
            },
            auraShift: {
              "0%,100%": { opacity: "0.25" },
              "50%": { opacity: "0.45" },
            },
            glow: {
              "0%,100%": {
                boxShadow:
                  "0 0 18px rgba(0,229,255,.35),0 0 32px rgba(168,85,247,.25)",
              },
              "50%": {
                boxShadow:
                  "0 0 32px rgba(0,229,255,.55),0 0 55px rgba(168,85,247,.45)",
              },
            },
            breathe: {
              "0%,100%": { transform: "scale(1)" },
              "50%": { transform: "scale(1.04)" },
            },
            borderFlow: {
              "0%": { backgroundPosition: "0% 50%" },
              "100%": { backgroundPosition: "200% 50%" },
            },
            typewriter:{
              "0%": { width: "0"},
              "100%": {width: "100%"}
            },
            fadeIn: {
              "0%": { opacity: 0, transform: "translateY(10px)"},
              "100%": { opacity: 1, transform: "translateY(0)"}
            }
          },
        },
      },
    };
  </script>
  <style>
  /* Typewriter animation */
  .typewriter {
    display: inline-block;
    overflow: hidden;          /* hide overflow so width animates */
    white-space: nowrap;       /* prevent wrap */
    border-right: 3px solid white; /* cursor effect */
    animation: typewriter 2s steps(22) forwards, blink 0.5s step-end infinite alternate;
  }
  @keyframes typewriter {
    from { width: 0; }
    to { width: 100%; }
  }
  @keyframes blink {
    50% { border-color: transparent; }
  }

  /* Fade‑in utility (for paragraph & divider) */
  .fade-in {
    opacity: 0;
    animation: fadeIn 0.6s ease-out forwards;
  }
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .delay-300 { animation-delay: 0.3s; }
  .delay-500 { animation-delay: 0.5s; }

  /* --- Robot PNG bottom fade (hide PNG cut) --- */
.mask-fade-bottom {
  -webkit-mask-image: linear-gradient(
    to bottom,
    rgba(0,0,0,1) 0%,
    rgba(0,0,0,1) 65%,
    rgba(0,0,0,0.6) 78%,
    rgba(0,0,0,0.25) 88%,
    rgba(0,0,0,0) 100%
  );
  mask-image: linear-gradient(
    to bottom,
    rgba(0,0,0,1) 0%,
    rgba(0,0,0,1) 65%,
    rgba(0,0,0,0.6) 78%,
    rgba(0,0,0,0.25) 88%,
    rgba(0,0,0,0) 100%
  );
}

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

    .text-neon {
  color: #9d4dff;
  text-shadow: 0 0 5px #9d4dff, 0 0 10px #9d4dff, 0 0 20px #9d4dff;
}

@keyframes neonPulse {
  0%, 100% { text-shadow: 0 0 5px #9d4dff, 0 0 10px #9d4dff, 0 0 20px #9d4dff; }
  50% { text-shadow: 0 0 10px #ffffff, 0 0 20px #9d4dff, 0 0 30px #9d4dff; }
}

.group:hover .text-neon {
  animation: neonPulse 1s infinite alternate;
}

</style>

</head>

<body>
  


<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full z-50 backdrop-blur-xl bg-black/60 border-b border-white/10">
  <div class="absolute bottom-0 left-0 w-full h-[1px]
    bg-gradient-to-r from-transparent via-neon to-transparent"></div>

  <div class="max-w-7xl mx-auto px-10 py-5 flex items-center justify-between">

      <img src="./images/cyberwolves_ai_logo.png" alt="Cyberwolves AI Logo"
    class="h-10 w-auto block object-contain
           scale-[3] origin-left
           drop-shadow-[0_0_6px_rgba(0,229,255,0.5)]"/>
    

    <ul class="hidden md:flex gap-10 text-[15px] font-medium relative top-2">
      <li class="group relative cursor-pointer">
        <a href="index.php">
          <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          Home
        </span>
      </a>
        <span class="absolute left-0 bottom-2 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li>

      <li class="group relative cursor-pointer">
        <a href="fullcourse.php">
          <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          courses 
        </span>
      </a>
        <span class="absolute left-0 bottom-2 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li>

      <li class="group relative cursor-pointer">
        <a href="bots.php">

          <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          Portfolio
        </span>
      </a>
        <span class="absolute left-0 bottom-2 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li>

      <!-- <li class="group relative cursor-pointer">
        <a href="#">
          <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          Pricing
        </span>
      </a>
        <span class="absolute left-0 bottom-2 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li> -->

      <li class="group relative cursor-pointer">
        <a href="About.php">
          <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          About
        </span>
      </a>
        <span class="absolute left-0 bottom-2 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li>
      <!-- <li class="group relative cursor-pointer">
  <button onclick="openModal()"
    class="relative px-6 py-2 -top-2 font-semibold text-neon rounded-lg
           text-shadow-neon transition-all duration-300
           hover:scale-105 hover:shadow-[0_0_20px_rgba(157,77,255,0.8)]
           before:absolute before:-inset-1 before:rounded-lg
           before:bg-gradient-to-r before:from-neon before:via-white before:to-neon
           before:opacity-40 before:blur-xl before:scale-0 before:transition-all before:duration-300
           hover:before:scale-100">
    Schedule a call
  </button>
  <span class="absolute left-0 -bottom-1 w-0 h-[2px]
               bg-gradient-to-r from-transparent via-neon to-transparent
               transition-all duration-300 group-hover:w-full"></span>
</li> 
       -->
<li class="group relative cursor-pointer">
  <button onclick="openModal()"
    class="relative px-6 py-2 -top-2 font-semibold text-cyan-400 rounded-lg
           text-shadow-neon
           bg-gradient-to-r from-[#00E5FF]/20 via-[#FFFFFF]/20 to-[#00E5FF]/20
           shadow-[0_0_20px_rgba(0,229,255,0.6),0_0_20px_rgba(157,77,255,0.8)]
           transition-all duration-300 hover:shadow-[0_0_25px_rgba(0,229,255,0.8),0_0_50px_rgba(0,229,255,0.6)]
           hover:scale-105">
    Schedule a call
  </button>
  <span class="absolute left-0 -bottom-1 w-0 h-[2px]
               bg-gradient-to-r from-transparent via-neon to-transparent
               transition-all duration-300 group-hover:w-full"></span>
</li> 
    </ul>


      <!-- Login -->
<!-- <button class="text-white group relative px-4 py-2 text-sm font-medium rounded-md
  border border-white/30 overflow-hidden
  transition-all duration-300 hover:border-neon
  hover:shadow-[0_0_20px_rgba(0,229,255,0.6)]">

  <span class="absolute inset-0 bg-gradient-to-r
    from-transparent via-neon to-transparent opacity-0
    group-hover:opacity-100 transition-opacity duration-300"></span>

  <span class="relative z-10 transition-all duration-300
    group-hover:bg-gradient-to-r group-hover:from-neon
    group-hover:via-white group-hover:to-neon
    group-hover:bg-clip-text group-hover:text-transparent">
    Login
  </span>
</button> -->

<!-- Sign Up -->
<!-- <button class="text-white group relative px-4 py-2 text-sm font-medium rounded-md
  border border-white/30 overflow-hidden
  transition-all duration-300 hover:border-neon
  hover:shadow-[0_0_20px_rgba(0,229,255,0.6)]">

  <span class="absolute inset-0 bg-gradient-to-r
    from-transparent via-neon to-transparent opacity-0
    group-hover:opacity-100 transition-opacity duration-300"></span>

  <span class="relative z-10 transition-all duration-300
    group-hover:bg-gradient-to-r group-hover:from-neon
    group-hover:via-white group-hover:to-neon
    group-hover:bg-clip-text group-hover:text-transparent">
    Sign Up
  </span>
</button> -->
    </div>
  </div>
</nav>


<!-- HERO -->
<section class="relative min-h-screen pt-[150px]
  bg-gradient-to-b from-[#020B14] via-[#041C2C] to-[#010308]
  overflow-hidden">

  <!-- Background glow -->
  <div class="absolute inset-0">
    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_30%_25%,rgba(0,229,255,0.28),transparent_55%)]"></div>

    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_70%_65%,rgba(157,77,255,0.22),transparent_60%)]"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-10 pt-16 pb-24">

    <h1 class="text-5xl xl:text-6xl font-bold leading-tight
      drop-shadow-[0_0_30px_rgba(0,229,255,0.35)]">
      <span class="bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent">
        AI Bots
      </span>
      <span class="text-white text-[2.25rem]">That Power the Future</span>
    </h1>

    <p class="mt-6 text-[#f0f0fA] max-w-xl text-lg">
      One platform. Multiple intelligent bots for marketing, automation & design.
    </p>
    <p class="mt-3 text-[#f0f0fA] text-lg">Built for speed, intelligence, and adaptability — no complexity required.</p>

    <div class="mt-10 flex gap-4">
      <button class="group relative px-6 py-3 rounded-md font-medium
  text-white border border-white/30 overflow-hidden
  transition-all duration-300 hover:border-neon
  hover:shadow-[0_0_30px_rgba(0,229,255,0.7)]
  hover:-translate-y-1">

  <span class="absolute inset-0 bg-gradient-to-r
    from-transparent via-neon to-transparent opacity-0
    group-hover:opacity-100 transition-opacity duration-300"></span>
  
  <a href="bots.php">
    <span class="relative z-10 transition-all duration-300
    group-hover:bg-gradient-to-r group-hover:from-neon
    group-hover:via-white group-hover:to-neon
    group-hover:bg-clip-text group-hover:text-transparent">
    Explore Bots
  </span>
</a>  
</button>

<!-- View Pricing -->
<button class="group relative px-6 py-3 rounded-md font-medium
  text-white border border-white/30 overflow-hidden
  transition-all duration-300 hover:border-neon
  hover:shadow-[0_0_30px_rgba(157,77,255,0.7)]
  hover:-translate-y-1">

  <span class="absolute inset-0 bg-gradient-to-r
    from-transparent via-cyber to-transparent opacity-0
    group-hover:opacity-100 transition-opacity duration-300"></span>

    <a href="pricing.php">
      <span class="relative z-10 transition-all duration-300
      group-hover:bg-gradient-to-r group-hover:from-cyber
      group-hover:via-white group-hover:to-cyber
      group-hover:bg-clip-text group-hover:text-transparent">
      View Courses
    </span>
  </a>
</button>
    </div>

    



   <!-- WHO IS CYBERWOLF (COMPACT / NO WOLF IMAGE) -->
    <div class="mt-16 max-w-3xl">
      <div class="relative bg-white/5 backdrop-blur-md
        border border-white/10 rounded-xl px-6 py-4
        shadow-[0_0_30px_rgba(0,229,255,0.18)]">

        <div class="absolute inset-x-0 top-0 h-[1px]
          bg-gradient-to-r from-transparent via-neon to-transparent"></div>

        <h3 class="text-[1.15rem] font-semibold
          bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">
          Who is Cyberwolf
        </h3>

        <p class="text-[14px] text-gray-300 mt-1">
          Leading AI Automation & IT Solutions
        </p>

        <p class="mt-2 text-[16px] text-gray-400 leading-relaxed">
          Building intelligent bots to transform businesses using AI-powered
          automation, marketing, and next-generation digital solutions.
        </p>
      </div>
    </div>

    <!-- BIG WOLF (UNCHANGED POSITION) -->
    <div class="pointer-events-none absolute right-0 top-1/3 -translate-y-1/3 hidden md:block">
      <img
        src="./images/wolfff.png"
        alt="Cyber Wolf"
        class="relative w-[520px] opacity-95 mix-blend-screen
          animate-float animate-glowPulse"
      />
    </div>

  </div>
</section>

<div class="relative w-full h-[1px] overflow-hidden">
  <div class="absolute inset-0
    bg-gradient-to-r from-transparent via-neon to-transparent
    shadow-[0_0_25px_rgba(0,229,255,0.8)]">
  </div>
</div>

<div class="absolute bottom-0 left-0 w-full h-[2px] bg-cyan-400/20 blur-md"></div>


<!-- AI COURSES SECTION -->


<section class="relative py-28 overflow-hidden  bg-gradient-to-b from-[#020B14] via-[#041C2C] to-[#010308]">
    <!-- Background glow -->
  <div class="absolute inset-0">
    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_30%_25%,rgba(0,229,255,0.28),transparent_55%)]"></div>

    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_70%_65%,rgba(157,77,255,0.22),transparent_60%)]"></div>
  </div> 
  
  <div class="w-1/3 border border-purple-400 mx-auto font-bold text-50xl rounded-b-3xl p-3 shadow-[0_-12px_25px_rgba(168,85,247,0),0_12px_25px_rgba(168,85,247,0.45)]">
      <h1 class="text-[#f0f0fA] text-center font-bold text-3xl bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent">All Courses</h1>
      <p class="text-center text-[#f0f0fA]">Explore Our Courses and Start Learning</p>
  </div>

  <div class="mt-16 relative overflow-hidden">
    
        <div class="w-3/4 grid md:grid-cols-2 lg:grid-cols-4 gap-8 mx-auto">
      <!-- CARD 1 -->
      
           <div class="relative rounded-2xl p-6
        bg-white/5 backdrop-blur-xl
        border border-cyan-400/30
        hover:border-cyan-400/60
        hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
        transition">

        <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent">
          AI for Automation
        </h3>

        <p class="mt-3 text-[#f0f0fA] text-sm">
          Use AI to automate business processes, decision-making systems, and repetitive tasks to improve efficiency and scalability.
        </p>

        <a href="course.php"
          class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent
            hover:underline">
          Explore more →
        </a>
      </div>

      <!-- CARD 2 -->
      
           <div class="relative rounded-2xl p-6
        bg-white/5 backdrop-blur-xl
        border border-cyan-400/30
        hover:border-cyan-400/60
        hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
        transition">

        <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent">
          AI-Powered Marketing
        </h3>

        <p class="mt-3 text-[#f0f0fA] text-sm">
         Apply AI to customer segmentation, personalized recommendations, campaign optimization, and marketing analytics.
        </p>

        <a href="course.php"
          class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent
            hover:underline">
          Explore more →
        </a>
      </div>

        <!-- CARD 3 -->
      
           <div class="relative rounded-2xl p-6
        bg-white/5 backdrop-blur-xl
        border border-cyan-400/30
        hover:border-cyan-400/60
        hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
        transition">

        <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent">
          AI in Healthcare
        </h3>

        <p class="mt-3 text-[#f0f0fA] text-sm">
         Explore AI applications in medical imaging, disease prediction, diagnostics, and healthcare data analysis.
        </p>

        <a href="course.php"
          class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent
            hover:underline">
          Explore more →
        </a>
      </div>

      <!-- CARD 4 -->
      
           <div class="relative rounded-2xl p-6
        bg-white/5 backdrop-blur-xl
        border border-cyan-400/30
        hover:border-cyan-400/60
        hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
        transition">

        <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent">
          AI & Cybersecurity
        </h3>

        <p class="mt-3 text-[#f0f0fA] text-sm">
         Learn how AI detects threats, prevents cyberattacks, analyzes anomalies, and strengthens network security.
        </p>

        <a href="course.php"
          class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
        bg-clip-text text-transparent
            hover:underline">
          Explore more →
        </a>
      </div>
     

      <div class="relative rounded-2xl p-6
  bg-white/5 backdrop-blur-xl
  border border-cyan-400/30
  hover:border-cyan-400/60
  hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
  transition">

  <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent">
    Machine Learning
  </h3>

  <p class="mt-3 text-[#f0f0fA] text-sm">
    Learn supervised and unsupervised learning, model training, evaluation, and real-world ML applications.
  </p>

  <a href="course.php"
    class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent hover:underline">
    Explore more →
  </a>
</div>


<div class="relative rounded-2xl p-6
  bg-white/5 backdrop-blur-xl
  border border-cyan-400/30
  hover:border-cyan-400/60
  hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
  transition">

  <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent">
    Deep Learning
  </h3>

  <p class="mt-3 text-[#f0f0fA] text-sm">
    Master neural networks, CNNs, RNNs, and transformers powering modern AI systems.
  </p>

  <a href="course.php"
    class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent hover:underline">
    Explore more →
  </a>
</div>


<div class="relative rounded-2xl p-6
  bg-white/5 backdrop-blur-xl
  border border-cyan-400/30
  hover:border-cyan-400/60
  hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
  transition">

  <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent">
    Natural Language Processing
  </h3>

  <p class="mt-3 text-[#f0f0fA] text-sm">
    Build chatbots, sentiment analyzers, and text-based AI using NLP techniques.
  </p>

  <a href="course.php"
    class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent hover:underline">
    Explore more →
  </a>
</div>

<div class="relative rounded-2xl p-6
  bg-white/5 backdrop-blur-xl
  border border-cyan-400/30
  hover:border-cyan-400/60
  hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
  transition">

  <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent">
    Computer Vision
  </h3>

  <p class="mt-3 text-[#f0f0fA] text-sm">
    Teach machines to see—object detection, face recognition, and image analysis.
  </p>

  <a href="course.php"
    class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent hover:underline">
    Explore more →
  </a>
</div>

<div class="relative rounded-2xl p-6
  bg-white/5 backdrop-blur-xl
  border border-cyan-400/30
  hover:border-cyan-400/60
  hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
  transition">

  <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent">
    Generative AI & LLMs
  </h3>

  <p class="mt-3 text-[#f0f0fA] text-sm">
    Learn prompt engineering, text & image generation, and large language models.
  </p>

  <a href="course.php"
    class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent hover:underline">
    Explore more →
  </a>
</div>

<div class="relative rounded-2xl p-6
  bg-white/5 backdrop-blur-xl
  border border-cyan-400/30
  hover:border-cyan-400/60
  hover:shadow-[0_0_40px_rgba(0,229,255,0.25)]
  transition">

  <h3 class="text-2xl font-semibold bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent">
    Ethical & Responsible AI
  </h3>

  <p class="mt-3 text-[#f0f0fA] text-sm">
    Understand fairness, bias mitigation, transparency, and ethical AI deployment.
  </p>

  <a href="course.php"
    class="inline-block mt-6 text-sm bg-gradient-to-r from-[#f0f0fA] via-[#f0f0fA] to-neon
  bg-clip-text text-transparent hover:underline">
    Explore more →
  </a>
</div>



     </div>
    
      </div>


  </div>
</section>

<div class="relative w-full h-[1px] overflow-hidden">
  <div class="absolute inset-0
    bg-gradient-to-r from-transparent via-neon to-transparent
    shadow-[0_0_25px_rgba(0,229,255,0.8)]">
  </div>
</div>

<div class="absolute bottom-0 left-0 w-full h-[2px] bg-cyan-400/20 blur-md"></div>


<section class="relative py-28 overflow-hidden
  bg-gradient-to-b from-[#020B14] via-[#041C2C] to-[#010308]">

  <!-- BACKGROUND GLOW -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_30%_25%,rgba(0,229,255,0.28),transparent_55%)]"></div>
    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_70%_65%,rgba(157,77,255,0.22),transparent_60%)]"></div>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-10">

    <div class="relative flex min-h-[500px]">

    <!-- LEFT SIDE (CONTENT ABOVE, ROBOT BELOW) -->
<div class="hidden lg:flex w-1/2 flex-col items-start gap-10">

  <!-- CYBERWOLVES AI BOX -->
  <div class="max-w-xs -ml-16
">
    <div class="relative bg-white/5 backdrop-blur-md
      border border-white/10 rounded-xl px-6 py-10
      shadow-[0_0_35px_rgba(0,229,255,0.25)]">

      <div class="absolute inset-x-0 top-0 h-[1px]
        bg-gradient-to-r from-transparent via-cyan-400 to-transparent"></div>

      <h3 class="text-lg font-semibold tracking-wide
        bg-gradient-to-r from-cyan-400 via-white to-purple-500
        bg-clip-text text-transparent">
        Cyberwolves AI
      </h3>

      <p class="mt-4 text-sm text-gray-300 leading-relaxed">
        Cyberwolves AI is engineered for precision, speed, and intelligent
        decision-making.
      </p>

      <p class="mt-3 text-sm text-gray-400 leading-relaxed">
        Built to operate across trading, marketing, and content systems,
        our bots adapt in real time — learning, evolving, and executing with purpose.
      </p>

      <p class="mt-4 text-sm font-medium
        bg-gradient-to-r from-cyan-400 to-purple-400
        bg-clip-text text-transparent">
        This is not automation. This is intelligent orchestration.
      </p>
    </div>
  </div>

  <!-- ROBOT IMAGE BELOW -->
  <img
    src="./images/robot.png"
    alt="AI Robot"
    class="w-[520px] xl:w-[600px]
           -mt-20
           animate-floatSlow
           mask-fade-bottom
           drop-shadow-[0_0_90px_rgba(0,229,255,0.45)]"
  />

</div>



      <!-- RIGHT CONTENT (COLUMN) -->
      <div class="ml-auto w-full lg:w-7/12 flex flex-col">

        <!-- HEADING -->
        <div class="mb-14 text-center w-full">
          <h2 class="text-5xl font-semibold tracking-widest
            bg-gradient-to-r from-cyan-400 via-white to-purple-500
            bg-clip-text text-transparent">
            <span id="typewriter"></span>
          </h2>

          <p class="mt-3 text-lg text-gray-300 max-w-2xl mx-auto fade-in delay-300">
            Bots built for every digital need — explore powerful AI tools designed to give you smarter automation and creative growth.
          </p>

          <div class="mt-5 h-[2px] w-32 mx-auto
            bg-gradient-to-r from-transparent via-cyan-400 to-transparent
            fade-in delay-500"></div>
        </div>
        
        <!-- 🔥 CYBERWOLVES AI – AUTHORITY BLOCK -->
        


        <!-- BOT CARDS -->
        <div class="flex justify-center">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <!-- Card A -->
            <div class="relative group rounded-xl p-[1px] max-w-[280px]
  bg-[linear-gradient(120deg,#00FF80,#9D4DFF,#00FF80)]
  bg-[length:200%_200%]">
              <div class="h-full rounded-xl bg-[#050B12]/90 p-6
    backdrop-blur-xl transition-all duration-500
    group-hover:shadow-[0_0_60px_rgba(0,255,128,0.75)]
    shadow-[inset_0_0_15px_rgba(0,255,128,0.8)]">
                <img src="./images/trade.png" alt="Trade Bot Icon" class="w-12 h-12 mx-auto mb-4 object-contain drop-shadow-[0_0_12px_rgba(0,229,255,0.8)]"/>

                <h4 class="text-white text-sm font-medium text-center">TradeBot</h4>
                <p class="text-gray-400 text-xs mt-1 text-center">

                  Real-time AI trading signals & automation.
                </p>
                <span class="inline-block mt-4 text-sm text-center w-full
  bg-gradient-to-r from-cyan-400 to-purple-500
  bg-clip-text text-transparent">
  View Bot →
</span>

              </div>
            </div>

         <!-- Card B -->
<div class="relative group rounded-xl p-[1px] max-w-[280px]
  bg-[linear-gradient(120deg,#9D4DFF,#00E5FF,#9D4DFF)]
  bg-[length:200%_200%]">
  
  <div class="h-full rounded-xl bg-[#050B12]/90 p-6
    backdrop-blur-xl transition-all duration-500
    group-hover:shadow-[0_0_60px_rgba(168,85,247,0.6)]
    shadow-[inset_0_0_15px_rgba(255,20,147,0.8)]"> <!-- Neon pink inset glow -->

    <!-- Replace emoji with your content.png -->
    <img src="./images/market.png" alt="Marketing Bot Icon" class="w-12 h-12 mx-auto mb-4 object-contain
      drop-shadow-[0_0_12px_rgba(255,20,147,0.8)]" />
      
    <h4 class="text-white text-sm font-medium text-center">MarketingBot</h4>
    <p class="text-sm text-gray-400 mt-1 text-center">
      AI-powered content, ads & growth strategy.
    </p>
    
    <span class="inline-block mt-4 text-sm text-center w-full
      bg-gradient-to-r from-purple-400 to-cyan-400
      bg-clip-text text-transparent">
      View Bot →
    </span>
  </div>
</div>


            <!-- Card C -->
            <div class="relative group rounded-xl p-[1px] max-w-[280px]
              bg-[linear-gradient(120deg,#00E5FF,#9D4DFF,#00E5FF)]
              bg-[length:200%_200%]">
              <div class="h-full rounded-xl bg-[#050B12]/90 p-6
    backdrop-blur-xl transition-all duration-500
    group-hover:shadow-[0_0_60px_rgba(168,85,247,0.6)]
    shadow-[inset_0_0_15px_rgba(255,20,147,0.8)]">
            <img src="./images/content.png" alt="Marketing Bot Icon" class="w-12 h-12 mx-auto mb-4 object-contain drop-shadow-[0_0_12px_rgba(255,20,147,0.8)]" />

                <h4 class="text-white text-sm font-medium text-center">Video Bot</h4>
                <p class="text-sm text-gray-400 mt-1 text-center">
                  Script, edit & generate AI videos.
                </p>
                <span class="inline-block mt-4 text-sm text-center w-full
      bg-gradient-to-r from-purple-400 to-cyan-400
      bg-clip-text text-transparent">
                  View Bot →
                </span>
              </div>
            </div>

            <!-- Card D -->
            <div class="relative group rounded-xl p-[1px] max-w-[280px]
  bg-[linear-gradient(120deg,#00FF80,#9D4DFF,#00FF80)]
  bg-[length:200%_200%]">
              <div class="h-full rounded-xl bg-[#050B12]/90 p-6
    backdrop-blur-xl transition-all duration-500
    group-hover:-translate-y-2
    group-hover:shadow-[0_0_60px_rgba(0,255,128,0.75)]
    shadow-[inset_0_0_15px_rgba(0,255,128,0.8)]">
                <img src="./images/Theme.png" alt="Marketing Bot Icon" class="w-12 h-12 mx-auto mb-4 object-contain drop-shadow-[0_0_12px_rgba(255,20,147,0.8)]" />

                <h4 class="text-white text-sm font-medium text-center">Theme & Image Bot</h4>
                <p class="text-sm text-gray-400 mt-1 text-center">
                  Generate UI themes & creative visuals.
                </p>
                <span class="inline-block mt-4 text-sm text-center w-full
      bg-gradient-to-r from-purple-400 to-cyan-400
      bg-clip-text text-transparent">
                  View Bot →
                </span>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>


<div class="relative w-full h-[1px] overflow-hidden">
  <div class="absolute inset-0
    bg-gradient-to-r from-transparent via-neon to-transparent
    shadow-[0_0_25px_rgba(0,229,255,0.8)]">
  </div>
</div>

<div class="absolute bottom-0 left-0 w-full h-[2px] bg-cyan-400/20 blur-md"></div>

    


<!--
<section class="relative py-28 overflow-hidden
  bg-gradient-to-b from-[#020B14] via-[#041C2C] to-[#030014]">

  
  <div class="absolute inset-0">
    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_30%_25%,rgba(0,229,255,0.28),transparent_55%)]"></div>

    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_70%_65%,rgba(157,77,255,0.22),transparent_60%)]"></div>
  </div>

  

<div class="relative z-10 max-w-6xl mx-auto mb-20
  flex flex-col md:flex-row items-center md:items-start
  justify-between gap-2 px-2">

  

  
  <div class="md:w-2/3 text-center">
    <h2 class="text-4xl md:text-5xl font-bold text-[#f0f0fA] ml-60">
      Subscription
      <span class="bg-gradient-to-r from-[#f0f0fA] via-white to-[#9D4DFF]
        bg-clip-text text-transparent">
        Plans
      </span>
    </h2>

    <p class="mt-4 text-[#f0f0fA] ml-60">
      Advanced AI Plans to Power Your Business
    </p>
  </div>

  
  <div class="md:w-1/3 flex md:justify-start justify-center mt-5">
    <div class="inline-flex items-center gap-3 px-6 py-3
      bg-gradient-to-r from-cyan-500/20 to-purple-500/20
      border border-cyan-400/30 rounded-full cursor-pointer
      shadow-[0_0_25px_rgba(56,189,248,0.6)]
      hover:scale-105 transition text-[#f0f0fA]">
      <img src="./images/search.png" class="w-5 h-5 opacity-80 scale-150" />
      <span>Not sure? Let AI recommend your plan</span>
    </div>
  </div>

</div>




  
  <div class="relative z-10 max-w-6xl mx-auto grid md:grid-cols-3 gap-10 px-6">

   
    <div class="group relative p-4 rounded-2xl
       h-[420px]
      bg-black/60 border border-cyan-400/20
      hover:border-cyan-400/50
      hover:-translate-y-2 transition-all duration-500">

      <span class="inline-block mb-4 px-3 py-1 text-xs rounded-full
        bg-cyan-500/20 text-cyan-300">BEST VALUE</span>

      <h3 class="text-xl font-semibold mb-2 text-[#f0f0fA]">Basic</h3>
      <p class="text-4xl font-bold mb-6 text-[#f0f0fA]">$29
        <span class="text-sm text-gray-400">/ month</span>
      </p>

      <ul class="space-y-3 text-gray-300 mb-8">
        <li class="text-[#f0f0fA]">✔ 1 AI Bot</li>
        <li class="text-[#f0f0fA]">✔ 5,000 requests</li>
        <li class="text-[#f0f0fA]">✔ Email support</li>
        <li class="text-[#f0f0fA]">✔ Basic analytics</li>
      </ul>

      <button class="w-full py-3 rounded-lg
        bg-cyan-500/10 border border-cyan-400/30
        hover:bg-cyan-500/20 transition text-[#f0f0fA]">
        Start Exploring
      </button>
    </div>

  
    <div class="group relative p-8 rounded-2xl
      bg-black/70 border border-purple-400/40
      scale-105 hover:-translate-y-3
      shadow-[0_0_40px_rgba(168,85,247,0.25)]
      transition-all duration-500">

      <span class="inline-block mb-4 px-3 py-1 text-xs rounded-full
        bg-purple-500/20 text-purple-300">MOST POPULAR</span>

      <h3 class="text-xl font-semibold mb-2 text-[#f0f0fA]">Pro</h3>
      <p class="text-4xl font-bold mb-6 text-[#f0f0fA]">$79
        <span class="text-sm text-gray-400">/ month</span>
      </p>

      <ul class="space-y-3 text-gray-300 mb-6">
        <li class="text-[#f0f0fA]">✔ 5 AI Bots</li>
        <li class="text-[#f0f0fA]">✔ 50,000 requests</li>
        <li class="text-[#f0f0fA]">✔ Priority support</li>
        <li class="text-[#f0f0fA]">✔ Advanced analytics</li>
      </ul>


      <button class="w-full py-3 rounded-lg
        bg-purple-500/20 border border-purple-400/40
        hover:bg-purple-500/30 transition text-[#f0f0fA]">
        Scale with Pro
      </button>
    </div>

    
    <div class="group relative p-4 rounded-2xl
      h-[420px]
      bg-black/60 border border-cyan-400/20
      hover:border-cyan-400/50
      hover:-translate-y-2 transition-all duration-500">

      <span class="inline-block mb-4 px-3 py-1 text-xs rounded-full
        bg-cyan-500/20 text-cyan-300">PREMIUM</span>

      <h3 class="text-xl font-semibold mb-2 text-[#f0f0fA]">Enterprise</h3>
      <p class="text-4xl font-bold mb-6 text-[#f0f0fA]">$129
        <span class="text-sm text-gray-400 text-[#f0f0fA]">/ month</span>
      </p>

      <ul class="space-y-3 text-gray-300 mb-8">
        <li class="text-[#f0f0fA]">✔ Unlimited AI Bots</li>
        <li class="text-[#f0f0fA]">✔ Unlimited requests</li>
        <li class="text-[#f0f0fA]">✔ Dedicated manager</li>
        <li class="text-[#f0f0fA]">✔ Custom integrations</li>
      </ul>

      <button class="w-full py-3 rounded-lg
        bg-cyan-500/10 border border-cyan-400/30
        hover:bg-cyan-500/20 transition text-[#f0f0fA]">
        Talk to an AI Architect
      </button>
    </div>

  </div>

  
  <p class="relative z-30 text-center font-bold  mt-12 text-[#f0f0fA] bg-gradient-to-r from-[#f0f0fA] via-white to-[#9D4DFF]
        bg-clip-text text-transparent text-2xl">
    Secure, Scalable, and Tailored for Every Business
  </p>
  <p class="text-[#f0f0fA] z-5 ml-[550px] mt-[5px]">Trusted by startups,agencies, and enterprises worldwide</p>
</section>



<div class="relative w-full h-[1px] overflow-hidden">
  <div class="absolute inset-0
    bg-gradient-to-r from-transparent via-neon to-transparent
    shadow-[0_0_25px_rgba(0,229,255,0.8)]">
  </div>
</div>

<div class="absolute bottom-0 left-0 w-full h-[2px] bg-cyan-400/20 blur-md"></div>

-->

<!-- COMPACT FOOTER -->
<footer class="relative overflow-hidden
  bg-[#020B14]
  border-t border-cyan-400/20">


  <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col md:flex-row
    items-center justify-between gap-3">

    <!-- Brand with Social Icons -->
<div class="flex items-center gap-3">
  
  <!-- Logo -->
  <img
    src="./images/cyberwolves_ai_logo.png"
    alt="Cyberwolves AI Logo"
    class="h-6 w-auto scale-[5]"
  />

  <!-- Social Icons -->
  <div class="flex items-center gap-2 ml-16">
    <a href="https://instagram.com" target="_blank" class="hover:scale-110">
      <img src="./images/insta.png" alt="Instagram" class="h-7 w-7"/>
    </a>
    <a href="https://twitter.com" target="_blank" class="hover:scale-110">
      <img src="./images/twitter.png" alt="Twitter" class="h-7 w-7"/>
    </a>
    <a href="https://facebook.com" target="_blank" class="hover:scale-110">
      <img src="./images/facebook.png" alt="Facebook" class="h-7 w-7"/>
    </a>
  </div>

</div>


    <!-- Links -->
    <div class="flex gap-6 text-xs text-cyan-300/60">
      <a href="index.php" class="hover:text-cyan-300 transition">HOME</a>
      <a href="bots.php" class="hover:text-cyan-300 transition">AI BOTS</a>
      <a href="pricing.php" class="hover:text-cyan-300 transition">PRICING</a>
      <a href="courses.php" class="hover:text-cyan-300 transition">COURSES</a>
      <a href="about.html" class="hover:text-cyan-300 transition">ABOUT</a>
      <button onclick="openModal()" class="hover:text-cyan-300 transition">SCHEDULE A CALL</button>
    </div>

    <!-- Copyright -->
    <div class="text-[10px] tracking-wider text-cyan-300/40">
      © 2026 Cyberwolves AI
    </div>

  </div>
</footer>


<section class="relative flex items-center justify-center
  bg-gradient-to-b from-[#041C2C] via-[#041C2C] to-[#010308]">

 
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
        Schedule a call
      </h2>
      <p id="formError" class="text-red-400 text-sm text-center hidden"></p>


      
<form id="contactForm" class="space-y-4">

  <p id="formError" class="text-red-400 text-sm text-center hidden"></p>
  

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label for="firstname" class="text-cyan-300 text-xs ml-1">First Name</label>
      <input type="text" name="firstname" id="firstname" placeholder="Enter first name" class="input-style">
      <p id="firstnameError" class="text-red-400 text-xs mt-1 hidden"></p>
    </div>
    <div>
      <label for="lastname" class="text-cyan-300 text-xs ml-1">Last Name</label>
      <input type="text" name="lastname" id="lastname" placeholder="Enter last name" class="input-style">
      <p id="lastnameError" class="text-red-400 text-xs mt-1 hidden"></p>
    </div>
  </div>

  <div>
    <label for="email" class="text-cyan-300 text-xs ml-1">Email</label>
    <input type="email" name="email" id="email" placeholder="Enter email" class="input-style">
    <p id="emailError" class="text-red-400 text-xs mt-1 hidden"></p>
  </div>

  <div>
    <label for="phoneno" class="text-cyan-300 text-xs ml-1">Phone Number</label>
    <input type="tel" name="phoneno" id="phoneno" placeholder="+91 " class="input-style">
    <p id="phoneError" class="text-red-400 text-xs mt-1 hidden"></p>
  </div>

  <div>
    <label for="requirement" class="text-cyan-300 text-xs ml-1">Your Requirement</label>
    <textarea rows="4" name="requirement" id="requirement" placeholder="Tell us what you need" class="input-style resize-none"></textarea>
    <p id="requirementError" class="text-red-400 text-xs mt-1 hidden"></p>
  </div>

  <button type="submit" class="w-full py-2 rounded-lg bg-gradient-to-r from-cyan-400 to-purple-500 text-black font-semibold hover:opacity-90">
    Submit
  </button>
 <p id="formSuccess" class="text-green-400 text-sm text-center hidden"></p>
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

<script>
  document.getElementById("contactForm").addEventListener("submit", async function(e){
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    const successBox = document.getElementById("formSuccess");
    const formError = document.getElementById("formError");
    const emailError = document.getElementById("emailError");
    const phoneError = document.getElementById("phoneError");

    // clear previous messages
    emailError.classList.add("hidden");
    phoneError.classList.add("hidden");
    successBox.classList.add("hidden");
    formError.classList.add("hidden");

    try {
        const response = await fetch("scheduleacall.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if(result.status === "success"){
            successBox.textContent = result.message;
            successBox.classList.remove("hidden");
            form.reset();
            return;
        }

        if(result.status === "field_error"){
            if(result.field === "email"){
                emailError.textContent = result.message;
                emailError.classList.remove("hidden");
            }
            if(result.field === "phoneno"){
                phoneError.textContent = result.message;
                phoneError.classList.remove("hidden");
            }
            return;
        }

        if(result.status === "error"){
            formError.textContent = result.message;
            formError.classList.remove("hidden");
        }

    } catch(err){
        console.error("Form submission error:", err);
        formError.textContent = "Server error. Check console.";
        formError.classList.remove("hidden");
    }
});
</script>

</body>
</html>
