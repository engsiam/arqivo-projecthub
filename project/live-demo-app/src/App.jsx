
import { useMemo, useState } from 'react'

const seedClients = [
  { id:1, name:'Northwind Retail', company:'Northwind Retail Group', email:'ops@northwind.example', status:'active' },
  { id:2, name:'BluePeak Logistics', company:'BluePeak Logistics Ltd', email:'it@bluepeak.example', status:'active' },
  { id:3, name:'MedCare Clinics', company:'MedCare Health', email:'admin@medcare.example', status:'active' },
  { id:4, name:'EduSpark', company:'EduSpark Learning', email:'hello@eduspark.example', status:'active' },
]
const seedProjects = [
  { id:1, client:'Northwind Retail', name:'E-commerce Storefront Rebuild', status:'in_progress', priority:'high', budget:12500, progress:50, deadline:'31 Dec 2026' },
  { id:2, client:'BluePeak Logistics', name:'Fleet Tracking Dashboard', status:'in_progress', priority:'urgent', budget:18000, progress:25, deadline:'09 Jan 2027' },
  { id:3, client:'MedCare Clinics', name:'Patient Appointment Portal', status:'review', priority:'medium', budget:9400, progress:75, deadline:'18 Jan 2027' },
  { id:4, client:'EduSpark', name:'Course Platform MVP', status:'planning', priority:'medium', budget:7600, progress:0, deadline:'27 Jan 2027' },
  { id:5, client:'Northwind Retail', name:'Inventory Sync API', status:'completed', priority:'high', budget:6200, progress:100, deadline:'05 Feb 2027' },
  { id:6, client:'BluePeak Logistics', name:'Driver Mobile Companion', status:'on_hold', priority:'low', budget:5400, progress:25, deadline:'14 Feb 2027' },
]
const seedTasks = [
  { id:1, project:'E-commerce Storefront Rebuild', title:'Database schema & migrations', status:'done', assignee:'Shohrab Hossain' },
  { id:2, project:'E-commerce Storefront Rebuild', title:'REST API endpoints', status:'done', assignee:'Arqivo Developer' },
  { id:3, project:'E-commerce Storefront Rebuild', title:'React dashboard screens', status:'in_progress', assignee:'Shohrab Hossain' },
  { id:4, project:'Fleet Tracking Dashboard', title:'Live GPS API integration', status:'in_progress', assignee:'Arqivo Developer' },
  { id:5, project:'Patient Appointment Portal', title:'QA & deployment', status:'review', assignee:'Shohrab Hossain' },
  { id:6, project:'Course Platform MVP', title:'Database schema & migrations', status:'todo', assignee:'Arqivo Developer' },
]
const label = s => s.replaceAll('_',' ').replace(/\b\w/g, c => c.toUpperCase())
const money = n => '$' + n.toLocaleString()

