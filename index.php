<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Attendance System — User Registry</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Sidebar indicator: inactive hidden, faint on hover, solid when active */
    [data-sidebar-nav]:not([aria-current="page"]) .nav-dot { opacity: 0; }
    [data-sidebar-nav]:not([aria-current="page"]):hover .nav-dot { opacity: 0.45; }
    [data-sidebar-nav][aria-current="page"] .nav-dot { opacity: 1; }
  </style>
</head>
<body class="bg-stone-900 text-stone-100">
  <div id="app" class="min-h-screen flex flex-col">
    <!-- Topbar -->
    <header class="flex items-center justify-between px-4 md:px-8 h-14 bg-stone-800 border-b border-stone-700">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 bg-emerald-400 rounded-md flex items-center justify-center">
          <svg viewBox="0 0 16 16" class="w-5 h-5 text-stone-900" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="1" y="4" width="14" height="3" rx="1" fill="currentColor" />
            <rect x="1" y="9" width="14" height="3" rx="1" fill="currentColor" opacity="0.6" />
            <rect x="4" y="1" width="2" height="14" rx="1" fill="currentColor" opacity="0.4" />
          </svg>
        </div>
        <div class="font-mono text-sm tracking-wider">attendance<span class="text-emerald-400">IT</span></div>
      </div>
      <div class="flex items-center gap-3">
        <div class="font-mono text-xs text-amber-300 bg-amber-900/20 px-2 py-0.5 rounded">RFID READY</div>
        <div class="hidden sm:block font-mono text-xs text-stone-400" id="clock"></div>
      </div>
    </header>

    <div class="flex flex-1 min-h-0">
      <!-- Sidebar (desktop) -->
      <aside class="hidden md:flex md:flex-col w-56 shrink-0 bg-stone-800 border-r border-stone-700 py-5 px-3">
        <nav class="flex flex-col gap-5" aria-label="Primary">
          <div class="flex flex-col gap-0.5">
            <div class="text-[10px] font-mono tracking-wider text-stone-500 px-3 mb-1.5 uppercase">System</div>
            <button type="button" data-sidebar-nav data-nav-target="users" onclick="setActiveNav('users')" aria-current="page" class="w-full flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-left text-emerald-300 bg-emerald-500/10 ring-1 ring-inset ring-emerald-500/20 shadow-sm outline-none transition-colors hover:bg-emerald-500/[0.14] focus-visible:ring-2 focus-visible:ring-emerald-400/50">
              <span class="nav-dot w-1.5 h-1.5 shrink-0 rounded-full bg-emerald-400 transition-opacity duration-150" aria-hidden="true"></span>
              Users
            </button>
            <button type="button" data-sidebar-nav data-nav-target="logs" onclick="setActiveNav('logs')" aria-current="false" class="w-full flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-left text-stone-400 outline-none transition-colors hover:bg-stone-700/50 hover:text-stone-100 active:bg-stone-700 focus-visible:ring-2 focus-visible:ring-stone-500/40">
              <span class="nav-dot w-1.5 h-1.5 shrink-0 rounded-full bg-emerald-400 transition-opacity duration-150" aria-hidden="true"></span>
              Access Logs
            </button>
            <button type="button" data-sidebar-nav data-nav-target="zones" onclick="setActiveNav('zones')" aria-current="false" class="w-full flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-left text-stone-400 outline-none transition-colors hover:bg-stone-700/50 hover:text-stone-100 active:bg-stone-700 focus-visible:ring-2 focus-visible:ring-stone-500/40">
              <span class="nav-dot w-1.5 h-1.5 shrink-0 rounded-full bg-emerald-400 transition-opacity duration-150" aria-hidden="true"></span>
              Zones
            </button>
          </div>
          <div class="flex flex-col gap-0.5">
            <div class="text-[10px] font-mono tracking-wider text-stone-500 px-3 mb-1.5 uppercase">Config</div>
            <button type="button" data-sidebar-nav data-nav-target="rfid" onclick="setActiveNav('rfid')" aria-current="false" class="w-full flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-left text-stone-400 outline-none transition-colors hover:bg-stone-700/50 hover:text-stone-100 active:bg-stone-700 focus-visible:ring-2 focus-visible:ring-stone-500/40">
              <span class="nav-dot w-1.5 h-1.5 shrink-0 rounded-full bg-emerald-400 transition-opacity duration-150" aria-hidden="true"></span>
              RFID Devices
            </button>
            <button type="button" data-sidebar-nav data-nav-target="settings" onclick="setActiveNav('settings')" aria-current="false" class="w-full flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-left text-stone-400 outline-none transition-colors hover:bg-stone-700/50 hover:text-stone-100 active:bg-stone-700 focus-visible:ring-2 focus-visible:ring-stone-500/40">
              <span class="nav-dot w-1.5 h-1.5 shrink-0 rounded-full bg-emerald-400 transition-opacity duration-150" aria-hidden="true"></span>
              Settings
            </button>
          </div>
        </nav>
      </aside>

      <!-- Main -->
      <main class="flex-1 min-w-0 p-4 md:p-8 overflow-auto">
        <!-- Users -->
        <div id="panel-users" class="panel" data-panel>
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div>
            <h1 class="text-lg md:text-2xl font-semibold">User Registry</h1>
            <p class="text-xs font-mono text-stone-400 mt-1">MANAGE // ACCESS CONTROL IDENTITIES</p>
          </div>
          <div class="flex gap-2">
            <button onclick="openAdd()" class="inline-flex items-center gap-2 bg-emerald-400 text-stone-900 px-3 py-2 rounded-md text-sm font-medium">
              <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M6.5 1v11M1 6.5h11" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
              Add User
            </button>
            <button onclick="seedDemo()" class="bg-sky-600 px-3 py-2 rounded-md text-sm">Add Demo</button>
          </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">
          <div class="bg-stone-800 border border-stone-700 rounded-lg p-4">
            <div class="text-xs font-mono text-stone-400">TOTAL USERS</div>
            <div class="text-2xl font-semibold text-emerald-400" id="stat-total">0</div>
          </div>
          <div class="bg-stone-800 border border-stone-700 rounded-lg p-4">
            <div class="text-xs font-mono text-stone-400">ACTIVE</div>
            <div class="text-2xl font-semibold text-emerald-400" id="stat-active">0</div>
          </div>
          <div class="bg-stone-800 border border-stone-700 rounded-lg p-4">
            <div class="text-xs font-mono text-stone-400">INACTIVE</div>
            <div class="text-2xl font-semibold text-amber-400" id="stat-inactive">0</div>
          </div>
        </div>

        <!-- RFID placeholder -->
        <div class="mt-6 bg-stone-800 border border-amber-700/30 rounded-lg p-4 flex flex-col md:flex-row gap-4 md:items-center">
          <div class="w-9 h-9 bg-amber-900/20 rounded flex items-center justify-center flex-shrink-0">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><rect x="2" y="5" width="14" height="8" rx="2" stroke="#f5a623" stroke-width="1.5"/><path d="M5 9h3m2 0h3" stroke="#f5a623" stroke-width="1.5" stroke-linecap="round"/><circle cx="9" cy="9" r="1.2" fill="#f5a623"/></svg>
          </div>
          <div class="flex-1">
            <div class="font-mono text-xs text-amber-300">RFID SCAN HOOK — PLACEHOLDER</div>
            <div class="text-sm text-stone-400">scanRFID() will fire here when a card is detected. Each user's ID maps to their physical RFID tag.</div>
          </div>
          <button onclick="scanRFID()" class="bg-emerald-600 px-3 py-1 rounded text-sm flex-shrink-0">Simulate Scan</button>
        </div>

        <!-- Toolbar -->
        <div class="mt-6 flex flex-col sm:flex-row gap-3 sm:items-center">
          <div class="relative flex-1">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-stone-400" viewBox="0 0 14 14" fill="none"><circle cx="6" cy="6" r="4" stroke="currentColor" stroke-width="1.5"/><path d="M9.5 9.5L13 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <input id="search" onkeyup="filterTable()" class="w-full pl-10 pr-3 py-2 bg-stone-800 border border-stone-700 rounded-md text-sm text-stone-100" placeholder="Search by name, ID, or department..." />
          </div>
          <select id="filter" onchange="filterTable()" class="w-full sm:w-44 bg-stone-800 border border-stone-700 rounded-md py-2 px-3 text-sm">
            <option value="">All Status</option>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>

        <!-- Table -->
        <div class="mt-4">
          <!-- Desktop table (md+) -->
          <div class="hidden md:block bg-stone-800 border border-stone-700 rounded-lg overflow-x-auto">
            <table class="w-full min-w-[720px] table-fixed">
              <thead class="border-b border-stone-700">
                <tr>
                  <th class="text-left px-4 py-3 text-xs font-mono text-stone-400">RFID / ID</th>
                  <th class="text-left px-4 py-3 text-xs font-mono text-stone-400">USER</th>
                  <th class="text-left px-4 py-3 text-xs font-mono text-stone-400 hidden md:table-cell">DEPARTMENT</th>
                  <th class="text-left px-4 py-3 text-xs font-mono text-stone-400">STATUS</th>
                  <th class="px-4 py-3" />
                </tr>
              </thead>
              <tbody id="table-body">
              </tbody>
            </table>
          </div>

          <!-- Mobile cards (shown only on small screens) -->
          <div class="md:hidden space-y-3" id="table-cards">
          </div>

          <!-- Empty state -->
          <div class="bg-stone-800 border border-stone-700 rounded-lg p-4 text-center text-stone-400 font-mono hidden" id="empty-state">No users match your search.</div>
        </div>

        <!-- Notes -->
        <div class="text-sm text-stone-400 mt-4">
          <ul class="list-disc pl-5">
            <li>RFID functionality is a future integration. Use "Simulate Scan" to test flow.</li>
            <li>Data stored in browser localStorage for demo. Replace with API calls for persistence.</li>
            <li>CRUD operations available via Add / Edit / Delete.</li>
          </ul>
        </div>
        </div>

        <!-- Access Logs (placeholder until wired to data) -->
        <div id="panel-logs" class="panel hidden" data-panel>
          <div class="max-w-xl">
            <h1 class="text-lg md:text-2xl font-semibold">Access Logs</h1>
            <p class="text-xs font-mono text-stone-400 mt-1">AUDIT // ENTRY & EXIT EVENTS</p>
            <div class="mt-8 rounded-lg border border-stone-700 bg-stone-800/80 p-6 text-sm text-stone-400">
              Log stream placeholder. Connect swipe events and door readers here to populate a live table.
            </div>
          </div>
        </div>

        <div id="panel-zones" class="panel hidden" data-panel>
          <div class="max-w-xl">
            <h1 class="text-lg md:text-2xl font-semibold">Zones</h1>
            <p class="text-xs font-mono text-stone-400 mt-1">MAP // PERIMETERS & CLEARANCE</p>
            <div class="mt-8 rounded-lg border border-stone-700 bg-stone-800/80 p-6 text-sm text-stone-400">
              Zone definitions and access rules placeholder. Tie each zone to allowed roles or user groups.
            </div>
          </div>
        </div>

        <div id="panel-rfid" class="panel hidden" data-panel>
          <div class="max-w-xl">
            <h1 class="text-lg md:text-2xl font-semibold">RFID Devices</h1>
            <p class="text-xs font-mono text-stone-400 mt-1">HARDWARE // READERS & ENDPOINTS</p>
            <div class="mt-8 rounded-lg border border-stone-700 bg-stone-800/80 p-6 text-sm text-stone-400">
              Register readers, set IPs, and monitor connectivity. Pair with User Registry RFID fields.
            </div>
          </div>
        </div>

        <div id="panel-settings" class="panel hidden" data-panel>
          <div class="max-w-xl">
            <h1 class="text-lg md:text-2xl font-semibold">Settings</h1>
            <p class="text-xs font-mono text-stone-400 mt-1">SYSTEM // PREFERENCES & POLICIES</p>
            <div class="mt-8 rounded-lg border border-stone-700 bg-stone-800/80 p-6 text-sm text-stone-400">
              Organization defaults, session timeout, and integration keys placeholder.
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Add / Edit Modal -->
  <div id="modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 p-4">
    <div class="bg-stone-800 border border-stone-700 rounded-xl w-full max-w-md p-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold" id="modal-title">Add New User</h3>
        <button onclick="closeModal()" class="text-stone-400">✕</button>
      </div>

      <label class="block text-xs font-mono text-stone-400 mb-1">RFID / ID</label>
      <input id="f-rfid" class="w-full mb-3 px-3 py-2 bg-stone-900 border border-stone-700 rounded" placeholder="e.g. RFC-0091" />

      <label class="block text-xs font-mono text-stone-400 mb-1">FULL NAME <span class="text-rose-400">*</span></label>
      <input id="f-name" class="w-full mb-3 px-3 py-2 bg-stone-900 border border-stone-700 rounded" placeholder="Enter full name" />

      <label class="block text-xs font-mono text-stone-400 mb-1">DEPARTMENT / ROLE</label>
      <input id="f-dept" class="w-full mb-3 px-3 py-2 bg-stone-900 border border-stone-700 rounded" placeholder="e.g. Information Technology" />

      <label class="block text-xs font-mono text-stone-400 mb-1">STATUS</label>
      <select id="f-status" class="w-full mb-4 px-3 py-2 bg-stone-900 border border-stone-700 rounded">
        <option value="Active">Active</option>
        <option value="Inactive">Inactive</option>
      </select>

      <div class="flex justify-end gap-2">
        <button onclick="closeModal()" class="px-3 py-2 rounded bg-transparent border border-stone-700 text-sm">Cancel</button>
        <button onclick="saveUser()" class="px-3 py-2 rounded bg-emerald-400 text-stone-900 text-sm">Save User</button>
      </div>
    </div>
  </div>

  <!-- Delete confirm -->
  <div id="delete-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 p-4">
    <div class="bg-stone-800 border border-stone-700 rounded-lg w-full max-w-sm p-6">
      <h4 class="font-semibold mb-2">Remove User</h4>
      <p class="text-sm text-stone-400 mb-4">Are you sure you want to remove <strong class="text-stone-100" id="delete-name"></strong>? This cannot be undone.</p>
      <div class="flex justify-end gap-2">
        <button onclick="closeDeleteModal()" class="px-3 py-2 rounded bg-transparent border border-stone-700 text-sm">Cancel</button>
        <button onclick="doDelete()" class="px-3 py-2 rounded bg-rose-600 text-white text-sm">Remove</button>
      </div>
    </div>
  </div>

  <!-- Toast -->
  <div id="toast" class="fixed bottom-6 right-6 z-60 transition-all opacity-0 translate-y-3 pointer-events-none">
    <div class="bg-stone-800 border border-stone-700 px-4 py-2 rounded flex items-center gap-3">
      <span class="w-2 h-2 rounded-full bg-emerald-400" />
      <div class="text-sm" id="toast-msg"></div>
    </div>
  </div>

  <script>
    const API_BASE = 'api.php'
    let users = []
    let editing = null
    let deleteTarget = null

    const NAV_IDS = ["users", "logs", "zones", "rfid", "settings"]
    const SIDEBAR_ACTIVE =
      "w-full flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-left outline-none transition-colors text-emerald-300 bg-emerald-500/10 ring-1 ring-inset ring-emerald-500/20 shadow-sm hover:bg-emerald-500/[0.14] focus-visible:ring-2 focus-visible:ring-emerald-400/50"
    const SIDEBAR_IDLE =
      "w-full flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-left outline-none transition-colors text-stone-400 hover:bg-stone-700/50 hover:text-stone-100 active:bg-stone-700 focus-visible:ring-2 focus-visible:ring-stone-500/40"

    function setActiveNav(section) {
      if (!NAV_IDS.includes(section)) return
      document.querySelectorAll("[data-sidebar-nav]").forEach((btn) => {
        const key = btn.getAttribute("data-nav-target")
        const on = key === section
        btn.setAttribute("aria-current", on ? "page" : "false")
        btn.className = on ? SIDEBAR_ACTIVE : SIDEBAR_IDLE
      })
      NAV_IDS.forEach((id) => {
        const el = document.getElementById("panel-" + id)
        if (el) el.classList.toggle("hidden", id !== section)
      })
    }

    function loadUsers() {
      fetch(`${API_BASE}?action=getAll`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            users = data.data
            render()
          } else {
            showToast('Error loading users: ' + (data.error || 'Unknown error'))
          }
        })
        .catch(err => {
          console.error('Load error:', err)
          showToast('Failed to load users')
        })
    }

    function render() {
      const query = document.getElementById("search").value.toLowerCase()
      const filter = document.getElementById("filter").value

      const filtered = users.filter((u) => {
        const matchesQuery = query === "" || u.name.toLowerCase().includes(query) || (u.rfid ?? "").toLowerCase().includes(query) || (u.department ?? "").toLowerCase().includes(query)
        const matchesFilter = filter === "" || u.status === filter
        return matchesQuery && matchesFilter
      })

      const total = users.length
      const active = users.filter((u) => u.status === "Active").length
      const inactive = total - active

      document.getElementById("stat-total").textContent = total
      document.getElementById("stat-active").textContent = active
      document.getElementById("stat-inactive").textContent = inactive

      const tbody = document.getElementById("table-body")
      tbody.innerHTML = filtered.length === 0 ? `<tr><td colspan="5" class="text-center py-8 text-stone-400 font-mono">No users match your search.</td></tr>` : filtered.map((u) => `
        <tr class="hover:bg-stone-700/40">
          <td class="px-4 py-3 font-mono text-emerald-300">${u.rfid ?? "—"}</td>
          <td class="px-4 py-3">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-full bg-stone-600 flex items-center justify-center text-sm font-semibold">${u.name.split(" ").slice(0,2).map((s) => s[0]).join("")}</div>
              <div>
                <div class="font-medium">${u.name}</div>
                <div class="text-xs text-stone-400">ID: ${u.id}</div>
              </div>
            </div>
          </td>
          <td class="px-4 py-3 hidden md:table-cell text-stone-400">${u.department ?? "—"}</td>
          <td class="px-4 py-3">
            <span class="inline-flex items-center gap-2 whitespace-nowrap px-3 py-1 rounded text-xs font-mono leading-none ${u.status === "Active" ? "bg-emerald-900/20 text-emerald-300" : "bg-stone-700/30 text-stone-300"}">
              <span class="inline-block w-2 h-2 shrink-0 rounded-full" style="background: ${u.status === "Active" ? "#10b981" : "#9ca3af"}"></span>
              ${u.status}
            </span>
          </td>
          <td class="px-4 py-3 text-right">
            <div class="flex items-center justify-end gap-2">
              <button onclick="simulateScan('${u.rfid || ""}')" class="px-2 py-1 bg-emerald-600 text-xs rounded hover:bg-emerald-500 transition-colors">Scan</button>
              <button onclick="openEdit('${u.id}')" class="px-2 py-1 bg-amber-400 text-xs rounded text-stone-900 hover:bg-amber-300 transition-colors">Edit</button>
              <button onclick="confirmDelete('${u.id}')" class="px-2 py-1 bg-rose-600 text-xs rounded hover:bg-rose-500 transition-colors">Delete</button>
            </div>
          </td>
        </tr>
      `).join("")

      const cards = document.getElementById("table-cards")
      cards.innerHTML = filtered.length === 0 ? "" : filtered.map((u) => `
        <div class="bg-stone-800 border border-stone-700 rounded-lg p-4 flex flex-col gap-3">
          <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-full bg-stone-600 flex items-center justify-center text-sm font-semibold">${u.name.split(" ").slice(0,2).map((s) => s[0]).join("")}</div>
              <div>
                <div class="font-medium">${u.name}</div>
                <div class="text-xs text-stone-400">ID: ${u.id}</div>
              </div>
            </div>
            <div class="text-xs font-mono text-emerald-300">${u.rfid ?? "—"}</div>
          </div>
          <div class="flex items-center justify-between gap-3">
            <div class="text-sm text-stone-400">${u.department ?? "—"}</div>
            <span class="inline-flex items-center gap-2 whitespace-nowrap px-3 py-1 rounded text-xs font-mono leading-none ${u.status === "Active" ? "bg-emerald-900/20 text-emerald-300" : "bg-stone-700/30 text-stone-300"}">
              <span class="inline-block w-2 h-2 shrink-0 rounded-full" style="background: ${u.status === "Active" ? "#10b981" : "#9ca3af"}"></span>
              ${u.status}
            </span>
          </div>
          <div class="flex gap-2">
            <button onclick="simulateScan('${u.rfid || ""}')" class="flex-1 px-3 py-2 bg-emerald-600 text-xs rounded">Scan</button>
            <button onclick="openEdit('${u.id}')" class="flex-1 px-3 py-2 bg-amber-400 text-xs rounded text-stone-900">Edit</button>
            <button onclick="confirmDelete('${u.id}')" class="flex-1 px-3 py-2 bg-rose-600 text-xs rounded">Delete</button>
          </div>
        </div>
      `).join("")
    }

    function filterTable() {
      render()
    }

    function openAdd() {
      editing = null
      document.getElementById("modal-title").textContent = "Add New User"
      document.getElementById("f-rfid").value = ""
      document.getElementById("f-name").value = ""
      document.getElementById("f-dept").value = ""
      document.getElementById("f-status").value = "Active"
      document.getElementById("modal").classList.remove("hidden")
    }

    function openEdit(id) {
      // Use == to allow string-to-number comparison from the button click
      const u = users.find((x) => x.id == id)
      if (!u) {
          showToast("Error: User not found")
          return
      }
      editing = u
      document.getElementById("modal-title").textContent = "Edit User"
      document.getElementById("f-rfid").value = u.rfid ?? ""
      document.getElementById("f-name").value = u.name
      document.getElementById("f-dept").value = u.department ?? ""
      document.getElementById("f-status").value = u.status
      document.getElementById("modal").classList.remove("hidden")
    }

    function closeModal() {
      document.getElementById("modal").classList.add("hidden")
      editing = null
    }

    function saveUser() {
      const name = document.getElementById("f-name").value.trim()
      const rfid = document.getElementById("f-rfid").value.trim()
      const dept = document.getElementById("f-dept").value.trim()
      const status = document.getElementById("f-status").value

      if (!name) {
        showToast("Name is required")
        return
      }

      const payload = {
        rfid: rfid || null,
        name,
        department: dept || null,
        status
      }

      if (editing) {
        fetch(`${API_BASE}?action=update&id=${editing.id}`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            showToast("User updated")
            closeModal()
            loadUsers()
          } else {
            showToast('Error: ' + (data.error || 'Unknown error'))
          }
        })
        .catch(err => {
          console.error('Update error:', err)
          showToast('Failed to update user')
        })
      } else {
        fetch(`${API_BASE}?action=create`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            showToast("User added")
            closeModal()
            loadUsers()
          } else {
            showToast('Error: ' + (data.error || 'Unknown error'))
          }
        })
        .catch(err => {
          console.error('Create error:', err)
          showToast('Failed to create user')
        })
      }
    }

    function confirmDelete(id) {
      // Use == to match the target user correctly
      deleteTarget = users.find((u) => u.id == id)
      if (!deleteTarget) return
      document.getElementById("delete-name").textContent = deleteTarget.name
      document.getElementById("delete-modal").classList.remove("hidden")
    }

    function closeDeleteModal() {
      document.getElementById("delete-modal").classList.add("hidden")
      deleteTarget = null
    }

    function doDelete() {
      if (!deleteTarget) return
      
      fetch(`${API_BASE}?action=delete&id=${deleteTarget.id}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          showToast("User removed")
          closeDeleteModal()
          loadUsers()
        } else {
          showToast('Error: ' + (data.error || 'Unknown error'))
        }
      })
      .catch(err => {
        console.error('Delete error:', err)
        showToast('Failed to delete user')
      })
    }

    function simulateScan(rfid) {
      if (!rfid) {
        rfid = prompt("Enter simulated RFID code")
      }
      if (!rfid) return

      const found = users.find((u) => u.rfid === rfid)
      if (found) {
        showToast(`RFID matched: ${found.name}`)
      } else {
        showToast("RFID not found")
      }
    }

    function scanRFID() {
      simulateScan()
    }

    function seedDemo() {
      const demo = [
        { rfid: "RFC-0091", name: "Ana Cruz", department: "Engineering", status: "Active" },
        { rfid: "RFC-0092", name: "Luis Gomez", department: "Facilities", status: "Active" },
        { rfid: "RFC-0093", name: "Maya Lim", department: "HR", status: "Inactive" },
      ]
      
      let completed = 0
      demo.forEach(user => {
        fetch(`${API_BASE}?action=create`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(user)
        })
          .then(response => response.json())
          .then(data => {
            completed++
            if (completed === demo.length) {
              showToast("Demo users added")
              loadUsers()
            }
          })
          .catch(err => console.error('Demo seed error:', err))
      })
    }

    function showToast(msg) {
      const toast = document.getElementById("toast")
      document.getElementById("toast-msg").textContent = msg
      toast.classList.remove("opacity-0", "translate-y-3", "pointer-events-none")
      toast.classList.add("opacity-100", "translate-y-0")
      setTimeout(() => {
        toast.classList.add("opacity-0", "translate-y-3", "pointer-events-none")
        toast.classList.remove("opacity-100", "translate-y-0")
      }, 2500)
    }

    function updateClock() {
      const now = new Date()
      document.getElementById("clock").textContent = now.toLocaleTimeString()
    }

    // Init
    loadUsers()
    setActiveNav("users")
    updateClock()
    setInterval(updateClock, 1000)
  </script>
</body>
</html>