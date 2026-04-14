<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AI Automation Course | CYBERWOLVES AI</title>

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
    overflow: hidden;
    white-space: nowrap;
    border-right: 3px solid white;
    animation: typewriter 2s steps(22) forwards, blink 0.5s step-end infinite alternate;
  }
  @keyframes typewriter {
    from { width: 0; }
    to { width: 100%; }
  }
  @keyframes blink {
    50% { border-color: transparent; }
  }

  /* Fade‑in utility */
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

  /* Thumb hover + active */
  .thumb:hover {
    transform: scale(1.05);
    border-color: rgba(0,229,255,0.6);
    box-shadow: 0 0 20px rgba(0,229,255,0.25);
  }
  .thumb.active-thumb {
    border-color: rgba(0,229,255,0.7) !important;
    box-shadow: 0 0 16px rgba(0,229,255,0.4);
  }
  /* CTA button shimmer */
  .btn-download {
    position: relative;
    overflow: hidden;
  }
  .btn-download::after {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.6s ease;
  }
  .btn-download:hover::after { left: 100%; }
  /* Subtle card lift */
  .card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 0 40px rgba(0,229,255,0.2);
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
</li>  -->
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



<!-- MAIN CONTENT -->
<section class="relative overflow-hidden pt-40
  bg-gradient-to-b from-[#020B14] via-[#041C2C] to-[#010308]">

  <!-- BACKGROUND GLOW -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_30%_25%,rgba(0,229,255,0.28),transparent_55%)]"></div>
    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_70%_65%,rgba(157,77,255,0.22),transparent_60%)]"></div>
  </div>

  <div class="relative text-white overflow-hidden">

<!-- HERO -->
<section class="pt-12 pb-12 text-center relative">
  <div class="absolute inset-0 flex justify-center pointer-events-none">
    <div class="w-96 h-96 bg-neon/5 rounded-full blur-3xl -mt-32"></div>
  </div>
  <h1 class="relative text-5xl lg:text-6xl font-bold bg-gradient-to-r from-neon via-white to-neon
    bg-clip-text text-transparent drop-shadow-[0_0_30px_rgba(0,229,255,0.3)]">AI Automation Course</h1>
  <p class="relative text-[#e8e8e8] mt-4 max-w-3xl mx-auto text-[15px] leading-relaxed">
    Learn how to build real AI automation systems that generate income,
    save time, and automate repetitive tasks for businesses, teachers,
    freelancers and agencies.
  </p>
</section>

<!-- IMAGE + THUMB -->
<section class="max-w-7xl mx-auto px-6 pb-16">
  <div class="grid lg:grid-cols-3 gap-10">

    <div class="lg:col-span-2">
      <div class="relative rounded-xl overflow-hidden group">
        <div class="absolute inset-0 bg-gradient-to-r from-neon/20 via-transparent to-purple-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-xl pointer-events-none"></div>
        <img id="mainImage"
          src="https://images.unsplash.com/photo-1677442136019-21780ecad995?w=1200"
          class="rounded-xl w-full h-[420px] object-cover border border-white/10 shadow-[0_0_30px_rgba(34,211,238,0.1)] group-hover:shadow-[0_0_50px_rgba(0,229,255,0.25)] transition-shadow duration-500">
      </div>

      <div class="flex gap-4 mt-6">

        <img onclick="changeImg(this)"
          src="https://images.unsplash.com/photo-1677442136019-21780ecad995?w=600"
          class="thumb active-thumb w-24 h-16 object-cover rounded cursor-pointer border-2 border-white/10 transition-all duration-300">

        <img onclick="changeImg(this)"
          src="https://images.unsplash.com/photo-1676299081847-824916de030a?w=600"
          class="thumb w-24 h-16 object-cover rounded cursor-pointer border-2 border-white/10 transition-all duration-300">

        <img onclick="changeImg(this)"
          src="https://images.unsplash.com/photo-1674027444485-cec3da58eef4?w=600"
          class="thumb w-24 h-16 object-cover rounded cursor-pointer border-2 border-white/10 transition-all duration-300">

        <img onclick="changeImg(this)"
          src="https://images.unsplash.com/photo-1677442135136-760c813028c0?w=600"
          class="thumb w-24 h-16 object-cover rounded cursor-pointer border-2 border-white/10 transition-all duration-300">

        <img onclick="changeImg(this)"
          src="https://images.unsplash.com/photo-1697577418970-95d99b5a55cf?auto=format&fit=crop&fm=jpg&w=600&q=80"
          class="thumb w-24 h-16 object-cover rounded cursor-pointer border-2 border-white/10 transition-all duration-300">

        <img onclick="changeImg(this)"
          src="https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=600"
          class="thumb w-24 h-16 object-cover rounded cursor-pointer border-2 border-white/10 transition-all duration-300">

        <img onclick="changeImg(this)"
          src="https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=600"
          class="thumb w-24 h-16 object-cover rounded cursor-pointer border-2 border-white/10 transition-all duration-300">

      </div>
    </div>

    <!-- RIGHT PANEL EXPANDED -->
    <div class="backdrop-blur-xl bg-white/5 rounded-xl p-8 shadow-[0_0_30px_rgba(34,211,238,0.15)]
      border border-neon/50 text-white">

      <h2 class="text-2xl font-bold mb-4 bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent">Course Access</h2>

      <p class="text-[#e8e8e8] mb-4 text-sm leading-relaxed">
        This course gives you complete step-by-step training to build AI automation systems
        for real-world use.
      </p>

      <ul class="text-[#e8e8e8] space-y-2 mb-6 text-sm">
        <li>✔ Beginner friendly</li>
        <li>✔ Real automation projects</li>
        <li>✔ Freelancing systems</li>
        <li>✔ Client templates</li>
        <li>✔ Lifetime access</li>
        <li>✔ Practical workflows</li>
      </ul>

      <div class="text-4xl font-bold bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent mb-6">FREE</div>

      <button class="btn-download w-full bg-gradient-to-r from-cyan-600 to-purple-600 py-4 rounded-lg
        hover:from-cyan-500 hover:to-purple-500 hover:shadow-[0_0_35px_rgba(0,229,255,0.5)] transition-all duration-300
        shadow-[0_0_20px_rgba(0,229,255,0.3)] font-medium text-white">
        Download Course
      </button>

      <p class="text-xs text-cyan-300/60 mt-4">
        Instant download access after clicking.
      </p>

    </div>

  </div>
