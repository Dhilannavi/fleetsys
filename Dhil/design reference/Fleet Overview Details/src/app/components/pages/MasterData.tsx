import { useState } from "react";
import { Plus, Search, Edit2, Trash2, Eye } from "lucide-react";

// ─── Shared helpers ───────────────────────────────────────────────

function TableShell({ title, sub, headers, children, count }: {
  title: string; sub: string; headers: string[]; children: React.ReactNode; count: number;
}) {
  return (
    <div className="p-6 space-y-5">
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-gray-900">{title}</h1>
          <p className="text-sm text-gray-500 mt-1">{sub}</p>
        </div>
        <button className="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
          <Plus size={15} />
          Add New
        </button>
      </div>

      <div className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div className="flex items-center gap-2">
          <Search size={15} className="text-gray-400" />
          <input type="text" placeholder={`Search ${title.toLowerCase()}...`} className="flex-1 text-sm outline-none placeholder-gray-400" />
        </div>
      </div>

      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50">
                {headers.map(h => (
                  <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">{children}</tbody>
          </table>
        </div>
        <div className="px-5 py-3 border-t border-gray-100 flex items-center justify-between">
          <span className="text-sm text-gray-500">Showing {Math.min(count, 10)} of {count} records</span>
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

function ActionButtons() {
  return (
    <div className="flex items-center gap-1.5">
      <button className="p-1.5 text-blue-600 hover:bg-blue-50 rounded-md transition-colors"><Eye size={14} /></button>
      <button className="p-1.5 text-gray-500 hover:bg-gray-100 rounded-md transition-colors"><Edit2 size={14} /></button>
      <button className="p-1.5 text-red-500 hover:bg-red-50 rounded-md transition-colors"><Trash2 size={14} /></button>
    </div>
  );
}

// ─── Clients ───────────────────────────────────────────────────────

const clients = [
  { id: "CLT-001", name: "PT Maju Jaya", contact: "Budi Santoso", phone: "0812-3456-7890", email: "budi@majujaya.co.id", city: "Jakarta", contracts: 3, status: "Active" },
  { id: "CLT-002", name: "CV Berkah Transport", contact: "Sari Dewi", phone: "0813-1234-5678", email: "sari@berkah.com", city: "Surabaya", contracts: 2, status: "Active" },
  { id: "CLT-003", name: "PT Sinar Mas Logistik", contact: "Ahmad Yusuf", phone: "0811-9876-5432", email: "ahmad@sinarmas.com", city: "Semarang", contracts: 5, status: "Active" },
  { id: "CLT-004", name: "PT Indah Cargo", contact: "Rina Wati", phone: "0815-5678-9012", email: "rina@indahcargo.com", city: "Bandung", contracts: 1, status: "Inactive" },
  { id: "CLT-005", name: "CV Lancar Jaya", contact: "Dedi Kurnia", phone: "0817-2345-6789", email: "dedi@lancarjaya.com", city: "Yogyakarta", contracts: 2, status: "Active" },
];

export function Clients() {
  return (
    <TableShell
      title="Clients"
      sub="Manage client data and their contracts."
      headers={["ID", "Name", "Contact Person", "Phone", "City", "Contracts", "Status", "Actions"]}
      count={clients.length}
    >
      {clients.map(c => (
        <tr key={c.id} className="hover:bg-gray-50 transition-colors">
          <td className="px-4 py-3 font-mono text-xs text-gray-500">{c.id}</td>
          <td className="px-4 py-3 font-medium text-gray-800">{c.name}</td>
          <td className="px-4 py-3 text-gray-600">{c.contact}</td>
          <td className="px-4 py-3 text-gray-600">{c.phone}</td>
          <td className="px-4 py-3 text-gray-600">{c.city}</td>
          <td className="px-4 py-3 text-gray-700">{c.contracts} contract{c.contracts !== 1 ? "s" : ""}</td>
          <td className="px-4 py-3">
            <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${c.status === "Active" ? "bg-green-100 text-green-700" : "bg-gray-100 text-gray-500"}`}>{c.status}</span>
          </td>
          <td className="px-4 py-3"><ActionButtons /></td>
        </tr>
      ))}
    </TableShell>
  );
}

// ─── Contracts ─────────────────────────────────────────────────────

const contracts = [
  { id: "CTR-2026-001", client: "PT Maju Jaya", startDate: "01 Jan 2026", endDate: "31 Dec 2026", rateKm: 15000, status: "Active" },
  { id: "CTR-2026-002", client: "CV Berkah Transport", startDate: "01 Feb 2026", endDate: "31 Jul 2026", rateKm: 12500, status: "Active" },
  { id: "CTR-2025-005", client: "PT Sinar Mas Logistik", startDate: "01 Mar 2025", endDate: "28 Feb 2026", rateKm: 18000, status: "Expired" },
  { id: "CTR-2026-003", client: "CV Lancar Jaya", startDate: "15 Mar 2026", endDate: "14 Mar 2027", rateKm: 13500, status: "Active" },
  { id: "CTR-2026-004", client: "PT Indah Cargo", startDate: "01 Apr 2026", endDate: "30 Sep 2026", rateKm: 14000, status: "Active" },
];

export function Contracts() {
  return (
    <TableShell
      title="Contracts"
      sub="Manage client contracts and pricing."
      headers={["Contract ID", "Client", "Start Date", "End Date", "Rate/km", "Status", "Actions"]}
      count={contracts.length}
    >
      {contracts.map(c => (
        <tr key={c.id} className="hover:bg-gray-50 transition-colors">
          <td className="px-4 py-3 font-mono text-xs text-gray-500">{c.id}</td>
          <td className="px-4 py-3 font-medium text-gray-800">{c.client}</td>
          <td className="px-4 py-3 text-gray-600">{c.startDate}</td>
          <td className="px-4 py-3 text-gray-600">{c.endDate}</td>
          <td className="px-4 py-3 text-gray-700">Rp {c.rateKm.toLocaleString()}/km</td>
          <td className="px-4 py-3">
            <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${
              c.status === "Active" ? "bg-green-100 text-green-700" :
              c.status === "Expired" ? "bg-red-100 text-red-600" :
              "bg-gray-100 text-gray-500"
            }`}>{c.status}</span>
          </td>
          <td className="px-4 py-3"><ActionButtons /></td>
        </tr>
      ))}
    </TableShell>
  );
}

// ─── Drivers ───────────────────────────────────────────────────────

const drivers = [
  { id: "DRV-001", name: "Hendra Wijaya", nik: "3271xx", license: "B1", phone: "0812-0001-1111", assigned: "FSLD-0001", status: "Active" },
  { id: "DRV-002", name: "Agus Susanto", nik: "3272xx", license: "B1", phone: "0813-0002-2222", assigned: "FSLD-0002", status: "Active" },
  { id: "DRV-003", name: "Bambang Sutrisno", nik: "3273xx", license: "B2", phone: "0814-0003-3333", assigned: "TRAWB-0001", status: "Active" },
  { id: "DRV-004", name: "Slamet Raharjo", nik: "3274xx", license: "B2", phone: "0815-0004-4444", assigned: "TRAWB-0002", status: "Active" },
  { id: "DRV-005", name: "Darmawan Putra", nik: "3275xx", license: "B1", phone: "0816-0005-5555", assigned: "-", status: "Inactive" },
  { id: "DRV-006", name: "Suharto Wibowo", nik: "3276xx", license: "B1", phone: "0817-0006-6666", assigned: "FSLD-0003", status: "Active" },
];

export function Drivers() {
  return (
    <TableShell
      title="Drivers"
      sub="Manage driver data and fleet assignments."
      headers={["ID", "Name", "NIK", "License", "Phone", "Assigned Fleet", "Status", "Actions"]}
      count={drivers.length}
    >
      {drivers.map(d => (
        <tr key={d.id} className="hover:bg-gray-50 transition-colors">
          <td className="px-4 py-3 font-mono text-xs text-gray-500">{d.id}</td>
          <td className="px-4 py-3 font-medium text-gray-800">{d.name}</td>
          <td className="px-4 py-3 text-gray-500 text-xs">{d.nik}</td>
          <td className="px-4 py-3">
            <span className="px-2 py-0.5 bg-blue-50 text-blue-700 rounded text-xs font-medium">{d.license}</span>
          </td>
          <td className="px-4 py-3 text-gray-600">{d.phone}</td>
          <td className="px-4 py-3 font-medium text-gray-700">{d.assigned}</td>
          <td className="px-4 py-3">
            <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${d.status === "Active" ? "bg-green-100 text-green-700" : "bg-gray-100 text-gray-500"}`}>{d.status}</span>
          </td>
          <td className="px-4 py-3"><ActionButtons /></td>
        </tr>
      ))}
    </TableShell>
  );
}

// ─── Armada ────────────────────────────────────────────────────────

const armadas = [
  { id: "FSLD-0001", plate: "B 1234 XY", type: "FUSO-LONG", brand: "HINO RANGER-BG J-1", year: 2019, odometer: 82400, driver: "Hendra Wijaya", status: "Active" },
  { id: "FSLD-0002", plate: "B 2341 AB", type: "FUSO-LONG", brand: "HINO RANGER-BG J-2", year: 2020, odometer: 74200, driver: "Agus Susanto", status: "Active" },
  { id: "FSLD-0003", plate: "B 1982 XY", type: "FUSO-LONG", brand: "HINO RANGER-FG 235 JS", year: 2018, odometer: 96100, driver: "Suharto Wibowo", status: "Maintenance" },
  { id: "FSLD-0004", plate: "B 5123 CD", type: "FUSO-LONG", brand: "HINO RANGER-FG 235 JS", year: 2021, odometer: 61300, driver: "—", status: "Active" },
  { id: "FSLD-0005", plate: "B 3391 EF", type: "FUSO-LONG", brand: "HINO RANGER-FG 235 JS", year: 2021, odometer: 58800, driver: "—", status: "Active" },
  { id: "TRAWB-0001", plate: "B 9123 IJ", type: "TRONTON-WB", brand: "HINO 235 JS", year: 2019, odometer: 108500, driver: "Bambang Sutrisno", status: "Active" },
  { id: "TRAWB-0002", plate: "B 4512 KL", type: "TRONTON-WB", brand: "HINO 235 JS", year: 2020, odometer: 92300, driver: "Slamet Raharjo", status: "Active" },
  { id: "TRAWB-0003", plate: "B 8941 RS", type: "TRONTON-WB", brand: "HINO/TIRO", year: 2017, odometer: 142000, driver: "—", status: "Inactive" },
];

export function Armada() {
  return (
    <TableShell
      title="Armada"
      sub="Manage all fleet vehicles and their information."
      headers={["Fleet No.", "Plate", "Vehicle Type", "Brand", "Year", "Odometer", "Driver", "Status", "Actions"]}
      count={armadas.length}
    >
      {armadas.map(a => (
        <tr key={a.id} className="hover:bg-gray-50 transition-colors">
          <td className="px-4 py-3 font-medium text-gray-800">{a.id}</td>
          <td className="px-4 py-3 text-gray-700">{a.plate}</td>
          <td className="px-4 py-3 text-gray-600">{a.type}</td>
          <td className="px-4 py-3 text-gray-600 text-xs">{a.brand}</td>
          <td className="px-4 py-3 text-gray-600">{a.year}</td>
          <td className="px-4 py-3 text-gray-600">{a.odometer.toLocaleString()} km</td>
          <td className="px-4 py-3 text-gray-600">{a.driver}</td>
          <td className="px-4 py-3">
            <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${
              a.status === "Active" ? "bg-green-100 text-green-700" :
              a.status === "Maintenance" ? "bg-amber-100 text-amber-700" :
              "bg-gray-100 text-gray-500"
            }`}>{a.status}</span>
          </td>
          <td className="px-4 py-3"><ActionButtons /></td>
        </tr>
      ))}
    </TableShell>
  );
}
