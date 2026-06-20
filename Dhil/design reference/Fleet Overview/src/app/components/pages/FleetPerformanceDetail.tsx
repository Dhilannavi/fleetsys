import { useParams, Link } from "react-router";
import { useState } from "react";
import { ArrowLeft, Download, DollarSign, TrendingUp, Truck, Wrench, MapPin, ClipboardList } from "lucide-react";
import { AreaChart, Area, BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, PieChart, Pie, Cell } from "recharts";

const monthlyData = [
  { month: "Jan", revenue: 10200000, expense: 7100000 },
  { month: "Feb", revenue: 11500000, expense: 7800000 },
  { month: "Mar", revenue: 12800000, expense: 8200000 },
  { month: "Apr", revenue: 11200000, expense: 7500000 },
  { month: "May", revenue: 13400000, expense: 8800000 },
  { month: "Jun", revenue: 12000000, expense: 7900000 },
];

const distanceData = [
  { month: "Jan", distance: 520 },
  { month: "Feb", distance: 560 },
  { month: "Mar", distance: 610 },
  { month: "Apr", distance: 490 },
  { month: "May", distance: 650 },
  { month: "Jun", distance: 580 },
];

const expenseComp = [
  { name: "Uang Jalan", value: 35000000, color: "#3b82f6" },
  { name: "Maintenance", value: 13200000, color: "#f59e0b" },
];

const deliveryOrders = [
  { date: "12 Jun 2026", client: "PT Maju Jaya", origin: "Surabaya", dest: "Jakarta", distance: 780, uangJalan: 2800000, income: 4500000, status: "Completed" },
  { date: "08 Jun 2026", client: "CV Berkah", origin: "Jakarta", dest: "Bandung", distance: 180, uangJalan: 800000, income: 1500000, status: "Completed" },
  { date: "02 Jun 2026", client: "PT Sinar Mas", origin: "Semarang", dest: "Yogyakarta", distance: 140, uangJalan: 650000, income: 1200000, status: "Completed" },
  { date: "25 May 2026", client: "PT Indah Cargo", origin: "Surabaya", dest: "Malang", distance: 90, uangJalan: 400000, income: 800000, status: "In Transit" },
];

const maintenanceHistory = [
  { date: "14 Jun 2026", type: "Oil Change", odometer: 82400, cost: 450000, desc: "Routine oil and filter change" },
  { date: "22 May 2026", type: "Tire Rotation", odometer: 79800, cost: 250000, desc: "Front-rear tire rotation" },
  { date: "10 Apr 2026", type: "Brake Service", odometer: 76200, cost: 1800000, desc: "Brake pad replacement - all wheels" },
  { date: "15 Mar 2026", type: "Engine Service", odometer: 72500, cost: 3200000, desc: "Major engine service and tune-up" },
];

