import { useState } from "react";
import { Plus, Search, Edit2, Trash2, Eye, Filter, Download } from "lucide-react";

function ActionButtons({ small }: { small?: boolean }) {
  return (
    <div className="flex items-center gap-1.5">
      <button className="p-1.5 text-blue-600 hover:bg-blue-50 rounded-md transition-colors"><Eye size={14} /></button>
      <button className="p-1.5 text-gray-500 hover:bg-gray-100 rounded-md transition-colors"><Edit2 size={14} /></button>
      <button className="p-1.5 text-red-500 hover:bg-red-50 rounded-md transition-colors"><Trash2 size={14} /></button>
    </div>
  );
}

// ─── Delivery Orders ───────────────────────────────────────────────

const deliveryOrders = [
  { id: "DO-2026-0156", date: "15 Jun 2026", client: "PT Maju Jaya", fleet: "FSLD-0001", driver: "Hendra Wijaya", origin: "Surabaya", dest: "Jakarta", distance: 780, uangJalan: 2800000, income: 4500000, status: "In Transit" },
  { id: "DO-2026-0155", date: "15 Jun 2026", client: "CV Berkah", fleet: "FSLD-0004", driver: "-", origin: "Jakarta", dest: "Bandung", distance: 180, uangJalan: 800000, income: 1500000, status: "Completed" },
  { id: "DO-2026-0154", date: "14 Jun 2026", client: "PT Sinar Mas", fleet: "TRAWB-0001", driver: "Bambang Sutrisno", origin: "Semarang", dest: "Yogyakarta", distance: 140, uangJalan: 650000, income: 1200000, status: "Completed" },
  { id: "DO-2026-0153", date: "14 Jun 2026", client: "PT Indah Cargo", fleet: "FSLD-0002", driver: "Agus Susanto", origin: "Surabaya", dest: "Malang", distance: 90, uangJalan: 400000, income: 800000, status: "Pending" },
  { id: "DO-2026-0152", date: "13 Jun 2026", client: "CV Lancar Jaya", fleet: "TRAWB-0002", driver: "Slamet Raharjo", origin: "Jakarta", dest: "Cirebon", distance: 280, uangJalan: 1200000, income: 2200000, status: "Completed" },
  { id: "DO-2026-0151", date: "12 Jun 2026", client: "PT Maju Jaya", fleet: "FSLD-0005", driver: "-", origin: "Surabaya", dest: "Banyuwangi", distance: 260, uangJalan: 1100000, income: 2000000, status: "Completed" },
  { id: "DO-2026-0150", date: "11 Jun 2026", client: "CV Berkah", fleet: "FSLD-0007", driver: "-", origin: "Bandung", dest: "Jakarta", distance: 180, uangJalan: 780000, income: 1400000, status: "Cancelled" },
];