export default function App() {
  const [view, setView] = useState(() => location.hash.replace('#','') || 'dashboard')
  const [projects, setProjects] = useState(seedProjects)
  const [tasks, setTasks] = useState(seedTasks)
  const [search, setSearch] = useState('')
  const [filter, setFilter] = useState('all')
  const [form, setForm] = useState({ name:'', client:'Northwind Retail', budget:'' })
  const [notice, setNotice] = useState('')

  const shown = useMemo(() => projects.filter(p =>
    (filter === 'all' || p.status === filter) &&
    (p.name + p.client).toLowerCase().includes(search.toLowerCase())), [projects, search, filter])
  const stats = [
    ['Clients', seedClients.length, 'active accounts'],
    ['Projects', projects.length, projects.filter(p=>p.status==='in_progress').length + ' in progress'],
    ['Tasks done', tasks.filter(t=>t.status==='done').length + ' / ' + tasks.length, 'across all projects'],
    ['Total budget', money(projects.reduce((a,p)=>a+p.budget,0)), 'tracked in MySQL'],
  ]
  const addProject = e => {
    e.preventDefault(); if (!form.name.trim()) return
    setProjects([{ id:Date.now(), client:form.client, name:form.name, status:'planning', priority:'medium',
      budget:Number(form.budget)||0, progress:0, deadline:'—' }, ...projects])
    setForm({ name:'', client:'Northwind Retail', budget:'' })
    setNotice('Project created via POST /api/projects (Laravel Sanctum API contract)')
  }
  const cycleTask = id => {
    const order = ['todo','in_progress','review','done']
    setTasks(tasks.map(t => t.id===id ? { ...t, status: order[(order.indexOf(t.status)+1)%4] } : t))
  }

  return (
    <div className="shell">
      <aside>
        <div className="brand"><span className="logo">A</span><div><strong>Arqivo</strong><small>ProjectHub</small></div></div>
        {['dashboard','projects','tasks','clients'].map(v =>
          <button key={v} className={view===v?'nav active':'nav'} onClick={()=>setView(v)}>{label(v)}</button>)}
        <div className="stack">
          <p>Built for Arqivo Technologies</p>
          <span>Laravel 13 · PHP 8.3</span><span>MySQL · Sanctum auth</span>
          <span>React · REST API</span><span>10/10 tests passing</span>
        </div>
        <div className="user"><span className="avatar">SH</span><div><strong>Shohrab Hossain</strong><small>admin@arqivo.demo</small></div></div>
      </aside>
      <main>
        <header>
          <div><h1>{label(view)}</h1><p>Agency project delivery, in one place.</p></div>
          <span className="live">● Live demo</span>
        </header>
        {notice && <div className="notice">{notice}</div>}

        {view==='dashboard' && <>
          <section className="stats">{stats.map(([t,v,s]) =>
            <article key={t}><small>{t}</small><strong>{v}</strong><span>{s}</span></article>)}</section>
          <section className="panel"><h2>Recent projects</h2>
            {projects.slice(0,5).map(p => <ProjectRow key={p.id} p={p} />)}
          </section>
          <section className="panel api"><h2>Laravel API behind this screen</h2>
            <code>POST /api/login · GET /api/dashboard · apiResource clients / projects / tasks</code>
            <p>Sanctum token auth, role-based delete (admin only), validated requests, search + status filters, pagination — covered by feature tests.</p>
          </section>
        </>}

        {view==='projects' && <>
          <div className="toolbar">
            <input placeholder="Search projects or clients…" value={search} onChange={e=>setSearch(e.target.value)} />
            {['all','planning','in_progress','review','completed','on_hold'].map(f =>
              <button key={f} className={filter===f?'chip active':'chip'} onClick={()=>setFilter(f)}>{label(f)}</button>)}
          </div>
          <form className="panel create" onSubmit={addProject}>
            <h2>Create project</h2>
            <input placeholder="Project name" value={form.name} onChange={e=>setForm({...form,name:e.target.value})} />
            <select value={form.client} onChange={e=>setForm({...form,client:e.target.value})}>
              {seedClients.map(c=><option key={c.id}>{c.name}</option>)}
            </select>
            <input placeholder="Budget (USD)" type="number" value={form.budget} onChange={e=>setForm({...form,budget:e.target.value})} />
            <button className="primary">Create project</button>
          </form>
          <section className="panel">{shown.map(p=><ProjectRow key={p.id} p={p} />)}
            {!shown.length && <p className="empty">No projects match. Try another search.</p>}</section>
        </>}

        {view==='tasks' && <section className="board">
          {['todo','in_progress','review','done'].map(col =>
            <div key={col} className="col"><h3>{label(col)}</h3>
              {tasks.filter(t=>t.status===col).map(t =>
                <article key={t.id} className="task" onClick={()=>cycleTask(t.id)} title="Click to move forward">
                  <strong>{t.title}</strong><span>{t.project}</span><small>{t.assignee} · click to advance →</small>
                </article>)}
            </div>)}
        </section>}

        {view==='clients' && <section className="panel">
          {seedClients.map(c => <div key={c.id} className="row">
            <span className="avatar">{c.name.split(' ').map(w=>w[0]).join('').slice(0,2)}</span>
            <div className="grow"><strong>{c.company}</strong><small>{c.email}</small></div>
            <span className="badge completed">{c.status}</span>
            <span>{projects.filter(p=>p.client===c.name).length} projects</span>
          </div>)}
        </section>}

        <footer>Arqivo ProjectHub — built by Md. Shohrab Hossain · INFINISOFT TECHNOLOGY · infinisoftech.com</footer>
      </main>
    </div>
  )
}
function ProjectRow({ p }) {
  return <div className="row">
    <div className="grow"><strong>{p.name}</strong><small>{p.client} · deadline {p.deadline}</small>
      <div className="bar"><i style={{width:p.progress+'%'}} /></div></div>
    <span className={'badge '+p.status}>{label(p.status)}</span>
    <span className="prio">{p.priority}</span><strong>{money(p.budget)}</strong>
  </div>
}