function statusBadge(status: string) {
  const map: Record<string, string> = {
    "In Transit": "bg-blue-100 text-blue-700",
    "Completed": "bg-green-100 text-green-700",
    "Pending": "bg-amber-100 text-amber-700",
  };
  return <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${map[status] ?? "bg-gray-100 text-gray-600"}`}>{status}</span>;
}

export function FleetPerformanceDetail() {
  const { id } = useParams();
  const [activeTab, setActiveTab] = useState<"summary" | "deliveries" | "maintenance">("summary");

  const fleetId = id ?? "FSLD-0001";

  return (
    <div className="p-6 space-y-5">
      {/* Breadcrumb */}
      <div className="flex items-center gap-2">
        <Link to="/fleet-overview" className="flex items-center gap-1.5 text-sm text-blue-600 hover:underline">
          <ArrowLeft size={14} />
          Fleet Overview
        </Link>
        <span className="text-gray-400">/</span>
        <span className="text-sm text-gray-600">{fleetId}</span>
      </div>

      {/* Header */}
      <div className="flex items-start justify-between">
        <h1 className="text-gray-900">Fleet Performance Detail</h1>
        <button className="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm hover:bg-gray-50 text-gray-700">
          <Download size={14} />
          Export CSV
        </button>
      </div>

      {/* Fleet Info Card */}
      <div className="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <div className="flex flex-wrap items-center gap-6">
          <div className="p-3 bg-blue-50 rounded-xl">
            <Truck size={28} className="text-blue-600" />
          </div>
          <div className="grid grid-cols-2 md:grid-cols-5 gap-4 flex-1 text-sm">
            {[
              { label: "Fleet Number", value: fleetId },
              { label: "Plate Number", value: "B 1234 XY" },
              { label: "Vehicle Type", value: "FUSO-LONG" },
              { label: "Brand", value: "HINO RANGER-BG J-" },
              { label: "Status", value: "Active" },
            ].map(f => (
              <div key={f.label}>
                <p className="text-xs text-gray-400 mb-0.5">{f.label}</p>
                {f.label === "Status" ? (
                  <span className="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">Active</span>
                ) : (
                  <p className="font-medium text-gray-800">{f.value}</p>
                )}
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Filters */}
      <div className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div className="flex flex-wrap gap-3 text-sm items-center">
          <div className="flex items-center gap-2">
            <label className="text-gray-500">Start:</label>
            <input type="date" defaultValue="2026-01-01" className="border border-gray-200 rounded-lg px-3 py-1.5 outline-none" />
          </div>
          <div className="flex items-center gap-2">
            <label className="text-gray-500">End:</label>
            <input type="date" defaultValue="2026-06-15" className="border border-gray-200 rounded-lg px-3 py-1.5 outline-none" />
          </div>
          <select className="border border-gray-200 rounded-lg px-3 py-1.5 outline-none text-gray-700">
            <option value="">All Clients</option>
            <option>PT Maju Jaya</option>
            <option>CV Berkah</option>
          </select>
          <select className="border border-gray-200 rounded-lg px-3 py-1.5 outline-none text-gray-700">
            <option value="">DO Status</option>
            <option>Completed</option>
            <option>In Transit</option>
            <option>Pending</option>
          </select>
          <select className="border border-gray-200 rounded-lg px-3 py-1.5 outline-none text-gray-700">
            <option value="">Maintenance Type</option>
            <option>Oil Change</option>
            <option>Engine Service</option>
          </select>
          <button className="px-4 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Apply</button>
        </div>
      </div>

      {/* KPI Cards */}
      <div className="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-8 gap-3">
        {[
          { label: "Revenue", value: "Rp 71.1M", icon: <DollarSign size={14} className="text-green-600" />, bg: "bg-green-50" },
          { label: "Total Expense", value: "Rp 48.2M", icon: <TrendingUp size={14} className="text-red-500" />, bg: "bg-red-50" },
          { label: "Uang Jalan", value: "Rp 35.0M", icon: <MapPin size={14} className="text-blue-600" />, bg: "bg-blue-50" },
          { label: "Maintenance Cost", value: "Rp 13.2M", icon: <Wrench size={14} className="text-amber-600" />, bg: "bg-amber-50" },
          { label: "Op. Margin", value: "Rp 22.9M", icon: <TrendingUp size={14} className="text-indigo-600" />, bg: "bg-indigo-50" },
          { label: "Total Distance", value: "3,410 km", icon: <MapPin size={14} className="text-purple-600" />, bg: "bg-purple-50" },
          { label: "Delivery Orders", value: "18", icon: <ClipboardList size={14} className="text-sky-600" />, bg: "bg-sky-50" },
          { label: "Maintenance", value: "4 records", icon: <Wrench size={14} className="text-orange-600" />, bg: "bg-orange-50" },
        ].map(k => (
          <div key={k.label} className="bg-white rounded-xl p-3.5 shadow-sm border border-gray-100">
            <div className={`inline-flex p-1.5 rounded-lg ${k.bg} mb-2`}>{k.icon}</div>
            <p className="text-xs text-gray-400">{k.label}</p>
            <p className="font-semibold text-gray-800 text-sm mt-0.5">{k.value}</p>
          </div>
        ))}
      </div>

      {/* Charts */}
      <div className="grid grid-cols-1 xl:grid-cols-3 gap-5">
        <div className="xl:col-span-2 bg-white rounded-xl p-5 shadow-sm border border-gray-100">
          <h3 className="text-gray-900 mb-4">Revenue vs Expense by Month</h3>
          <ResponsiveContainer width="100%" height={200}>
            <AreaChart data={monthlyData} margin={{ top: 5, right: 10, left: 0, bottom: 0 }}>
              <defs>
                <linearGradient id="fRevGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#2563eb" stopOpacity={0.15} />
                  <stop offset="95%" stopColor="#2563eb" stopOpacity={0} />
                </linearGradient>
                <linearGradient id="fExpGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#ef4444" stopOpacity={0.15} />
                  <stop offset="95%" stopColor="#ef4444" stopOpacity={0} />
                </linearGradient>
              </defs>
              <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
              <XAxis dataKey="month" tick={{ fontSize: 12, fill: "#6b7280" }} axisLine={false} tickLine={false} />
              <YAxis tick={{ fontSize: 11, fill: "#6b7280" }} axisLine={false} tickLine={false} tickFormatter={v => `${(v / 1000000).toFixed(0)}M`} />
              <Tooltip formatter={(v: number) => `Rp ${(v / 1000000).toFixed(1)}M`} />
              <Area type="monotone" dataKey="revenue" stroke="#2563eb" strokeWidth={2} fill="url(#fRevGrad)" name="Revenue" />
              <Area type="monotone" dataKey="expense" stroke="#ef4444" strokeWidth={2} fill="url(#fExpGrad)" name="Expense" />
            </AreaChart>
          </ResponsiveContainer>
        </div>

        <div className="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
          <h3 className="text-gray-900 mb-4">Expense Composition</h3>
          <ResponsiveContainer width="100%" height={130}>
            <PieChart>
              <Pie data={expenseComp} cx="50%" cy="50%" innerRadius={35} outerRadius={55} dataKey="value" paddingAngle={3}>
                {expenseComp.map((e, i) => <Cell key={i} fill={e.color} />)}
              </Pie>
              <Tooltip formatter={(v: number) => `Rp ${(v / 1000000).toFixed(1)}M`} />
            </PieChart>
          </ResponsiveContainer>
          <div className="space-y-2 mt-2">
            {expenseComp.map(e => (
              <div key={e.name} className="flex items-center justify-between text-sm">
                <div className="flex items-center gap-2">
                  <span className="w-3 h-3 rounded-full" style={{ backgroundColor: e.color }} />
                  <span className="text-gray-600">{e.name}</span>
                </div>
                <span className="font-medium text-gray-800">Rp {(e.value / 1000000).toFixed(1)}M</span>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Distance Trend */}
      <div className="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <h3 className="text-gray-900 mb-4">Distance Trend by Month</h3>
        <ResponsiveContainer width="100%" height={150}>
          <BarChart data={distanceData} margin={{ top: 5, right: 10, left: 0, bottom: 0 }}>
            <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
            <XAxis dataKey="month" tick={{ fontSize: 12, fill: "#6b7280" }} axisLine={false} tickLine={false} />
            <YAxis tick={{ fontSize: 11, fill: "#6b7280" }} axisLine={false} tickLine={false} tickFormatter={v => `${v}km`} />
            <Tooltip formatter={(v: number) => `${v} km`} />
            <Bar dataKey="distance" fill="#818cf8" radius={[4, 4, 0, 0]} name="Distance" />
          </BarChart>
        </ResponsiveContainer>
      </div>

      {/* Tabs */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="flex border-b border-gray-100">
          {(["summary", "deliveries", "maintenance"] as const).map(tab => (
            <button
              key={tab}
              onClick={() => setActiveTab(tab)}
              className={`px-5 py-3 text-sm font-medium transition-colors border-b-2 ${
                activeTab === tab
                  ? "border-blue-600 text-blue-600"
                  : "border-transparent text-gray-500 hover:text-gray-700"
              }`}
            >
              {tab === "summary" ? "Summary" : tab === "deliveries" ? "Delivery Order History" : "Maintenance History"}
            </button>
          ))}
        </div>

        {activeTab === "summary" && (
          <div className="p-5 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            {[
              { label: "Period", value: "Jan – Jun 2026" },
              { label: "Fleet Number", value: fleetId },
              { label: "Total Delivery Orders", value: "18 orders" },
              { label: "Total Maintenance Records", value: "4 records" },
              { label: "Total Revenue", value: "Rp 71.1M" },
              { label: "Total Expense", value: "Rp 48.2M" },
              { label: "Operational Margin", value: "Rp 22.9M (32.2%)" },
              { label: "Total Distance", value: "3,410 km" },
            ].map(f => (
              <div key={f.label} className="bg-gray-50 rounded-lg p-3">
                <p className="text-xs text-gray-400 mb-0.5">{f.label}</p>
                <p className="font-medium text-gray-800">{f.value}</p>
              </div>
            ))}
          </div>
        )}

        {activeTab === "deliveries" && (
          <div className="overflow-x-auto">
            {deliveryOrders.length === 0 ? (
              <div className="flex flex-col items-center py-16 text-gray-400">
                <ClipboardList size={40} className="mb-3 opacity-30" />
                <p>No delivery orders found for selected period.</p>
              </div>
            ) : (
              <table className="w-full text-sm">
                <thead>
                  <tr className="border-b border-gray-100 bg-gray-50">
                    {["Date", "Client", "Loading Area", "Destination", "Distance", "Uang Jalan", "Income", "Status"].map(h => (
                      <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                    ))}
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-50">
                  {deliveryOrders.map((d, i) => (
                    <tr key={i} className="hover:bg-gray-50">
                      <td className="px-4 py-3 text-gray-700">{d.date}</td>
                      <td className="px-4 py-3 text-gray-700">{d.client}</td>
                      <td className="px-4 py-3 text-gray-600">{d.origin}</td>
                      <td className="px-4 py-3 text-gray-600">{d.dest}</td>
                      <td className="px-4 py-3 text-gray-700">{d.distance} km</td>
                      <td className="px-4 py-3 text-gray-700">Rp {d.uangJalan.toLocaleString()}</td>
                      <td className="px-4 py-3 font-medium text-gray-800">Rp {d.income.toLocaleString()}</td>
                      <td className="px-4 py-3">{statusBadge(d.status)}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            )}
          </div>
        )}

        {activeTab === "maintenance" && (
          <div className="overflow-x-auto">
            {maintenanceHistory.length === 0 ? (
              <div className="flex flex-col items-center py-16 text-gray-400">
                <Wrench size={40} className="mb-3 opacity-30" />
                <p>No maintenance records found for selected period.</p>
              </div>
            ) : (
              <table className="w-full text-sm">
                <thead>
                  <tr className="border-b border-gray-100 bg-gray-50">
                    {["Date", "Maintenance Type", "Odometer", "Maintenance Cost", "Description"].map(h => (
                      <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                    ))}
                  </tr>
                </thead>
                <tbody className="divide-y divide-gray-50">
                  {maintenanceHistory.map((m, i) => (
                    <tr key={i} className="hover:bg-gray-50">
                      <td className="px-4 py-3 text-gray-700">{m.date}</td>
                      <td className="px-4 py-3">
                        <span className="px-2 py-0.5 bg-amber-50 text-amber-700 rounded-md text-xs font-medium">{m.type}</span>
                      </td>
                      <td className="px-4 py-3 text-gray-700">{m.odometer.toLocaleString()} km</td>
                      <td className="px-4 py-3 font-medium text-gray-800">Rp {m.cost.toLocaleString()}</td>
                      <td className="px-4 py-3 text-gray-500">{m.desc}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            )}
          </div>
        )}
      </div>
    </div>
  );
}