</section>

<!-- CREATIVE COURSE DESCRIPTION - Before Overview -->
<section class="py-16 border-t border-white/10">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <!-- Left: Rich visual panel -->
      <div class="relative w-full">
        <div class="backdrop-blur-xl bg-white/[0.03] rounded-2xl p-4 lg:p-5 border border-white/10
          shadow-[0_0_60px_rgba(0,229,255,0.08)] flex flex-col gap-4">
          <!-- Decorative glow -->
          <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full
            bg-neon/5 rounded-full blur-3xl pointer-events-none"></div>
          <!-- Image: full width, course-related (AI automation) -->
          <div class="relative w-full rounded-xl overflow-hidden border border-white/10 bg-white/5">
            <img src="./images/Ai-automation.png" alt="AI Automation Course"
              class="w-full h-48 lg:h-56 object-cover object-center
              drop-shadow-[0_0_20px_rgba(0,229,255,0.2)]">
          </div>
          <!-- Feature row: same width as image -->
          <div class="relative grid grid-cols-3 gap-3 w-full">
            <div class="flex flex-col items-center gap-1 p-3 rounded-xl bg-white/5 border border-white/10
              hover:border-neon/30 transition-colors">
              <i data-lucide="zap" class="w-6 h-6 text-neon"></i>
              <span class="text-[10px] lg:text-xs text-[#e8e8e8] font-medium">Fast Setup</span>
            </div>
            <div class="flex flex-col items-center gap-1 p-3 rounded-xl bg-white/5 border border-white/10
              hover:border-neon/30 transition-colors">
              <i data-lucide="layers" class="w-6 h-6 text-purple-400"></i>
              <span class="text-[10px] lg:text-xs text-[#e8e8e8] font-medium">Modular</span>
            </div>
            <div class="flex flex-col items-center gap-1 p-3 rounded-xl bg-white/5 border border-white/10
              hover:border-neon/30 transition-colors">
              <i data-lucide="sparkles" class="w-6 h-6 text-neonGreen"></i>
              <span class="text-[10px] lg:text-xs text-[#e8e8e8] font-medium">AI-Powered</span>
            </div>
          </div>
          <!-- Bottom accent line -->
          <div class="w-full h-px bg-gradient-to-r from-transparent via-neon/50 to-transparent"></div>
        </div>
      </div>
      <!-- Right: Creative copy -->
      <div>
        <h2 class="text-3xl font-bold mb-6 bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">Transform Your Workflow with AI</h2>
        <p class="text-[#e8e8e8] leading-relaxed mb-6">
          This isn't just another theory-heavy course. We've designed every module around
          <span class="text-neon font-medium">real-world scenarios</span> that businesses,
          educators, and freelancers face daily. From automated customer support to intelligent
          content generation, you'll build systems that actually work—and that clients will pay for.
        </p>
        <div class="grid grid-cols-2 gap-4 mb-6">
          <div class="flex items-center gap-3 backdrop-blur-xl bg-white/5 rounded-lg p-4 card-hover
            border border-white/10 hover:border-neon/30 transition-all duration-300">
            <img src="./images/Duration.png" alt="Duration" class="w-12 h-12 object-contain opacity-90">
            <div>
              <p class="text-neon font-semibold text-sm">Self-Paced</p>
              <p class="text-[#e8e8e8] text-xs">Learn at your own speed</p>
            </div>
          </div>
          <div class="flex items-center gap-3 backdrop-blur-xl bg-white/5 rounded-lg p-4 card-hover
            border border-white/10 hover:border-neon/30 transition-all duration-300">
            <img src="./images/formatfile.png" alt="Format" class="w-12 h-12 object-contain opacity-90">
            <div>
              <p class="text-neon font-semibold text-sm">Multiple Formats</p>
              <p class="text-[#e8e8e8] text-xs">Videos, guides & templates</p>
            </div>
          </div>
        </div>
        <div class="flex flex-wrap gap-3">
          <span class="px-4 py-2 rounded-full bg-neon/10 border border-neon/30 text-neon text-sm font-medium">
            <i data-lucide="rocket" class="w-4 h-4 inline-block mr-1 align-middle"></i> Launch-ready
          </span>
          <span class="px-4 py-2 rounded-full bg-purple-500/10 border border-purple-500/30 text-purple-300 text-sm font-medium">
            <i data-lucide="shield-check" class="w-4 h-4 inline-block mr-1 align-middle"></i> No coding needed
          </span>
          <span class="px-4 py-2 rounded-full bg-neonGreen/10 border border-neonGreen/30 text-neonGreen text-sm font-medium">
            <i data-lucide="trending-up" class="w-4 h-4 inline-block mr-1 align-middle"></i> Income focus
          </span>
        </div>
      </div>
    </div>
    <!-- Stats bar -->
    <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-6">
      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 text-center border border-neon/20 card-hover
        hover:border-neon/40 transition-all duration-300">
        <i data-lucide="users" class="w-10 h-10 mx-auto mb-2 text-neon"></i>
        <p class="text-2xl font-bold bg-gradient-to-r from-neon to-cyan-400 bg-clip-text text-transparent">10+</p>
        <p class="text-[#e8e8e8] text-sm mt-1">Hands-on modules</p>
      </div>
      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 text-center border border-purple-500/20 card-hover
        hover:border-purple-500/40 transition-all duration-300">
        <i data-lucide="file-code" class="w-10 h-10 mx-auto mb-2 text-purple-400"></i>
        <p class="text-2xl font-bold bg-gradient-to-r from-purple-400 to-purple-300 bg-clip-text text-transparent">15+</p>
        <p class="text-[#e8e8e8] text-sm mt-1">Ready templates</p>
      </div>
      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 text-center border border-neon/20
        hover:border-neon/40 transition-colors">
        <i data-lucide="clock" class="w-10 h-10 mx-auto mb-2 text-neonGreen"></i>
        <p class="text-2xl font-bold bg-gradient-to-r from-neonGreen to-cyan-400 bg-clip-text text-transparent">24/7</p>
        <p class="text-[#e8e8e8] text-sm mt-1">Lifetime access</p>
      </div>
      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 text-center border border-neon/20 card-hover
        hover:border-neon/40 transition-all duration-300">
        <i data-lucide="award" class="w-10 h-10 mx-auto mb-2 text-neon"></i>
        <p class="text-2xl font-bold bg-gradient-to-r from-neon to-white bg-clip-text text-transparent">100%</p>
        <p class="text-[#e8e8e8] text-sm mt-1">Practical focus</p>
      </div>
    </div>
  </div>
