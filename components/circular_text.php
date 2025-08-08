<?php
function render_circular_text() {
    return <<<HTML
<div class="relative w-64 h-64 mx-auto mb-12">
    <svg viewBox="0 0 200 200" class="w-full h-full transform -rotate-90">
        <path id="circlePath" d="M 100,100 m -75,0 a 75,75 0 1,1 150,0 a 75,75 0 1,1 -150,0" fill="none"/>
        <text fill="url(#neonGradient)" class="text-lg font-bold">
            <textPath href="#circlePath" startOffset="50%">
                HIRE ME • HIRE ME • HIRE ME • HIRE ME •
            </textPath>
        </text>
        <defs>
            <linearGradient id="neonGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#06b6d4"/>
                <stop offset="50%" stop-color="#8b5cf6"/>
                <stop offset="100%" stop-color="#06b6d4"/>
            </linearGradient>
        </defs>
    </svg>
</div>
HTML;
}
?>