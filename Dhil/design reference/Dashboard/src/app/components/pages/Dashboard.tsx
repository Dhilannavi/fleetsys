import { Link } from "react-router";
import {
  Truck, CheckCircle, Wrench, ClipboardList, DollarSign,
  TrendingUp, TrendingDown, Plus, BarChart2, Map, Activity
} from "lucide-react";
import {
  AreaChart, Area, BarChart, Bar, XAxis, YAxis, CartesianGrid,
  Tooltip, ResponsiveContainer, PieChart, Pie, Cell, Legend
} from "recharts";

const revenueData = [
  { month: "Jan", revenue: 285000000, expense: 198000000 },
  { month: "Feb", revenue: 312000000, expense: 215000000 },
  { month: "Mar", revenue: 298000000, expense: 210000000 },
  { month: "Apr", revenue: 342000000, expense: 228000000 },
  { month: "May", revenue: 376000000, expense: 244000000 },
  { month: "Jun", revenue: 358000000, expense: 238000000 },
];

const armadaStatusData = [
  { name: "Active", value: 28, color: "#16a34a" },
  { name: "Maintenance", value: 5, color: "#d97706" },
  { name: "Inactive", value: 2, color: "#6b7280" },
];

const recentDOs = [
  { id: "DO-2026-0156", client: "PT Maju Jaya", origin: "Surabaya", destination: "Jakarta", date: "15 Jun 2026", status: "In Transit" },
  { id: "DO-2026-0155", client: "CV Berkah", origin: "Jakarta", destination: "Bandung", date: "15 Jun 2026", status: "Completed" },
  { id: "DO-2026-0154", client: "PT Sinar Mas", origin: "Semarang", destination: "Yogyakarta", date: "14 Jun 2026", status: "Completed" },
  { id: "DO-2026-0153", client: "PT Indah Cargo", origin: "Surabaya", destination: "Malang", date: "14 Jun 2026", status: "Pending" },
];

const recentMaintenance = [
  { id: "MNT-2026-0042", fleet: "FSLD-0003", plate: "B 1982 XY", type: "Oil Change", date: "14 Jun 2026", cost: 450000 },
  { id: "MNT-2026-0041", fleet: "FSLD-0007", plate: "B 4512 KL", type: "Tire Replacement", date: "13 Jun 2026", cost: 2800000 },
  { id: "MNT-2026-0040", fleet: "TRAWB-0006", plate: "B 8941 RS", type: "Engine Service", date: "12 Jun 2026", cost: 3200000 },
];

function KPICard({ icon, label, value, sub, color }: { icon: React.ReactNode; label: string; value: string; sub?: string; color: string }) {
  return (
    <div className="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
      <div className="flex items-start justify-between">
        <div>
          <p className="text-sm text-gray-500">{label}</p>
          <p className="text-2xl font-semibold text-gray-900 mt-1">{value}</p>
          {sub && <p className="text-xs text-gray-400 mt-1">{sub}</p>}
        </div>
        <div className={`p-2.5 rounded-lg ${color}`}>
          {icon}
        </div>
      </div>
    </div>
  );
}

function formatRupiah(val: number) {
  if (val >= 1000000000) return `Rp ${(val / 1000000000).toFixed(1)}B`;
  if (val >= 1000000) return `Rp ${(val / 1000000).toFixed(0)}M`;
  return `Rp ${val.toLocaleString()}`;
}

