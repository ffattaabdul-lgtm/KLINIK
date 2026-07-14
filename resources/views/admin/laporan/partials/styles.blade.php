<style>
.report-filter { display:flex; align-items:flex-end; gap:12px; background:#fff; border:1px solid #E2E8F0; border-radius:12px; padding:14px; margin-bottom:16px; flex-wrap:wrap; }
.form-group-inline { display:flex; flex-direction:column; gap:6px; }
.form-group-inline label { font-size:12px; font-weight:700; color:#475569; }
.form-group-inline select, .form-group-inline input { border:1px solid #E2E8F0; border-radius:8px; padding:9px 12px; min-width:150px; }
.btn-primary-admin { background:#2563EB; color:#fff; border-radius:8px; padding:10px 16px; font-weight:600; border:none; }
.report-card { background:#fff; border:1px solid #E2E8F0; border-radius:12px; overflow-x:auto; }
.report-table { width:100%; min-width:900px; border-collapse:collapse; }
.report-table th { background:#F8FAFC; color:#64748B; font-size:12px; text-align:left; padding:12px 14px; white-space:nowrap; }
.report-table td { padding:12px 14px; border-top:1px solid #F1F5F9; color:#334155; font-size:13px; }
.empty-row { text-align:center; color:#94A3B8; padding:30px !important; }
.report-pagination { padding:14px; border-top:1px solid #F1F5F9; }
.report-summary { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; margin-bottom:16px; }
.summary-card { background:#fff; border:1px solid #E2E8F0; border-radius:12px; padding:16px; display:flex; justify-content:space-between; align-items:center; }
.summary-card span { color:#64748B; font-weight:600; }
.summary-card strong { font-size:24px; color:#0F172A; }
@media (max-width: 900px) { .report-summary { grid-template-columns:1fr; } }
</style>
