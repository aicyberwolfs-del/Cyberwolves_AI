php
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
    

    <ul class="hidden md:flex gap-10 text-[15px] font-medium">
      <li class="group relative cursor-pointer">
        <a href="index.php">
          <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          Home
        </span>
      </a>
        <span class="absolute left-0 -bottom-1 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li>

      <li class="group relative cursor-pointer">
        <a href="courses.php">
          <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          course 
        </span>
      </a>
        <span class="absolute left-0 -bottom-1 w-0 h-[2px]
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
        <span class="absolute left-0 -bottom-1 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li>

      <li class="group relative cursor-pointer">
        <a href="pricing.php">
          <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          Pricing
        </span>
      </a>
        <span class="absolute left-0 -bottom-1 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li>

      <li class="group relative cursor-pointer">
        <span class="text-white transition-all duration-300
          group-hover:bg-gradient-to-r group-hover:from-neon
          group-hover:via-white group-hover:to-neon
          group-hover:bg-clip-text group-hover:text-transparent">
          About
        </span>
        <span class="absolute left-0 -bottom-1 w-0 h-[2px]
          bg-gradient-to-r from-transparent via-neon to-transparent
          transition-all duration-300 group-hover:w-full"></span>
      </li>
    </ul>

    <div class="hidden md:flex gap-3">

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




<!-- SUBSCRIPTION PLANS -->
<section class="relative py-28 overflow-hidden
  bg-gradient-to-b from-[#020B14] via-[#041C2C] to-[#030014]">

  <!-- Background glow -->
  <div class="absolute inset-0">
    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_30%_25%,rgba(0,229,255,0.28),transparent_55%)]"></div>

    <div class="absolute inset-0
      bg-[radial-gradient(circle_at_70%_65%,rgba(157,77,255,0.22),transparent_60%)]"></div>
  </div>

  
  <!-- Heading + AI CTA -->
<div class="relative z-10 max-w-6xl mx-auto mb-20
  flex flex-col md:flex-row items-center md:items-start
  justify-between gap-2 px-2">

  

  <!-- CENTER : Heading -->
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

  <!-- LEFT : AI recommend CTA -->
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




  <!-- Cards -->
  <div class="relative z-10 max-w-6xl mx-auto grid md:grid-cols-3 gap-10 px-6">

    <!-- BASIC -->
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

    <!-- PRO -->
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

    <!-- ENTERPRISE -->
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

  <!-- Trust -->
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
      <a href="courses.php" class="hover:text-cyan-300 transition">Course</a>
      <a href="#" class="hover:text-cyan-300 transition">ABOUT</a>
    </div>

    <!-- Copyright -->
    <div class="text-[10px] tracking-wider text-cyan-300/40">
      © 2026 Cyberwolves AI
    </div>

  </div>
</footer>



</body>

<script>
  const text = "Our AI Bots";
  const container = document.getElementById("typewriter");

  text.split("").forEach((char, index) => {
    const span = document.createElement("span");
    span.textContent = char;
    span.classList.add("letter");
    span.style.animationDelay = `${index * 0.08}s`;
    container.appendChild(span);
  });
</script>
</html>
