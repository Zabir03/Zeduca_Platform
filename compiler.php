<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg" href="image/al.svg">
    <title>Live Code Compiler - Zeduca</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- PROFESSIONAL 2-PANE IDE STYLES (TEAL & SLATE THEME) --- */
        html, body {
            height: 100%;
            overflow: hidden;
        }
        body {
            background-color: #0f172a; /* slate-900 */
            color: #cbd5e1; /* slate-300 */
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
        }
        .control-bar {
            flex-shrink: 0;
        }
        .main-ide-container {
            display: flex;
            flex-grow: 1;
            min-height: 0;
        }
        .ide-pane {
            background-color: #1e293b; /* slate-800 */
            border-radius: 0.5rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .pane-header {
            background-color: #0f172a; /* slate-900 */
            padding: 0.5rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #334155; /* slate-700 */
            flex-shrink: 0;
        }
        .pane-button { background: none; border: none; color: #cbd5e1; cursor: pointer; transition: color 0.2s ease; font-size: 14px; }
        .pane-button:hover { color: #fff; }
        
        #editor { width: 100%; flex-grow: 1; }
        .console-content { display: flex; flex-direction: column; flex-grow: 1; padding: 0.75rem 1rem; }
        .console-label { font-size: 12px; font-weight: 600; color: #94a3b8; /* slate-400 */ text-transform: uppercase; margin-bottom: 0.5rem; }
        #stdin-box { width: 100%; height: 100px; background: #0f172a; border: 1px solid #334155; border-radius: 0.25rem; color: #cbd5e1; resize: none; padding: 0.5rem; outline: none; font-family: 'Menlo', 'Monaco', 'Courier New', monospace; }
        #output-box { flex-grow: 1; overflow-y: auto; white-space: pre-wrap; margin-top: 1rem; font-family: 'Menlo', 'Monaco', 'Courier New', monospace; }

        .resize-handle-x {
            width: 8px;
            background-color: #0f172a; /* slate-900 */
            cursor: col-resize;
            flex-shrink: 0;
        }

        .loader { width: 24px; height: 24px; border: 3px solid #14b8a6; /* teal-500 */ border-bottom-color: transparent; border-radius: 50%; display: inline-block; animation: rotation 1s linear infinite; }
        @keyframes rotation { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    
    <div class="control-bar p-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <select id="language" name="language" class="bg-slate-800 border border-slate-700 text-white text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block w-full p-2">
                <option value="cpp17" data-mode="c_cpp">C++</option>
                <option value="python3" data-mode="python">Python 3</option>
                <option value="java" data-mode="java">Java</option>
            </select>
        </div>
        <button id="run-button" class="bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-6 rounded-lg transition">
            <i class="fas fa-play mr-2"></i>Run
        </button>
    </div>

    <div class="main-ide-container px-4 pb-4 gap-2">
        <div id="editor-pane" class="ide-pane">
            <div class="pane-header">
                <span id="editor-filename" class="text-white font-mono text-sm">Main.cpp</span>
                <div class="space-x-4">
                    <button id="copy-button" class="pane-button" title="Copy Code"><i class="fas fa-copy"></i></button>
                    <button id="clear-editor-button" class="pane-button" title="Clear Editor"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
            <div id="editor"></div>
        </div>

        <div class="resize-handle-x" id="resize-handle"></div>

        <div id="console-pane" class="ide-pane">
            <div class="pane-header"><span class="text-white font-semibold">Console</span></div>
            <div class="console-content">
                <div>
                    <div class="console-label">Input (stdin)</div>
                    <textarea id="stdin-box" placeholder="Enter input here..."></textarea>
                </div>
                <div class="flex flex-col flex-grow mt-2">
                    <div class="console-label">Output</div>
                    <div id="output-box"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.15.2/ace.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // --- SETUP & SELECTORS ---
        var editor = ace.edit("editor");
        editor.setTheme("ace/theme/monokai"); // Switched to monokai for better theme consistency
        editor.session.setMode("ace/mode/c_cpp");
        editor.setFontSize(16);
        editor.session.setUseWrapMode(true);
        editor.setValue(`#include <iostream>\n\nint main() {\n    int a, b;\n    std::cin >> a >> b;\n    std::cout << "Sum is: " << (a + b);\n    return 0;\n}`, 1);

        const editorPane = document.getElementById('editor-pane');
        const consolePane = document.getElementById('console-pane');
        const languageSelect = document.getElementById('language');
        const runButton = document.getElementById('run-button');
        const outputBox = document.getElementById('output-box');
        const stdinBox = document.getElementById('stdin-box');
        const copyButton = document.getElementById('copy-button');
        const clearEditorButton = document.getElementById('clear-editor-button');
        const editorFilename = document.getElementById('editor-filename');
        const resizeHandle = document.getElementById('resize-handle');
        let isResizing = false;

        // --- RESIZING LOGIC ---
        editorPane.style.flexBasis = '60%';
        consolePane.style.flexBasis = '40%';
        resizeHandle.addEventListener('mousedown', (e) => {
            isResizing = true;
            let initialX = e.clientX;
            let initialEditorWidth = editorPane.offsetWidth;
            let initialConsoleWidth = consolePane.offsetWidth;
            document.body.style.cursor = 'col-resize';
            document.body.style.userSelect = 'none';

            const handleMouseMove = (e) => {
                if (!isResizing) return;
                const deltaX = e.clientX - initialX;
                const newEditorWidth = initialEditorWidth + deltaX;
                const newConsoleWidth = initialConsoleWidth - deltaX;
                if (newEditorWidth > 200 && newConsoleWidth > 200) {
                    editorPane.style.flexBasis = `${newEditorWidth}px`;
                    consolePane.style.flexBasis = `${newConsoleWidth}px`;
                }
            };

            const handleMouseUp = () => {
                isResizing = false;
                document.body.style.cursor = 'default';
                document.body.style.userSelect = 'auto';
                window.removeEventListener('mousemove', handleMouseMove);
                window.removeEventListener('mouseup', handleMouseUp);
            };
            
            window.addEventListener('mousemove', handleMouseMove);
            window.addEventListener('mouseup', handleMouseUp);
        });

        // --- EVENT LISTENERS ---
        languageSelect.addEventListener('change', () => {
            const selectedOption = languageSelect.options[languageSelect.selectedIndex];
            const mode = selectedOption.getAttribute('data-mode');
            const lang = selectedOption.value;
            editor.session.setMode(`ace/mode/${mode}`);
            if (lang === 'java') editorFilename.textContent = 'Main.java';
            else if (lang === 'python3') editorFilename.textContent = 'main.py';
            else editorFilename.textContent = 'Main.cpp';
        });

        runButton.addEventListener('click', () => {
            const script = editor.getValue();
            const language = languageSelect.value;
            const stdin = stdinBox.value;
            outputBox.innerHTML = '<div class="flex items-center gap-2"><div class="loader"></div><span>Executing...</span></div>';
            runButton.disabled = true;
            runButton.classList.add('opacity-50');
            fetch('php/run_code.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ language, script, stdin })
            }).then(response => response.json())
              .then(data => {
                if (data.error || data.statusCode >= 400) {
                    outputBox.innerHTML = `<pre class="text-red-400">${data.error || data.memory || 'An execution error occurred.'}</pre>`;
                } else {
                    outputBox.innerHTML = `<pre>${data.output || 'Execution finished with no output.'}</pre>`;
                }
            }).catch(error => {
                outputBox.innerHTML = `<pre class="text-red-400">An error occurred: ${error}</pre>`;
            }).finally(() => {
                runButton.disabled = false;
                runButton.classList.remove('opacity-50');
            });
        });

        copyButton.addEventListener('click', () => {
            navigator.clipboard.writeText(editor.getValue()).then(() => {
                copyButton.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => { copyButton.innerHTML = '<i class="fas fa-copy"></i>' }, 2000);
            });
        });

        clearEditorButton.addEventListener('click', () => editor.setValue('', -1));
    });
    </script>
</body>
</html>