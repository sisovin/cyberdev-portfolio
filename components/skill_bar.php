<?php
function render_skill_bar($skill) {
    $name = htmlspecialchars($skill['name']);
    $level = (int)$skill['level'];
    return <<<HTML
<div class="mb-4">
    <div class="flex justify-between mb-1">
        <span class="text-sm font-medium text-cyan-400">$name</span>
        <span class="text-sm text-gray-400">$level%</span>
    </div>
    <div class="w-full bg-gray-800 rounded-full h-2">
        <div class="bg-gradient-to-r from-cyan-500 to-blue-500 h-2 rounded-full transition-all duration-1000 ease-out" style="width: $level%"></div>
    </div>
</div>
HTML;
}
?>