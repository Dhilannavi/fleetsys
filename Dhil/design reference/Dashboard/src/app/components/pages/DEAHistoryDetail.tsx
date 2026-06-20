import { useParams, Link } from "react-router";
import { ArrowLeft, Download, TrendingUp, CheckCircle, XCircle, DollarSign } from "lucide-react";

const detailResults = [
  { fleet: "FSLD-0001", plate: "B 1234 XY", cost: 42500000, revenue: 68000000, distance: 3200, score: 1.000, status: "Efficient", peers: "-", idealCost: 42500000, savings: 0 },
  { fleet: "FSLD-0002", plate: "B 2341 AB", cost: 38000000, revenue: 55000000, distance: 2800, score: 0.921, status: "Quite Efficient", peers: "FSLD-0001", idealCost: 35008000, savings: 2992000 },
  { fleet: "FSLD-0003", plate: "B 1982 XY", cost: 51000000, revenue: 61000000, distance: 2600, score: 0.734, status: "Inefficient", peers: "FSLD-0001, FSLD-0005", idealCost: 37434000, savings: 13566000 },
  { fleet: "FSLD-0004", plate: "B 5123 CD", cost: 44000000, revenue: 72000000, distance: 3500, score: 1.000, status: "Efficient", peers: "-", idealCost: 44000000, savings: 0 },
  { fleet: "FSLD-0005", plate: "B 3391 EF", cost: 36000000, revenue: 64000000, distance: 3100, score: 1.000, status: "Efficient", peers: "-", idealCost: 36000000, savings: 0 },
  { fleet: "FSLD-0006", plate: "B 7812 GH", cost: 58000000, revenue: 60000000, distance: 2400, score: 0.621, status: "Inefficient", peers: "FSLD-0001, FSLD-0004", idealCost: 36018000, savings: 21982000 },
  { fleet: "TRAWB-0001", plate: "B 9123 IJ", cost: 72000000, revenue: 105000000, distance: 4800, score: 0.961, status: "Quite Efficient", peers: "FSLD-0004", idealCost: 69192000, savings: 2808000 },
];

function statusBadge(status: string) {
  const map: Record<string, string> = {
    "Efficient": "bg-green-100 text-green-700 border border-green-200",
    "Quite Efficient": "bg-blue-100 text-blue-700 border border-blue-200",
    "Inefficient": "bg-red-100 text-red-700 border border-red-200",
  };
  return (
    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${map[status] ?? "bg-gray-100 text-gray-600"}`}>
      {status}
    </span>
  );
}

function scoreBar(score: number) {
  const color = score >= 1 ? "bg-green-500" : score >= 0.85 ? "bg-blue-500" : "bg-red-500";
  return (
    <div className="flex items-center gap-2">
      <div className="w-16 bg-gray-100 rounded-full h-1.5">
        <div className={`h-1.5 rounded-full ${color}`} style={{ width: `${score * 100}%` }} />
      </div>
      <span className="text-sm font-medium">{score.toFixed(3)}</span>
    </div>
  );
}

const totalSavings = detailResults.reduce((s, r) => s + r.savings, 0);
const efficient = detailResults.filter(r => r.status === "Efficient").length;
const inefficient = detailResults.filter(r => r.status === "Inefficient").length;
const avgEff = (detailResults.reduce((s, r) => s + r.score, 0) / detailResults.length * 100).toFixed(1);

export function DEAHistoryDetail() {
  const { id } = useParams();

  return (
    <div className="p-6 space-y-5">
      {/* Breadcrumb */}
      <div className="flex items-center gap-2">
        <Link to="/dea/history" className="flex items-center gap-1.5 text-sm text-blue-600 hover:underline">
          <ArrowLeft size={14} />
          DEA History
        </Link>
        <span className="text-gray-400">/</span>
        <span className="text-sm text-gray-600">{id ?? "DEA-2026-024"}</span>
      </div>

      {/* Header */}
      <div className="flex items-start justify-between">
        <div>
          <h1 className="text-gray-900">DEA Analysis Detail</h1>
          <p className="text-sm text-gray-500 mt-1">Stored analysis results — read only view.</p>
        </div>
        <button className="flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm hover:bg-gray-50 transition-colors text-gray-700">
          <Download size={14} />
          Export CSV
        </button>
      </div>

      {/* Analysis Info */}
      <div className="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
          {[
            { label: "Analysis Date", value: "10 Jun 2026" },
            { label: "Period", value: "Jan – May 2026" },
            { label: "Total DMU", value: `${detailResults.length} vehicles` },
            { label: "Created By", value: "Administrator" },
          ].map(f => (
            <div key={f.label}>
              <p className="text-xs text-gray-400 mb-0.5">{f.label}</p>
              <p className="font-medium text-gray-800">{f.value}</p>
            </div>
          ))}
        </div>
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
        {[
          { label: "Average Efficiency", value: `${avgEff}%`, icon: <TrendingUp size={18} className="text-blue-600" />, color: "bg-blue-50" },
          { label: "Efficient Armada", value: efficient, icon: <CheckCircle size={18} className="text-green-600" />, color: "bg-green-50" },
          { label: "Inefficient Armada", value: inefficient, icon: <XCircle size={18} className="text-red-500" />, color: "bg-red-50" },
          { label: "Total Potential Savings", value: `Rp ${(totalSavings / 1000000).toFixed(1)}M`, icon: <DollarSign size={18} className="text-amber-600" />, color: "bg-amber-50" },
        ].map(c => (
          <div key={c.label} className="bg-white rounded-xl p-5 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
              <p className="text-xs text-gray-500">{c.label}</p>
              <p className="text-xl font-semibold text-gray-900 mt-1">{c.value}</p>
            </div>
            <div className={`p-2.5 rounded-lg ${c.color}`}>{c.icon}</div>
          </div>
        ))}
      </div>

      {/* Results Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div className="px-5 py-4 border-b border-gray-100">
          <h3 className="text-gray-900">Analysis Results</h3>
        </div>
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead>
              <tr className="border-b border-gray-100 bg-gray-50">
                {["Fleet No.", "Plate", "Op. Cost", "Revenue", "Distance", "Efficiency", "Status", "Peers", "Ideal Cost", "Savings"].map(h => (
                  <th key={h} className="text-left px-4 py-3 text-xs font-semibold text-gray-500 whitespace-nowrap">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y divide-gray-50">
              {detailResults.map(r => (
                <tr key={r.fleet} className="hover:bg-gray-50 transition-colors">
                  <td className="px-4 py-3 font-medium text-gray-800">{r.fleet}</td>
                  <td className="px-4 py-3 text-gray-600">{r.plate}</td>
                  <td className="px-4 py-3 text-gray-700">Rp {(r.cost / 1000000).toFixed(1)}M</td>
                  <td className="px-4 py-3 text-gray-700">Rp {(r.revenue / 1000000).toFixed(1)}M</td>
                  <td className="px-4 py-3 text-gray-700">{r.distance.toLocaleString()} km</td>
                  <td className="px-4 py-3">{scoreBar(r.score)}</td>
                  <td className="px-4 py-3">{statusBadge(r.status)}</td>
                  <td className="px-4 py-3 text-gray-500 text-xs max-w-28 truncate" title={r.peers}>{r.peers}</td>
                  <td className="px-4 py-3 text-gray-700">Rp {(r.idealCost / 1000000).toFixed(1)}M</td>
                  <td className="px-4 py-3">
                    {r.savings > 0 ? (
                      <span className="text-red-600 font-medium">Rp {(r.savings / 1000000).toFixed(2)}M</span>
                    ) : (
                      <span className="text-gray-400">—</span>
                    )}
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
