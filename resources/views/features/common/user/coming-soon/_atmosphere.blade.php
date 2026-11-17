<style>
    @keyframes coming-soon-shine {
        from { transform: translateX(-30%) rotate(20deg); }
        to { transform: translateX(30%) rotate(20deg); }
    }
    @keyframes coming-soon-float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-25px); }
    }
</style>
<div
    class="pointer-events-none fixed inset-[-50%] bg-gradient-to-r from-transparent via-white/4 to-transparent"
    style="animation: coming-soon-shine 8s linear infinite;"
></div>
<div
    class="pointer-events-none fixed top-[10%] left-[5%] h-[180px] w-[180px] rounded-full bg-primary/20 opacity-50 blur-[1px]"
    style="animation: coming-soon-float 7s ease-in-out infinite;"
></div>
<div
    class="pointer-events-none fixed right-[5%] -bottom-20 h-[250px] w-[250px] rounded-full bg-secondary/20 opacity-50 blur-[1px]"
    style="animation: coming-soon-float 7s ease-in-out infinite; animation-delay: 2s;"
></div>