</section>

<!-- OVERVIEW EXPANDED -->
<section class="py-20 border-t border-white/10">
  <div class="max-w-6xl mx-auto px-6 text-white">

    <h2 class="text-4xl bg-gradient-to-r from-neon via-white to-neon
      bg-clip-text text-transparent mb-12 text-center font-medium">Course Overview</h2>

    <p class="text-[#e8e8e8] mb-12 leading-relaxed text-center max-w-3xl mx-auto">
      Our AI Automation Course is a comprehensive, project-based program designed to take you from
      zero to confident in building and deploying AI-powered automation systems. Whether you're a
      business owner looking to cut operational costs, a freelancer aiming to offer high-value services,
      or a professional seeking to future-proof your skills—this course delivers actionable knowledge
      you can apply immediately.
    </p>

    <div class="grid md:grid-cols-3 gap-8">

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-8 text-center
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-neon/30 hover:border-neon/50 transition-colors">
        <i data-lucide="bot" class="mx-auto mb-4 text-neon w-12 h-12"></i>
        <h3 class="text-xl mb-3 font-semibold bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">AI Bots</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Build Telegram, WhatsApp and web automation bots that handle customer inquiries,
          send notifications, and automate repetitive messaging. You'll learn to integrate
          AI models with popular chat platforms and create bots that feel human.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-8 text-center
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-neon/30 hover:border-neon/50 transition-colors">
        <i data-lucide="workflow" class="mx-auto mb-4 text-neon w-12 h-12"></i>
        <h3 class="text-xl mb-3 font-semibold bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">Automation</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Automate daily tasks, emails, and business workflows using no-code and low-code tools.
          From lead nurturing to report generation, you'll design systems that run 24/7 and
          free up hours of manual work every week.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-8 text-center
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-neon/30 hover:border-neon/50 transition-colors">
        <i data-lucide="dollar-sign" class="mx-auto mb-4 text-neon w-12 h-12"></i>
        <h3 class="text-xl mb-3 font-semibold bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">Income</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Sell automation systems to clients and earn monthly recurring revenue. We cover
          pricing strategies, client onboarding, and how to position your services so
          businesses see automation as an essential investment, not a luxury.
        </p>
      </div>

    </div>

    <div class="mt-12 grid md:grid-cols-2 gap-6">
      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 border border-purple-500/30
        shadow-[0_0_30px_rgba(168,85,247,0.1)]">
        <div class="flex items-start gap-4">
          <i data-lucide="target" class="w-10 h-10 text-purple-400 flex-shrink-0 mt-1"></i>
          <div>
            <h4 class="font-semibold text-[#e8e8e8] mb-2">Who This Course Is For</h4>
            <p class="text-[#e8e8e8] text-sm leading-relaxed">
              Entrepreneurs, freelancers, virtual assistants, marketers, teachers, and anyone
              who wants to leverage AI automation without writing complex code. No technical
              background is required—we start from the basics and build up.
            </p>
          </div>
        </div>
      </div>
      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 border border-neon/30
        shadow-[0_0_30px_rgba(34,211,238,0.1)]">
        <div class="flex items-start gap-4">
          <i data-lucide="graduation-cap" class="w-10 h-10 text-neon flex-shrink-0 mt-1"></i>
          <div>
            <h4 class="font-semibold text-[#e8e8e8] mb-2">What You'll Walk Away With</h4>
            <p class="text-[#e8e8e8] text-sm leading-relaxed">
              You will learn how AI automation works in real business environments.
              By the end of this course you will be able to build systems that save time,
              reduce manual work, and generate income through freelance services. Plus
              access to templates and workflows you can use or resell.
            </p>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- WHAT YOU'LL LEARN EXPANDED -->
