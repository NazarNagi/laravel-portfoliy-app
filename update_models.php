<?php

$modelsPath = __DIR__ . '/app/Models/';

$models = ['Project', 'Blog', 'Post', 'Course', 'Certification', 'Profile'];

foreach ($models as $modelName) {
    $file = $modelsPath . $modelName . '.php';
    if (!file_exists($file)) continue;

    $content = file_get_contents($file);

    // Check if media relation already exists
    if (strpos($content, 'public function media()') !== false) {
        continue;
    }

    $relationCode = "\n    public function media()\n    {\n        return \$this->morphToMany(Media::class, 'entity', 'entity_media')->withPivot('role');\n    }\n";

    // Insert before the last closing brace
    $lastBracePos = strrpos($content, '}');
    if ($lastBracePos !== false) {
        $content = substr_replace($content, $relationCode . "}", $lastBracePos, 1);
        file_put_contents($file, $content);
        echo "Updated $modelName\n";
    }
}
