<?php
$config = require_once __DIR__ . '/config.php';

if ($config['debug'] ?? true) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

date_default_timezone_set($config['timezone']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>家事OS - 意思決定疲労撲滅システム</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700;900&display=swap');
        body { 
            font-family: 'Noto Sans JP', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        @keyframes pulse-glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
            }
            50% {
                box-shadow: 0 0 40px rgba(139, 92, 246, 0.8);
            }
        }
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 min-h-screen">
    <div class="container mx-auto px-4 py-12 max-w-6xl">
        <!-- ヘッダー -->
        <header class="text-center mb-12">
            <h1 class="text-6xl font-black mb-4 bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                家事OS
            </h1>
            <p class="text-gray-300 text-xl">意思決定疲労を撲滅する</p>
        </header>

        <!-- メインコンテンツ -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- 天気と経路確認カード -->
            <div class="glass-effect rounded-3xl p-8 shadow-2xl transform hover:scale-105 transition duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-3xl font-bold text-white">今日の天気と経路</h2>
                    <div class="text-6xl">🌤️</div>
                </div>
                
                <!-- 天気セクション -->
                <div class="mb-8">
                    <div class="bg-white/10 rounded-2xl p-6 mb-4">
                        <p class="text-gray-300 text-sm mb-2">天気を確認</p>
                        <p class="text-2xl font-bold text-white mb-4">天気アプリで確認</p>
                        <a href="https://weather.com" target="_blank" 
                           class="block w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-4 px-6 rounded-xl transition duration-200 text-center shadow-lg transform hover:scale-105">
                            🌤️ 天気を確認
                        </a>
                    </div>
                </div>

                <!-- 経路確認セクション -->
                <div class="border-t border-white/20 pt-6">
                    <h3 class="text-xl font-semibold mb-4 text-purple-300">経路確認</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-2 text-gray-300">行く場所</label>
                            <input type="text" id="destination" placeholder="例: 東京駅"
                                   class="w-full bg-white/10 border border-white/20 rounded-xl px-5 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-400/50 transition duration-200">
                        </div>
                        <button onclick="window.openGoogleMaps()"
                                class="w-full bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold py-4 px-6 rounded-xl transition duration-200 shadow-lg transform hover:scale-105 flex items-center justify-center gap-2">
                            <span>🗺️</span>
                            <span>Google Mapsで経路を確認</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 音声ショッピングカード -->
            <div class="glass-effect rounded-3xl p-8 shadow-2xl transform hover:scale-105 transition duration-300">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-3xl font-bold text-white">音声ショッピング</h2>
                    <div class="text-6xl">🎤</div>
                </div>
                
                <div class="space-y-6">
                    <!-- 音声認識ボタン -->
                    <div class="text-center">
                        <button id="voice-btn" onclick="window.toggleVoiceRecognition()" 
                                class="w-32 h-32 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white text-5xl transition duration-200 flex items-center justify-center mx-auto shadow-2xl transform hover:scale-110 pulse-glow">
                            🎤
                        </button>
                        <p id="voice-status" class="mt-6 text-gray-300 text-lg font-medium">音声認識を開始</p>
                    </div>

                    <!-- 音声認識結果 -->
                    <div id="voice-result" class="hidden mt-6 bg-white/10 rounded-2xl p-6 border border-white/20">
                        <p class="text-gray-300 text-sm mb-3 font-medium">検出された単語:</p>
                        <p id="detected-word" class="text-2xl font-bold text-white mb-4"></p>
                        <a id="amazon-link" href="#" target="_blank" 
                           class="block w-full bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold py-4 px-6 rounded-xl transition duration-200 text-center shadow-lg transform hover:scale-105">
                            🛒 Amazonで購入
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- フッター -->
        <footer class="text-center mt-12 text-gray-400">
            <p>家事OS - 意思決定疲労撲滅システム</p>
        </footer>
    </div>

    <script src="js/app.js?v=<?= time() ?>"></script>
</body>
</html>

