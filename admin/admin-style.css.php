*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Cairo',sans-serif;background:#F4FAFA;display:flex;min-height:100vh;direction:rtl}
a{text-decoration:none;color:inherit}

/* Sidebar */
.sidebar{width:240px;background:#060F0F;min-height:100vh;padding:0;display:flex;flex-direction:column;flex-shrink:0}
.sb-logo{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.08)}
.sb-logo img{height:40px}
.sb-logo-text{color:#fff;font-weight:900;font-size:16px;margin-top:8px}
.sb-logo-sub{color:rgba(255,255,255,.4);font-size:11px}
.sb-menu{padding:16px 0;flex:1}
.sb-label{font-size:10px;font-weight:700;color:rgba(255,255,255,.3);letter-spacing:2px;padding:8px 20px;text-transform:uppercase}
.sb-item{display:flex;align-items:center;gap:10px;padding:11px 20px;color:rgba(255,255,255,.6);font-size:13px;font-weight:600;transition:all .2s;cursor:pointer}
.sb-item:hover,.sb-item.active{background:rgba(43,191,186,.15);color:#2BBFBA}
.sb-item svg{width:16px;height:16px;flex-shrink:0}
.sb-foot{padding:16px 20px;border-top:1px solid rgba(255,255,255,.08)}
.sb-foot a{color:rgba(255,255,255,.4);font-size:12px;display:flex;align-items:center;gap:6px}
.sb-foot a:hover{color:#fff}

/* Main */
.main{flex:1;display:flex;flex-direction:column;min-width:0}
.topbar{background:#fff;padding:16px 28px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #EBF9F9;position:sticky;top:0;z-index:10}
.topbar h2{font-size:18px;font-weight:700;color:#060F0F}
.topbar span{font-size:13px;color:#5A7A7A}
.content{padding:28px;flex:1}

/* Flash */
.flash{margin:0 28px 0;padding:12px 20px;border-radius:10px;font-size:13px;font-weight:600}
.flash.success{background:#E8FBF5;color:#0E6E6B;border:1px solid #B8ECEA}
.flash.error{background:#FFF0F0;color:#C0392B;border:1px solid #FFCDD2}

/* Stats */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;padding:28px}
.stat-card{background:#fff;border-radius:16px;padding:24px;border:1px solid #EBF9F9}
.stat-num{font-size:36px;font-weight:900;line-height:1}
.stat-label{font-size:12px;color:#5A7A7A;margin-top:6px}
.stat-card.teal .stat-num{color:#2BBFBA}
.stat-card.green .stat-num{color:#27AE60}
.stat-card.blue .stat-num{color:#2980B9}
.stat-card.orange .stat-num{color:#E67E22}

/* Cards */
.cards-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;padding:0 28px 28px}
.card{background:#fff;border-radius:16px;padding:20px;border:1px solid #EBF9F9}
.card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.card-head h3{font-size:15px;font-weight:700}
.link{font-size:12px;color:#2BBFBA;font-weight:600}

/* Table */
.tbl{width:100%;border-collapse:collapse;font-size:13px}
.tbl th{text-align:right;padding:8px 10px;color:#5A7A7A;font-weight:600;border-bottom:1px solid #EBF9F9;font-size:11px}
.tbl td{padding:10px;border-bottom:1px solid #F4FAFA}
.tbl tr:last-child td{border:none}

/* Badges */
.badge{padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700}
.badge.active,.badge.available{background:#E8FBF5;color:#0E6E6B}
.badge.inactive,.badge.rented{background:#FFF0F0;color:#C0392B}
.badge.coming,.badge.reserved{background:#FFF8E1;color:#E67E22}

/* Form page */
.page-head{display:flex;align-items:center;justify-content:space-between;padding:28px 28px 0}
.page-head h2{font-size:20px;font-weight:700}
.btn{padding:10px 22px;border-radius:10px;font-family:'Cairo',sans-serif;font-size:13px;font-weight:700;cursor:pointer;border:none;transition:all .2s}
.btn-teal{background:#2BBFBA;color:#fff}.btn-teal:hover{background:#1DA8A3}
.btn-red{background:#E74C3C;color:#fff}.btn-red:hover{background:#C0392B}
.btn-grey{background:#EBF9F9;color:#5A7A7A}.btn-grey:hover{background:#B8ECEA}
.btn-sm{padding:6px 14px;font-size:12px}

/* Form card */
.form-card{background:#fff;border-radius:16px;border:1px solid #EBF9F9;padding:28px;margin:20px 28px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group.full{grid-column:1/-1}
.form-group label{font-size:13px;font-weight:600;color:#1E3333}
.form-group input,.form-group select,.form-group textarea{padding:10px 14px;border:1.5px solid #EBF9F9;border-radius:10px;font-family:'Cairo',sans-serif;font-size:13px;outline:none;transition:border .2s}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#2BBFBA}
.form-group textarea{resize:vertical;min-height:80px}

/* Map picker */
#mapPicker{height:380px;border-radius:12px;border:1.5px solid #B8ECEA;margin-top:6px}
.coords-row{display:flex;gap:10px;margin-top:8px}
.coords-row input{flex:1}

/* List page */
.list-card{background:#fff;border-radius:16px;border:1px solid #EBF9F9;margin:20px 28px}
.list-toolbar{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #F4FAFA}
.search-input{padding:8px 14px;border:1.5px solid #EBF9F9;border-radius:10px;font-family:'Cairo',sans-serif;font-size:13px;outline:none;width:220px}
.search-input:focus{border-color:#2BBFBA}
.tbl-actions{display:flex;gap:6px}

@media(max-width:900px){
  .sidebar{display:none}
  .stats-grid{grid-template-columns:1fr 1fr}
  .cards-row,.form-grid{grid-template-columns:1fr}
}
