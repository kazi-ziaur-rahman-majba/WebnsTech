// Lightweight, dependency-free renderer for the light markdown the bot's answers use
// (headings, **bold**, bullet/numbered lists, paragraphs). Deliberately does not touch raw HTML —
// it only ever builds React elements from a small whitelisted set of patterns, so there's no
// injection risk even though the source text comes from an LLM.

function parseInline(text, keyPrefix) {
  const parts = [];
  const regex = /\*\*(.+?)\*\*/g;
  let lastIndex = 0;
  let match;
  let i = 0;
  while ((match = regex.exec(text)) !== null) {
    if (match.index > lastIndex) parts.push(text.slice(lastIndex, match.index));
    parts.push(<strong key={`${keyPrefix}-b${i++}`}>{match[1]}</strong>);
    lastIndex = regex.lastIndex;
  }
  if (lastIndex < text.length) parts.push(text.slice(lastIndex));
  return parts.length ? parts : [text];
}

function matchHeading(line) {
  const hash = /^(#{1,4})\s+(.*)$/.exec(line);
  if (hash) return hash[2];
  const boldOnly = /^\*\*(.+?)\*\*:?$/.exec(line);
  if (boldOnly) return boldOnly[1];
  return null;
}

function matchListItem(line) {
  const bullet = /^[-*]\s+(.*)$/.exec(line);
  if (bullet) return { ordered: false, text: bullet[1] };
  const numbered = /^[0-9০-৯]+[.)]\s+(.*)$/.exec(line);
  if (numbered) return { ordered: true, text: numbered[1] };
  return null;
}

function parseBlocks(text) {
  const lines = String(text).split('\n');
  const blocks = [];
  let currentList = null;
  let currentParagraph = [];

  const flushParagraph = () => {
    if (currentParagraph.length) {
      blocks.push({ type: 'p', lines: currentParagraph });
      currentParagraph = [];
    }
  };
  const flushList = () => {
    if (currentList) {
      blocks.push(currentList);
      currentList = null;
    }
  };

  for (const raw of lines) {
    const line = raw.trim();
    if (!line) {
      flushParagraph();
      flushList();
      continue;
    }

    const heading = matchHeading(line);
    if (heading) {
      flushParagraph();
      flushList();
      blocks.push({ type: 'heading', text: heading });
      continue;
    }

    const item = matchListItem(line);
    if (item) {
      flushParagraph();
      if (!currentList || currentList.ordered !== item.ordered) {
        flushList();
        currentList = { type: 'list', ordered: item.ordered, items: [] };
      }
      currentList.items.push(item.text);
      continue;
    }

    flushList();
    currentParagraph.push(line);
  }
  flushParagraph();
  flushList();
  return blocks;
}

export default function ChatMarkdown({ text }) {
  if (!text) return null;
  const blocks = parseBlocks(text);

  return (
    <div className="chat-markdown">
      {blocks.map((block, idx) => {
        if (block.type === 'heading') {
          return <p key={idx} className="chat-md-heading">{parseInline(block.text, `h${idx}`)}</p>;
        }
        if (block.type === 'list') {
          const ListTag = block.ordered ? 'ol' : 'ul';
          return (
            <ListTag key={idx} className="chat-md-list">
              {block.items.map((item, i2) => (
                <li key={i2}>{parseInline(item, `l${idx}-${i2}`)}</li>
              ))}
            </ListTag>
          );
        }
        return (
          <p key={idx} className="chat-md-p">
            {block.lines.map((line, i2) => (
              <span key={i2}>
                {parseInline(line, `p${idx}-${i2}`)}
                {i2 < block.lines.length - 1 ? <br /> : null}
              </span>
            ))}
          </p>
        );
      })}
    </div>
  );
}
