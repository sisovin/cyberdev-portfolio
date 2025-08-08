<?php
function render_status_badge($status) {
    $status_classes = [
        'completed' => 'bg-green-500/20 text-green-400 border border-green-500/30',
        'in-progress' => 'bg-blue-500/20 text-blue-400 border border-blue-500/30',
        'planning' => 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30'
    ];
    $status_text = [
        'completed' => 'Completed',
        'in-progress' => 'In Progress',
        'planning' => 'Planning'
    ];
    $class = $status_classes[$status] ?? 'bg-gray-500/20 text-gray-400 border border-gray-500/30';
    $text = $status_text[$status] ?? ucfirst($status);
    return "<span class=\"px-3 py-1 rounded-full text-xs font-medium $class\">$text</span>";
}
?>