<section class="py-20 border-t border-white/10">
  <div class="max-w-7xl mx-auto px-6 text-white">

    <h2 class="text-4xl bg-gradient-to-r from-neon via-white to-neon
      bg-clip-text text-transparent mb-6 text-center font-medium">What You Will Learn</h2>
    <p class="text-[#e8e8e8] text-center mb-12 max-w-2xl mx-auto text-sm">
      A structured curriculum covering everything from foundational concepts to client-ready
      automation solutions you can deploy and monetize.
    </p>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-neon/30 hover:border-neon/50 transition-colors">
        <i data-lucide="cpu" class="mb-4 text-neon w-10 h-10"></i>
        <h3 class="text-lg mb-2 font-semibold bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">AI Tools & Platforms</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Master modern AI tools used in automation—from ChatGPT and Claude to specialized
          APIs. Learn to choose the right model for each use case and integrate them
          seamlessly into your workflows.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-neon/30 hover:border-neon/50 transition-colors">
        <i data-lucide="settings" class="mb-4 text-neon w-10 h-10"></i>
        <h3 class="text-lg mb-2 font-semibold bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">Automation Systems</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Build end-to-end workflows for businesses and clients. Design systems for
          lead scoring, email sequences, data entry, and content generation that
          run reliably without constant supervision.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-neon/30 hover:border-neon/50 transition-colors">
        <i data-lucide="briefcase" class="mb-4 text-neon w-10 h-10"></i>
        <h3 class="text-lg mb-2 font-semibold bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">Freelancing & Monetization</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Offer automation services and earn recurring revenue. Learn pricing, packaging,
          and positioning so you can attract clients willing to pay premium rates for
          AI-powered solutions.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-purple-500/30 hover:border-purple-500/50 transition-colors">
        <i data-lucide="message-circle" class="mb-4 text-purple-400 w-10 h-10"></i>
        <h3 class="text-lg mb-2 font-semibold bg-gradient-to-r from-purple-400 via-white to-purple-400
          bg-clip-text text-transparent">Chatbot Development</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Create intelligent chatbots for Telegram, WhatsApp, and web. Handle FAQs, book
          appointments, and qualify leads automatically. Includes templates for common
          business scenarios.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-neon/30 hover:border-neon/50 transition-colors">
        <i data-lucide="file-text" class="mb-4 text-neonGreen w-10 h-10"></i>
        <h3 class="text-lg mb-2 font-semibold bg-gradient-to-r from-neonGreen via-white to-neonGreen
          bg-clip-text text-transparent">Content & Document Automation</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Automate reports, summaries, and content creation. Learn to extract insights
          from documents, generate social posts, and produce client-ready deliverables
          in minutes instead of hours.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6
        shadow-[0_0_30px_rgba(34,211,238,0.15)] border border-neon/30 hover:border-neon/50 transition-colors">
        <i data-lucide="layers" class="mb-4 text-neon w-10 h-10"></i>
        <h3 class="text-lg mb-2 font-semibold bg-gradient-to-r from-neon via-white to-neon
          bg-clip-text text-transparent">Integration & Scaling</h3>
        <p class="text-[#e8e8e8] text-sm leading-relaxed">
          Connect your automations with Google Sheets, CRMs, Zapier, and more. Understand
          how to scale systems for multiple clients and ensure reliability under real-world
          usage.
        </p>
      </div>

    </div>
  </div>
