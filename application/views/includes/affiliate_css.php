<style>
:root{
      --bg:#0b0b0f;--panel:#11121a;--card:#151624;--text:#f7f7fb;--muted:#a6a6b3;--line:#23243a;--gold:#d4af37;--accent:#53d1ff;--danger:#ff6b6b;
      --radius:14px
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:var(--bg);color:var(--text)}
    a{color:inherit;text-decoration:none}

    /* Top Bar */
    .top{background:#0f1020;border-bottom:1px solid var(--line)}
    .top .row{max-width:1200px;margin:0 auto;display:flex;gap:14px;align-items:center;justify-content:space-between;padding:10px 16px;color:var(--muted)}
    .brand{display:flex;align-items:center;gap:10px;font-weight:800;letter-spacing:.3px}
    .brand .logo{width:32px;height:32px;border-radius:50%;background:radial-gradient(circle at 30% 30%, #fff, var(--gold));box-shadow:0 0 0 2px rgba(255,255,255,.06)}
    .nav{display:flex;gap:16px;align-items:center;flex-wrap:wrap}
    .pill{display:inline-flex;gap:8px;align-items:center;padding:6px 10px;border-radius:999px;background:#0f0f19;border:1px solid var(--line);font-size:12px;color:var(--muted)}
    .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;border:1px solid var(--line);background:#141528;color:#fff;font-weight:600;cursor:pointer;transition:.2s}
    .btn:hover{transform:translateY(-1px)}
    .btn-gold{background:linear-gradient(180deg,#f6d87a,#d4af37);color:#1a1300;border-color:#caa32f}
    .btn-outline{background:transparent}

    /* Layout */
    .wrap{max-width:1100px;margin:24px auto;padding:0 16px}
    .crumbs{color:var(--muted);font-size:13px;margin-bottom:10px}

    .grid{display:grid;grid-template-columns:1.3fr .7fr;gap:22px}
    @media (max-width: 980px){.grid{grid-template-columns:1fr}}

    .panel{background:linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.02));border:1px solid var(--line);border-radius:var(--radius);padding:18px}
    .panel h1{margin:0 0 6px;font-size:26px}
    .muted{color:var(--muted)}

    /* Stepper */
    .steps{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:10px 0 18px}
    .step{display:flex;gap:10px;align-items:center;justify-content:flex-start;padding:10px;border-radius:12px;background:#0e0f19;border:1px solid var(--line);color:var(--muted);font-size:13px}
    .step.active{border-color:#3f8cff;color:#cfe4ff;background:linear-gradient(180deg, rgba(83,209,255,.12), rgba(255,255,255,.02))}
    .step .dot{width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:#1a1b2c;border:1px solid var(--line)}
    .step.active .dot{background:#182033;border-color:#3f8cff}

    /* Form */
    form{display:grid;gap:14px}
    .field{display:grid;gap:6px}
    label{font-weight:600}
    .help{color:var(--muted);font-size:12px}
    input[type="text"],input[type="email"],input[type="tel"],input[type="url"],input[type="password"],select{
      width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#0e0f19;color:#fff
    }
    .row2{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
    .row3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px}
    @media (max-width: 720px){.row2,.row3{grid-template-columns:1fr}}

    .callout{padding:12px 14px;border-radius:12px;background:#0e1022;border:1px dashed var(--line);color:var(--muted)}
    .note{font-size:12px;color:var(--muted)}

    .actions{display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;margin-top:8px}

    /* Aside */
    .aside .card{background:#0e0f19;border:1px solid var(--line);border-radius:12px;padding:14px}
    .aside .card+.card{margin-top:12px}

    /* Modal */
    .modal{position:fixed;inset:0;background:rgba(0,0,0,.65);display:none;align-items:center;justify-content:center;z-index:100}
    .modal.open{display:flex}
    .modal-card{background:#0f1020;border:1px solid var(--line);border-radius:16px;max-width:960px;width:92%;overflow:hidden}
    .modal-head{display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid var(--line)}
    .modal-body{padding:0}
    .modal-body iframe,.preview{width:100%;aspect-ratio:16/9;border:0;background:#0b0b12;color:var(--muted);display:grid;place-items:center}
    .m-0{
        margin:0px;
    }
    .mt-10px{
        margin-top:10px;
    }
    .field{
        margin-top:10px;
    }
    .danger-alert {
  padding: 20px;
  background-color: #f44336; /* Red background for danger */
  color: white; /* White text for contrast */
  margin-bottom: 15px;
  border-radius: 5px; /* Slightly rounded corners */
  position: relative; /* For positioning the close button */
  opacity: 1;
  transition: opacity 0.6s; /* Smooth fade-out effect */
}

.danger-alert strong {
  font-weight: bold;
}

.closebtn {
  margin-left: 15px;
  color: white;
  font-weight: bold;
  float: right;
  font-size: 22px;
  line-height: 20px;
  cursor: pointer;
  transition: 0.3s; /* Smooth transition for hover effect */
}

.closebtn:hover {
  color: black;
}

.rounded{
  border-radius:30%;
}
    </style>