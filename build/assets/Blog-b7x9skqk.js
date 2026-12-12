import{r as c,S as h,j as t,n as v,J as N,L as i,e as B}from"./inertia-PKy9tsSI.js";function C({blogs:r=[],categories:x=[]}){const[l,n]=c.useState("all"),[s,f]=c.useState(""),d=c.useMemo(()=>r.filter(e=>{var b,g,p;const a=l==="all"||((b=e.category)==null?void 0:b.slug)===l,o=s.trim().toLowerCase(),j=!o||((g=e.title)==null?void 0:g.toLowerCase().includes(o))||((p=e.short_description)==null?void 0:p.toLowerCase().includes(o));return a&&j}),[r,l,s]),m=(e,a)=>{if(!e)return"";const o=e.replace(/<[^>]+>/g,"");return o.length>=a?`${o.slice(0,a)}...`:o},u=e=>{if(!e)return"";const a=new Date(e);return Number.isNaN(a.getTime())?"":a.toLocaleDateString("en-US",{month:"short",day:"2-digit",year:"numeric"})},w=e=>e?e.startsWith("http")?e:`/${e.replace(/^\/+/,"")}`:"/assets/cashboi%20web%20blog-03.svg",y=r.length?{"@context":"https://schema.org","@type":"Blog",name:"CashBoi Blog",url:`${h}/cashBoi/blog`,blogPost:r.slice(0,20).map(e=>({"@type":"BlogPosting",headline:e.title,url:`${h}/cashBoi/blog/${e.slug}`,datePublished:e.published_at||e.created_at}))}:null;return t.jsxs(t.Fragment,{children:[t.jsx(v,{title:"Blog | CashBoi",description:"CashBoi Blog - Tips, guides, and updates for personal and business accounting.",keywords:["CashBoi","Blog","Accounting"],path:"/cashBoi/blog"}),t.jsx(N,{id:"cashboi-blog-list",data:y}),t.jsx("style",{children:`
        .cb-blog-hero-banner {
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
        .cb-blog-hero-banner nav {
          background: transparent !important;
          border: none !important;
          box-shadow: none !important;
        }
        .cb-blog-hero-title {
          color: #111827;
          font-size: 28px;
          font-weight: 700;
          margin: 0 0 8px 0;
        }
        .cb-blog-section {
          background-color: #f5f6f8;
          min-height: 60vh;
          width: 100vw;
          margin-left: calc(50% - 50vw);
          padding: 48px 0;
        }
        .cb-blog-container {
          width: 100%;
          max-width: 1200px;
          margin: 0 auto;
          padding: 0 20px;
        }
        .cb-blog-toolbar {
          display: flex;
          flex-wrap: nowrap;
          align-items: center;
          justify-content: space-between;
          gap: 12px;
          margin-bottom: 24px;
        }
        .cb-blog-cats {
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 8px;
          flex: 1;
          min-width: 0;
        }
        .cb-blog-cat-btn {
          border: none;
          border-radius: 999px;
          padding: 8px 14px;
          font-size: 13.5px;
          font-weight: 600;
          cursor: pointer;
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
          transition: all 0.2s ease;
          background-color: #ffffff;
          color: #374151;
          line-height: 1.25;
          white-space: nowrap;
        }
        .cb-blog-cat-btn:hover {
          background-color: #e0f2fe;
          color: #0284c7;
        }
        .cb-blog-cat-btn.active {
          background-color: #0284c7;
          color: #ffffff;
        }
        .cb-blog-search {
          width: 240px;
          flex-shrink: 0;
          border: 1.5px solid #0284c7;
          border-radius: 999px;
          padding: 8px 16px;
          font-size: 14px;
          color: #111827;
          background-color: #ffffff;
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
          outline: none;
          transition: border-color 0.2s ease;
        }
        .cb-blog-search:focus {
          border-color: #0284c7;
        }
        @media (max-width: 991.98px) {
          .cb-blog-toolbar {
            flex-wrap: wrap;
          }
          .cb-blog-search {
            width: 100%;
          }
        }
        .cb-blog-search::placeholder {
          color: #9ca3af;
        }
        .cb-blog-grid {
          display: grid;
          grid-template-columns: repeat(3, minmax(0, 1fr));
          gap: 24px;
        }
        @media (max-width: 991.98px) {
          .cb-blog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
          }
        }
        @media (max-width: 639.98px) {
          .cb-blog-grid {
            grid-template-columns: 1fr;
          }
          .cb-blog-hero-title {
            font-size: 20px;
          }
          .cb-blog-hero-banner {
            height: 140px;
            padding: 32px 0;
          }
          .cb-blog-section {
            padding: 32px 0;
          }
        }
        .cb-blog-card {
          background: #ffffff;
          border-radius: 6px;
          overflow: hidden;
          box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
          display: flex;
          flex-direction: column;
          transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .cb-blog-card:hover {
          transform: translateY(-3px);
          box-shadow: 0 8px 20px rgba(0, 0, 0, 0.09);
        }
        .cb-blog-card-img {
          display: block;
          height: 215px;
          overflow: hidden;
          background-color: #e5e7eb;
        }
        .cb-blog-card-img img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
        }
        .cb-blog-card-body {
          padding: 16px;
          display: flex;
          flex-direction: column;
          flex: 1;
        }
        .cb-blog-meta {
          font-size: 12px;
          margin-bottom: 6px;
          display: flex;
          flex-wrap: wrap;
          align-items: center;
          gap: 6px;
        }
        .cb-blog-date {
          color: #0284c7;
          font-weight: 600;
        }
        .cb-blog-author {
          color: #6b7280;
        }
        .cb-blog-title {
          font-size: 17px;
          font-weight: 700;
          line-height: 1.35;
          color: #111827;
          margin: 0 0 8px 0;
        }
        .cb-blog-title a {
          color: #111827;
          text-decoration: none;
        }
        .cb-blog-title a:hover {
          color: #0284c7;
        }
        .cb-blog-excerpt {
          font-size: 13.5px;
          line-height: 1.5;
          color: #6b7280;
          margin: 0 0 14px 0;
          flex: 1;
        }
        .cb-blog-readmore {
          font-size: 12px;
          font-weight: 700;
          text-transform: uppercase;
          letter-spacing: 0.04em;
          color: #0284c7;
          text-decoration: none;
          display: inline-flex;
          align-items: center;
          gap: 4px;
        }
        .cb-blog-empty {
          background: #ffffff;
          border-radius: 6px;
          padding: 40px 24px;
          text-align: center;
          color: #6b7280;
          box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        }
      `}),t.jsx("section",{className:"cb-blog-hero-banner",children:t.jsxs("div",{className:"cb-blog-container",style:{textAlign:"center",position:"relative",zIndex:2},children:[t.jsx("h1",{className:"cb-blog-hero-title",children:"Our Blog"}),t.jsx("nav",{"aria-label":"breadcrumb",children:t.jsxs("div",{style:{display:"flex",justifyContent:"center",alignItems:"center",gap:"8px",fontSize:"14px",fontWeight:500},children:[t.jsx(i,{href:"/cashBoi/home",style:{color:"rgba(255, 255, 255, 0.92)",textDecoration:"none"},children:"Home"}),t.jsx("span",{style:{color:"rgba(255, 255, 255, 0.85)",fontSize:"13px"},children:"::"}),t.jsx("span",{style:{color:"#ffffff",fontWeight:700},children:"Blog"})]})})]})}),t.jsx("section",{className:"cb-blog-section",children:t.jsx("div",{className:"cb-blog-container",children:r.length===0?t.jsxs("div",{className:"cb-blog-empty",children:[t.jsx("p",{style:{fontSize:"20px",fontWeight:600,color:"#111827",marginBottom:"6px"},children:"No Blogs are Available Right Now"}),t.jsx("p",{style:{margin:0},children:"Currently no Blogs are available."})]}):t.jsxs(t.Fragment,{children:[t.jsxs("div",{className:"cb-blog-toolbar",children:[t.jsxs("div",{className:"cb-blog-cats",children:[t.jsx("button",{type:"button",onClick:()=>n("all"),className:`cb-blog-cat-btn ${l==="all"?"active":""}`,children:"All"}),x.map(e=>t.jsx("button",{type:"button",onClick:()=>n(e.slug),className:`cb-blog-cat-btn ${l===e.slug?"active":""}`,children:e.name},e.id))]}),t.jsx("input",{type:"text",className:"cb-blog-search",placeholder:"Search blogs...",value:s,onChange:e=>f(e.target.value)})]}),d.length===0?t.jsx("div",{className:"cb-blog-empty",children:"No matching blogs found."}):t.jsx("div",{className:"cb-blog-grid",children:d.map(e=>{var a;return t.jsxs("article",{className:"cb-blog-card",children:[t.jsx(i,{href:`/cashBoi/blog/${e.slug}`,className:"cb-blog-card-img",children:t.jsx("img",{src:w(e.image),alt:e.alt||e.title})}),t.jsxs("div",{className:"cb-blog-card-body",children:[t.jsxs("div",{className:"cb-blog-meta",children:[(e.published_at||e.created_at)&&t.jsx("span",{className:"cb-blog-date",children:u(e.published_at||e.created_at)}),(e.published_at||e.created_at)&&t.jsx("span",{style:{color:"#9ca3af"},children:"•"}),t.jsxs("span",{className:"cb-blog-author",children:["By ",e.author||"CashBoi Team"]})]}),t.jsx("h2",{className:"cb-blog-title",children:t.jsx(i,{href:`/cashBoi/blog/${e.slug}`,children:((a=e.title)==null?void 0:a.length)>=85?`${e.title.slice(0,82)}...`:e.title})}),t.jsx("p",{className:"cb-blog-excerpt",children:m(e.short_description||e.description,115)}),t.jsx("div",{children:t.jsxs(i,{href:`/cashBoi/blog/${e.slug}`,className:"cb-blog-readmore",style:{display:"inline-flex",alignItems:"center",gap:"6px"},children:["Read More ",t.jsx(B,{size:12,"aria-hidden":"true"})]})})]})]},e.id)})})]})})})]})}export{C as default};
