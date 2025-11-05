<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Laravel Google Drive Extension Docs</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />

    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #1a1a1a 0%, #121212 100%);
            --accent: #00e5ff;
            --accent2: #ff4b2b;
            --text-color: #f5f5f5;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: var(--bg-gradient);
            color: var(--text-color);
            font-family: 'Inter', sans-serif;
            overflow: hidden;
            position: relative;
            padding: 40px 20px;
        }

        .gradient-bg {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle at center, var(--accent), transparent 70%);
            filter: blur(120px);
            opacity: 0.5;
            animation: float 6s ease-in-out infinite alternate;
        }

        .gradient-bg:nth-child(2) {
            top: 60%;
            left: 60%;
            background: radial-gradient(circle at center, var(--accent2), transparent 70%);
            animation-delay: 2s;
        }

        @keyframes float {
            from {
                transform: translate(0, 0);
            }

            to {
                transform: translate(-40px, 40px);
            }
        }

        .container {
            position: relative;
            z-index: 2;
            max-width: 900px;
            width: 100%;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 0 40px rgba(0, 229, 255, 0.15);
            backdrop-filter: blur(16px);
            animation: fadeIn 1.2s ease;
            overflow-y: none;
            height: fit-content;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            font-size: 2.2rem;
            text-align: center;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p {
            color: #b0b0b0;
            text-align: center;
            margin-bottom: 30px;
        }

        .route-list {
            display: grid;
            gap: 18px;
        }

        .route-item {
            background: rgba(255, 255, 255, 0.04);
            border-left: 4px solid var(--accent);
            padding: 16px 20px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .route-item:hover {
            transform: translateX(5px);
            border-left-color: var(--accent2);
            box-shadow: 0 0 20px rgba(0, 229, 255, 0.2);
        }

        .route-method {
            font-weight: 700;
            color: var(--accent);
            margin-right: 10px;
        }

        .route-path {
            font-family: monospace;
            color: #f5f5f5;
        }

        .route-desc {
            color: #a0a0a0;
            margin-top: 6px;
            font-size: 0.95rem;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
        }

        .page-btn {
            color: white;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            user-select: none;
        }

        .page-btn:hover {
            transform: scale(1.05);
        }

        footer {
            margin-top: 20px;
            color: #7a7a7a;
            font-size: 0.9rem;
            text-align: center;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="gradient-bg"></div>
    <div class="gradient-bg"></div>

    <div class="container">
        <h1>Laravel Google Drive Extension Docs</h1>
        <p>Explore the available routes and their functions for interacting with Google Drive.</p>

        <div class="route-list" id="route-list"></div>

        <div class="pagination" id="pagination"></div>
    </div>

    <script>
        const routes = [{
                method: 'GET',
                path: '/gdrive/health',
                desc: 'Check if Google Drive connection is active and valid.'
            },
            {
                method: 'GET',
                path: '/gdrive/list-files',
                desc: 'List all files and folders in the root directory.'
            },
            {
                method: 'GET',
                path: '/gdrive/upload-file',
                desc: 'Upload a small file with content “Hello, World!”.'
            },
            {
                method: 'GET',
                path: '/gdrive/upload-file-stream',
                desc: 'Upload a large file using a stream (e.g., PDF).'
            },
            {
                method: 'GET',
                path: '/gdrive/read-file-content',
                desc: 'Read file content (suitable for small files).'
            },
            {
                method: 'GET',
                path: '/gdrive/read-file-content-stream',
                desc: 'Read file content using stream for large files.'
            },
            {
                method: 'GET',
                path: '/gdrive/delete-file',
                desc: 'Delete a specific file from Google Drive.'
            },
            {
                method: 'GET',
                path: '/gdrive/rename-file',
                desc: 'Rename a file to a new name.'
            },
            {
                method: 'GET',
                path: '/gdrive/copy-file',
                desc: 'Duplicate an existing file under a new name.'
            },
            {
                method: 'GET',
                path: '/gdrive/check-exists',
                desc: 'Check if a specific file or directory exists.'
            },
            {
                method: 'GET',
                path: '/gdrive/create-directory',
                desc: 'Create a new folder in Google Drive.'
            },
            {
                method: 'GET',
                path: '/gdrive/delete-directory',
                desc: 'Remove a directory and its contents.'
            },
            {
                method: 'GET',
                path: '/gdrive/download-file-to-local',
                desc: 'Download a file from Google Drive to local storage.'
            },
            {
                method: 'GET',
                path: '/gdrive/preview-file',
                desc: 'Preview file contents (if supported, e.g., PDF, image).'
            },
        ];

        const perPage = 4;
        let currentPage = 1;
        const totalPages = Math.ceil(routes.length / perPage);

        const listContainer = document.getElementById('route-list');
        const paginationContainer = document.getElementById('pagination');

        function renderRoutes() {
            const start = (currentPage - 1) * perPage;
            const end = start + perPage;
            const currentRoutes = routes.slice(start, end);

            listContainer.innerHTML = currentRoutes.map(r => `
        <div class="route-item">
          <span class="route-method">${r.method}</span>
          <span class="route-path">${r.path}</span>
          <div class="route-desc">${r.desc}</div>
        </div>
      `).join('');

            renderPagination();
        }

        function renderPagination() {
            paginationContainer.innerHTML = '';

            // Back to Home button
            function createBackHomeBtn() {
                const backBtn = document.createElement('a');
                backBtn.textContent = 'Back to Home';
                backBtn.className = 'page-btn';
                backBtn.href = '/';
                backBtn.style.textDecoration = 'none';
                return backBtn;
            }

            if (currentPage === 1) {
                // Show Back to Home instead of Prev
                paginationContainer.appendChild(createBackHomeBtn());
            } else {
                // Show Prev
                const prevBtn = document.createElement('div');
                prevBtn.textContent = 'Prev';
                prevBtn.className = 'page-btn';
                prevBtn.onclick = () => {
                    currentPage--;
                    renderRoutes();
                };
                paginationContainer.appendChild(prevBtn);
            }

            const info = document.createElement('span');
            info.textContent = `Page ${currentPage} of ${totalPages}`;
            paginationContainer.appendChild(info);

            if (currentPage === totalPages) {
                // Show Back to Home instead of Next
                paginationContainer.appendChild(createBackHomeBtn());
            } else {
                // Show Next
                const nextBtn = document.createElement('div');
                nextBtn.textContent = 'Next';
                nextBtn.className = 'page-btn';
                nextBtn.onclick = () => {
                    currentPage++;
                    renderRoutes();
                };
                paginationContainer.appendChild(nextBtn);
            }
        }

        renderRoutes();
    </script>
</body>

</html>
