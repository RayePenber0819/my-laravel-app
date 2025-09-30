<!DOCTYPE html>
<html lang="ja" data-bs-theme="light">
    <head>
        <meta charset="UTF-8">
            <title>タスク管理</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Bootstrap & Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
        <style>
            html, body, .list-group-item, .btn {
                transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
            }
        </style>
    </head>
    <body>
        <div class="container py-4">

            <!-- 🌙 ダークモードトグルボタン -->
            <div class="text-end mb-3">
                <button class="btn btn-sm btn-outline-secondary" id="toggle-theme">
                    <i class="bi me-1" id="theme-icon"></i>
                    <span id="theme-label"></span>
                </button>
            </div>

            @yield('content')
        </div>

        <!-- 💡 テーマ切り替えスクリプト -->
        <script>
            const htmlTag = document.documentElement;
            const toggleButton = document.getElementById('toggle-theme');
            const icon = document.getElementById('theme-icon');
            const label = document.getElementById('theme-label');

            function updateButton(theme) {
                if (theme === 'dark') {
                    icon.className = 'bi bi-sun-fill';
                    label.textContent = 'ライトモード';
                } else {
                    icon.className = 'bi bi-moon-stars-fill';
                    label.textContent = 'ダークモード';
                }
            }

            // 初期読み込み時の状態反映
            let currentTheme = localStorage.getItem('theme') || 'light';
            htmlTag.setAttribute('data-bs-theme', currentTheme);
            updateButton(currentTheme);

            // ボタンクリックで切り替え
            toggleButton.addEventListener('click', () => {
                currentTheme = htmlTag.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                htmlTag.setAttribute('data-bs-theme', currentTheme);
                localStorage.setItem('theme', currentTheme);
                updateButton(currentTheme);
            });
        </script>
    </body>
</html>
