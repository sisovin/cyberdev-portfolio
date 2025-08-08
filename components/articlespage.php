<?php
require_once 'config/db.php';

function render_articlespage($pdo) {
    $stmt = $pdo->query("SELECT * FROM articles");
    $articles = $stmt->fetchAll();
    
    $articles_html = '';
    foreach ($articles as $article) {
        $tags = json_decode($article['tags'], true);
        $tag_html = '';
        foreach ($tags as $tag) {
            $tag = htmlspecialchars($tag);
            $tag_html .= "<span class=\"px-3 py-1 bg-gray-700 text-cyan-400 text-sm rounded-full border border-cyan-500/30\">$tag</span>";
        }
        $title = htmlspecialchars($article['title']);
        $excerpt = htmlspecialchars($article['excerpt']);
        $date = htmlspecialchars($article['date']);
        $read_time = htmlspecialchars($article['read_time']);
        $articles_html .= <<<HTML
<article class="bg-gray-800/50 backdrop-blur-sm rounded-xl p-8 border border-gray-700 hover:border-cyan-500/50 transition-all duration-300 cursor-pointer group">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
        <h2 class="text-2xl font-bold text-white mb-2 md:mb-0 group-hover:text-cyan-400 transition-colors duration-300">$title</h2>
        <div class="flex items-center text-sm text-gray-400">
            <span>$date</span>
            <span class="mx-2">•</span>
            <span>$read_time</span>
        </div>
    </div>
    <p class="text-gray-300 mb-4 leading-relaxed">$excerpt</p>
    <div class="flex flex-wrap gap-2">
        $tag_html
    </div>
</article>
HTML;
    }
    
    return <<<HTML
<div class="min-h-screen pt-16 pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-500 mb-6">Technical Articles</h1>
            <p class="text-xl text-gray-300">Insights, tutorials, and thoughts on modern web development...</p>
        </div>
        <div class="space-y-8">
            $articles_html
        </div>
    </div>
</div>
HTML;
}
?>