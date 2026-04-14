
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



<section class="bg-gradient-to-b from-[#020B14] via-[#041C2C] to-[#020B14]
  overflow-hidden font-sans">
<section class="relative text-center py-24 px-6 overflow-hidden">
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(0,245,255,0.15),transparent_60%)]"></div>

  <img src="./images/cyberwolves_ai_logo.png" alt="Wolf" 
       class="mx-auto w-36 h-32 brightness-200">

  <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent">
    About Cyberwolves AI
  </h1>

  <p class="mt-6 max-w-3xl mx-auto text-lg text-[#f0f0fa]">
    We build intelligent AI systems that automate, optimize, and scale businesses.
    Cyberwolves AI exists at the intersection of futuristic innovation and real-world execution.
  </p>
</section>

<!-- COMPANY STORY -->
<section class="max-w-7xl mx-auto px-6 py-16">
  <div class="grid md:grid-cols-2 gap-10">
    <div class="bg-dark/80 p-8 rounded-xl border border-neon/30 shadow-[0_0_30px_rgba(157,77,255,0.25)]">
      <img class="w-40 drop-shadow-[0_0_30px_rgba(157,77,255,0.30)] mx-auto" src="./images/whocyberwolf.png" alt="">
    
      <h2 class="w-40 text-2xl font-semibold bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent mb-4 mx-auto">Who We Are</h2>
      <p class="text-[#f0f0fa] leading-relaxed">
        Cyberwolves AI is a next-generation AI automation and intelligence company.
        We design, engineer, and deploy high-performance AI systems tailored for
        real business environments — not demos or hype.
        <br><br>
        Our focus is building AI that integrates seamlessly, adapts continuously,
        and delivers measurable impact across operations, marketing, analytics, and decision-making.
      </p>
    </div>

    <div class="bg-dark/80 p-8 rounded-xl border border-purple-300/30 shadow-[0_0_30px_rgba(157,77,255,0.25)]">
      <img class="w-40 drop-shadow-[0_0_30px_rgba(157,77,255,0.30)] mx-auto" src="./images/vision.png" alt="">
      <h2 class="text-2xl font-semibold bg-gradient-to-r from-purple-900 via-white to-purple-500
        bg-clip-text text-transparent mb-4 text-center">Our Vision</h2>
      <p class="text-[#f0f0fa] leading-relaxed">
        We envision a future where AI works silently in the background —
        eliminating inefficiencies, accelerating growth, and empowering humans
        to focus on creativity and strategy.
        <br><br>
        Cyberwolves AI aims to be a trusted long-term AI partner, not just a service provider.
      </p>
    </div>
  </div>
</section>

