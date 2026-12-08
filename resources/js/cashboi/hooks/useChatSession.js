import { useEffect, useRef, useState } from 'react';
import { publicApi, buildWsUrl } from '../api';
import { useToast } from '../components/ToastProvider';
import { playNotificationSound } from '../utils/notificationSound';

const STORAGE_KEY = 'cashboi_chat_session';
const RECONNECT_DELAY_MS = 2000;
const POLL_INTERVAL_MS = 5000;

function loadSession() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    return raw ? JSON.parse(raw) : null;
  } catch (e) {
    return null;
  }
}

function saveSession(session) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(session));
  } catch (e) {
    // ignore
  }
}

function clearStoredSession() {
  try {
    localStorage.removeItem(STORAGE_KEY);
  } catch (e) {
    // ignore
  }
}

// The backend's assertNotClosed() throws this exact (unlocalized) message when a stale
// session — e.g. a conversation auto-closed by the idle-timeout job while this visitor's
// WebSocket was disconnected — is reused. Detecting it here lets the widget recover into the
// normal "start a new chat" flow instead of silently failing every action forever.
function isClosedConversationError(e) {
  return typeof e?.message === 'string' && e.message.toLowerCase().includes('already closed');
}

// Shared conversation state + WebSocket wiring behind the visitor chat, used by both the
// floating site widget and the standalone full-page view opened from mobile apps.
export function useChatSession({ isOpen = true } = {}) {
  const [session, setSession] = useState(loadSession);
  const [status, setStatus] = useState('BOT');
  const [assignedAdminName, setAssignedAdminName] = useState('');
  const [messages, setMessages] = useState([]);
  const [starting, setStarting] = useState(false);
  const [sending, setSending] = useState(false);
  const [rating, setRating] = useState(null);
  const [ratingValue, setRatingValue] = useState(0);
  const [ratingComment, setRatingComment] = useState('');
  const [ratingSubmitting, setRatingSubmitting] = useState(false);
  const [answeredConfirmIds, setAnsweredConfirmIds] = useState(() => new Set());
  const [unreadCount, setUnreadCount] = useState(0);
  const [botTyping, setBotTyping] = useState(false);
  const [agentTyping, setAgentTyping] = useState(false);
  const toast = useToast();
  const lastBotMessage = [...messages].reverse().find((m) => m.senderType === 'BOT');
  const ticketDraftActive = lastBotMessage?.messageType === 'TICKET_DRAFT' || lastBotMessage?.messageType === 'TICKET_CONFIRM';
  const lastMessageIdRef = useRef(0);
  const openRef = useRef(isOpen);
  const agentTypingTimeoutRef = useRef(null);

  useEffect(() => {
    openRef.current = isOpen;
    if (isOpen) setUnreadCount(0);
  }, [isOpen]);

  useEffect(() => {
    if (messages.length > 0) {
      lastMessageIdRef.current = messages[messages.length - 1].id;
    }
  }, [messages]);

  // Single chokepoint for adding messages to state, deduped by id. Needed because every REST
  // action's response messages also arrive moments later via this visitor's own WebSocket
  // subscription (the backend broadcasts to all conversation subscribers, sender included) —
  // without this shared dedup, each action would show its own message twice.
  const mergeMessages = (newMessages, { isLivePush = false } = {}) => {
    if (!newMessages?.length) return;
    setMessages((prev) => {
      const seen = new Set(prev.map((m) => m.id));
      const fresh = newMessages.filter((m) => !seen.has(m.id));
      if (fresh.length === 0) return prev;

      const incoming = fresh.filter((m) => m.senderType !== 'VISITOR');
      if (incoming.length > 0) {
        if (isLivePush) playNotificationSound();
        if (!openRef.current) setUnreadCount((c) => c + incoming.length);
      }
      return [...prev, ...fresh];
    });
  };

  // Connected whenever a conversation exists (not just while a panel is open), so the visitor
  // gets a sound + unread badge even if the widget is minimized.
  useEffect(() => {
    if (!session) return undefined;

    let alive = true;
    let ws = null;
    let reconnectTimer = null;
    let pollTimer = null;

    const applyIncoming = (data, { isLivePush = false } = {}) => {
      setStatus(data.status);
      setAssignedAdminName(data.assignedAdminName || '');
      setRating(data.rating ?? null);
      mergeMessages(data.messages, { isLivePush });
    };

    // Catches up on anything missed while disconnected (initial load, or after a reconnect).
    const catchUp = async () => {
      try {
        const data = await publicApi.chat.poll(session.conversationId, session.visitorToken, lastMessageIdRef.current);
        if (alive) applyIncoming(data);
      } catch (e) {
        // silent: transient network hiccups shouldn't spam the visitor
      }
    };

    const poll = () => {
      if (!alive) return;
      catchUp();
      pollTimer = window.setTimeout(poll, POLL_INTERVAL_MS);
    };

    const connect = () => {
      if (!alive) return;
      const url = buildWsUrl(`/cms/ws/chat?conversationId=${session.conversationId}&visitorToken=${encodeURIComponent(session.visitorToken)}`);
      ws = new WebSocket(url);

      ws.onopen = () => {
        catchUp();
      };

      ws.onmessage = (event) => {
        try {
          const data = JSON.parse(event.data);
          if (String(data.conversationId) !== String(session.conversationId)) return;
          if (data.type === 'message') {
            setAgentTyping(false);
            if (agentTypingTimeoutRef.current) window.clearTimeout(agentTypingTimeoutRef.current);
            applyIncoming({
              status: data.conversation.status,
              assignedAdminName: data.conversation.assignedAdminName,
              rating: data.conversation.rating,
              messages: [data.message],
            }, { isLivePush: true });
          } else if (data.type === 'typing') {
            setAgentTyping(true);
            if (agentTypingTimeoutRef.current) window.clearTimeout(agentTypingTimeoutRef.current);
            agentTypingTimeoutRef.current = window.setTimeout(() => setAgentTyping(false), 4000);
          }
        } catch (e) {
          // ignore malformed frames
        }
      };

      ws.onclose = () => {
        if (!alive) return;
        reconnectTimer = window.setTimeout(connect, RECONNECT_DELAY_MS);
      };

      ws.onerror = () => {
        ws.close();
      };
    };

    connect();
    pollTimer = window.setTimeout(poll, POLL_INTERVAL_MS);

    return () => {
      alive = false;
      if (reconnectTimer) window.clearTimeout(reconnectTimer);
      if (pollTimer) window.clearTimeout(pollTimer);
      if (agentTypingTimeoutRef.current) window.clearTimeout(agentTypingTimeoutRef.current);
      if (ws) {
        ws.onclose = null;
        ws.close();
      }
    };
  }, [session]);

  async function start(visitorName, visitorPhone) {
    setStarting(true);
    try {
      const data = await publicApi.chat.start({ visitorName: (visitorName || '').trim(), visitorPhone: (visitorPhone || '').trim() });
      const newSession = { conversationId: data.conversationId, visitorToken: data.visitorToken };
      saveSession(newSession);
      setSession(newSession);
      setStatus(data.status);
      setAssignedAdminName(data.assignedAdminName || '');
      setRating(data.rating ?? null);
      setMessages(data.messages || []);
      return newSession;
    } catch (e) {
      toast.error(e.message || 'চ্যাট শুরু করা যায়নি। আবার চেষ্টা করুন।');
      return null;
    } finally {
      setStarting(false);
    }
  }

  async function sendText(text) {
    if (!text || !session) return;
    setSending(true);
    const expectingBotReply = status === 'BOT';
    if (expectingBotReply) setBotTyping(true);
    try {
      const data = await publicApi.chat.sendMessage(session.conversationId, session.visitorToken, text);
      mergeMessages(data.messages);
      setStatus(data.status);
      setAssignedAdminName(data.assignedAdminName || '');
      setRating(data.rating ?? null);
    } catch (e) {
      if (isClosedConversationError(e)) {
        setStatus('CLOSED');
        toast.error('এই চ্যাটটি বন্ধ হয়ে গেছে। নতুন চ্যাট শুরু করুন।');
      } else {
        toast.error(e.message || 'মেসেজ পাঠানো যায়নি।');
      }
    } finally {
      setSending(false);
      if (expectingBotReply) setBotTyping(false);
    }
  }

  async function requestAgent() {
    if (!session) return;
    try {
      const data = await publicApi.chat.requestAgent(session.conversationId, session.visitorToken);
      mergeMessages(data.messages);
      setStatus(data.status);
      setAssignedAdminName(data.assignedAdminName || '');
    } catch (e) {
      if (isClosedConversationError(e)) {
        setStatus('CLOSED');
        toast.error('এই চ্যাটটি বন্ধ হয়ে গেছে। নতুন চ্যাট শুরু করুন।');
      } else {
        toast.error(e.message || 'এজেন্টের সাথে সংযুক্ত করা যায়নি।');
      }
    }
  }

  async function transferToBot() {
    if (!session) return;
    try {
      const data = await publicApi.chat.transferToBot(session.conversationId, session.visitorToken);
      mergeMessages(data.messages);
      setStatus(data.status);
      setAssignedAdminName(data.assignedAdminName || '');
    } catch (e) {
      if (isClosedConversationError(e)) {
        setStatus('CLOSED');
        toast.error('এই চ্যাটটি বন্ধ হয়ে গেছে। নতুন চ্যাট শুরু করুন।');
      } else {
        toast.error(e.message || 'বটে ফিরিয়ে দেওয়া যায়নি।');
      }
    }
  }

  async function startTicket() {
    if (!session) return;
    try {
      const data = await publicApi.chat.startTicket(session.conversationId, session.visitorToken);
      mergeMessages(data.messages);
      setStatus(data.status);
    } catch (e) {
      if (isClosedConversationError(e)) {
        setStatus('CLOSED');
        toast.error('এই চ্যাটটি বন্ধ হয়ে গেছে। নতুন চ্যাট শুরু করুন।');
      } else {
        toast.error(e.message || 'টিকেট তৈরি শুরু করা যায়নি।');
      }
    }
  }

  async function confirmTicket(messageId) {
    if (!session) return;
    if (messageId != null) markConfirmAnswered(messageId);
    try {
      const data = await publicApi.chat.confirmTicket(session.conversationId, session.visitorToken);
      mergeMessages(data.messages);
      setStatus(data.status);
    } catch (e) {
      if (isClosedConversationError(e)) {
        setStatus('CLOSED');
        toast.error('এই চ্যাটটি বন্ধ হয়ে গেছে। নতুন চ্যাট শুরু করুন।');
      } else {
        toast.error(e.message || 'টিকেট তৈরি করা যায়নি।');
      }
    }
  }

  async function cancelTicket(messageId) {
    if (!session) return;
    if (messageId != null) markConfirmAnswered(messageId);
    try {
      const data = await publicApi.chat.cancelTicket(session.conversationId, session.visitorToken);
      mergeMessages(data.messages);
      setStatus(data.status);
    } catch (e) {
      if (isClosedConversationError(e)) {
        setStatus('CLOSED');
        toast.error('এই চ্যাটটি বন্ধ হয়ে গেছে। নতুন চ্যাট শুরু করুন।');
      } else {
        toast.error(e.message || 'বাতিল করা যায়নি।');
      }
    }
  }

  function markConfirmAnswered(messageId) {
    setAnsweredConfirmIds((prev) => new Set(prev).add(messageId));
  }

  async function confirmYes(messageId) {
    markConfirmAnswered(messageId);
    await requestAgent();
  }

  async function confirmNo(messageId) {
    markConfirmAnswered(messageId);
    if (!session) return;
    try {
      const data = await publicApi.chat.declineAgent(session.conversationId, session.visitorToken);
      mergeMessages(data.messages);
      setStatus(data.status);
    } catch (e) {
      toast.error(e.message || 'কিছু একটা সমস্যা হয়েছে।');
    }
  }

  async function agentBusyYes(messageId) {
    markConfirmAnswered(messageId);
    await transferToBot();
  }

  function agentBusyNo(messageId) {
    markConfirmAnswered(messageId);
  }

  async function idleStillHere(messageId) {
    markConfirmAnswered(messageId);
    await sendText('হ্যাঁ, আমার আরও প্রশ্ন আছে।');
  }

  async function idleClose(messageId) {
    markConfirmAnswered(messageId);
    if (!session) return;
    try {
      const data = await publicApi.chat.close(session.conversationId, session.visitorToken);
      mergeMessages(data.messages);
      setStatus(data.status);
    } catch (e) {
      toast.error(e.message || 'কিছু একটা সমস্যা হয়েছে।');
    }
  }

  function newChat() {
    clearStoredSession();
    setSession(null);
    setMessages([]);
    setStatus('BOT');
    setAssignedAdminName('');
    setRating(null);
    setRatingValue(0);
    setRatingComment('');
    setAnsweredConfirmIds(new Set());
    setUnreadCount(0);
    lastMessageIdRef.current = 0;
  }

  async function submitRating() {
    if (!session || !ratingValue) return;
    setRatingSubmitting(true);
    try {
      const data = await publicApi.chat.rate(session.conversationId, session.visitorToken, ratingValue, ratingComment.trim());
      setRating(data.rating ?? ratingValue);
      mergeMessages(data.messages);
      toast.success('আপনার রেটিং জমা হয়েছে। ধন্যবাদ!');
    } catch (e) {
      toast.error(e.message || 'রেটিং জমা দেওয়া যায়নি।');
    } finally {
      setRatingSubmitting(false);
    }
  }

  return {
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
  };
}
