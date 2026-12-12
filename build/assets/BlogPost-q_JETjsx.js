import{m as s,r as L,j as e,S as f,n as C,J as B,L as r,o as g,p as u,q as y,P as $,s as M,t as D,D as S}from"./inertia-PKy9tsSI.js";import{C as A}from"./clock--GghoRcx.js";const k={name:"calendar-days",size:24,node:[["path",{d:"M8 2v3",key:"1ioesn"}],["path",{d:"M16 2v3",key:"otl347"}],["rect",{x:"3",y:"3",width:"18",height:"18",rx:"2",key:"h1oib"}],["path",{d:"M3 9h18",key:"1pudct"}],["path",{d:"M8 13h.01",key:"1sbv64"}],["path",{d:"M12 13h.01",key:"y0uutt"}],["path",{d:"M16 13h.01",key:"wip0gl"}],["path",{d:"M8 17h.01",key:"p3bg7i"}],["path",{d:"M12 17h.01",key:"p32p05"}],["path",{d:"M16 17h.01",key:"ql8jdd"}]]};k.node;const I=s(k),w={name:"folder-open",size:24,node:[["path",{d:"m6 14 1.5-2.9A2 2 0 0 1 9.24 10H20a2 2 0 0 1 1.94 2.5l-1.54 6a2 2 0 0 1-1.95 1.5H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H18a2 2 0 0 1 2 2v2",key:"usdka0"}]]};w.node;const R=s(w),v={name:"link-horizontal",size:24,node:[["path",{d:"M9 17H7A5 5 0 0 1 7 7h2",key:"8i5ue5"}],["path",{d:"M15 7h2a5 5 0 1 1 0 10h-2",key:"1b9ql8"}],["line",{x1:"8",x2:"16",y1:"12",y2:"12",key:"1jonct"}]],aliases:["link-2"]};v.node;const j=s(v),_={name:"user",size:24,node:[["path",{d:"M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2",key:"975kel"}],["circle",{cx:"12",cy:"7",r:"4",key:"17ys0d"}]]};_.node;const W=s(_);function P({blog:a,relatedBlogs:c=[]}){var x,m;const[N,l]=L.useState(!1);if(!a)return e.jsx("section",{style:{backgroundColor:"#f5f6f8",padding:"64px 16px",textAlign:"center"},children:e.jsx("div",{style:{maxWidth:"600px",margin:"0 auto",background:"#fff",padding:"32px",borderRadius:"8px"},children:"Blog post not found."})});const n=`${f}/cashBoi/blog/${a.slug}`,o=t=>t?t.startsWith("http")?t:`/${t.replace(/^\/+/,"")}`:S,d=o(a.image),i=encodeURIComponent(n),p=t=>{if(!t)return"";const b=new Date(t);return Number.isNaN(b.getTime())?"":b.toLocaleDateString("en-US",{day:"2-digit",month:"long",year:"numeric"})},z={"@context":"https://schema.org","@type":"BlogPosting",headline:a.title,description:a.meta_description||a.short_description||"",datePublished:a.published_at||a.created_at,image:d,mainEntityOfPage:n,author:{"@type":"Person",name:a.author||"CashBoi Team"},publisher:{"@id":`${f}/#organization`}};async function h(){try{await navigator.clipboard.writeText(n),l(!0),setTimeout(()=>l(!1),1800)}catch{}}return e.jsxs(e.Fragment,{children:[e.jsx(C,{title:a.meta_title||`${a.title} | CashBoi Blog`,description:a.meta_description||a.short_description||"",path:`/cashBoi/blog/${a.slug}`,type:"article",image:d,keywords:[(x=a.category)==null?void 0:x.name].filter(Boolean)}),e.jsx(B,{id:"article",data:z}),e.jsx("style",{children:`
        .cb-detail-hero-banner {
          background-image: url('/assets/cashboi%20web%20blog-03.svg');
          background-size: cover;
          background-position: center;
          height: 250px;
          width: 100vw;
          margin-left: calc(50% - 50vw);
          display: flex;
          align-items: center;
          position: relative;
          overflow: hidden;
        }
        .cb-detail-hero-banner nav {
          background: transparent !important;
          border: none !important;
          box-shadow: none !important;
        }
        .cb-detail-hero-title {
          color: #111827;
          font-size: 26px;
          font-weight: 700;
          margin: 0 0 8px 0;
          line-height: 1.3;
        }
        .cb-detail-section {
          background-color: #f5f6f8;
          width: 100vw;
          margin-left: calc(50% - 50vw);
          padding: 48px 0;
        }
        .cb-detail-container {
          width: 100%;
          max-width: 1200px;
          margin: 0 auto;
          padding: 0 20px;
        }
        .cb-detail-grid {
          display: grid;
          grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
          gap: 24px;
          align-items: start;
        }
        @media (max-width: 991.98px) {
          .cb-detail-grid {
            grid-template-columns: 1fr;
          }
        }
        @media (max-width: 639.98px) {
          .cb-detail-hero-title {
            font-size: 20px;
          }
          .cb-detail-hero-banner {
            height: 160px;
            padding: 24px 0;
          }
          .cb-detail-section {
            padding: 32px 0;
          }
        }
        .cb-detail-card {
          background: #ffffff;
          border-radius: 8px;
          padding: 28px;
          box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .cb-detail-featured-img {
          width: 100%;
          max-height: 420px;
          object-fit: cover;
          border-radius: 6px;
          margin-bottom: 20px;
          display: block;
        }
        .cb-detail-meta-row {
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          justify-content: space-between;
          gap: 12px;
          margin-bottom: 16px;
          padding-bottom: 14px;
          border-bottom: 1px solid #f1f5f9;
        }
        .cb-detail-meta-items {
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 16px;
          font-size: 13.5px;
          color: #4b5563;
        }
        .cb-detail-meta-item {
          display: inline-flex;
          align-items: center;
          gap: 6px;
        }
        .cb-detail-social {
          display: flex;
          align-items: center;
          gap: 10px;
        }
        .cb-detail-social a,
        .cb-detail-social button {
          color: #4b5563;
          font-size: 17px;
          background: transparent;
          border: none;
          cursor: pointer;
          padding: 4px;
          display: inline-flex;
          align-items: center;
          transition: color 0.2s ease;
        }
        .cb-detail-social a:hover,
        .cb-detail-social button:hover {
          color: #0284c7;
        }
        .cb-detail-main-title {
          font-size: 26px;
          font-weight: 700;
          color: #111827;
          line-height: 1.35;
          margin: 0 0 20px 0;
        }
        .cb-detail-body {
          font-size: 16px;
          line-height: 1.8;
          color: #374151;
        }
        .cb-detail-body p {
          margin-bottom: 16px;
        }
        .cb-detail-share-footer {
          margin-top: 32px;
          padding-top: 20px;
          border-top: 1px solid #e5e7eb;
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 14px;
          margin-bottom: 24px;
        }
        .cb-sidebar-card {
          background: #ffffff;
          border-radius: 8px;
          padding: 22px;
          box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
          margin-bottom: 20px;
        }
        .cb-sidebar-title {
          font-size: 18px;
          font-weight: 700;
          color: #111827;
          margin: 0 0 16px 0;
          padding-bottom: 10px;
          border-bottom: 2px solid #0284c7;
          display: inline-block;
        }
        .cb-recent-item {
          display: flex;
          gap: 12px;
          align-items: center;
          text-decoration: none;
          padding: 10px 0;
          border-bottom: 1px solid #f1f5f9;
        }
        .cb-recent-item:last-child {
          border-bottom: none;
          padding-bottom: 0;
        }
        .cb-recent-thumb {
          width: 72px;
          height: 54px;
          border-radius: 4px;
          object-fit: cover;
          flex-shrink: 0;
          background: #e5e7eb;
        }
        .cb-recent-title {
          font-size: 14px;
          font-weight: 600;
          color: #111827;
          line-height: 1.35;
          margin-bottom: 4px;
        }
        .cb-recent-item:hover .cb-recent-title {
          color: #0284c7;
        }
        .cb-recent-date {
          font-size: 12px;
          color: #0284c7;
          font-weight: 500;
        }
        .ws-article-cta .ws-play,
        .ws-article-cta .ws-play small,
        .ws-article-cta .ws-play b {
          color: #ffffff !important;
        }
      `}),e.jsx("section",{className:"cb-detail-hero-banner",children:e.jsxs("div",{className:"cb-detail-container",style:{textAlign:"center",position:"relative",zIndex:2},children:[e.jsx("h1",{className:"cb-detail-hero-title",children:a.title}),e.jsx("nav",{"aria-label":"breadcrumb",children:e.jsxs("div",{style:{display:"flex",justifyContent:"center",alignItems:"center",gap:"8px",fontSize:"14px",fontWeight:500,flexWrap:"wrap"},children:[e.jsx(r,{href:"/cashBoi/home",style:{color:"rgba(255, 255, 255, 0.92)",textDecoration:"none"},children:"Home"}),e.jsx("span",{style:{color:"rgba(255, 255, 255, 0.85)",fontSize:"13px"},children:"::"}),e.jsx(r,{href:"/cashBoi/blog",style:{color:"rgba(255, 255, 255, 0.92)",textDecoration:"none"},children:"Blog"}),e.jsx("span",{style:{color:"rgba(255, 255, 255, 0.85)",fontSize:"13px"},children:"::"}),e.jsx("span",{style:{color:"#ffffff",fontWeight:700},children:a.title})]})})]})}),e.jsx("section",{className:"cb-detail-section",children:e.jsx("div",{className:"cb-detail-container",children:e.jsxs("div",{className:"cb-detail-grid",children:[e.jsxs("article",{className:"cb-detail-card",children:[a.image&&e.jsx("img",{src:o(a.image),alt:a.alt||a.title,className:"cb-detail-featured-img"}),e.jsxs("div",{className:"cb-detail-meta-row",children:[e.jsxs("div",{className:"cb-detail-meta-items",children:[((m=a.category)==null?void 0:m.name)&&e.jsxs("span",{className:"cb-detail-meta-item",children:[e.jsx(R,{size:15,color:"#0284c7"}),a.category.name]}),(a.published_at||a.created_at)&&e.jsxs("span",{className:"cb-detail-meta-item",children:[e.jsx(I,{size:15,color:"#0284c7"}),p(a.published_at||a.created_at)]}),e.jsxs("span",{className:"cb-detail-meta-item",children:[e.jsx(W,{size:15,color:"#0284c7"}),a.author||"CashBoi Team"]}),a.reading_minutes?e.jsxs("span",{className:"cb-detail-meta-item",children:[e.jsx(A,{size:15,color:"#0284c7"}),a.reading_minutes," min read"]}):null]}),e.jsxs("div",{className:"cb-detail-social",children:[e.jsx("a",{href:`https://www.facebook.com/sharer/sharer.php?u=${i}`,target:"_blank",rel:"noopener noreferrer","aria-label":"Facebook",children:e.jsx(g,{})}),e.jsx("a",{href:`https://wa.me/?text=${i}`,target:"_blank",rel:"noopener noreferrer","aria-label":"WhatsApp",children:e.jsx(u,{})}),e.jsx("a",{href:`https://www.linkedin.com/sharing/share-offsite/?url=${i}`,target:"_blank",rel:"noopener noreferrer","aria-label":"LinkedIn",children:e.jsx(y,{})}),e.jsx("button",{type:"button",onClick:h,"aria-label":"Copy link",title:"Copy URL",children:e.jsx(j,{size:17})})]})]}),e.jsx("h1",{className:"cb-detail-main-title",children:a.title}),e.jsx("div",{className:"cb-detail-body",dangerouslySetInnerHTML:{__html:a.description||a.short_description||"<p>No content available.</p>"}}),e.jsxs("div",{className:"cb-detail-share-footer",children:[e.jsx("span",{style:{fontWeight:700,color:"#111827",fontSize:"17px"},children:"Share:"}),e.jsxs("div",{className:"cb-detail-social",children:[e.jsx("a",{href:`https://www.facebook.com/sharer/sharer.php?u=${i}`,target:"_blank",rel:"noopener noreferrer","aria-label":"Facebook",children:e.jsx(g,{})}),e.jsx("a",{href:`https://wa.me/?text=${i}`,target:"_blank",rel:"noopener noreferrer","aria-label":"WhatsApp",children:e.jsx(u,{})}),e.jsx("a",{href:`https://www.linkedin.com/sharing/share-offsite/?url=${i}`,target:"_blank",rel:"noopener noreferrer","aria-label":"LinkedIn",children:e.jsx(y,{})}),e.jsx("button",{type:"button",onClick:h,"aria-label":"Copy link",title:"Copy URL",children:e.jsx(j,{size:17})}),N&&e.jsx("small",{style:{color:"#16a34a",fontWeight:600},children:"URL Copied!"})]})]}),e.jsxs("div",{className:"ws-article-cta",children:[e.jsxs("div",{children:[e.jsx("b",{children:"ক্যাশবই দিয়ে আপনার হিসাব আজই গুছিয়ে নিন"}),e.jsx("span",{children:"ব্যবসা ও ব্যক্তিগত হিসাব — এক অ্যাপে, সম্পূর্ণ ফ্রি।"})]}),e.jsx($,{url:M})]})]}),e.jsxs("aside",{children:[e.jsxs("div",{className:"cb-sidebar-card",children:[e.jsx("h3",{className:"cb-sidebar-title",children:"Recent Posts"}),c.length===0?e.jsx("p",{style:{color:"#6b7280",fontSize:"14px",margin:0},children:"No other posts available."}):e.jsx("div",{children:c.map(t=>e.jsxs(r,{href:`/cashBoi/blog/${t.slug}`,className:"cb-recent-item",children:[e.jsx("img",{src:t.image?o(t.image):"/assets/cashboi%20web%20blog-01.svg",alt:t.alt||t.title,className:"cb-recent-thumb"}),e.jsxs("div",{children:[e.jsx("div",{className:"cb-recent-title",children:t.title}),e.jsx("div",{className:"cb-recent-date",children:p(t.published_at||t.created_at)})]})]},t.id))})]}),e.jsxs(r,{href:"/cashBoi/blog",style:{display:"flex",alignItems:"center",justifyContent:"center",gap:"8px",background:"#0284c7",color:"#ffffff",padding:"12px 20px",borderRadius:"6px",fontWeight:600,textDecoration:"none"},children:[e.jsx(D,{size:14})," Back to All Blogs"]})]})]})})})]})}export{P as default};