<!-- MISSION / VALUES -->
<!-- MISSION / VALUES -->
<section class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-3 gap-8">
  <!-- Our Mission -->
  <div class="bg-dark/80 p-8 rounded-xl border border-neon/20 flex flex-col items-center text-center">
    <!-- Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mb-4 text-neon drop-shadow-[0_0_30px_rgba(0,229,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <h3 class="text-xl bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-3">Our Mission</h3>
    <p class="text-[#f0f0fa]">
      Bridge the gap between cutting-edge AI research and practical business solutions.
    </p>
  </div>

  <!-- Our Values -->
  <div class="bg-dark/80 p-8 rounded-xl border border-neon/20 flex flex-col items-center text-center">
    <!-- Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mb-4 text-neon drop-shadow-[0_0_30px_rgba(0,229,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
    </svg>
    <h3 class="text-xl bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-3">Our Values</h3>
    <p class="text-[#f0f0fa]">
      Performance, reliability, security, and continuous improvement drive everything we build.
    </p>
  </div>

  <!-- Our Approach -->
  <div class="bg-dark/80 p-8 rounded-xl border border-neon/20 flex flex-col items-center text-center">
    <!-- Icon -->
    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mb-4 text-neon drop-shadow-[0_0_30px_rgba(0,229,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <h3 class="text-xl bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-3">Our Approach</h3>
    <p class="text-[#f0f0fa]">
      Experiment fast, deploy smart, measure results, and optimize relentlessly.
    </p>
  </div>
</section>
<hr class="opacity-10">


<!-- WHY CHOOSE US -->
<section class="max-w-7xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent mb-12">
    Why Choose Cyberwolves AI
  </h2>

  <div class="grid md:grid-cols-4 gap-6">
    <!-- Real-World AI -->
    <div class="bg-dark/80 p-6 rounded-xl border border-neon/30 flex flex-col items-center text-center">
      <!-- Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 text-neon drop-shadow-[0_0_20px_rgba(0,229,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L15 12 9.75 7v10z" />
      </svg>
      <h4 class="bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-2">Real-World AI</h4>
      <p class="text-[#f0f0fa] text-sm">
        Built for production, scale, and real operational environments, our AI platform delivers enterprise-grade reliability 
        and seamless performance even under heavy workloads.
      </p>
    </div>

    <!-- Seamless Integration -->
    <div class="bg-dark/80 p-6 rounded-xl border border-neon/30 flex flex-col items-center text-center">
      <!-- Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 text-neon drop-shadow-[0_0_20px_rgba(0,229,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h4l3 5 4-8 3 5h4" />
      </svg>
      <h4 class="bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-2">Seamless Integration</h4>
      <p class="text-[#f0f0fa] text-sm">
        Our platform works effortlessly with your existing tools, workflows, and infrastructure, 
        eliminating the need for costly overhauls or complicated setups.
      </p>
    </div>

    <!-- Security First -->
    <div class="bg-dark/80 p-6 rounded-xl border border-neon/30 flex flex-col items-center text-center">
      <!-- Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 text-neon drop-shadow-[0_0_20px_rgba(0,229,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0-1.105.895-2 2-2h2a2 2 0 012 2v5a2 2 0 01-2 2h-2a2 2 0 01-2-2v-5z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14l-1 12H6L5 8z" />
      </svg>
      <h4 class="bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-2">Security First</h4>
      <p class="text-[#f0f0fa] text-sm">
        Our platform is built with enterprise-grade security and privacy by design, ensuring that your data is always protected. 
      </p>
    </div>

    <!-- Measurable ROI -->
    <div class="bg-dark/80 p-6 rounded-xl border border-neon/30 flex flex-col items-center text-center">
      <!-- Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 text-neon drop-shadow-[0_0_20px_rgba(0,229,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-4-4 1.414-1.414L11 14.172l5.293-5.293L18 10l-7 7z" />
      </svg>
      <h4 class="bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-2">Measurable ROI</h4>
      <p class="text-[#f0f0fa] text-sm">
        Every solution we deliver is impact-driven and results-focused, designed to generate tangible value for your business.
      </p>
    </div>
  </div>
</section>


<!-- EXPERTISE -->
<section class="max-w-7xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent mb-12">
    Our Expertise
  </h2>

  <div class="grid md:grid-cols-3 gap-8">
    <!-- AI Automation -->
    <div class="bg-dark/80 p-6 rounded-xl border border-neon/30 flex flex-col items-center text-center">
      <!-- Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 text-neon drop-shadow-[0_0_20px_rgba(157,77,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
      </svg>
      <h4 class="bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-3">AI Automation</h4>
      <p class="text-[#f0f0fa] text-sm">
        Our platform leverages intelligent bots, smart workflows, and autonomous systems to streamline operations and reduce manual effort. 
        By automating repetitive tasks and complex processes, it frees your teams to focus on higher-value work while ensuring consistency and accuracy.
      </p>
    </div>

    <!-- AI Integrations -->
    <div class="bg-dark/80 p-6 rounded-xl border border-neon/30 flex flex-col items-center text-center">
      <!-- Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 text-neon drop-shadow-[0_0_20px_rgba(157,77,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v6m0 0l4-3m-4 3l4 3m4-9v6m0 0l-4-3m4 3l-4 3" />
      </svg>
      <h4 class="bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-3">AI Integrations</h4>
      <p class="text-[#f0f0fa] text-sm">
        Our platform connects seamlessly with your existing CRM, ERP, marketing tools, and internal platforms, creating a unified ecosystem for smarter operations. By integrating AI directly into the systems your teams already use, we eliminate silos, improve data flow, and enhance collaboration across departments.
      </p>
    </div>

    <!-- Advanced Analytics -->
    <div class="bg-dark/80 p-6 rounded-xl border border-neon/30 flex flex-col items-center text-center">
      <!-- Icon -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 text-neon drop-shadow-[0_0_20px_rgba(157,77,255,0.3)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 17l5-5 5 5" />
      </svg>
      <h4 class="bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent font-semibold mb-3">Advanced Analytics</h4>
      <p class="text-[#f0f0fa] text-sm">
        Our platform delivers AI-powered insights, predictions, and decision-making systems that help businesses stay ahead of the curve. By analyzing large volumes of data in real time, it uncovers trends, identifies opportunities, and predicts outcomes with high accuracy.
        Decision-makers can leverage these actionable insights to optimize strategies, mitigate risks, and drive growth.
      </p>
    </div>
  </div>
</section>

<hr class="opacity-10">


<!-- TEAM -->
<!-- Team Section -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-3xl font-bold bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent text-center mb-10">Meet Our Team</h2>


      <div class="grid md:grid-cols-2 gap-12 items-center">
      
      <!-- LEFT CONTENT -->
      <div>
        <h3 class="text-3xl font-semibold bg-gradient-to-r from-neon via-white to-neon
        bg-clip-text text-transparent mb-4">
          The Minds Behind Cyberwolves AI
        </h3>
        <p class="text-[#f0f0fa] leading-relaxed mb-4">
          At Cyberwolves AI, we are a team of engineers, designers, and innovators 
          passionate about building intelligent digital solutions.
        </p>
        <p class="text-[#f0f0fa]">
          We combine creativity, technology, and strategy to help businesses 
          grow with AI-driven systems.
        </p>
      </div>

      <!-- RIGHT IMAGE -->
      <div>
        <img 
          src="./images/teamprofile.jpg" 
          alt="Cyberwolves Team"
          class="rounded-2xl shadow-2xl border border-cyan-400/20"
        />
      </div>

    </div> 


    <!-- Carousel Wrapper -->
    <!-- TEAM CAROUSEL -->
<div class="py-20 bg-transparent">
  <div class="max-w-7xl mx-auto px-6">

    <h2 class="text-2xl font-bold text-center mb-14
      bg-gradient-to-r from-cyan-400 via-white to-cyan-400
      bg-clip-text text-transparent">
      Management Team
    </h2>

    <div class="relative">

      <!-- VIEWPORT -->
      <div class="overflow-hidden">
        <div id="team-carousel"
          class="flex transition-transform duration-500 ease-in-out">

          <!-- CARD 1 -->
          <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4">
            <div class="rounded-2xl p-8
              border border-cyan-400/20
              hover:border-cyan-400/60
              transition duration-300
              flex flex-col items-center text-center">

              <img src="./images/noprofilepic.jpg"
                class="w-28 h-28 rounded-full mb-6 object-cover border-2 border-cyan-400/40">

              <h3 class="text-white text-xl font-semibold">Name of the person</h3>
              <p class="text-cyan-400 mb-4">Founder</p>

              <div class="flex space-x-1">
                <img src="./images/twitter2.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
                <img src="./images/linkedin1.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
              </div>
            </div>
          </div>

          <!-- CARD 2 -->
          <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4">
            <div class="rounded-2xl p-8 border border-cyan-400/20
              hover:border-cyan-400/60 transition duration-300
              flex flex-col items-center text-center">

              <img src="./images/noprofilepic.jpg"
                class="w-28 h-28 rounded-full mb-6 object-cover border-2 border-cyan-400/40">

              <h3 class="text-white text-xl font-semibold">Name of the person</h3>
              <p class="text-cyan-400 mb-4">Co-founder</p>

               <div class="flex space-x-1">
                <img src="./images/twitter2.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
                <img src="./images/linkedin1.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
              </div>
            </div>
          </div>

          <!-- CARD 3 -->
          <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4">
            <div class="rounded-2xl p-8 border border-cyan-400/20
              hover:border-cyan-400/60 transition duration-300
              flex flex-col items-center text-center">

              <img src="./images/noprofilepic.jpg"
                class="w-28 h-28 rounded-full mb-6 object-cover border-2 border-cyan-400/40">

              <h3 class="text-white text-xl font-semibold">Name of the person</h3>
              <p class="text-cyan-400 mb-4">Director</p>

               <div class="flex space-x-1">
                <img src="./images/twitter2.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
                <img src="./images/linkedin1.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
              </div>
            </div>
          </div>

          <!-- CARD 4 -->
          <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4">
            <div class="rounded-2xl p-8 border border-cyan-400/20
              hover:border-cyan-400/60 transition duration-300
              flex flex-col items-center text-center">

              <img src="./images/noprofilepic.jpg"
                class="w-28 h-28 rounded-full mb-6 object-cover border-2 border-cyan-400/40">

              <h3 class="text-white text-xl font-semibold">Name of the person</h3>
              <p class="text-cyan-400 mb-4">Managing Director</p>

              <div class="flex space-x-1">
                <img src="./images/twitter2.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
                <img src="./images/linkedin1.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
              </div>
            </div>
          </div>

          <!-- CARD 5 -->
          <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4">
            <div class="rounded-2xl p-8 border border-cyan-400/20
              hover:border-cyan-400/60 transition duration-300
              flex flex-col items-center text-center">

              <img src="./images/noprofilepic.jpg"
                class="w-28 h-28 rounded-full mb-6 object-cover border-2 border-cyan-400/40">

              <h3 class="text-white text-xl font-semibold">Name of the person</h3>
              <p class="text-cyan-400 mb-4">CEO</p>

               <div class="flex space-x-1">
                <img src="./images/twitter2.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
                <img src="./images/linkedin1.png" class="text-cyan-400 w-10 hover:scale-110 transition"></img>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- NAV BUTTONS -->
      <button id="team-prev"
        class="absolute -left-6 top-1/2 -translate-y-1/2
        bg-black/60 hover:bg-cyan-500
        text-white px-4 py-2 rounded-full transition">
        ‹
      </button>

      <button id="team-next"
        class="absolute -right-6 top-1/2 -translate-y-1/2
        bg-black/60 hover:bg-cyan-500
        text-white px-4 py-2 rounded-full transition">
        ›
      </button>

    </div>
  </div>
</div>



  </div>
</section>

<hr class="opacity-10">


<section class="max-w-7xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold text-center text-[#f0f0fa] mb-12">
    Client Testimonials
  </h2>

  <!-- Carousel Container -->
  <div class="relative">
    <!-- Slides Wrapper -->
    <div class="overflow-hidden">
      <div id ="testimony-carousel" class="flex transition-transform duration-500 ease-in-out gap-2">
        <!-- Slide 1 -->

      <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4 border border-neon/10 rounded-lg">
        <iframe class="w-2/3 mx-auto mb-4 rounded-lg"
        src="https://www.youtube.com/embed/rz7sPiOoU7A?rel=0&modestbranding=1&controls=0"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
</iframe>

        <p class="text-[#f0f0fa] text-sm text-center">“Step-by-step guidance made AI automation effortless.”</p>
        <span class="block mt-4 bg-gradient-to-r from-neon via-neon to-white
        bg-clip-text text-transparent font-semibold text-center">— James R.</span>
      </div>

      <!-- Slide 2 -->
      <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4 border border-neon/10 rounded-lg">
        <iframe class="w-2/3 mx-auto mb-4 rounded-lg"
        src="https://www.youtube.com/embed/rz7sPiOoU7A?rel=0&modestbranding=1&controls=0"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
</iframe>
        <p class="text-[#f0f0fa] text-sm text-center">“Practical, powerful, and extremely business-focused.”</p>
        <span class="block mt-4 bg-gradient-to-r from-neon via-neon to-white
        bg-clip-text text-transparent font-semibold text-center">— Sarah M.</span>
      </div>

      <!-- Slide 3 -->
      <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4 border border-neon/10 rounded-lg">
        <iframe class="w-2/3 mx-auto mb-4 rounded-lg"
        src="https://www.youtube.com/embed/rz7sPiOoU7A?rel=0&modestbranding=1&controls=0"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
</iframe>
        <p class="text-[#f0f0fa] text-sm text-center">“Clear explanations and real-world execution.”</p>
        <span class="block mt-4 bg-gradient-to-r from-neon via-neon to-white
        bg-clip-text text-transparent font-semibold text-center">— David L.</span>
      </div>
      
      
      <!-- Slide 4 -->
       <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4 border border-neon/10 rounded-lg">
        <iframe class="w-2/3 mx-auto mb-4 rounded-lg"
        src="https://www.youtube.com/embed/rz7sPiOoU7A?rel=0&modestbranding=1&controls=0"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
</iframe>
        <p class="text-[#f0f0fa] text-sm text-center">“Clear explanations and real-world execution.”</p>
        <span class="block mt-4 bg-gradient-to-r from-neon via-neon to-white
        bg-clip-text text-transparent font-semibold text-center">— David L.</span>
      </div>


      <!-- Slide 5 -->
       <div class="w-full sm:w-1/2 lg:w-1/3 flex-shrink-0 p-4 border border-neon/10 rounded-lg">
        <iframe class="w-2/3 mx-auto mb-4 rounded-lg"
        src="https://www.youtube.com/embed/rz7sPiOoU7A?rel=0&modestbranding=1&controls=0"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
</iframe>
        <p class="text-[#f0f0fa] text-sm text-center">“Clear explanations and real-world execution.”</p>
        <span class="block mt-4 bg-gradient-to-r from-neon via-neon to-white
        bg-clip-text text-transparent font-semibold text-center">— David L.</span>
      </div>
      
      </div>
      
      

      <!-- Add more slides as needed -->
    </div>

     <!-- NAV BUTTONS -->
      <button id="team-prevs"
        class="absolute -left-8 top-1/2 -translate-y-1/2
        bg-black/60 hover:bg-cyan-500
        text-white px-4 py-2 rounded-full transition">
        ‹
      </button>

      <button id="team-nexts"
        class="absolute -right-8 top-1/2 -translate-y-1/2
        bg-black/60 hover:bg-cyan-500
        text-white px-4 py-2 rounded-full transition">
        ›
      </button>
  </div>
</section>



<!-- CTA -->
<section class="text-center py-20">
  <h2 class="text-3xl font-bold text-white mb-6">
    Ready to Build the Future with AI?
  </h2>
  <button onclick= "openModal()"
     class="inline-block px-10 py-4 rounded-lg border border-neon/10 font-semibold text-neon rounded-lg
           text-shadow-neon transition-all duration-300
           hover:scale-105 hover:shadow-[0_0_20px_rgba(157,77,255,0.8)]
           before:absolute before:-inset-1 before:rounded-lg
           before:bg-gradient-to-r before:from-neon before:via-white before:to-neon
           before:opacity-40 before:blur-xl before:scale-0 before:transition-all before:duration-300
           hover:before:scale-100">
    Schedule a Call
  </button>
</section>

</section>





<!-- COMPACT FOOTER -->
<footer class="relative overflow-hidden
  bg-[#020B14]
  border-t border-cyan-400/20">

  <!-- Thin Neon Line -->
  <div class="absolute top-0 left-0 w-full h-[1px]
    bg-gradient-to-r from-transparent via-cyan-400 to-transparent
    shadow-[0_0_12px_rgba(0,229,255,0.6)]">
  </div>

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



<!-- JS for Carousel -->
<script>
  const carousel = document.getElementById('team-carousel');
  const totalItems = carousel.children.length;
  let index = 0;

  document.getElementById('team-next').addEventListener('click', () => {
    if(index < totalItems - 3) index++;
    carousel.style.transform = `translateX(-${index * (100/3)}%)`;
  });

  document.getElementById('team-prev').addEventListener('click', () => {
    if(index > 0) index--;
    carousel.style.transform = `translateX(-${index * (100/3)}%)`;
  });

  const carousels = document.getElementById('testimony-carousel');
  const totalItemss = carousels.children.length;
  let indexx = 0;

  document.getElementById('team-nexts').addEventListener('click', () => {
    if(indexx < totalItemss - 3) indexx++;
    carousels.style.transform = `translateX(-${indexx * (100/3)}%)`;
  });

  document.getElementById('team-prevs').addEventListener('click', () => {
    if(indexx > 0) indexx--;
    carousels.style.transform = `translateX(-${indexx * (100/3)}%)`;
  });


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
