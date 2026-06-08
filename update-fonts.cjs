const fs = require('fs');
const path = require('path');

function walkDir(dir, callback) {
    fs.readdirSync(dir).forEach(f => {
        let dirPath = path.join(dir, f);
        let isDirectory = fs.statSync(dirPath).isDirectory();
        isDirectory ? walkDir(dirPath, callback) : callback(path.join(dir, f));
    });
}

walkDir('resources/views/custom/guest', function(filePath) {
    if (filePath.endsWith('.blade.php')) {
        let content = fs.readFileSync(filePath, 'utf8');
        if (content.includes('portfolio-theme.css') && !content.includes('@vite([')) {
            content = content.replace(
                /<link rel="stylesheet" href="{!! asset\('assets\/portfolio-theme.css'\) !!}">/g, 
                `@vite(['resources/css/fonts.css'])\n    <link rel="stylesheet" href="{!! asset('assets/portfolio-theme.css') !!}">`
            );
            fs.writeFileSync(filePath, content);
            console.log('Updated ' + filePath);
        }
    }
});
