// 音声認識の初期化
let recognition = null;
let isListening = false;

// ページ読み込み時の初期化
document.addEventListener('DOMContentLoaded', function() {
    initSpeechRecognition();
    
    // Enterキーで経路検索
    const destinationInput = document.getElementById('destination');
    if (destinationInput) {
        destinationInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                window.openGoogleMaps();
            }
        });
    }
});

// Google Mapsで経路を開く
window.openGoogleMaps = function() {
    const destination = document.getElementById('destination');
    if (!destination) {
        alert('行く場所を入力してください');
        return;
    }
    const dest = destination.value.trim();
    if (!dest) {
        alert('行く場所を入力してください');
        return;
    }
    window.open(`https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(dest)}`, '_blank');
};

// 音声認識の初期化
function initSpeechRecognition() {
    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SpeechRecognition();
        recognition.lang = 'ja-JP';
        recognition.continuous = false;
        recognition.interimResults = false;
        
        recognition.onstart = function() {
            isListening = true;
            updateVoiceUI(true);
        };
        
        recognition.onresult = function(event) {
            const transcript = event.results[0][0].transcript;
            checkForKeywords(transcript);
        };
        
        recognition.onerror = function(event) {
            console.error('Speech recognition error:', event.error);
            updateVoiceUI(false);
            const statusEl = document.getElementById('voice-status');
            if (statusEl) {
                if (event.error === 'no-speech') {
                    statusEl.textContent = '音声が検出されませんでした';
                } else if (event.error === 'aborted') {
                    statusEl.textContent = '音声認識が中断されました';
                } else {
                    statusEl.textContent = 'エラー: ' + event.error;
                }
            }
        };
        
        recognition.onend = function() {
            isListening = false;
            updateVoiceUI(false);
        };
    } else {
        alert('お使いのブラウザは音声認識に対応していません。ChromeまたはEdgeをご利用ください。');
    }
}

// 音声認識の開始/停止
window.toggleVoiceRecognition = function() {
    if (!recognition) {
        initSpeechRecognition();
        return;
    }
    
    if (isListening) {
        recognition.stop();
    } else {
        recognition.start();
    }
};

// 音声認識UIの更新
function updateVoiceUI(listening) {
    const btn = document.getElementById('voice-btn');
    const status = document.getElementById('voice-status');
    
    if (!btn || !status) return;
    
    if (listening) {
        btn.classList.add('animate-pulse', 'bg-gradient-to-r', 'from-red-500', 'to-red-600');
        btn.classList.remove('from-purple-500', 'to-pink-500');
        status.textContent = '聞いています... 🎙️';
        status.classList.add('text-red-300');
        status.classList.remove('text-gray-300');
    } else {
        btn.classList.remove('animate-pulse', 'from-red-500', 'to-red-600');
        btn.classList.add('from-purple-500', 'to-pink-500');
        status.textContent = '音声認識を開始';
        status.classList.remove('text-red-300');
        status.classList.add('text-gray-300');
    }
}

// キーワードマップ
const keywordMap = {
    '化粧水': 'https://www.amazon.co.jp/s?k=化粧水',
    '洗顔': 'https://www.amazon.co.jp/s?k=洗顔',
    'シャンプー': 'https://www.amazon.co.jp/s?k=シャンプー',
    '歯磨き粉': 'https://www.amazon.co.jp/s?k=歯磨き粉',
    'トイレットペーパー': 'https://www.amazon.co.jp/s?k=トイレットペーパー',
    'ティッシュ': 'https://www.amazon.co.jp/s?k=ティッシュ',
    '洗剤': 'https://www.amazon.co.jp/s?k=洗剤',
    'ゴミ袋': 'https://www.amazon.co.jp/s?k=ゴミ袋',
    'コーヒー': 'https://www.amazon.co.jp/s?k=コーヒー',
    'お米': 'https://www.amazon.co.jp/s?k=お米',
    'パン': 'https://www.amazon.co.jp/s?k=パン',
};

// キーワードの検出
function checkForKeywords(transcript) {
    const resultDiv = document.getElementById('voice-result');
    const wordElement = document.getElementById('detected-word');
    const linkElement = document.getElementById('amazon-link');
    
    if (!resultDiv || !wordElement || !linkElement) return;
    
    // キーワードマップから検索
    for (const [keyword, url] of Object.entries(keywordMap)) {
        if (transcript.includes(keyword)) {
            wordElement.textContent = keyword;
            linkElement.href = url;
            resultDiv.classList.remove('hidden');
            // 結果を表示する際にアニメーション
            resultDiv.style.opacity = '0';
            resultDiv.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                resultDiv.style.transition = 'all 0.3s ease';
                resultDiv.style.opacity = '1';
                resultDiv.style.transform = 'translateY(0)';
            }, 10);
            return;
        }
    }
    
    // マッチするキーワードがない場合も検索結果を表示
    wordElement.textContent = transcript;
    linkElement.href = `https://www.amazon.co.jp/s?k=${encodeURIComponent(transcript)}`;
    resultDiv.classList.remove('hidden');
    resultDiv.style.opacity = '0';
    resultDiv.style.transform = 'translateY(-10px)';
    setTimeout(() => {
        resultDiv.style.transition = 'all 0.3s ease';
        resultDiv.style.opacity = '1';
        resultDiv.style.transform = 'translateY(0)';
    }, 10);
}

