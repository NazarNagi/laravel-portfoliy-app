<?php

$controllers = [
    'BlogController' => [
        'files' => ['blog_cover' => 'blog_cover'],
        'request_fields' => "'blog_cover' => 'nullable|image|max:5120',"
    ],
    'PostController' => [
        'files' => ['featured_media' => 'featured_media', 'inline_images' => 'inline_images'],
        'request_fields' => "'featured_media' => 'nullable|image|max:5120',\n            'inline_images.*' => 'nullable|image|max:5120',"
    ],
    'CourseController' => [
        'files' => ['course_cover' => 'course_cover'],
        'request_fields' => "'course_cover' => 'nullable|image|max:5120',"
    ],
    'LectureController' => [
        'files' => ['lecture_video' => 'lecture_video', 'lecture_files' => 'lecture_files'],
        'request_fields' => "'lecture_video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:51200',\n            'lecture_files.*' => 'nullable|file|max:20480',"
    ]
];

$baseDir = __DIR__ . '/app/Http/Controllers/User/';
$reqDir = __DIR__ . '/app/Http/Requests/';

foreach ($controllers as $controller => $config) {
    // 1. Update Requests
    $modelName = str_replace('Controller', '', $controller);
    foreach (['Store', 'Update'] as $action) {
        $reqFile = $reqDir . $action . $modelName . 'Request.php';
        if (file_exists($reqFile)) {
            $content = file_get_contents($reqFile);
            if (strpos($content, $config['request_fields']) === false) {
                // Find return [ ... ]; and inject the fields
                $pos = strrpos($content, '];');
                if ($pos !== false) {
                    $content = substr_replace($content, "    " . $config['request_fields'] . "\n        ", $pos, 0);
                    file_put_contents($reqFile, $content);
                    echo "Updated Request $action$modelName\n";
                }
            }
        }
    }

    // 2. Update Controller
    $ctrlFile = $baseDir . $controller . '.php';
    if (file_exists($ctrlFile)) {
        $content = file_get_contents($ctrlFile);
        
        // Add Trait Import
        if (strpos($content, 'use App\Traits\HandlesMediaUploads;') === false) {
            $content = str_replace("use Illuminate\Support\Facades\Auth;", "use Illuminate\Support\Facades\Auth;\nuse App\Traits\HandlesMediaUploads;", $content);
        }

        // Add Trait Use
        if (strpos($content, 'use HandlesMediaUploads;') === false) {
            $content = preg_replace('/class\s+'.$controller.'\s+extends\s+Controller\s*\{/', "class $controller extends Controller\n{\n    use HandlesMediaUploads;\n", $content);
        }

        // Generate Upload Logic
        $storeLogic = "\n";
        $updateLogic = "\n";

        foreach ($config['files'] as $inputName => $roleName) {
            if (strpos($inputName, 'images') !== false || strpos($inputName, 'files') !== false) {
                // array upload
                $storeLogic .= "        if (\$request->hasFile('$inputName')) {\n            foreach (\$request->file('$inputName') as \$fileItem) {\n                \$this->handleMediaUpload(\$model, \$fileItem, '$roleName');\n            }\n        }\n";
                $updateLogic .= "        if (\$request->hasFile('$inputName')) {\n            foreach (\$request->file('$inputName') as \$fileItem) {\n                \$this->handleMediaUpload(\$$modelName, \$fileItem, '$roleName');\n            }\n        }\n";
            } else {
                // single upload
                $storeLogic .= "        if (\$request->hasFile('$inputName')) {\n            \$this->handleMediaUpload(\$model, \$request->file('$inputName'), '$roleName');\n        }\n";
                $updateLogic .= "        if (\$request->hasFile('$inputName')) {\n            \$this->replaceMedia(\$$modelName, \$request->file('$inputName'), '$roleName');\n        }\n";
            }
        }

        // Inject Store Logic
        if (strpos($content, $storeLogic) === false) {
            $content = preg_replace('/(\$model\s*=\s*.*?::create\(\$data\);)/', "$1" . $storeLogic, $content);
        }

        // Inject Update Logic
        if (strpos($content, $updateLogic) === false) {
            $modelVar = "\$$modelName"; // e.g. $Blog
            // Need to fix case ($blog instead of $Blog)
            $modelVar = '$' . lcfirst($modelName);
            $updateLogic = str_replace("\$$modelName", $modelVar, $updateLogic);

            $content = preg_replace('/('.preg_quote($modelVar).'\->update\(\$data\);)/', "$1" . $updateLogic, $content);
        }

        file_put_contents($ctrlFile, $content);
        echo "Updated Controller $controller\n";
    }
}
