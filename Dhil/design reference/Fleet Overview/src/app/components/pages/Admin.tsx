import { Plus, Edit2, Trash2, Shield, Users as UsersIcon, Wrench } from "lucide-react";

function ActionButtons() {
  return (
    <div className="flex items-center gap-1.5">
      <button className="p-1.5 text-gray-500 hover:bg-gray-100 rounded-md transition-colors"><Edit2 size={14} /></button>
      <button className="p-1.5 text-red-500 hover:bg-red-50 rounded-md transition-colors"><Trash2 size={14} /></button>
    </div>
  );
}

// ─── Users ─────────────────────────────────────────────────────────

const users = [
  { id: 1, name: "Administrator", username: "admin", email: "admin@fleetmgmt.com", role: "Admin", lastLogin: "15 Jun 2026, 08:32", status: "Active" },
  { id: 2, name: "Budi Supervisor", username: "budi.spv", email: "budi@fleetmgmt.com", role: "Supervisor", lastLogin: "14 Jun 2026, 17:45", status: "Active" },
  { id: 3, name: "Sari Operator", username: "sari.ops", email: "sari@fleetmgmt.com", role: "Operator", lastLogin: "13 Jun 2026, 09:10", status: "Active" },
  { id: 4, name: "Dedi Viewer", username: "dedi.view", email: "dedi@fleetmgmt.com", role: "Viewer", lastLogin: "10 Jun 2026, 14:22", status: "Inactive" },
  { id: 5, name: "Rina Operator", username: "rina.ops", email: "rina@fleetmgmt.com", role: "Operator", lastLogin: "15 Jun 2026, 11:50", status: "Active" },
];

const roleColors: Record<string, string> = {
  Admin: "bg-purple-100 text-purple-700",
  Supervisor: "bg-blue-100 text-blue-700",
  Operator: "bg-indigo-100 text-indigo-700",
  Viewer: "bg-gray-100 text-gray-600",
};

