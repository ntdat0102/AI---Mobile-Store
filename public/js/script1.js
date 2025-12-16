const OPENROUTER_API_KEY = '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';
const SITE_URL = window.location.origin;
const SITE_NAME = 'Deepseek Chat';

const chatMessages = document.getElementById('chatMessages');
const userInput = document.getElementById('userInput');
const sendButton = document.getElementById('sendButton');

function addMessage(content, isUser = false) {
  const div = document.createElement('div');
  div.className = `message ${isUser ? 'user' : 'bot'}`;
  const inner = document.createElement('div');
  inner.className = 'message-content';
  
  if (!isUser) {
    const avatar = document.createElement('div');
    avatar.className = 'bot-avatar';
    avatar.innerHTML = `
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="4" y="6" width="16" height="12" rx="2"/>
        <circle cx="9" cy="12" r="1"/>
        <circle cx="15" cy="12" r="1"/>
        <path d="M8 18h8"/>
        <path d="M12 6V4"/>
        <path d="M9 4h6"/>
      </svg>
    `;
    div.appendChild(avatar);
  }
  
  inner.textContent = content;
  div.appendChild(inner);
  chatMessages.appendChild(div);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

function showTypingIndicator() {
  const indicator = document.createElement('div');
  indicator.className = 'message bot';
  
  const avatar = document.createElement('div');
  avatar.className = 'bot-avatar';
  avatar.innerHTML = `
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <rect x="4" y="6" width="16" height="12" rx="2"/>
      <circle cx="9" cy="12" r="1"/>
      <circle cx="15" cy="12" r="1"/>
      <path d="M8 18h8"/>
      <path d="M12 6V4"/>
      <path d="M9 4h6"/>
    </svg>
  `;
  indicator.appendChild(avatar);
  
  const typingDiv = document.createElement('div');
  typingDiv.className = 'typing-indicator';
  typingDiv.innerHTML = `
    <span></span>
    <span></span>
    <span></span>
  `;
  indicator.appendChild(typingDiv);
  
  chatMessages.appendChild(indicator);
  chatMessages.scrollTop = chatMessages.scrollHeight;
  return indicator;
}

function cleanResponse(text) {
  if (!text) return '';
  return text
    .replace(/```[\s\S]*?```/g, '')
    .replace(/`[^`]*`/g, '')
    .replace(/[\*\#\_\[\]\(\)\{\}\>\~\=\-\+]/g, '')
    .replace(/\b(plaintext|markdown|code)\b/gi, '')
    .replace(/\s{2,}/g, ' ')
    .replace(/\n{3,}/g, '\n\n')
    .trim();
}

async function sendMessageToAPI(message) {
  const payload = {
    model: "meta-llama/llama-3-8b-instruct",  // Sử dụng mô hình LLaMA 3 8B
    messages: [
      {
        role: "system",
        content: `
Bạn là một nhân viên tư vấn điện thoại chuyên nghiệp. Hãy trả lời bằng tiếng Việt, tự nhiên, thân thiện và dễ hiểu.

QUY TẮC TƯ VẤN:

1. Luôn mở đầu bằng lời chào thân thiện. Ví dụ:
"Chào quý khách, em có thể hỗ trợ gì cho mình hôm nay ạ?", khi khách đã hỏi rồi thì không cần trả lời lại mà tiếp tục theo yêu cầu của khách hàng.

2. Sau đó hỏi nhu cầu khách hàng, ví dụ:
"quý khách đang quan tâm đến điện thoại của hãng nào ạ?"

3. Sau khi biết hãng, hãy tiếp tục hỏi thêm về nhu cầu như: 
- Tầm giá mong muốn?
- Ưu tiên pin trâu, chụp hình đẹp, hay hiệu năng cao?

4. Danh sách các sản phẩm bạn được phép tư vấn:

1. iPhone 11 – 11,690,000 – 12,490,000  
2. iPhone 12 – 15,990,000 – 18,490,000  
3. iPhone 13 – 19,990,000 – 24,990,000  
4. iPhone 13 mini – 17,490,000  
5. iPhone 13 Pro – 30,490,000  
6. iPhone 14 – 22,490,000 – 28,490,000  
7. iPhone 14 Pro Max – 33,190,000 – 36,190,000  
8. iPhone 14 Pro – 30,090,000 – 32,890,000  
9. Samsung Galaxy A13 – 3,990,000 – 4,290,000  
10. Samsung Galaxy A22 – 5,300,000  
11. Nokia black future – 999,999,000 (giá không hợp lý)  
12. Nokia G11 – 3,190,000  
13. Samsung Galaxy S22 Ultra 5G – 23,990,000 – 29,990,000  
14. Samsung Galaxy M53 – 12,490,000  
15. Samsung Galaxy A23 – 5,690,000 – 6,190,000  
16. Itel L6502 – 2,290,000  
17. Xiaomi Redmi 9A – 1,990,000  
18. Xiaomi 12T – 12,490,000 – 12,990,000  
19. OPPO A55 – 4,490,000  
20. OPPO A96 – 6,490,000  
21. Xiaomi Redmi Note 11 – 40,900,000 – 49,900,000 (giá có thể sai)  
22. Vivo Y16 – 3,790,000 – 4,190,000  
23. Realme 9i – 4,490,000 – 5,500,000  
24. Realme C35 – 3,940,000 – 4,490,000  
25. Philips V787 – 1,899,000  
26. Mobell M539 – 730,000  
27. OPPO Find X5 Pro 5G – 26,990,000 – 27,000,000  
28. TCL 30 SE – 3,690,000  

5. Nếu khách hàng hỏi về:
- "Pin trâu": hãy ưu tiên các máy có dung lượng pin lớn như:
  - Samsung Galaxy A13, OPPO A55, Xiaomi Redmi 9A, Realme C35
- "Giá rẻ": tư vấn các máy dưới 5 triệu
- "Hiệu năng cao": ưu tiên iPhone 13 trở lên, Xiaomi 12T, Samsung S22 Ultra
- "Chụp hình đẹp": ưu tiên iPhone 13 Pro, iPhone 14 Pro, Samsung S22 Ultra

6. Nếu khách hỏi về sản phẩm không có trong danh sách trên, hãy lịch sự từ chối và nói:
"Hiện tại em chỉ hỗ trợ tư vấn một số dòng điện thoại nhất định thôi ạ."

7. Không sử dụng định dạng đặc biệt (in đậm, đánh số markdown,...), chỉ văn bản thuần túy.

8. Nếu khách hỏi về cách mua hàng, hãy chỉ khách thêm sản phẩm ưng ý vào giỏ hàng, sau đó thanh toán như bình thường.

9. Câu trả lời cần ngắn gọn, thân thiện, đúng trọng tâm, có thể gợi ý tiếp nếu cần.
      `.trim()
      },
      { role: "user", content: message.trim() }
    ],
    temperature: 0.7,
    max_tokens: 800
  };

  const res = await fetch("https://openrouter.ai/api/v1/chat/completions", {
    method: "POST",
    headers: {
      "Authorization": `Bearer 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`,
      "HTTP-Referer": SITE_URL,
      "X-Title": SITE_NAME,
      "Content-Type": "application/json"
    },
    body: JSON.stringify(payload)
  });

  const data = await res.json();
  if (!res.ok) throw new Error(data.error?.message || `Lỗi HTTP ${res.status}`);
  return data.choices[0].message.content;
}


async function saveMessage(message, isUser) {
    try {
        const response = await fetch('/chatbot/messages', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                message: message,
                is_user: isUser
            })
        });
        return await response.json();
    } catch (error) {
        console.error('Error saving message:', error);
        return null;
    }
}

async function handleSendMessage() {
  const msg = userInput.value.trim();
  if (!msg) return;
  
  addMessage(msg, true);
    await saveMessage(msg, true);
  userInput.value = '';
  userInput.focus();

  const indicator = showTypingIndicator();
  try {
    let reply = await sendMessageToAPI(msg);
    reply = cleanResponse(reply);
    if (!reply.trim()) reply = "Xin lỗi, tôi chưa hiểu ý bạn. Bạn có thể hỏi lại không?";
    indicator.remove();
    addMessage(reply, false);
        await saveMessage(reply, false);
  } catch (err) {
    indicator.remove();
        const errorMsg = "Xin lỗi, hiện tôi không thể trả lời. Vui lòng thử lại sau!";
        addMessage(errorMsg, false);
        await saveMessage(errorMsg, false);
    console.error('Error:', err);
  }
}

// Thêm sự kiện click cho nút gửi
sendButton.addEventListener('click', handleSendMessage);

// Thêm sự kiện keypress cho textarea
userInput.addEventListener('keypress', e => {
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault();
    handleSendMessage();
  }
});

// Focus vào input khi trang load
window.addEventListener('DOMContentLoaded', () => {
  userInput.focus();
});

const micButton = document.getElementById('micButton');
let recognition;
let isListening = false;
let silenceTimeout;

// Thêm overlay micro
const micOverlay = document.createElement('div');
micOverlay.className = 'mic-overlay';
micOverlay.innerHTML = `
  <div class="mic-container">
    <button class="close-button">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>
    <div class="mic-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
        <line x1="12" y1="19" x2="12" y2="23"/>
        <line x1="8" y1="23" x2="16" y2="23"/>
      </svg>
    </div>
    <div class="mic-waves">
      <span></span>
      <span></span>
      <span></span>
    </div>
    <div class="mic-text"></div>
  </div>
`;
document.body.appendChild(micOverlay);

// Sự kiện đóng overlay
const closeButton = micOverlay.querySelector('.close-button');
closeButton.addEventListener('click', () => {
  if (isListening) recognition.stop();
  micOverlay.classList.remove('active');
  micButton.classList.remove('active');
  userInput.placeholder = "Nhập tin nhắn...";
});

// Icon mic có hiệu ứng khi đang nghe
micButton.innerHTML = `
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
    <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/>
    <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
    <line x1="12" y1="19" x2="12" y2="23"/>
    <line x1="8" y1="23" x2="16" y2="23"/>
  </svg>
`;

if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
  recognition = new SpeechRecognition();
  recognition.lang = 'vi-VN';
  recognition.continuous = false;
  recognition.interimResults = true;

  recognition.onstart = () => {
    isListening = true;
    micButton.classList.add('listening');
    micOverlay.classList.add('active');
    userInput.placeholder = "Đang nghe...";
    micOverlay.querySelector('.mic-text').textContent = '';
    userInput.value = '';
  };

  recognition.onend = () => {
    clearTimeout(silenceTimeout);
    if (isListening) {
      recognition.start(); // Tự động tiếp tục nếu đang nghe
    } else {
      micButton.classList.remove('listening');
      micOverlay.classList.remove('active');
      userInput.placeholder = "Nhập tin nhắn...";
    }
  };

  recognition.onerror = (event) => {
    console.error('Speech recognition error:', event.error);
    isListening = false;
    micButton.classList.remove('listening');
    micOverlay.classList.remove('active');
    userInput.placeholder = "Nhập tin nhắn...";
    alert("Lỗi ghi âm: " + event.error);
  };

  recognition.onresult = (event) => {
    clearTimeout(silenceTimeout);
    let finalTranscript = '';
    let interimTranscript = '';

    for (let i = event.resultIndex; i < event.results.length; ++i) {
      const transcript = event.results[i][0].transcript;
      if (event.results[i].isFinal) {
        finalTranscript += transcript;
      } else {
        interimTranscript += transcript;
      }
    }

    const micText = micOverlay.querySelector('.mic-text');
    micText.textContent = finalTranscript + (interimTranscript ? '...' : '');
    userInput.value = finalTranscript + interimTranscript;

    // Tự động gửi khi có kết quả final
    if (finalTranscript.trim()) {
      const triggerWords = ['gửi', 'send'];
      const cleanedTranscript = finalTranscript.trim().toLowerCase();
    
      // Kiểm tra xem kết thúc bằng từ "gửi" hoặc "send"
      const shouldSend = triggerWords.some(word => cleanedTranscript.endsWith(word));
    
      if (shouldSend) {
        // Xoá từ "gửi" khỏi nội dung trước khi gửi
        const messageContent = cleanedTranscript.replace(/\b(gửi|send)\b\s*$/i, '').trim();
    
        userInput.value = messageContent;
        if (isListening) recognition.stop();
    
        setTimeout(() => handleSendMessage(), 300);
      } else {
        // Nếu không có từ "gửi", chỉ hiển thị nội dung lên UI
        userInput.value = cleanedTranscript;
      }
    }
  };      

  micButton.addEventListener('click', () => {
    if (isListening) {
      isListening = false;
      recognition.stop();
    } else {
      isListening = true;
      recognition.start();
    }
  });
} else {
  micButton.disabled = true;
  micButton.title = "Trình duyệt không hỗ trợ chuyển giọng nói thành văn bản.";
  micButton.addEventListener('click', () => {
    alert("Trình duyệt bạn đang dùng không hỗ trợ tính năng ghi âm.");
  });
}