function doStatusBadge(status: string) {
  const map: Record<string, string> = {
    "In Transit": "bg-blue-100 text-blue-700",
    "Completed": "bg-green-100 text-green-700",
    "Pending": "bg-amber-100 text-amber-700",
    "Cancelled": "bg-red-100 text-red-600",
  };
  return <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${map[status] ?? "bg-gray-100 text-gray-600"}`}>{status}</span>;
}

export function DeliveryOrders() {
  const [search, setSearch] = useState("");

  return (
    <div className="p-6 space-y-5">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-gray-900">Delivery Orders</h1>
          <p className="text-sm text-gray-500 mt-1">Manage all delivery order records.</p>
        </div>
        <div className="flex items-center gap-2">
          <button className="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
            <Download size={14} />
            Export
          </button>
          <button className="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
            <Plus size={15} />
            Add Delivery Order
          </button>
        </div>
      </div>

      {/* Summary */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {[
          { label: "Total This Month", value: "142", color: "text-blue-700" },
          { label: "In Transit", value: deliveryOrders.filter(d => d.status === "In Transit").length, color: "text-indigo-700" },
          { label: "Completed", value: deliveryOrders.filter(d => d.status === "Completed").length, color: "text-green-700" },
          { label: "Pending", value: deliveryOrders.filter(d => d.status === "Pending").length, color: "text-amber-700" },
        ].map(s => (
          <div key={s.label} className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <p className="text-xs text-gray-500">{s.label}</p>
            <p className={`text-xl font-semibold mt-1 ${s.color}`}>{s.value}</p>
          </div>
        ))}
      </div>

      {/* Filter */}
      <div className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div className="flex flex-wrap gap-3 items-center">
          <div className="flex items-center gap-2 flex-1 min-w-40 border border-gray-200 rounded-lg px-3 py-1.5">
            <Search size={14} className="text-gray-400" />
            <input value={search} onChange={e => setSearch(e.target.value)} type="text" placeholder="Search by ID, client, fleet..." className="flex-1 text-sm outline-none placeholder-gray-400" />
          </div>
          <input type="date" className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none" />
          <select className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none text-gray-700">
            <option value="">All Status</option>
            <option>Completed</option>
            <option>In Transit</option>
            <option>Pending</option>
            <option>Cancelled</option>
          </select>
          <select className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none text-gray-700">
            <option value="">All Fleets</option>
            <option>FSLD-0001</option>
            <option>TRAWB-0001</option>
          </select>
        </div>
      </div>

      {/* Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50">
                {["DO ID", "Date", "Client", "Fleet", "Driver", "Route", "Distance", "Uang Jalan", "Income", "Status", "Actions"].map(h => (
                  <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {deliveryOrders.filter(d =>
                !search || d.id.toLowerCase().includes(search.toLowerCase()) ||
                d.client.toLowerCase().includes(search.toLowerCase()) ||
                d.fleet.toLowerCase().includes(search.toLowerCase())
              ).map(d => (
                <tr key={d.id} className="hover:bg-gray-50 transition-colors">
                  <td className="px-4 py-3 font-medium text-gray-800 whitespace-nowrap">{d.id}</td>
                  <td className="px-4 py-3 text-gray-600 whitespace-nowrap">{d.date}</td>
                  <td className="px-4 py-3 text-gray-700 whitespace-nowrap">{d.client}</td>
                  <td className="px-4 py-3 font-medium text-gray-700 whitespace-nowrap">{d.fleet}</td>
                  <td className="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">{d.driver}</td>
                  <td className="px-4 py-3 text-gray-600 whitespace-nowrap text-xs">{d.origin} → {d.dest}</td>
                  <td className="px-4 py-3 text-gray-700 whitespace-nowrap">{d.distance} km</td>
                  <td className="px-4 py-3 text-gray-700 whitespace-nowrap">Rp {d.uangJalan.toLocaleString()}</td>
                  <td className="px-4 py-3 font-medium text-gray-800 whitespace-nowrap">Rp {d.income.toLocaleString()}</td>
                  <td className="px-4 py-3 whitespace-nowrap">{doStatusBadge(d.status)}</td>
                  <td className="px-4 py-3 whitespace-nowrap"><ActionButtons /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        <div className="px-5 py-3 border-t border-gray-100 flex items-center justify-between">
          <span className="text-sm text-gray-500">Showing {deliveryOrders.length} of 142 records</span>
          <div className="flex items-center gap-1">
            {[1, 2, 3, "..."].map((p, i) => (
              <button key={i} className={`w-8 h-8 rounded-md text-sm flex items-center justify-center ${p === 1 ? "bg-blue-600 text-white" : "text-gray-600 hover:bg-gray-100"}`}>{p}</button>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}

// ─── Maintenance ───────────────────────────────────────────────────

const maintenanceRecords = [
  { id: "MNT-2026-0042", date: "14 Jun 2026", fleet: "FSLD-0003", plate: "B 1982 XY", type: "Oil Change", odometer: 82400, cost: 450000, desc: "Routine oil and filter change", status: "Done" },
  { id: "MNT-2026-0041", date: "13 Jun 2026", fleet: "FSLD-0007", plate: "B 4512 KL", type: "Tire Replacement", odometer: 68100, cost: 2800000, desc: "Replace all 6 tires", status: "Done" },
  { id: "MNT-2026-0040", date: "12 Jun 2026", fleet: "TRAWB-0003", plate: "B 8941 RS", type: "Engine Service", odometer: 142000, cost: 3200000, desc: "Major engine overhaul", status: "In Progress" },
  { id: "MNT-2026-0039", date: "10 Jun 2026", fleet: "FSLD-0006", plate: "B 7812 GH", type: "Brake Service", odometer: 91200, cost: 1800000, desc: "Brake pad replacement - all wheels", status: "Done" },
  { id: "MNT-2026-0038", date: "08 Jun 2026", fleet: "FSLD-0002", plate: "B 2341 AB", type: "AC Service", odometer: 74200, cost: 650000, desc: "AC compressor regas", status: "Done" },
  { id: "MNT-2026-0037", date: "05 Jun 2026", fleet: "TRAWB-0001", plate: "B 9123 IJ", type: "Tire Rotation", odometer: 108500, cost: 250000, desc: "Front-rear tire rotation", status: "Done" },
];

function mntStatusBadge(status: string) {
  const map: Record<string, string> = {
    "Done": "bg-green-100 text-green-700",
    "In Progress": "bg-amber-100 text-amber-700",
    "Scheduled": "bg-blue-100 text-blue-700",
  };
  return <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${map[status] ?? "bg-gray-100 text-gray-600"}`}>{status}</span>;
}

