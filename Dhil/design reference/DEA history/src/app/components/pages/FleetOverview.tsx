import { Link } from "react-router";
import { Search, Filter, Trophy, TrendingUp, TrendingDown, Download } from "lucide-react";

const fleetData = [
  { fleet: "FSLD-0001", plate: "B 1234 XY", status: "Active", revenue: 68000000, expense: 42500000, margin: 25500000, distance: 3200, dos: 18, maintCost: 1500000 },
  { fleet: "FSLD-0002", plate: "B 2341 AB", status: "Active", revenue: 55000000, expense: 38000000, margin: 17000000, distance: 2800, dos: 14, maintCost: 2200000 },
  { fleet: "FSLD-0003", plate: "B 1982 XY", status: "Maintenance", revenue: 61000000, expense: 51000000, margin: 10000000, distance: 2600, dos: 12, maintCost: 8400000 },
  { fleet: "FSLD-0004", plate: "B 5123 CD", status: "Active", revenue: 72000000, expense: 44000000, margin: 28000000, distance: 3500, dos: 20, maintCost: 1800000 },
  { fleet: "FSLD-0005", plate: "B 3391 EF", status: "Active", revenue: 64000000, expense: 36000000, margin: 28000000, distance: 3100, dos: 17, maintCost: 900000 },
  { fleet: "FSLD-0006", plate: "B 7812 GH", status: "Active", revenue: 60000000, expense: 58000000, margin: 2000000, distance: 2400, dos: 11, maintCost: 9200000 },
  { fleet: "FSLD-0007", plate: "B 4512 KL", status: "Active", revenue: 58000000, expense: 41000000, margin: 17000000, distance: 2900, dos: 15, maintCost: 2100000 },
  { fleet: "TRAWB-0001", plate: "B 9123 IJ", status: "Active", revenue: 105000000, expense: 72000000, margin: 33000000, distance: 4800, dos: 22, maintCost: 3200000 },
  { fleet: "TRAWB-0002", plate: "B 4512 KL", status: "Active", revenue: 112000000, expense: 88000000, margin: 24000000, distance: 5000, dos: 24, maintCost: 4100000 },
  { fleet: "TRAWB-0003", plate: "B 8941 RS", status: "Inactive", revenue: 0, expense: 0, margin: 0, distance: 0, dos: 0, maintCost: 0 },
];

const totalRevenue = fleetData.reduce((s, f) => s + f.revenue, 0);
const totalExpense = fleetData.reduce((s, f) => s + f.expense, 0);
const totalMargin = fleetData.reduce((s, f) => s + f.margin, 0);
const totalDistance = fleetData.reduce((s, f) => s + f.distance, 0);
const totalDOs = fleetData.reduce((s, f) => s + f.dos, 0);
const totalMaint = fleetData.reduce((s, f) => s + f.maintCost, 0);

const topRevenue = [...fleetData].sort((a, b) => b.revenue - a.revenue)[0];
const highestExpense = [...fleetData].sort((a, b) => b.expense - a.expense)[0];
const bestMargin = [...fleetData].filter(f => f.margin > 0).sort((a, b) => b.margin - a.margin)[0];

function formatM(v: number) {
  return `Rp ${(v / 1000000).toFixed(1)}M`;
}