</section>

<!-- FAQ EXPANDED -->
<section class="py-20 border-t border-white/10">
  <div class="max-w-4xl mx-auto px-6 text-white">

    <h2 class="text-4xl bg-gradient-to-r from-neon via-white to-neon
      bg-clip-text text-transparent mb-10 text-center font-medium">Frequently Asked Questions</h2>
    <p class="text-[#e8e8e8] text-center mb-12 text-sm">Everything you need to know before enrolling</p>

    <div class="space-y-4">

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 cursor-pointer
        shadow-[0_0_30px_rgba(34,211,238,0.1)] border border-white/10
        hover:border-neon/30 transition-colors duration-300" onclick="toggleFAQ(this)">
        <div class="flex justify-between items-center">
          <h3 class="text-[#e8e8e8] font-medium">Is this course beginner friendly? Do I need coding experience?</h3>
          <span class="text-neon text-xl flex-shrink-0 ml-4">+</span>
        </div>
        <p class="text-[#e8e8e8] mt-3 hidden text-sm leading-relaxed opacity-90">
          Absolutely. No coding experience is required. We use no-code and low-code tools throughout
          the course, so you can build powerful automations using visual interfaces and pre-built
          integrations. If you've ever used a spreadsheet or sent an email, you have everything
          you need to get started. We'll walk you through each step from scratch.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 cursor-pointer
        shadow-[0_0_30px_rgba(34,211,238,0.1)] border border-white/10
        hover:border-neon/30 transition-colors duration-300" onclick="toggleFAQ(this)">
        <div class="flex justify-between items-center">
          <h3 class="text-[#e8e8e8] font-medium">Can I actually earn money from what I learn in this course?</h3>
          <span class="text-neon text-xl flex-shrink-0 ml-4">+</span>
        </div>
        <p class="text-[#e8e8e8] mt-3 hidden text-sm leading-relaxed opacity-90">
          Yes. Many students go on to sell AI automation services to businesses as freelancers or
          agencies. We cover pricing strategies, how to find clients, and how to package your
          services so they're attractive to SMBs. Automation is in high demand—businesses are
          actively looking for help implementing AI, and you can charge anywhere from a few
          hundred to several thousand dollars per project depending on scope and complexity.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 cursor-pointer
        shadow-[0_0_30px_rgba(34,211,238,0.1)] border border-white/10
        hover:border-neon/30 transition-colors duration-300" onclick="toggleFAQ(this)">
        <div class="flex justify-between items-center">
          <h3 class="text-[#e8e8e8] font-medium">Do I get templates and workflows I can use right away?</h3>
          <span class="text-neon text-xl flex-shrink-0 ml-4">+</span>
        </div>
        <p class="text-[#e8e8e8] mt-3 hidden text-sm leading-relaxed opacity-90">
          Yes. The course includes 15+ ready-to-use templates and workflows. These include chatbot
          setups, email automation sequences, lead qualification flows, and content generation
          pipelines. You can use them as-is for your own business or customize them for clients.
          We believe learning by doing works best, so every module comes with practical assets
          you can deploy immediately.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 cursor-pointer
        shadow-[0_0_30px_rgba(34,211,238,0.1)] border border-white/10
        hover:border-neon/30 transition-colors duration-300" onclick="toggleFAQ(this)">
        <div class="flex justify-between items-center">
          <h3 class="text-[#e8e8e8] font-medium">What if I get stuck? Is there support available?</h3>
          <span class="text-neon text-xl flex-shrink-0 ml-4">+</span>
        </div>
        <p class="text-[#e8e8e8] mt-3 hidden text-sm leading-relaxed opacity-90">
          Every module includes troubleshooting tips and common pitfalls to avoid. We've designed
          the lessons to be clear and sequential, so you build confidence as you go. While this
          is a self-study course, the step-by-step format and downloadable resources mean you
          can usually resolve issues by re-watching a section or checking the included guides.
          Many students also form study groups and share tips in our community channels.
        </p>
      </div>

      <div class="backdrop-blur-xl bg-white/5 rounded-xl p-6 cursor-pointer
        shadow-[0_0_30px_rgba(34,211,238,0.1)] border border-white/10
        hover:border-neon/30 transition-colors duration-300" onclick="toggleFAQ(this)">
        <div class="flex justify-between items-center">
          <h3 class="text-[#e8e8e8] font-medium">Is the course content kept up to date with new AI tools?</h3>
          <span class="text-neon text-xl flex-shrink-0 ml-4">+</span>
        </div>
        <p class="text-[#e8e8e8] mt-3 hidden text-sm leading-relaxed opacity-90">
          We regularly review and update the course to reflect new tools and best practices. AI
          automation evolves quickly, and we're committed to keeping the content relevant.
          With lifetime access, you'll receive updates as we add new modules or refresh existing
          ones. Our focus is on teaching transferable skills—so even when specific tools change,
          the concepts you learn will stay valuable.
        </p>
      </div>

    </div>
  </div>
