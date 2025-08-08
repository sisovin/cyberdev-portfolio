<?php
function render_navbar($current_page, $dark_mode) {
    $pages = ['home', 'about', 'projects', 'articles'];
    $nav_items = '';
    foreach ($pages as $page) {
        $title = ucfirst($page);
        $class = $current_page === $page
            ? 'text-cyan-400 bg-cyan-500/10 border border-cyan-500/30'
            : 'text-gray-300 hover:text-cyan-400 hover:bg-gray-800';
        $nav_items .= "<button onclick=\"window.location.href='?page=$page'\" class=\"px-3 py-2 rounded-md text-sm font-medium transition-all duration-300 $class\">$title</button>";
    }
    $mobile_nav_items = '';
    foreach ($pages as $page) {
        $title = ucfirst($page);
        $class = $current_page === $page
            ? 'text-cyan-400 bg-cyan-500/10 border border-cyan-500/30'
            : 'text-gray-300 hover:text-cyan-400 hover:bg-gray-800';
        $mobile_nav_items .= "<button onclick=\"window.location.href='?page=$page'\" class=\"block w-full text-left px-3 py-2 rounded-md text-base font-medium transition-all duration-300 $class\">$title</button>";
    }
    $sun_icon = '<svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"/></svg>';
    $moon_icon = '<svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/></svg>';
    $icon = $dark_mode ? $sun_icon : $moon_icon;
    return <<<HTML
<nav class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md bg-gray-900/80 border-b border-cyan-500/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <div class="text-2xl font-bold text-cyan-400">CYBER<span class="text-purple-400">DEV</span></div>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    $nav_items
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <button onclick="window.location.href='?dark_mode=" . ($dark_mode ? '0' : '1') . "'"
                    class="p-2 rounded-full bg-gray-800 hover:bg-gray-700 transition-colors duration-300 border border-gray-600">
                    $icon
                </button>
                <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
                    class="md:hidden p-2 rounded-md text-gray-400 hover:text-cyan-400 hover:bg-gray-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    <div id="mobile-menu" class="md:hidden bg-gray-900 border-t border-cyan-500/20 hidden">
        <div class="px-2 pt-2 pb-3 space-y-1">
            $mobile_nav_items
        </div>
    </div>
</nav>
HTML;
}
?>