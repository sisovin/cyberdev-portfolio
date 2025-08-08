<?php
require_once 'components/animated_text.php';
require_once 'components/circular_text.php';

function render_homepage() {
    $animatedText1 = render_animated_text("I'm Alex Cyber", 300);
    $animatedText2 = render_animated_text("Full Stack Developer", 600);
    $circularText = render_circular_text();
    return <<<HTML
<div class="min-h-screen pt-16">
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900"></div>
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl animate-pulse"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center">
                {$animatedText1}
                {$animatedText2}
                <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto leading-relaxed animate-[fadeIn_1s_ease-out_900ms_forwards]">
                    Building futuristic web applications...
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                    <button class="px-8 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 text-white font-semibold rounded-lg hover:from-cyan-600 hover:to-blue-600 transform hover:scale-105 transition-all duration-300 shadow-lg shadow-cyan-500/25">
                        View My Work
                    </button>
                    <button class="px-8 py-3 border border-cyan-500 text-cyan-400 font-semibold rounded-lg hover:bg-cyan-500/10 transform hover:scale-105 transition-all duration-300">
                        Contact Me
                    </button>
                </div>
                {$circularText}
            </div>
        </div>
    </div>
</div>
HTML;
}
?>