</section>

  </div>
</section>

<!-- FOOTER -->
<footer class="relative overflow-hidden bg-[#020B14] border-t border-cyan-400/20">

  <!-- Thin Neon Line -->
  <div class="absolute top-0 left-0 w-full h-[1px]
    bg-gradient-to-r from-transparent via-cyan-400 to-transparent
    shadow-[0_0_12px_rgba(0,229,255,0.6)]">
  </div>

  <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col md:flex-row
    items-center justify-between gap-3">

    <!-- Brand with Social Icons -->
    <div class="flex items-center gap-3">
      <img src="./images/cyberwolves_ai_logo.png" alt="Cyberwolves AI Logo"
        class="h-6 w-auto scale-[5]" />
      <div class="flex items-center gap-2 ml-16">
        <a href="https://instagram.com" target="_blank" class="hover:scale-110 transition-transform">
          <img src="./images/insta.png" alt="Instagram" class="h-7 w-7"/>
        </a>
        <a href="https://twitter.com" target="_blank" class="hover:scale-110 transition-transform">
          <img src="./images/twitter.png" alt="Twitter" class="h-7 w-7"/>
        </a>
        <a href="https://facebook.com" target="_blank" class="hover:scale-110 transition-transform">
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
      <a href="About.html" class="hover:text-cyan-300 transition">ABOUT</a>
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
     



<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>
  lucide.createIcons();

  function changeImg(el){
    document.getElementById("mainImage").src = el.src;
    document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active-thumb'));
    el.classList.add('active-thumb');
  }

  function toggleFAQ(el){
    let p = el.querySelector("p");
    let span = el.querySelector("span.text-neon");
    p.classList.toggle("hidden");
    if (span) span.textContent = p.classList.contains("hidden") ? "+" : "−";
  }
</script>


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
