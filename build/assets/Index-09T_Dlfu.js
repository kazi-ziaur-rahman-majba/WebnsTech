import{r as n,j as t,F as j,L as N}from"./inertia-NROIThGs.js";function v({blogs:c=[],categories:d=[]}){const[s,h]=n.useState("all"),[o,p]=n.useState(""),i=n.useMemo(()=>c.filter(e=>e.status==="Publish"&&e.category&&e.category.status==="active").sort((e,r)=>new Date(r.created_at)-new Date(e.created_at)),[c]),m=n.useMemo(()=>i.filter(e=>{var x,f,g;const r=s==="all"||((x=e.category)==null?void 0:x.category_slug)===s,a=o.trim().toLowerCase(),l=!a||((f=e.title)==null?void 0:f.toLowerCase().includes(a))||((g=e.short_description)==null?void 0:g.toLowerCase().includes(a));return r&&l}),[i,s,o]),u=n.useMemo(()=>d.filter(e=>e.status==="active"),[d]),b=(e,r)=>{if(!e)return"";const a=e.replace(/<[^>]+>/g,"");return a.length>=r?`${a.slice(0,r)}...`:a},y=e=>{if(!e)return"";const r=new Date(e);return Number.isNaN(r.getTime())?"":r.toLocaleDateString("en-US",{month:"short",day:"2-digit",year:"numeric"})};return t.jsxs(j,{title:"Blog | WEBNS Technology Ltd.",children:[t.jsx("style",{children:`
                .blog-hero-banner {
                    background-image: url('/assets/pageBanner.png');
                    background-size: cover;
                    background-position: center;
                    height: 250px;
                    display: flex;
                    align-items: center;
                    position: relative;
                    overflow: hidden;
                }
                .blog-hero-title {
                    color: #111827;
                    font-size: 28px;
                    font-weight: 700;
                }
                .blog-hero-banner .breadcrumb {
                    font-size: 14px;
                    font-weight: 500;
                    background: transparent !important;
                    padding: 0;
                }
                .blog-hero-banner .breadcrumb-item a {
                    color: rgba(255, 255, 255, 0.92) !important;
                    text-decoration: none;
                    transition: color 0.2s ease;
                }
                .blog-hero-banner .breadcrumb-item a:hover {
                    color: #ffffff !important;
                    text-decoration: underline;
                }
                .blog-hero-banner .breadcrumb-item.active {
                    color: #ffffff !important;
                    font-weight: 700;
                }
                .blog-hero-banner .breadcrumb-item + .breadcrumb-item::before {
                    color: rgba(255, 255, 255, 0.85);
                    content: "::";
                    font-size: 13px;
                    padding-right: 8px;
                }
                @media (max-width: 767.98px) {
                    .blog-hero-title {
                        font-size: 20px;
                    }
                    .blog-hero-banner {
                        padding: 32px 0;
                        min-height: 110px;
                    }
                }
            `}),t.jsx("section",{className:"blog-hero-banner",children:t.jsxs("div",{className:"container text-center position-relative",style:{zIndex:2},children:[t.jsx("h1",{className:"blog-hero-title mb-2",children:"Our Blog"}),t.jsx("nav",{"aria-label":"breadcrumb",style:{background:"transparent",border:"none"},children:t.jsxs("div",{className:"d-flex justify-content-center align-items-center gap-2",style:{fontSize:"14px",fontWeight:500},children:[t.jsx(N,{href:"/",style:{color:"rgba(255, 255, 255, 0.92)",textDecoration:"none"},children:"Home"}),t.jsx("span",{style:{color:"rgba(255, 255, 255, 0.85)",fontSize:"13px"},children:"::"}),t.jsx("span",{style:{color:"#ffffff",fontWeight:700},children:"Blog"})]})})]})}),t.jsx("section",{className:"py-5",style:{backgroundColor:"#f5f6f8",minHeight:"60vh"},children:t.jsx("div",{className:"container",children:i.length===0?t.jsx("div",{className:"row",children:t.jsx("div",{className:"col-md-10 mx-auto",children:t.jsxs("div",{className:"card shadow-sm border-0 p-4 text-center",children:[t.jsx("p",{className:"fs-3 black-text mb-2",children:"No Blogs are Available Right Now"}),t.jsx("p",{className:"text-color mb-0",children:"Currently no Blogs are available."})]})})}):t.jsxs(t.Fragment,{children:[t.jsxs("div",{className:"d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4",children:[t.jsxs("div",{className:"d-flex flex-wrap align-items-center gap-2",children:[t.jsx("button",{type:"button",onClick:()=>h("all"),className:"btn btn-sm rounded-pill px-3 py-2 fw-semibold border-0",style:{backgroundColor:s==="all"?"#ea580c":"#ffffff",color:s==="all"?"#ffffff":"#374151",boxShadow:"0 1px 3px rgba(0,0,0,0.08)",transition:"all 0.2s ease"},children:"All"}),u.map(e=>{const r=s===e.category_slug;return t.jsx("button",{type:"button",onClick:()=>h(e.category_slug),className:"btn btn-sm rounded-pill px-3 py-2 fw-semibold border-0",style:{backgroundColor:r?"#ea580c":"#ffffff",color:r?"#ffffff":"#374151",boxShadow:"0 1px 3px rgba(0,0,0,0.08)",transition:"all 0.2s ease"},children:e.name||e.category_name},e.id)})]}),t.jsx("div",{style:{minWidth:"240px",maxWidth:"320px",width:"100%"},children:t.jsx("input",{type:"text",className:"form-control border-0 shadow-sm",placeholder:"Search blogs...",value:o,onChange:e=>p(e.target.value),style:{borderRadius:"999px",padding:"8px 16px",fontSize:"14px"}})})]}),m.length===0?t.jsx("div",{className:"card shadow-sm border-0 p-5 text-center bg-white",children:t.jsx("p",{className:"mb-0 text-color",children:"No matching blogs found."})}):t.jsx("div",{className:"row g-4",id:"blogs",children:m.map(e=>{var r,a,l;return t.jsx("div",{className:"col-lg-4 col-md-6 d-flex",children:t.jsxs("article",{className:"card border-0 shadow-sm w-100 d-flex flex-column overflow-hidden bg-white",style:{borderRadius:"6px",transition:"transform 0.2s ease, box-shadow 0.2s ease"},children:[t.jsx("a",{href:`/blog/${e.slug}`,className:"d-block overflow-hidden",style:{height:"215px"},children:t.jsx("img",{className:"w-100 h-100 object-fit-cover",src:(r=e.image)!=null&&r.startsWith("http")?e.image:`/${(a=e.image)==null?void 0:a.replace(/^\/+/,"")}`,alt:e.alt||e.title})}),t.jsxs("div",{className:"card-body p-3 d-flex flex-column flex-grow-1",children:[t.jsxs("div",{className:"mb-1 d-flex flex-wrap align-items-center gap-1",style:{fontSize:"12px"},children:[e.created_at&&t.jsx("span",{className:"fw-semibold",style:{color:"#ea580c"},children:y(e.created_at)}),e.created_at&&t.jsx("span",{className:"text-muted",children:"•"}),t.jsxs("span",{className:"text-muted",children:["By ",e.author||"WEBNS Technology Ltd."]})]}),t.jsx("h2",{className:"fw-bold mb-2",style:{fontSize:"17px",lineHeight:"1.35",color:"#111827"},children:t.jsx("a",{className:"text-decoration-none",style:{color:"#111827"},href:`/blog/${e.slug}`,children:((l=e.title)==null?void 0:l.length)>=85?`${e.title.slice(0,82)}...`:e.title})}),t.jsx("p",{className:"mb-3 flex-grow-1",style:{fontSize:"13.5px",lineHeight:"1.5",color:"#6b7280"},children:b(e.short_description,115)}),t.jsx("div",{className:"mt-auto",children:t.jsxs("a",{href:`/blog/${e.slug}`,className:"text-decoration-none fw-bold text-uppercase d-inline-flex align-items-center gap-1",style:{fontSize:"12px",letterSpacing:"0.04em",color:"#ea580c"},children:["Read More ",t.jsx("span",{"aria-hidden":"true",children:"→"})]})})]})]})},e.id)})})]})})})]})}export{v as default};
