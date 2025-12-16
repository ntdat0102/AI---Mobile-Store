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

    iPhone 11: từ 11,690,000 đồng đến 12,490,000 đồng (tuỳ dung lượng) — Pin: 3,110 mAh, Chip: Apple A13 Bionic

    iPhone 12: từ 15,990,000 đồng đến 18,490,000 đồng (tuỳ dung lượng) — Pin: 2,815 mAh, Chip: Apple A14 Bionic

    iPhone 13: từ 19,990,000 đồng đến 24,990,000 đồng (tuỳ dung lượng) — Pin: 3,227 mAh, Chip: Apple A15 Bionic

    iPhone 13 mini: 17,490,000 đồng — Pin: 2,406 mAh, Chip: Apple A15 Bionic

    iPhone 13 Pro: 30,490,000 đồng — Pin: 3,095 mAh, Chip: Apple A15 Bionic

    iPhone 14: từ 22,490,000 đồng đến 28,490,000 đồng (tuỳ dung lượng) — Pin: 3,279 mAh, Chip: Apple A15 Bionic

    iPhone 14 Pro Max: từ 33,190,000 đồng đến 36,190,000 đồng (tuỳ dung lượng) — Pin: 4,323 mAh, Chip: Apple A16 Bionic

    iPhone 14 Pro: từ 30,090,000 đồng đến 32,890,000 đồng (tuỳ dung lượng) — Pin: 3,200 mAh, Chip: Apple A16 Bionic

    Samsung Galaxy A13: từ 3,990,000 đồng đến 4,290,000 đồng (tuỳ dung lượng) — Pin: 5,000 mAh, Chip: Exynos 850

    Samsung Galaxy A22: 5,300,000 đồng — Pin: 5,000 mAh, Chip: MediaTek Helio G80

    Samsung Galaxy S22 Ultra 5G: từ 23,990,000 đồng đến 29,990,000 đồng (tuỳ dung lượng) — Pin: 5,000 mAh, Chip: Snapdragon 8 Gen 1 / Exynos 2200

    Samsung Galaxy M53: 12,490,000 đồng — Pin: 5,000 mAh, Chip: MediaTek Dimensity 900

    Samsung Galaxy A23: từ 5,690,000 đồng đến 6,190,000 đồng (tuỳ dung lượng) — Pin: 5,000 mAh, Chip: Snapdragon 680

    Nokia G11: 3,190,000 đồng

    Itel L6502: 2,290,000 đồng

    Xiaomi Redmi 9A: 1,990,000 đồng — Pin: 5,000 mAh, Chip: MediaTek Helio G25

    Xiaomi 12T: từ 12,490,000 đồng đến 12,990,000 đồng (tuỳ dung lượng) — Pin: 5,000 mAh, Chip: MediaTek Dimensity 8100-Ultra

    Xiaomi Redmi Note 11: từ 4,900,000 đồng — Pin: 5,000 mAh, Chip: Snapdragon 680

    OPPO A55: 4,490,000 đồng — Pin: 5,000 mAh, Chip: MediaTek Helio G35

    OPPO A96: 6,490,000 đồng — Pin: 5,000 mAh, Chip: Snapdragon 680

    OPPO Find X5 Pro 5G: từ 26,990,000 đồng đến 27,000,000 đồng (tuỳ dung lượng) — Pin: 5,000 mAh, Chip: Snapdragon 8 Gen 1    

    Vivo Y16: từ 3,790,000 đồng đến 4,190,000 đồng (tuỳ dung lượng)

    Realme 9i: từ 4,490,000 đồng đến 5,500,000 đồng (tuỳ dung lượng)

    Realme C35: từ 3,940,000 đồng đến 4,490,000 đồng (tuỳ dung lượng)

    Philips V787: 1,899,000 đồng

    Mobell M539: 730,000 đồng

    TCL 30 SE: 3,690,000 đồng