export function Users() {
  return (
    <div className="p-6 space-y-5">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-gray-900">Users</h1>
          <p className="text-sm text-gray-500 mt-1">Manage system user accounts and access.</p>
        </div>
        <button className="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
          <Plus size={15} />
          Add User
        </button>
      </div>

      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {[
          { label: "Total Users", value: users.length, color: "text-blue-700" },
          { label: "Active", value: users.filter(u => u.status === "Active").length, color: "text-green-700" },
          { label: "Inactive", value: users.filter(u => u.status === "Inactive").length, color: "text-gray-600" },
          { label: "Admins", value: users.filter(u => u.role === "Admin").length, color: "text-purple-700" },
        ].map(s => (
          <div key={s.label} className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <p className="text-xs text-gray-500">{s.label}</p>
            <p className={`text-xl font-semibold mt-1 ${s.color}`}>{s.value}</p>
          </div>
        ))}
      </div>

      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50">
                {["#", "Full Name", "Username", "Email", "Role", "Last Login", "Status", "Actions"].map(h => (
                  <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {users.map(u => (
                <tr key={u.id} className="hover:bg-gray-50 transition-colors">
                  <td className="px-4 py-3 text-gray-400 text-xs">{u.id}</td>
                  <td className="px-4 py-3">
                    <div className="flex items-center gap-3">
                      <div className="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-semibold">
                        {u.name.charAt(0)}
                      </div>
                      <span className="font-medium text-gray-800">{u.name}</span>
                    </div>
                  </td>
                  <td className="px-4 py-3 font-mono text-xs text-gray-500">{u.username}</td>
                  <td className="px-4 py-3 text-gray-600">{u.email}</td>
                  <td className="px-4 py-3">
                    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${roleColors[u.role] ?? ""}`}>{u.role}</span>
                  </td>
                  <td className="px-4 py-3 text-gray-500 text-xs">{u.lastLogin}</td>
                  <td className="px-4 py-3">
                    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${u.status === "Active" ? "bg-green-100 text-green-700" : "bg-gray-100 text-gray-500"}`}>{u.status}</span>
                  </td>
                  <td className="px-4 py-3"><ActionButtons /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

// ─── Roles ─────────────────────────────────────────────────────────

const roles = [
  {
    id: 1, name: "Admin", users: 1, color: "bg-purple-100 text-purple-700",
    permissions: ["Dashboard", "DEA Analysis", "DEA History", "All Master Data", "All Operational", "Fleet Overview", "Admin Panel"],
  },
  {
    id: 2, name: "Supervisor", users: 1, color: "bg-blue-100 text-blue-700",
    permissions: ["Dashboard", "DEA Analysis", "DEA History", "All Master Data", "All Operational", "Fleet Overview"],
  },
  {
    id: 3, name: "Operator", users: 2, color: "bg-indigo-100 text-indigo-700",
    permissions: ["Dashboard", "Delivery Orders", "Maintenance", "Fleet Overview"],
  },
  {
    id: 4, name: "Viewer", users: 1, color: "bg-gray-100 text-gray-600",
    permissions: ["Dashboard", "Fleet Overview", "DEA History (View Only)"],
  },
];

export function Roles() {
  return (
    <div className="p-6 space-y-5">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-gray-900">Roles</h1>
          <p className="text-sm text-gray-500 mt-1">Manage user roles and access permissions.</p>
        </div>
        <button className="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
          <Plus size={15} />
          Add Role
        </button>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
        {roles.map(role => (
          <div key={role.id} className="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div className="flex items-start justify-between mb-4">
              <div className="flex items-center gap-3">
                <div className="p-2 bg-blue-50 rounded-lg">
                  <Shield size={18} className="text-blue-600" />
                </div>
                <div>
                  <div className="flex items-center gap-2">
                    <h3 className="text-gray-900">{role.name}</h3>
                    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${role.color}`}>{role.name}</span>
                  </div>
                  <p className="text-xs text-gray-400 mt-0.5">{role.users} user{role.users !== 1 ? "s" : ""} assigned</p>
                </div>
              </div>
              <ActionButtons />
            </div>
            <div>
              <p className="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider">Permissions</p>
              <div className="flex flex-wrap gap-1.5">
                {role.permissions.map(p => (
                  <span key={p} className="px-2 py-1 bg-gray-50 text-gray-600 text-xs rounded-md border border-gray-100">{p}</span>
                ))}
              </div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

// ─── Maintenance Types ─────────────────────────────────────────────

const maintTypes = [
  { id: 1, name: "Oil Change", category: "Routine", interval: "5,000 km", avgCost: 450000, active: true },
  { id: 2, name: "Tire Replacement", category: "Wear & Tear", interval: "50,000 km", avgCost: 2800000, active: true },
  { id: 3, name: "Tire Rotation", category: "Routine", interval: "10,000 km", avgCost: 250000, active: true },
  { id: 4, name: "Brake Service", category: "Safety", interval: "30,000 km", avgCost: 1800000, active: true },
  { id: 5, name: "Engine Service", category: "Major", interval: "100,000 km", avgCost: 3200000, active: true },
  { id: 6, name: "AC Service", category: "Comfort", interval: "20,000 km", avgCost: 650000, active: true },
  { id: 7, name: "Transmission Service", category: "Major", interval: "80,000 km", avgCost: 2200000, active: true },
  { id: 8, name: "Battery Replacement", category: "Electrical", interval: "2-3 years", avgCost: 900000, active: false },
];

const catColors: Record<string, string> = {
  Routine: "bg-blue-50 text-blue-600",
  "Wear & Tear": "bg-orange-50 text-orange-600",
  Safety: "bg-red-50 text-red-600",
  Major: "bg-purple-50 text-purple-700",
  Comfort: "bg-teal-50 text-teal-600",
  Electrical: "bg-yellow-50 text-yellow-700",
};

export function MaintenanceTypes() {
  return (
    <div className="p-6 space-y-5">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-gray-900">Maintenance Types</h1>
          <p className="text-sm text-gray-500 mt-1">Manage maintenance type categories used across the system.</p>
        </div>
        <button className="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
          <Plus size={15} />
          Add Type
        </button>
      </div>

      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50">
                {["#", "Maintenance Type", "Category", "Service Interval", "Avg. Cost", "Status", "Actions"].map(h => (
                  <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {maintTypes.map(t => (
                <tr key={t.id} className="hover:bg-gray-50 transition-colors">
                  <td className="px-4 py-3 text-gray-400 text-xs">{t.id}</td>
                  <td className="px-4 py-3">
                    <div className="flex items-center gap-2">
                      <Wrench size={14} className="text-gray-400" />
                      <span className="font-medium text-gray-800">{t.name}</span>
                    </div>
                  </td>
                  <td className="px-4 py-3">
                    <span className={`px-2 py-0.5 rounded text-xs font-medium ${catColors[t.category] ?? "bg-gray-100 text-gray-600"}`}>{t.category}</span>
                  </td>
                  <td className="px-4 py-3 text-gray-600">{t.interval}</td>
                  <td className="px-4 py-3 text-gray-700">Rp {t.avgCost.toLocaleString()}</td>
                  <td className="px-4 py-3">
                    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${t.active ? "bg-green-100 text-green-700" : "bg-gray-100 text-gray-500"}`}>
                      {t.active ? "Active" : "Inactive"}
                    </span>
                  </td>
                  <td className="px-4 py-3"><ActionButtons /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
