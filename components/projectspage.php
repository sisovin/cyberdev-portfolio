<?php
require_once 'components/status_badge.php';
require_once 'config/db.php';

function render_projectspage($pdo) {
    $stmt = $pdo->query("SELECT * FROM projects");
    $projects = $stmt->fetchAll();
    
    $projects_html = '';
    foreach ($projects as $project) {
        $techs = json_decode($project['technologies'], true);
        $tech_html = '';
        foreach ($techs as $tech) {
            $tech = htmlspecialchars($tech);
            $tech_html .= "<span class=\"px-2 py-1 bg-gray-700 text-cyan-400 text-xs rounded border border-cyan-500/30\">$tech</span>";
        }
        $id = (int)$project['id'];
        $title = htmlspecialchars($project['title']);
        $description = htmlspecialchars($project['description']);
        $image = htmlspecialchars($project['image']);
        $status = htmlspecialchars($project['status']);
        $live_url = htmlspecialchars($project['live_url']);
        $github_url = htmlspecialchars($project['github_url']);
        $status_badge = render_status_badge($status);
        $projects_html .= <<<HTML
<div class="group bg-gray-800/50 backdrop-blur-sm rounded-xl overflow-hidden border border-gray-700 hover:border-cyan-500/50 transition-all duration-500 transform hover:scale-105 hover:shadow-2xl hover:shadow-cyan-500/10"
     onmouseenter="this.querySelector('.status-badge').classList.remove('opacity-0'); this.querySelector('.status-badge').classList.add('opacity-100')"
     onmouseleave="this.querySelector('.status-badge').classList.remove('opacity-100'); this.querySelector('.status-badge').classList.add('opacity-0')">
    <div class="relative overflow-hidden">
        <img src="$image" alt="$title" class="w-full h-48 object-cover transition-transform duration-700 group-hover:scale-110"/>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        <div class="status-badge absolute top-4 right-4 opacity-0 transition-opacity duration-300">
            $status_badge
        </div>
    </div>
    <div class="p-6">
        <h3 class="text-xl font-bold text-white mb-2 group-hover:text-cyan-400 transition-colors duration-300">$title</h3>
        <p class="text-gray-300 mb-4 line-clamp-3">$description</p>
        <div class="flex flex-wrap gap-2 mb-4">
            $tech_html
        </div>
        <div class="flex gap-4">
            <button onclick="window.location.href='$live_url'" class="flex-1 px-4 py-2 bg-cyan-500/20 text-cyan-400 border border-cyan-500/30 rounded hover:bg-cyan-500/30 transition-colors duration-300">Live Demo</button>
            <button onclick="window.location.href='$github_url'" class="flex-1 px-4 py-2 bg-gray-700 text-gray-300 border border-gray-600 rounded hover:bg-gray-600 transition-colors duration-300">GitHub</button>
        </div>
    </div>
</div>
HTML;
    }
    
    return <<<HTML
<div class="min-h-screen pt-16 pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-500 mb-6">Featured Projects</h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">A showcase of my recent work...</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            $projects_html
        </div>
    </div>
</div>
HTML;
}
?>