import { useEffect, useRef, useState } from 'react';
import { useChatSession } from '../hooks/useChatSession';
import ChatMarkdown from './ChatMarkdown';
import './ChatWidget.css';

const STATUS_LABELS = {
  BOT: 'আইরা উত্তর দিচ্ছে',
  WAITING_AGENT: 'এজেন্টের জন্য অপেক্ষা করছেন...',
  ASSIGNED: 'এজেন্ট সংযুক্ত আছেন',
  CLOSED: 'চ্যাট বন্ধ হয়েছে',
};

export default function ChatWidget() {
  const [open, setOpen] = useState(false);
  const [visitorName, setVisitorName] = useState('');
  const [visitorPhone, setVisitorPhone] = useState('');
  const [input, setInput] = useState('');
  const listRef = useRef(null);

  const {
    session,
    status,
    assignedAdminName,
    messages,
    rating,
    starting,
    sending,
    ratingValue,
    setRatingValue,
    ratingComment,
    setRatingComment,
    ratingSubmitting,
    answeredConfirmIds,
    unreadCount,
    botTyping,
    agentTyping,
    ticketDraftActive,
    start,
    sendText,
    requestAgent,
    transferToBot,
    startTicket,
    confirmTicket,
    cancelTicket,
    confirmYes,
    confirmNo,
    agentBusyYes,
    agentBusyNo,
    idleStillHere,
    idleClose,
    newChat,
    submitRating,
  } = useChatSession({ isOpen: open });

  useEffect(() => {
    if (listRef.current) {
      listRef.current.scrollTop = listRef.current.scrollHeight;
    }
  }, [messages, open, botTyping, agentTyping]);

  async function handleStart(e) {
    e.preventDefault();
    await start(visitorName, visitorPhone);
  }

  async function handleSend(e) {
    e.preventDefault();
    const text = input.trim();
    if (!text) return;
    setInput('');
    await sendText(text);
  }

  function handleNewChat() {
    newChat();
    setVisitorName('');
    setVisitorPhone('');
  }

  return (
    <div className="chat-widget">
      {open && (
        <div className="chat-widget-panel">
          <div className="chat-widget-header">
            <div>
              <div className="chat-widget-title">ক্যাশবই সাপোর্ট</div>
              <div className="chat-widget-status">{STATUS_LABELS[status] || ''}{status === 'ASSIGNED' && assignedAdminName ? `: ${assignedAdminName}` : ''}</div>
            </div>
            <button type="button" className="chat-widget-close" onClick={() => setOpen(false)} aria-label="বন্ধ করুন">×</button>
          </div>

          {!session ? (
            <form className="chat-widget-start-form" onSubmit={handleStart}>
              <p>চ্যাট শুরু করতে আপনার তথ্য দিন</p>
              <input
                type="text"
                placeholder="আপনার নাম"
                value={visitorName}
                onChange={(e) => setVisitorName(e.target.value)}
                required
              />
              <input
                type="tel"
                placeholder="মোবাইল নম্বর (ঐচ্ছিক)"
                value={visitorPhone}
                onChange={(e) => setVisitorPhone(e.target.value)}
              />
              <button type="submit" disabled={starting}>{starting ? 'শুরু হচ্ছে...' : 'চ্যাট শুরু করুন'}</button>
            </form>
          ) : (
            <>
              <div className="chat-widget-messages" ref={listRef}>
                {messages.map((m) => (
                  <div key={m.id} className={`chat-bubble chat-bubble-${m.senderType.toLowerCase()}`}>
                    {m.senderType !== 'VISITOR' && m.senderType !== 'SYSTEM' && (
                      <div className="chat-bubble-sender">{m.senderName}</div>
                    )}
                    {m.senderType === 'BOT' || m.senderType === 'ADMIN' ? (
                      <ChatMarkdown text={m.message} />
                    ) : (
                      <div className="chat-bubble-text">{m.message}</div>
                    )}
                    {m.messageType === 'CONFIRM_AGENT' && status === 'BOT' && !answeredConfirmIds.has(m.id) && (
                      <div className="chat-bubble-confirm-actions">
                        <button type="button" onClick={() => confirmYes(m.id)}>হ্যাঁ</button>
                        <button type="button" onClick={() => confirmNo(m.id)}>না</button>
                      </div>
                    )}
                    {m.messageType === 'AGENT_BUSY_CHECK' && status === 'WAITING_AGENT' && !answeredConfirmIds.has(m.id) && (
                      <div className="chat-bubble-confirm-actions">
                        <button type="button" onClick={() => agentBusyYes(m.id)}>হ্যাঁ, বটের সাথে কথা বলি</button>
                        <button type="button" onClick={() => agentBusyNo(m.id)}>না, অপেক্ষা করব</button>
                      </div>
                    )}
                    {m.messageType === 'IDLE_CHECK' && status !== 'CLOSED' && !answeredConfirmIds.has(m.id) && (
                      <div className="chat-bubble-confirm-actions">
                        <button type="button" onClick={() => idleStillHere(m.id)}>হ্যাঁ, প্রশ্ন আছে</button>
                        <button type="button" onClick={() => idleClose(m.id)}>না, ধন্যবাদ</button>
                      </div>
                    )}
                    {m.messageType === 'TICKET_DRAFT' && !answeredConfirmIds.has(m.id) && (
                      <div className="chat-bubble-confirm-actions">
                        <button type="button" onClick={() => cancelTicket(m.id)}>বাতিল</button>
                      </div>
                    )}
                    {m.messageType === 'TICKET_CONFIRM' && !answeredConfirmIds.has(m.id) && (
                      <div className="chat-bubble-confirm-actions">
                        <button type="button" onClick={() => confirmTicket(m.id)}>টিকেট তৈরি করুন</button>
                        <button type="button" onClick={() => cancelTicket(m.id)}>বাতিল</button>
                      </div>
                    )}
                  </div>
                ))}
                {(botTyping || agentTyping) && (
                  <div className="chat-bubble chat-bubble-bot chat-bubble-typing">
                    <div className="chat-bubble-sender">{agentTyping ? assignedAdminName || 'এজেন্ট' : 'আইরা'}</div>
                    <div className="chat-typing-dots"><span /><span /><span /></div>
                  </div>
                )}
              </div>

              <div className="chat-widget-footer">
                {status !== 'CLOSED' ? (
                  <>
                    {!ticketDraftActive && (
                      <div className="chat-widget-quick-actions">
                        {status !== 'ASSIGNED' ? (
                          <button type="button" className="chat-widget-agent-btn" onClick={() => (status === 'BOT' ? sendText('এজেন্ট') : requestAgent())}>
                            এজেন্টের সাথে কথা বলুন
                          </button>
                        ) : (
                          <button type="button" className="chat-widget-agent-btn" onClick={transferToBot}>
                            বটের সাথে কথা বলুন
                          </button>
                        )}
                        <button type="button" className="chat-widget-agent-btn chat-widget-agent-btn--ghost" onClick={startTicket}>
                          সাপোর্ট টিকেট করুন
                        </button>
                      </div>
                    )}
                    <form className="chat-widget-input-row" onSubmit={handleSend}>
                      <input
                        type="text"
                        placeholder="আপনার মেসেজ লিখুন..."
                        value={input}
                        onChange={(e) => setInput(e.target.value)}
                      />
                      <button type="submit" disabled={sending || !input.trim()}>পাঠান</button>
                    </form>
                  </>
                ) : assignedAdminName && rating == null ? (
                  <div className="chat-widget-rating">
                    <p>এজেন্টের সেবা কেমন লেগেছে?</p>
                    <div className="chat-widget-stars">
                      {[1, 2, 3, 4, 5].map((n) => (
                        <button
                          key={n}
                          type="button"
                          className={`chat-widget-star ${n <= ratingValue ? 'filled' : ''}`}
                          onClick={() => setRatingValue(n)}
                          aria-label={`${n} স্টার`}
                        >
                          ★
                        </button>
                      ))}
                    </div>
                    <textarea
                      placeholder="মতামত লিখুন (ঐচ্ছিক)"
                      value={ratingComment}
                      onChange={(e) => setRatingComment(e.target.value)}
                      rows={2}
                    />
                    <button
                      type="button"
                      className="chat-widget-agent-btn"
                      disabled={!ratingValue || ratingSubmitting}
                      onClick={submitRating}
                    >
                      {ratingSubmitting ? 'পাঠানো হচ্ছে...' : 'রেটিং জমা দিন'}
                    </button>
                  </div>
                ) : (
                  <button type="button" className="chat-widget-agent-btn" onClick={handleNewChat}>
                    নতুন চ্যাট শুরু করুন
                  </button>
                )}
              </div>
            </>
          )}
        </div>
      )}

      <button
        type="button"
        className={`chat-widget-fab ${open ? '' : unreadCount > 0 ? 'chat-widget-fab-alert' : !session ? 'chat-widget-fab-invite' : ''}`}
        onClick={() => setOpen((v) => !v)}
        aria-label="চ্যাট খুলুন"
      >
        {open ? '×' : '💬'}
        {!open && unreadCount > 0 && <span className="chat-widget-fab-badge">{unreadCount > 9 ? '9+' : unreadCount}</span>}
      </button>
    </div>
  );
}