function statusBadge(s: string) {
  const map: Record<string, string> = {
    Active: "bg-green-100 text-green-700",
    Maintenance: "bg-amber-100 text-amber-700",
    Inactive: "bg-gray-100 text-gray-500",
  };
  return <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${map[s] ?? ""}`}>{s}</span>;
}

function marginColor(margin: number) {
  if (margin > 15000000) return "text-green-600 font-semibold";
  if (margin > 0) return "text-amber-600 font-semibold";
  return "text-red-600 font-semibold";
}

export function FleetOverview() {
  return (
    <div className="p-6 space-y-5">
      {/* Header */}
      <div className="flex items-start justify-between">
        <div>
          <h1 className="text-gray-900">Fleet Overview</h1>
          <p className="text-sm text-gray-500 mt-1">Monitor revenue, expenses, distance, and operational margin for each fleet.</p>
        </div>
        <button className="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm hover:bg-gray-50 text-gray-700">
          <Download size={14} />
          Export CSV
        </button>
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
        {[
          { label: "Total Revenue", value: formatM(totalRevenue), cls: "text-blue-700" },
          { label: "Total Expense", value: formatM(totalExpense), cls: "text-red-600" },
          { label: "Op. Margin", value: formatM(totalMargin), cls: "text-green-700" },
          { label: "Total Distance", value: `${totalDistance.toLocaleString()} km`, cls: "text-purple-700" },
          { label: "Total DOs", value: totalDOs, cls: "text-indigo-700" },
          { label: "Maintenance Cost", value: formatM(totalMaint), cls: "text-amber-700" },
        ].map(c => (
          <div key={c.label} className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <p className="text-xs text-gray-500">{c.label}</p>
            <p className={`text-lg font-semibold mt-1 ${c.cls}`}>{c.value}</p>
          </div>
        ))}
      </div>

      {/* Highlight Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {[
          { title: "Top Revenue Fleet", fleet: topRevenue.fleet, plate: topRevenue.plate, value: formatM(topRevenue.revenue), label: "Revenue", icon: <Trophy size={16} className="text-yellow-500" />, bg: "bg-yellow-50 border-yellow-200" },
          { title: "Highest Expense Fleet", fleet: highestExpense.fleet, plate: highestExpense.plate, value: formatM(highestExpense.expense), label: "Expense", icon: <TrendingDown size={16} className="text-red-500" />, bg: "bg-red-50 border-red-200" },
          { title: "Best Operational Margin", fleet: bestMargin.fleet, plate: bestMargin.plate, value: formatM(bestMargin.margin), label: "Margin", icon: <TrendingUp size={16} className="text-green-600" />, bg: "bg-green-50 border-green-200" },
        ].map(h => (
          <div key={h.title} className={`rounded-xl p-4 border ${h.bg}`}>
            <div className="flex items-center gap-2 mb-2">
              {h.icon}
              <span className="text-sm font-semibold text-gray-700">{h.title}</span>
            </div>
            <div className="flex items-center justify-between">
              <div>
                <p className="font-bold text-gray-900">{h.fleet}</p>
                <p className="text-xs text-gray-500">{h.plate}</p>
              </div>
              <div className="text-right">
                <p className="font-semibold text-gray-800">{h.value}</p>
                <p className="text-xs text-gray-500">{h.label}</p>
              </div>
            </div>
          </div>
        ))}
      </div>

      {/* Filter */}
      <div className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div className="flex flex-wrap gap-3 items-center">
          <div className="flex items-center gap-2 flex-1 min-w-40 border border-gray-200 rounded-lg px-3 py-1.5">
            <Search size={14} className="text-gray-400" />
            <input type="text" placeholder="Search fleet..." className="flex-1 text-sm outline-none placeholder-gray-400" />
          </div>
          <div className="flex items-center gap-2">
            <input type="date" className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none" />
            <span className="text-gray-400">to</span>
            <input type="date" className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none" />
          </div>
          <select className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none text-gray-700">
            <option value="">All Status</option>
            <option>Active</option>
            <option>Maintenance</option>
            <option>Inactive</option>
          </select>
          <button className="flex items-center gap-2 px-4 py-1.5 bg-blue-600 text-white text-sm rounded-lg">
            <Filter size={13} /> Filter
          </button>
        </div>
      </div>

      {/* Fleet Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50">
                {["Fleet No.", "Plate", "Status", "Revenue", "Expense", "Op. Margin", "Distance", "Total DO", "Maint. Cost", "Action"].map(h => (
                  <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {fleetData.map(f => (
                <tr key={f.fleet} className="hover:bg-gray-50 transition-colors">
                  <td className="px-4 py-3 font-medium text-gray-800">{f.fleet}</td>
                  <td className="px-4 py-3 text-gray-600">{f.plate}</td>
                  <td className="px-4 py-3">{statusBadge(f.status)}</td>
                  <td className="px-4 py-3 text-gray-700">{formatM(f.revenue)}</td>
                  <td className="px-4 py-3 text-gray-700">{formatM(f.expense)}</td>
                  <td className={`px-4 py-3 ${marginColor(f.margin)}`}>{formatM(f.margin)}</td>
                  <td className="px-4 py-3 text-gray-700">{f.distance.toLocaleString()} km</td>
                  <td className="px-4 py-3 text-gray-700">{f.dos}</td>
                  <td className="px-4 py-3 text-amber-600">{formatM(f.maintCost)}</td>
                  <td className="px-4 py-3">
                    <Link
                      to={`/fleet-overview/${f.fleet}`}
                      className="flex items-center gap-1 px-3 py-1 bg-blue-50 text-blue-600 rounded-md text-xs font-medium hover:bg-blue-100 transition-colors"
                    >
                      View Detail
                    </Link>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
