<?php
function render_animated_text($text, $delay = 0) {
    $text = htmlspecialchars($text);
    $delay_ms = (int)$delay;
    return <<<HTML
<h1 class="text-4xl md:text-6xl font-bold mb-6 transition-all duration-1000 opacity-0 translate-y-8 animate-[fadeInSlideUp_1s_ease-out_${delay_ms}ms_forwards] text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-500">$text</h1>
HTML;
}
?>