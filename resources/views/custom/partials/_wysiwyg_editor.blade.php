<?php
$editorName = $editorName ?? 'content';
$initialContent = $initialContent ?? '';
$editorLabel = $editorLabel ?? 'Content';
// Create a unique ID for this instance
$editorId = 'editor_' . md5($editorName . uniqid());
?>

<style>
/* Custom styles for the editor area */
.wysiwyg-content {
    min-height: 250px;
    outline: none;
}
.wysiwyg-content h1 { font-size: 2em; font-weight: bold; margin-bottom: 0.5em; }
.wysiwyg-content h2 { font-size: 1.5em; font-weight: bold; margin-bottom: 0.5em; }
.wysiwyg-content h3 { font-size: 1.17em; font-weight: bold; margin-bottom: 0.5em; }
.wysiwyg-content p { margin-bottom: 1em; }
.wysiwyg-content ul { list-style-type: disc; margin-left: 1.5em; margin-bottom: 1em; }
.wysiwyg-content ol { list-style-type: decimal; margin-left: 1.5em; margin-bottom: 1em; }
.wysiwyg-content blockquote { border-left: 4px solid #e5e7eb; padding-left: 1em; color: #6b7280; font-style: italic; margin-bottom: 1em; }

/* Custom scrollbar for the editor */
.wysiwyg-content::-webkit-scrollbar { width: 8px; }
.wysiwyg-content::-webkit-scrollbar-track { background: transparent; }
.wysiwyg-content::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
</style>

<!-- Main Editor Container -->
<div style="margin-bottom: 15px;" class="bg-white w-full rounded-xl shadow-lg border border-gray-200 overflow-hidden flex flex-col wysiwyg-container">
    @if($editorLabel)
    <label for="{!! $editorId !!}" class="p-4 pb-2 block text-sm font-semibold text-gray-700">{{ $editorLabel }}</label>
    @endif
    
    <!-- Toolbar header -->
    <div class="bg-gray-50 border-b border-gray-200 p-2 flex flex-wrap gap-1 items-center z-10">

        <!-- Font Dropdowns -->
        <div class="mr-2 border-r border-gray-300 pr-2 flex gap-1">
            <!-- Format Block Dropdown -->
            <select class="wysiwyg-select bg-transparent text-sm text-gray-700 py-1.5 px-2 outline-none cursor-pointer hover:bg-gray-200 rounded transition-colors duration-200" data-cmd="formatBlock">
                <option value="" disabled selected>Format</option>
                <option value="H1">Heading 1</option>
                <option value="H2">Heading 2</option>
                <option value="H3">Heading 3</option>
                <option value="P">Paragraph</option>
            </select>

            <!-- Font Family Dropdown -->
            <select class="wysiwyg-select bg-transparent text-sm text-gray-700 py-1.5 px-2 outline-none cursor-pointer hover:bg-gray-200 rounded transition-colors duration-200" data-cmd="fontName">
                <option value="" disabled selected>Font</option>
                <option value="Arial">Arial</option>
                <option value="Georgia">Georgia</option>
                <option value="Impact">Impact</option>
                <option value="Tahoma">Tahoma</option>
                <option value="Times New Roman">Times New Roman</option>
                <option value="Verdana">Verdana</option>
            </select>

            <!-- Font Size Dropdown -->
            <select class="wysiwyg-select bg-transparent text-sm text-gray-700 py-1.5 px-2 outline-none cursor-pointer hover:bg-gray-200 rounded transition-colors duration-200" data-cmd="customFontSize">
                <option value="" disabled selected>Size</option>
                <option value="12">12px</option>
                <option value="14">14px</option>
                <option value="16">16px</option>
                <option value="18">18px</option>
                <option value="20">20px</option>
                <option value="24">24px</option>
                <option value="28">28px</option>
                <option value="32">32px</option>
                <option value="36">36px</option>
                <option value="48">48px</option>
            </select>
        </div>

        <!-- Text Formatting Buttons -->
        <div class="flex gap-1 mr-2 border-r border-gray-300 pr-2">
            <button type="button" data-cmd="bold" title="Bold" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-bold"></i></button>
            <button type="button" data-cmd="italic" title="Italic" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-italic"></i></button>
            <button type="button" data-cmd="underline" title="Underline" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-underline"></i></button>
            <button type="button" data-cmd="strikeThrough" title="Strikethrough" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-strikethrough"></i></button>
        </div>

        <!-- Alignment Buttons -->
        <div class="flex gap-1 mr-2 border-r border-gray-300 pr-2">
            <button type="button" data-cmd="justifyLeft" title="Align Left" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-align-left"></i></button>
            <button type="button" data-cmd="justifyCenter" title="Align Center" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-align-center"></i></button>
            <button type="button" data-cmd="justifyRight" title="Align Right" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-align-right"></i></button>
            <button type="button" data-cmd="justifyFull" title="Justify" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-align-justify"></i></button>
        </div>

        <!-- Lists and Indentation -->
        <div class="flex gap-1 mr-2 border-r border-gray-300 pr-2">
            <button type="button" data-cmd="insertUnorderedList" title="Bullet List" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-list-ul"></i></button>
            <button type="button" data-cmd="insertOrderedList" title="Numbered List" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-list-ol"></i></button>
        </div>

        <!-- Color Pickers -->
        <div class="flex gap-2 items-center mr-2 border-r border-gray-300 pr-2">
            <div class="flex items-center gap-1 group relative cursor-pointer" title="Text Color">
                <i class="fas fa-font text-gray-600 text-sm"></i>
                <input type="color" data-cmd="foreColor" value="#1f2937" class="wysiwyg-color w-6 h-6 p-0 border-none bg-transparent cursor-pointer rounded-full overflow-hidden">
            </div>
            <div class="flex items-center gap-1 group relative cursor-pointer" title="Highlight Color">
                <i class="fas fa-fill-drip text-gray-600 text-sm"></i>
                <input type="color" data-cmd="hiliteColor" value="#ffffff" class="wysiwyg-color w-6 h-6 p-0 border-none bg-transparent cursor-pointer rounded-full overflow-hidden">
            </div>
        </div>

        <!-- Additional Tools -->
        <div class="flex gap-1">
            <button type="button" data-cmd="createLink" title="Insert Link" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-link"></i></button>
            <button type="button" data-cmd="unlink" title="Remove Link" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded hover:bg-gray-200 flex items-center justify-center text-gray-600 transition-colors duration-200"><i class="fas fa-unlink"></i></button>
            <button type="button" data-cmd="removeFormat" title="Clear Formatting" class="wysiwyg-btn toolbar-btn w-8 h-8 rounded text-red-500 hover:bg-red-50 flex items-center justify-center transition-colors duration-200"><i class="fas fa-eraser"></i></button>
        </div>
    </div>

    <!-- The Editable Content Area -->
    <div id="{!! $editorId !!}" contenteditable="true" class="p-6 bg-white overflow-y-auto wysiwyg-content" spellcheck="false">{!! $initialContent !!}</div>
    <input type="hidden" name="{!! $editorName !!}" class="wysiwyg-hidden-input">

    <!-- Footer / Status Bar -->
    <div class="bg-gray-50 border-t border-gray-200 p-2 text-xs text-gray-500 flex justify-between items-center">
        <span class="char-count">0 characters</span>
        <button type="button" class="wysiwyg-copy-btn hover:text-blue-600 font-medium transition-colors">
            <i class="fas fa-code mr-1"></i> Copy HTML
        </button>
    </div>
</div>

<script>
if (typeof window.wysiwygInitialized === 'undefined') {
    window.wysiwygInitialized = true;
    
    document.addEventListener('DOMContentLoaded', () => {
        const containers = document.querySelectorAll('.wysiwyg-container');
        
        containers.forEach(container => {
            const editor = container.querySelector('.wysiwyg-content');
            const hiddenInput = container.querySelector('.wysiwyg-hidden-input');
            const charCountDisplay = container.querySelector('.char-count');
            
            // Format buttons
            const btns = container.querySelectorAll('.wysiwyg-btn');
            btns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const cmd = btn.getAttribute('data-cmd');
                    if (cmd === 'createLink') {
                        const url = prompt('Enter the link URL:');
                        if (url) {
                            const fullUrl = /^https?:\/\//i.test(url) ? url : 'http://' + url;
                            document.execCommand(cmd, false, fullUrl);
                        }
                    } else {
                        document.execCommand(cmd, false, null);
                    }
                    editor.focus();
                });
            });
            
            // Select dropdowns
            const selects = container.querySelectorAll('.wysiwyg-select');
            selects.forEach(select => {
                select.addEventListener('change', () => {
                    const cmd = select.getAttribute('data-cmd');
                    if (cmd === 'customFontSize') {
                        document.execCommand('fontSize', false, '7');
                        const fontElements = editor.querySelectorAll('font[size="7"]');
                        fontElements.forEach(el => {
                            el.removeAttribute('size');
                            el.style.fontSize = select.value + 'px';
                        });
                    } else {
                        document.execCommand(cmd, false, select.value);
                    }
                    editor.focus();
                    setTimeout(() => { select.selectedIndex = 0; }, 100);
                });
            });

            // Color inputs
            const colorInputs = container.querySelectorAll('.wysiwyg-color');
            colorInputs.forEach(input => {
                input.addEventListener('change', () => {
                    const cmd = input.getAttribute('data-cmd');
                    document.execCommand(cmd, false, input.value);
                    editor.focus();
                });
            });
            
            // Char count
            function updateCharCount() {
                const text = editor.innerText || editor.textContent;
                const count = text.replace(/\s+/g, '').length;
                const words = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
                charCountDisplay.textContent = `${words} words | ${count} characters`;
            }
            editor.addEventListener('input', updateCharCount);
            editor.addEventListener('keyup', updateCharCount);
            updateCharCount();
            
            // Sync content before submit
            const form = editor.closest('form');
            if (form) {
                form.addEventListener('submit', () => {
                    hiddenInput.value = editor.innerHTML;
                });
            }
            
            // Copy HTML
            const copyBtn = container.querySelector('.wysiwyg-copy-btn');
            if (copyBtn) {
                copyBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const htmlContent = editor.innerHTML;
                    const textarea = document.createElement('textarea');
                    textarea.value = htmlContent;
                    document.body.appendChild(textarea);
                    textarea.select();
                    try {
                        document.execCommand('copy');
                        const originalHtml = copyBtn.innerHTML;
                        copyBtn.innerHTML = '<i class="fas fa-check text-green-500 mr-1"></i> Copied!';
                        setTimeout(() => { copyBtn.innerHTML = originalHtml; }, 2000);
                    } catch(err) {}
                    document.body.removeChild(textarea);
                });
            }
        });
    });
}
</script>
