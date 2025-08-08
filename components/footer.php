<?php
function render_footer() {
    $links = ['Home', 'About', 'Projects', 'Articles'];
    $link_items = '';
    foreach ($links as $link) {
        $page = strtolower($link);
        $link_items .= "<li><button onclick=\"window.location.href='?page=$page'\" class=\"text-gray-300 hover:text-cyan-400 transition-colors duration-300\">$link</button></li>";
    }
    $socials = ['GitHub', 'LinkedIn', 'Twitter', 'Email'];
    $social_buttons = '';
    foreach ($socials as $social) {
        $initial = $social[0];
        $social_buttons .= "<button class=\"w-10 h-10 rounded-full bg-gray-800 hover:bg-cyan-500/20 flex items-center justify-center text-gray-400 hover:text-cyan-400 transition-colors duration-300 border border-gray-600 hover:border-cyan-500/50\">$initial</button>";
    }
    return <<<HTML
<footer class="bg-gray-900 border-t border-cyan-500/20 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <div class="text-2xl font-bold text-cyan-400 mb-4">CYBER<span class="text-purple-400">DEV</span></div>
                <p class="text-gray-300 mb-4 max-w-md">Building the future of web development...</p>
                <div class="flex space-x-4">
                    $social_buttons
                </div>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    $link_items
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Contact</h3>
                <div class="space-y-2 text-gray-300">
                    <p>alex@cyberdev.com</p>
                    <p>+1 (555) 123-4567</p>
                    <p>San Francisco, CA</p>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
            <p>&copy; 2024 CYBERDEV. All rights reserved. Crafted with PHP and Tailwind CSS.</p>
        </div>
    </div>
</footer>
HTML;
}
?>