function statusBadge(status: string) {
  const map: Record<string, string> = {
    "In Transit": "bg-blue-100 text-blue-700",
    "Completed": "bg-green-100 text-green-700",
    "Pending": "bg-amber-100 text-amber-700",
    "Cancelled": "bg-red-100 text-red-700",
  };
  return (
    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${map[status] ?? "bg-gray-100 text-gray-600"}`}>
      {status}
    </span>
  );
}

export function Dashboard() {
  return (
    <div className="p-6 space-y-6">
      {/* Header */}
      <div>
        <h1 className="text-gray-900">Dashboard</h1>
        <p className="text-sm text-gray-500 mt-1">
          Welcome back, <span className="font-medium text-gray-700">Administrator</span>. Here's your fleet operational overview.
        </p>
      </div>

      {/* KPI Cards */}
      <div className="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-7 gap-4">
        <KPICard icon={<Truck size={18} className="text-blue-600" />} label="Total Armada" value="35" sub="All vehicles" color="bg-blue-50" />
        <KPICard icon={<CheckCircle size={18} className="text-green-600" />} label="Active Armada" value="28" sub="On duty" color="bg-green-50" />
        <KPICard icon={<Wrench size={18} className="text-amber-600" />} label="Maintenance" value="5" sub="In service" color="bg-amber-50" />
        <KPICard icon={<ClipboardList size={18} className="text-purple-600" />} label="DOs This Month" value="142" sub="Delivery orders" color="bg-purple-50" />
        <KPICard icon={<DollarSign size={18} className="text-emerald-600" />} label="Total Revenue" value="Rp 358M" sub="This month" color="bg-emerald-50" />
        <KPICard icon={<TrendingDown size={18} className="text-red-500" />} label="Total Expense" value="Rp 238M" sub="This month" color="bg-red-50" />
        <KPICard icon={<TrendingUp size={18} className="text-indigo-600" />} label="Op. Margin" value="Rp 120M" sub="33.5% margin" color="bg-indigo-50" />
      </div>

      {/* Quick Actions */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {[
          { label: "Add Delivery Order", icon: <Plus size={18} />, to: "/ops/delivery-orders", color: "bg-blue-600 hover:bg-blue-700 text-white" },
          { label: "Add Maintenance", icon: <Wrench size={18} />, to: "/ops/maintenance", color: "bg-amber-500 hover:bg-amber-600 text-white" },
          { label: "Run DEA Analysis", icon: <BarChart2 size={18} />, to: "/dea/analysis", color: "bg-indigo-600 hover:bg-indigo-700 text-white" },
          { label: "View Fleet Overview", icon: <Map size={18} />, to: "/fleet-overview", color: "bg-green-600 hover:bg-green-700 text-white" },
        ].map(action => (
          <Link
            key={action.label}
            to={action.to}
            className={`flex items-center justify-center gap-2.5 px-4 py-3.5 rounded-xl text-sm font-medium transition-colors shadow-sm ${action.color}`}
          >
            {action.icon}
            {action.label}
          </Link>
        ))}
      </div>

      {/* Charts Row */}
      <div className="grid grid-cols-1 xl:grid-cols-3 gap-5">
        {/* Revenue vs Expense */}
        <div className="xl:col-span-2 bg-white rounded-xl p-5 shadow-sm border border-gray-100">
          <div className="flex items-center justify-between mb-4">
            <div>
              <h3 className="text-gray-900">Revenue vs Expense</h3>
              <p className="text-xs text-gray-500">Monthly comparison (2026)</p>
            </div>
            <Activity size={16} className="text-gray-400" />
          </div>
          <ResponsiveContainer width="100%" height={220}>
            <AreaChart data={revenueData} margin={{ top: 5, right: 10, left: 0, bottom: 0 }}>
              <defs>
                <linearGradient id="revGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#2563eb" stopOpacity={0.15} />
                  <stop offset="95%" stopColor="#2563eb" stopOpacity={0} />
                </linearGradient>
                <linearGradient id="expGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#ef4444" stopOpacity={0.15} />
                  <stop offset="95%" stopColor="#ef4444" stopOpacity={0} />
                </linearGradient>
              </defs>
              <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
              <XAxis dataKey="month" tick={{ fontSize: 12, fill: "#6b7280" }} axisLine={false} tickLine={false} />
              <YAxis tick={{ fontSize: 11, fill: "#6b7280" }} axisLine={false} tickLine={false} tickFormatter={v => `${(v / 1000000).toFixed(0)}M`} />
              <Tooltip formatter={(v: number) => formatRupiah(v)} />
              <Area type="monotone" dataKey="revenue" stroke="#2563eb" strokeWidth={2} fill="url(#revGrad)" name="Revenue" />
              <Area type="monotone" dataKey="expense" stroke="#ef4444" strokeWidth={2} fill="url(#expGrad)" name="Expense" />
            </AreaChart>
          </ResponsiveContainer>
        </div>

        {/* Armada Status Pie */}
        <div className="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
          <div className="flex items-center justify-between mb-4">
            <div>
              <h3 className="text-gray-900">Armada Status</h3>
              <p className="text-xs text-gray-500">35 vehicles total</p>
            </div>
          </div>
          <ResponsiveContainer width="100%" height={160}>
            <PieChart>
              <Pie data={armadaStatusData} cx="50%" cy="50%" innerRadius={45} outerRadius={70} dataKey="value" paddingAngle={3}>
                {armadaStatusData.map((entry, i) => (
                  <Cell key={i} fill={entry.color} />
                ))}
              </Pie>
              <Tooltip />
            </PieChart>
          </ResponsiveContainer>
          <div className="space-y-2 mt-2">
            {armadaStatusData.map(d => (
              <div key={d.name} className="flex items-center justify-between text-sm">
                <div className="flex items-center gap-2">
                  <span className="w-3 h-3 rounded-full" style={{ backgroundColor: d.color }} />
                  <span className="text-gray-600">{d.name}</span>
                </div>
                <span className="font-medium text-gray-900">{d.value}</span>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Recent Activity */}
      <div className="grid grid-cols-1 xl:grid-cols-2 gap-5">
        {/* Recent DOs */}
        <div className="bg-white rounded-xl shadow-sm border border-gray-100">
          <div className="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 className="text-gray-900">Recent Delivery Orders</h3>
            <Link to="/ops/delivery-orders" className="text-sm text-blue-600 hover:underline">View all</Link>
          </div>
          <div className="divide-y divide-gray-50">
            {recentDOs.map(d => (
              <div key={d.id} className="px-5 py-3 flex items-center justify-between">
                <div>
                  <p className="text-sm font-medium text-gray-800">{d.id}</p>
                  <p className="text-xs text-gray-500">{d.client} · {d.origin} → {d.destination}</p>
                </div>
                <div className="text-right">
                  {statusBadge(d.status)}
                  <p className="text-xs text-gray-400 mt-1">{d.date}</p>
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Recent Maintenance */}
        <div className="bg-white rounded-xl shadow-sm border border-gray-100">
          <div className="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 className="text-gray-900">Recent Maintenance</h3>
            <Link to="/ops/maintenance" className="text-sm text-blue-600 hover:underline">View all</Link>
          </div>
          <div className="divide-y divide-gray-50">
            {recentMaintenance.map(m => (
              <div key={m.id} className="px-5 py-3 flex items-center justify-between">
                <div>
                  <p className="text-sm font-medium text-gray-800">{m.fleet} — {m.plate}</p>
                  <p className="text-xs text-gray-500">{m.type}</p>
                </div>
                <div className="text-right">
                  <p className="text-sm font-medium text-gray-800">Rp {m.cost.toLocaleString()}</p>
                  <p className="text-xs text-gray-400">{m.date}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
