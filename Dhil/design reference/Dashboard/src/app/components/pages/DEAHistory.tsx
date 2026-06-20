import { Link } from "react-router";
import { History, BarChart2, TrendingUp, Search, Download, Trash2, Eye, Calendar } from "lucide-react";

const summaryCards = [
  { label: "Total Sessions", value: "24", icon: <History size={18} className="text-blue-600" />, color: "bg-blue-50" },
  { label: "Latest Analysis", value: "Jun 10, 2026", icon: <Calendar size={18} className="text-purple-600" />, color: "bg-purple-50" },
  { label: "Average Efficiency", value: "87.4%", icon: <TrendingUp size={18} className="text-green-600" />, color: "bg-green-50" },
  { label: "Total Efficient Armada", value: "68", icon: <BarChart2 size={18} className="text-indigo-600" />, color: "bg-indigo-50" },
];

const historyData = [
  { id: "DEA-2026-024", date: "10 Jun 2026", period: "Jan – May 2026", dmu: 10, avgEff: "91.2%", efficient: 7, inefficient: 3, createdBy: "Administrator" },
  { id: "DEA-2026-023", date: "15 May 2026", period: "Jan – Apr 2026", dmu: 10, avgEff: "88.7%", efficient: 6, inefficient: 4, createdBy: "Administrator" },
  { id: "DEA-2026-022", date: "12 Apr 2026", period: "Jan – Mar 2026", dmu: 10, avgEff: "85.3%", efficient: 5, inefficient: 5, createdBy: "Supervisor" },
  { id: "DEA-2026-021", date: "10 Mar 2026", period: "Jan – Feb 2026", dmu: 8, avgEff: "82.1%", efficient: 4, inefficient: 4, createdBy: "Administrator" },
  { id: "DEA-2026-020", date: "08 Feb 2026", period: "Jan 2026", dmu: 9, avgEff: "79.4%", efficient: 4, inefficient: 5, createdBy: "Supervisor" },
  { id: "DEA-2025-019", date: "05 Dec 2025", period: "Oct – Nov 2025", dmu: 10, avgEff: "86.8%", efficient: 6, inefficient: 4, createdBy: "Administrator" },
  { id: "DEA-2025-018", date: "02 Nov 2025", period: "Aug – Oct 2025", dmu: 10, avgEff: "84.2%", efficient: 5, inefficient: 5, createdBy: "Administrator" },
];

export function DEAHistory() {
  return (
    <div className="p-6 space-y-5">
      {/* Header */}
      <div>
        <h1 className="text-gray-900">DEA History</h1>
        <p className="text-sm text-gray-500 mt-1">View and manage previous DEA efficiency analysis sessions.</p>
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {summaryCards.map(c => (
          <div key={c.label} className="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-xs text-gray-500">{c.label}</p>
                <p className="text-xl font-semibold text-gray-900 mt-1">{c.value}</p>
              </div>
              <div className={`p-2.5 rounded-lg ${c.color}`}>{c.icon}</div>
            </div>
          </div>
        ))}
      </div>

      {/* Filter */}
      <div className="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <div className="flex flex-wrap gap-3">
          <div className="flex items-center gap-2 flex-1 min-w-48">
            <Search size={15} className="text-gray-400" />
            <input
              type="text"
              placeholder="Search by analysis period..."
              className="flex-1 text-sm outline-none text-gray-700 placeholder-gray-400"
            />
          </div>
          <div className="flex items-center gap-2">
            <input type="date" className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none focus:ring-2 focus:ring-blue-500" />
            <span className="text-gray-400 text-sm">to</span>
            <input type="date" className="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none focus:ring-2 focus:ring-blue-500" />
          </div>
          <button className="px-4 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors">
            Search
          </button>
        </div>
      </div>

      {/* Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50">
                {["Analysis Date", "Period", "Total DMU", "Avg Efficiency", "Efficient", "Inefficient", "Created By", "Actions"].map(h => (
                  <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {historyData.map(r => (
                <tr key={r.id} className="hover:bg-gray-50 transition-colors">
                  <td className="px-4 py-3">
                    <div className="font-medium text-gray-800">{r.date}</div>
                    <div className="text-xs text-gray-400">{r.id}</div>
                  </td>
                  <td className="px-4 py-3 text-gray-700">{r.period}</td>
                  <td className="px-4 py-3 text-gray-700">{r.dmu}</td>
                  <td className="px-4 py-3">
                    <span className="font-semibold text-blue-600">{r.avgEff}</span>
                  </td>
                  <td className="px-4 py-3">
                    <span className="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">{r.efficient} Efficient</span>
                  </td>
                  <td className="px-4 py-3">
                    <span className="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">{r.inefficient} Inefficient</span>
                  </td>
                  <td className="px-4 py-3 text-gray-600">{r.createdBy}</td>
                  <td className="px-4 py-3">
                    <div className="flex items-center gap-1.5">
                      <Link
                        to={`/dea/history/${r.id}`}
                        className="flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-600 rounded-md text-xs font-medium hover:bg-blue-100 transition-colors"
                      >
                        <Eye size={12} />
                        View
                      </Link>
                      <button className="flex items-center gap-1 px-2.5 py-1 bg-gray-50 text-gray-600 rounded-md text-xs font-medium hover:bg-gray-100 transition-colors">
                        <Download size={12} />
                        CSV
                      </button>
                      <button className="flex items-center gap-1 px-2.5 py-1 bg-red-50 text-red-600 rounded-md text-xs font-medium hover:bg-red-100 transition-colors">
                        <Trash2 size={12} />
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        <div className="px-5 py-3 border-t border-gray-100 flex items-center justify-between">
          <span className="text-sm text-gray-500">Showing 7 of 24 results</span>
          <div className="flex items-center gap-1">
            {[1, 2, 3, "..."].map((p, i) => (
              <button
                key={i}
                className={`w-8 h-8 rounded-md text-sm flex items-center justify-center ${p === 1 ? "bg-blue-600 text-white" : "text-gray-600 hover:bg-gray-100"}`}
              >
                {p}
              </button>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
