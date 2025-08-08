<?php
require_once 'components/skill_bar.php';
require_once 'config/db.php';

function render_aboutpage($pdo) {
    // Fetch skills
    $stmt = $pdo->query("SELECT * FROM skills ORDER BY category, name");
    $skills = $stmt->fetchAll();
    
    // Fetch experiences
    $stmt = $pdo->query("SELECT * FROM experiences");
    $experiences = $stmt->fetchAll();
    
    // Fetch education
    $stmt = $pdo->query("SELECT * FROM education");
    $education = $stmt->fetchAll();
    
    $categories = ['Frontend', 'Backend', 'Database', 'DevOps'];
    $skills_html = '';
    foreach ($categories as $category) {
        $category_skills = array_filter($skills, fn($skill) => $skill['category'] === $category);
        if ($category_skills) {
            $skill_items = '';
            foreach ($category_skills as $skill) {
                $skill_items .= render_skill_bar($skill);
            }
            $skills_html .= <<<HTML
<div>
    <h3 class="text-lg font-semibold text-gray-300 mb-4">$category</h3>
    $skill_items
</div>
HTML;
        }
    }
    
    $experiences_html = '';
    foreach ($experiences as $exp) {
        $techs = json_decode($exp['technologies'], true);
        $tech_html = '';
        foreach ($techs as $tech) {
            $tech = htmlspecialchars($tech);
            $tech_html .= "<span class=\"px-2 py-1 bg-gray-800 text-cyan-400 text-xs rounded border border-cyan-500/30\">$tech</span>";
        }
        $title = htmlspecialchars($exp['title']);
        $company = htmlspecialchars($exp['company']);
        $period = htmlspecialchars($exp['period']);
        $description = htmlspecialchars($exp['description']);
        $experiences_html .= <<<HTML
<div class="border-l-2 border-cyan-500/50 pl-6 py-4">
    <div class="flex flex-wrap gap-2 mb-2">
        $tech_html
    </div>
    <h3 class="text-xl font-semibold text-white">$title</h3>
    <p class="text-cyan-400 font-medium">$company</p>
    <p class="text-gray-400 text-sm mb-2">$period</p>
    <p class="text-gray-300">$description</p>
</div>
HTML;
    }
    
    $education_html = '';
    foreach ($education as $edu) {
        $degree = htmlspecialchars($edu['degree']);
        $school = htmlspecialchars($edu['school']);
        $year = htmlspecialchars($edu['year']);
        $description = htmlspecialchars($edu['description']);
        $education_html .= <<<HTML
<div class="border-l-2 border-purple-500/50 pl-6 py-4">
    <h3 class="text-xl font-semibold text-white">$degree</h3>
    <p class="text-purple-400 font-medium">$school</p>
    <p class="text-gray-400 text-sm mb-2">$year</p>
    <p class="text-gray-300">$description</p>
</div>
HTML;
    }
    
    return <<<HTML
<div class="min-h-screen pt-16 pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-500 mb-6">About Me</h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">I'm a passionate full-stack developer...</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            <div class="space-y-8">
                <div>
                    <h2 class="text-3xl font-bold text-cyan-400 mb-6">Skills</h2>
                    <div class="space-y-6">
                        $skills_html
                    </div>
                </div>
            </div>
            <div class="space-y-8">
                <div>
                    <h2 class="text-3xl font-bold text-cyan-400 mb-6">Experience</h2>
                    <div class="space-y-6">
                        $experiences_html
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-cyan-400 mb-6">Education</h2>
                    <div class="space-y-6">
                        $education_html
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
HTML;
}
?>