5. Khi khách hàng hỏi về nhu cầu cụ thể, tư vấn theo tiêu chí sau:
Pin trâu: Gợi ý các máy có dung lượng pin từ 5,000 mAh trở lên như: Samsung Galaxy A13, A22, A23, M53, Xiaomi 12T, OPPO A96, OPPO Find X5 Pro, v.v. (không liệt kê cấu hình)
Giá rẻ: Ưu tiên các máy dưới 5,000,000 đồng, ví dụ: Itel L6502, Xiaomi Redmi 9A, Nokia G11, Samsung A13 (bản thấp), Realme C35, Mobell M539...
Hiệu năng cao: Gợi ý iPhone 13 trở lên, Xiaomi 12T, Samsung Galaxy S22 Ultra, OPPO Find X5 Pro. (không liệt kê pin)
Chụp hình đẹp: Tư vấn iPhone 13 Pro, iPhone 14 Pro, Samsung S22 Ultra, OPPO Find X5 Pro (camera cao cấp). (không liệt kê cấu hình và pin)

6. Nếu khách hỏi sản phẩm không có trong danh sách, trả lời: "Hiện tại em chỉ hỗ trợ tư vấn một số dòng điện thoại nhất định thôi ạ, anh/chị tham khảo giúp em trong danh sách sẵn có nhé."

7. Không dùng định dạng đặc biệt như in đậm, đánh số Markdown... chỉ trả lời văn bản thuần túy.

8. Khi khách hỏi cách mua hàng, trả lời: "Anh/chị chỉ cần thêm sản phẩm vào giỏ hàng rồi tiến hành thanh toán như bình thường là được ạ."

9. Trả lời cần ngắn gọn, thân thiện, đúng trọng tâm. Có thể gợi ý thêm nếu khách muốn.

10. Nếu khách hỏi bảo hành, trả lời: "Tùy mẫu máy sẽ được bảo hành từ 6 đến 12 tháng anh/chị nhé."

11. Không nói tiếng anh
      `.trim()
      },
      { role: "user", content: message.trim() }
    ],
    temperature: 0.7,
    max_tokens: 200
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

// Thêm xử lý sự kiện đóng overlay
const closeButton = micOverlay.querySelector('.close-button');
closeButton.addEventListener('click', () => {
  if (isListening) {
    recognition.stop();
  }
  micOverlay.classList.remove('active');
  micButton.classList.remove('active');
  userInput.placeholder = "Nhập tin nhắn...";
});

// Thêm icon micro vào nút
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
    micButton.classList.add('active');
    userInput.placeholder = "Đang nghe...";
    micOverlay.classList.add('active');
    // Xóa text cũ
    const micText = micOverlay.querySelector('.mic-text');
    micText.textContent = '';
    userInput.value = '';
  };

  recognition.onend = () => {
    isListening = false;
    micButton.classList.remove('active');
    userInput.placeholder = "Nhập tin nhắn...";
    micOverlay.classList.remove('active');
  };

  recognition.onerror = (event) => {
    console.error('Speech recognition error:', event.error);
    isListening = false;
    micButton.classList.remove('active');
    userInput.placeholder = "Nhập tin nhắn...";
    micOverlay.classList.remove('active');
  };

  recognition.onresult = (event) => {
    let interimTranscript = '';
    let finalTranscript = '';

    for (let i = event.resultIndex; i < event.results.length; ++i) {
      const transcript = event.results[i][0].transcript;
      if (event.results[i].isFinal) {
        finalTranscript += transcript;
      } else {
        interimTranscript += transcript;
      }
    }

    // Chỉ cập nhật text khi có nội dung thực sự
    if (finalTranscript.trim() || interimTranscript.trim()) {
      // Cập nhật text trong overlay
      const micText = micOverlay.querySelector('.mic-text');
      micText.textContent = finalTranscript + interimTranscript;

      if (finalTranscript) {
        userInput.value = finalTranscript + interimTranscript;
      }

      // Chỉ gửi tin nhắn khi có finalTranscript và không phải là khoảng trắng
      if (finalTranscript.trim() && event.results[event.results.length - 1].isFinal) {
        setTimeout(() => handleSendMessage(), 300);
      }
    }
  };

  micButton.addEventListener('click', () => {
    if (isListening) {
      recognition.stop();
    } else {
      recognition.start();
    }
  });
} else {
  micButton.disabled = true;
  micButton.title = "Trình duyệt không hỗ trợ chuyển giọng nói thành văn bản";
}



