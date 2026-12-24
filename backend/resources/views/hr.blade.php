<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>HR Management System</title>
  <style>
    :root{--navy:#18264a;--blue:#3157d5;--bg:#f4f6fb;--card:#fff;--text:#1d2433;--muted:#73809b}
    *{box-sizing:border-box}body{margin:0;font-family:Inter,Segoe UI,Arial,sans-serif;background:var(--bg);color:var(--text)}
    .shell{display:grid;grid-template-columns:230px 1fr;min-height:100vh}.sidebar{background:var(--navy);color:#fff;padding:24px 16px}.brand{font-size:20px;font-weight:800;margin:8px 10px 34px}.brand span{color:#7d96ff}
    .nav button{display:block;width:100%;border:0;text-align:left;color:#cbd3ea;background:transparent;padding:12px 14px;border-radius:8px;margin:3px 0;cursor:pointer}.nav button.active,.nav button:hover{background:#26375f;color:#fff}
    main{padding:28px 32px}.top{display:flex;justify-content:space-between;align-items:center}.top h1{margin:0;font-size:26px}.top small{color:var(--muted)}
    .cards{display:grid;grid-template-columns:repeat(4,minmax(150px,1fr));gap:16px;margin:24px 0}.card{background:var(--card);border-radius:12px;padding:18px;box-shadow:0 4px 18px #1c2a4a0b}.card .label{color:var(--muted);font-size:13px}.card .value{font-size:30px;font-weight:800;margin-top:8px}
    .panel{background:var(--card);border-radius:12px;padding:20px;box-shadow:0 4px 18px #1c2a4a0b}.panel h3{margin:0 0 16px}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px 8px;border-bottom:1px solid #edf0f6;font-size:14px}th{color:var(--muted);font-size:12px;text-transform:uppercase}
    .status{display:inline-block;padding:5px 9px;border-radius:20px;background:#e9f7ef;color:#21835a;font-size:12px}.login{max-width:420px;margin:12vh auto;background:white;padding:32px;border-radius:14px;box-shadow:0 10px 40px #1c2a4a14}.login input{width:100%;padding:12px;margin:8px 0 14px;border:1px solid #dfe4ef;border-radius:8px}.login button{width:100%;padding:12px;border:0;border-radius:8px;background:var(--blue);color:white;font-weight:700}
    @media(max-width:900px){.shell{grid-template-columns:1fr}.sidebar{display:none}main{padding:18px}.cards{grid-template-columns:repeat(2,1fr)}}
  </style>
</head>
<body>
<div id="login" class="login" style="display:none"><h2>HR Management</h2><p>Sign in to your workspace</p><form id="loginForm"><label>Email</label><input name="email" type="email" value="admin@hr.local" required><label>Password</label><input name="password" type="password" value="password" required><button>Sign in</button></form></div>
<div id="app" class="shell" style="display:none">
  <aside class="sidebar"><div class="brand">HR<span>Pro</span></div><nav class="nav"><button class="active" data-page="dashboard">Dashboard</button><button data-page="employees">Employees</button><button data-page="attendance">Attendance</button><button data-page="leave">Leave Requests</button><button data-page="payroll">Payroll</button><button data-page="performance">Performance</button></nav></aside>
  <main><div class="top"><div><h1 id="pageTitle">Dashboard</h1><small id="date"></small></div><button id="logout" style="border:0;background:white;padding:10px 14px;border-radius:8px">Logout</button></div>
    <div id="dashboardPage">
    <section class="cards"><div class="card"><div class="label">Total employees</div><div class="value" id="total">—</div></div><div class="card"><div class="label">Active</div><div class="value" id="active">—</div></div><div class="card"><div class="label">Present today</div><div class="value" id="present">—</div></div><div class="card"><div class="label">Pending leaves</div><div class="value" id="pending">—</div></div></section>
    <section class="panel"><h3>Recent leave requests</h3><table><thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Status</th></tr></thead><tbody id="leaves"><tr><td colspan="4">Loading...</td></tr></tbody></table></section>
    </div>
    <section id="dataPage" class="panel" style="display:none;margin-top:24px"><div id="pageActions"></div><div id="dataTable"></div></section>
  </main>
</div>
<script>
const tokenKey='hr_token';document.getElementById('date').textContent=new Date().toLocaleDateString(undefined,{weekday:'long',year:'numeric',month:'long',day:'numeric'});
async function api(path,options={}){const token=localStorage.getItem(tokenKey);const res=await fetch('/api'+path,{...options,headers:{Accept:'application/json','Content-Type':'application/json',...(token?{Authorization:'Bearer '+token}:{})}});if(res.status===401){showLogin();throw new Error('Unauthorized')}if(!res.ok)throw new Error(await res.text());return res.json()}
function showLogin(){document.getElementById('login').style.display='block';document.getElementById('app').style.display='none'}
async function load(){document.getElementById('login').style.display='none';document.getElementById('app').style.display='grid';const d=await api('/dashboard');document.getElementById('total').textContent=d.employees.total;document.getElementById('active').textContent=d.employees.active;document.getElementById('present').textContent=d.attendance.present;document.getElementById('pending').textContent=d.leave_requests.pending;document.getElementById('leaves').innerHTML=d.recent_leaves.length?d.recent_leaves.map(x=>`<tr><td>${x.employee?.first_name||''} ${x.employee?.last_name||''}</td><td>${x.leave_type}</td><td>${x.start_date} — ${x.end_date}</td><td><span class="status">${x.status}</span></td></tr>`).join(''):'<tr><td colspan="4">No leave requests</td></tr>'}
document.getElementById('loginForm').addEventListener('submit',async e=>{e.preventDefault();const data=Object.fromEntries(new FormData(e.target));try{const r=await fetch('/api/auth/login',{method:'POST',headers:{Accept:'application/json','Content-Type':'application/json'},body:JSON.stringify(data)});const j=await r.json();if(!r.ok)throw new Error(j.message||'Login failed');localStorage.setItem(tokenKey,j.token);await load()}catch(x){alert(x.message)}})
document.getElementById('logout').addEventListener('click',async()=>{try{await api('/auth/logout',{method:'POST'})}catch(e){}localStorage.removeItem(tokenKey);showLogin()});
const pageLabels={employees:'Employees',attendance:'Attendance',leave:'Leave Requests',payroll:'Payroll',performance:'Performance'};
document.querySelectorAll('.nav button').forEach(button=>{
  button.addEventListener('click',async()=>{
    document.querySelectorAll('.nav button').forEach(x=>x.classList.remove('active'));button.classList.add('active');
    const page=button.dataset.page;
    document.getElementById('dashboardPage').style.display=page==='dashboard'?'block':'none';
    document.getElementById('dataPage').style.display=page==='dashboard'?'none':'block';
    document.getElementById('pageTitle').textContent=page==='dashboard'?'Dashboard':pageLabels[page];
    if(page==='dashboard')await load();
    else await loadPage(page);
  });
});
async function loadPage(page){
  const actions=document.getElementById('pageActions'),table=document.getElementById('dataTable');
  table.innerHTML='<p>Loading...</p>';
  try{
    if(page==='attendance'){
      actions.innerHTML='<button id="checkIn" style="padding:10px 14px;border:0;border-radius:8px;background:#3157d5;color:white;margin:0 8px 16px 0">Check In</button><button id="checkOut" style="padding:10px 14px;border:0;border-radius:8px;background:#18264a;color:white;margin-bottom:16px">Check Out</button>';
      const me=await api('/auth/me'),employeeId=me.employee_id;
      document.getElementById('checkIn').onclick=async()=>{await api('/attendance/check-in',{method:'POST',body:JSON.stringify({employee_id:employeeId,location:'Head Office'})});await loadPage(page)};
      document.getElementById('checkOut').onclick=async()=>{await api('/attendance/check-out',{method:'POST',body:JSON.stringify({employee_id:employeeId,location:'Head Office'})});await loadPage(page)};
      const r=await api('/attendance?per_page=50');const rows=r.data||[];
      table.innerHTML=`<table><thead><tr><th>Employee</th><th>Date</th><th>Check In</th><th>Check Out</th><th>Status</th></tr></thead><tbody>${rows.map(x=>`<tr><td>${x.employee?.first_name||''} ${x.employee?.last_name||''}</td><td>${x.date}</td><td>${x.check_in||'—'}</td><td>${x.check_out||'—'}</td><td><span class="status">${x.status}</span></td></tr>`).join('')||'<tr><td colspan="5">No attendance records</td></tr>'}</tbody></table>`;
    }else if(page==='employees'){
      actions.innerHTML='';
      const r=await api('/employees?per_page=50');const rows=r.data||[];
      table.innerHTML=`<table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Job title</th><th>Department</th><th>Status</th></tr></thead><tbody>${rows.map(x=>`<tr><td>${x.employee_number}</td><td>${x.first_name} ${x.last_name}</td><td>${x.email}</td><td>${x.job_title}</td><td>${x.department?.name||'—'}</td><td><span class="status">${x.status}</span></td></tr>`).join('')||'<tr><td colspan="6">No employees</td></tr>'}</tbody></table>`;
    }else if(page==='leave'){
      actions.innerHTML='';
      const r=await api('/leave-requests?per_page=50');const rows=r.data||[];
      table.innerHTML=`<table><thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Days</th><th>Status</th></tr></thead><tbody>${rows.map(x=>`<tr><td>${x.employee?.first_name||''} ${x.employee?.last_name||''}</td><td>${x.leave_type}</td><td>${x.start_date} — ${x.end_date}</td><td>${x.days}</td><td><span class="status">${x.status}</span></td></tr>`).join('')||'<tr><td colspan="5">No leave requests</td></tr>'}</tbody></table>`;
    }else if(page==='payroll'){
      actions.innerHTML='';
      const r=await api('/payrolls?per_page=50');const rows=r.data||[];
      table.innerHTML=`<table><thead><tr><th>Employee</th><th>Period</th><th>Base Salary</th><th>Net Salary</th><th>Status</th></tr></thead><tbody>${rows.map(x=>`<tr><td>${x.employee?.first_name||''} ${x.employee?.last_name||''}</td><td>${x.month}/${x.year}</td><td>${x.base_salary}</td><td>${x.net_salary}</td><td><span class="status">${x.status}</span></td></tr>`).join('')||'<tr><td colspan="5">No payroll records</td></tr>'}</tbody></table>`;
    }else{
      actions.innerHTML='';
      const r=await api('/performance-reviews?per_page=50');const rows=r.data||[];
      table.innerHTML=`<table><thead><tr><th>Employee</th><th>Period</th><th>Rating</th><th>Status</th></tr></thead><tbody>${rows.map(x=>`<tr><td>${x.employee?.first_name||''} ${x.employee?.last_name||''}</td><td>${x.period}</td><td>${x.rating||'—'}</td><td><span class="status">${x.status}</span></td></tr>`).join('')||'<tr><td colspan="4">No performance reviews</td></tr>'}</tbody></table>`;
    }
  }catch(error){table.innerHTML='<p>Could not load data.</p>';console.error(error)}
}
if(localStorage.getItem(tokenKey))load().catch(showLogin);else showLogin();
</script>
</body>
</html>