export function Maintenance() {
  return (
    <div className="p-6 space-y-5">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-gray-900">Maintenance</h1>
          <p className="text-sm text-gray-500 mt-1">Track and manage fleet maintenance records.</p>
        </div>
        <div className="flex items-center gap-2">
          <button className="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm text-gray-700 hover:bg-gray-50">
            <Download size={14} />
            Export
          </button>
          <button className="flex items-center gap-2 px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-600 transition-colors">
            <Plus size={15} />
            Add Maintenance
          </button>
        </div>
      </div>

      {/* Summary */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {[
          { label: "This Month", value: "18 records", color: "text-blue-700" },
          { label: "In Progress", value: maintenanceRecords.filter(m => m.status === "In Progress").length, color: "text-amber-700" },
          { label: "Total Cost (Jun)", value: "Rp 34.2M", color: "text-red-600" },
          { label: "Fleets Under Maintenance", value: "5", color: "text-purple-700" },
        ].map(s => (
          <div key={s.label} className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <p className="text-xs text-gray-500">{s.label}</p>
            <p className={`text-xl font-semibold mt-1 ${s.color}`}>{s.value}</p>
          </div>
        ))}
      </div>

      {/* Filter */}
      <div className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div className="flex flex-wrap gap-3 items-center">
          <div className="flex items-center gap-2 flex-1 min-w-40 border border-gray-200 rounded-lg px-3 py-1.5">
            <Search size={14} className="text-gray-400" />
            <input type="text" placeholder="Search fleet, type..." className="flex-1 text-sm outline-none placeholder-gray-400" />
          </div>
          <input type="date" className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none" />
          <select className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none text-gray-700">
            <option value="">All Types</option>
            <option>Oil Change</option>
            <option>Tire Replacement</option>
            <option>Engine Service</option>
            <option>Brake Service</option>
          </select>
          <select className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none text-gray-700">
            <option value="">All Status</option>
            <option>Done</option>
            <option>In Progress</option>
            <option>Scheduled</option>
          </select>
        </div>
      </div>

      {/* Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50">
                {["MNT ID", "Date", "Fleet", "Plate", "Type", "Odometer", "Cost", "Description", "Status", "Actions"].map(h => (
                  <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {maintenanceRecords.map(m => (
                <tr key={m.id} className="hover:bg-gray-50 transition-colors">
                  <td className="px-4 py-3 font-mono text-xs text-gray-500">{m.id}</td>
                  <td className="px-4 py-3 text-gray-700 whitespace-nowrap">{m.date}</td>
                  <td className="px-4 py-3 font-medium text-gray-800">{m.fleet}</td>
                  <td className="px-4 py-3 text-gray-600">{m.plate}</td>
                  <td className="px-4 py-3">
                    <span className="px-2 py-0.5 bg-amber-50 text-amber-700 rounded text-xs font-medium">{m.type}</span>
                  </td>
                  <td className="px-4 py-3 text-gray-600">{m.odometer.toLocaleString()} km</td>
                  <td className="px-4 py-3 font-medium text-gray-800">Rp {m.cost.toLocaleString()}</td>
                  <td className="px-4 py-3 text-gray-500 text-xs max-w-40 truncate" title={m.desc}>{m.desc}</td>
                  <td className="px-4 py-3">{mntStatusBadge(m.status)}</td>
                  <td className="px-4 py-3"><ActionButtons /></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        <div className="px-5 py-3 border-t border-gray-100 flex items-center justify-between">
          <span className="text-sm text-gray-500">Showing 6 of 18 records</span>
          <div className="flex items-center gap-1">
            {[1, 2, 3].map(p => (
              <button key={p} className={`w-8 h-8 rounded-md text-sm flex items-center justify-center ${p === 1 ? "bg-blue-600 text-white" : "text-gray-600 hover:bg-gray-100"}`}>{p}</button>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
