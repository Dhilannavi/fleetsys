import { useState } from "react";
import { TrendingUp, Info, Play, Filter } from "lucide-react";

const allArmada = [
  "FSLD-0001", "FSLD-0002", "FSLD-0003", "FSLD-0004", "FSLD-0005",
  "FSLD-0006", "FSLD-0007", "FSLD-0008", "TRAWB-0001", "TRAWB-0002",
];

const mockResults = [
  { fleet: "FSLD-0001", plate: "B 1234 XY", cost: 42500000, revenue: 68000000, distance: 3200, score: 1.000, status: "Efficient", peers: "-", idealCost: 42500000, savings: 0 },
  { fleet: "FSLD-0002", plate: "B 2341 AB", cost: 38000000, revenue: 55000000, distance: 2800, score: 0.921, status: "Quite Efficient", peers: "FSLD-0001", idealCost: 35008000, savings: 2992000 },
  { fleet: "FSLD-0003", plate: "B 1982 XY", cost: 51000000, revenue: 61000000, distance: 2600, score: 0.734, status: "Inefficient", peers: "FSLD-0001, FSLD-0005", idealCost: 37434000, savings: 13566000 },
  { fleet: "FSLD-0004", plate: "B 5123 CD", cost: 44000000, revenue: 72000000, distance: 3500, score: 1.000, status: "Efficient", peers: "-", idealCost: 44000000, savings: 0 },
  { fleet: "FSLD-0005", plate: "B 3391 EF", cost: 36000000, revenue: 64000000, distance: 3100, score: 1.000, status: "Efficient", peers: "-", idealCost: 36000000, savings: 0 },
  { fleet: "FSLD-0006", plate: "B 7812 GH", cost: 58000000, revenue: 60000000, distance: 2400, score: 0.621, status: "Inefficient", peers: "FSLD-0001, FSLD-0004", idealCost: 36018000, savings: 21982000 },
  { fleet: "TRAWB-0001", plate: "B 9123 IJ", cost: 72000000, revenue: 105000000, distance: 4800, score: 0.961, status: "Quite Efficient", peers: "FSLD-0004", idealCost: 69192000, savings: 2808000 },
  { fleet: "TRAWB-0002", plate: "B 4512 KL", cost: 88000000, revenue: 112000000, distance: 5000, score: 1.000, status: "Efficient", peers: "-", idealCost: 88000000, savings: 0 },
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
      <div className="flex-1 bg-gray-100 rounded-full h-1.5 w-16">
        <div className={`h-1.5 rounded-full ${color}`} style={{ width: `${score * 100}%` }} />
      </div>
      <span className="text-sm font-medium">{score.toFixed(3)}</span>
    </div>
  );
}

export function DEAAnalysis() {
  const [startDate, setStartDate] = useState("2026-01");
  const [endDate, setEndDate] = useState("2026-03");
  const [selectedArmada, setSelectedArmada] = useState<string[]>([]);
  const [selectAll, setSelectAll] = useState(false);
  const [hasRun, setHasRun] = useState(false);
  const [showFilter, setShowFilter] = useState(true);

  const handleSelectAll = () => {
    if (selectAll) {
      setSelectedArmada([]);
      setSelectAll(false);
    } else {
      setSelectedArmada([...allArmada]);
      setSelectAll(true);
    }
  };

  const handleRun = () => {
    if (selectedArmada.length < 2) return;
    setHasRun(true);
  };

  return (
    <div className="p-6 space-y-5">
      {/* Header */}
      <div className="flex items-center justify-between">
        <div>
          <h1 className="text-gray-900">DEA Analysis</h1>
          <p className="text-sm text-gray-500 mt-1">Analyze vehicle efficiency using DEA BCC Input-Oriented.</p>
        </div>
        <button
          onClick={() => setShowFilter(!showFilter)}
          className="flex items-center gap-2 px-4 py-2 text-sm bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
        >
          <Filter size={14} />
          {showFilter ? "Hide Filter" : "Show Filter"}
        </button>
      </div>

      <div className="grid grid-cols-1 xl:grid-cols-4 gap-5">
        {/* Filter Panel */}
        {showFilter && (
          <div className="xl:col-span-1">
            <div className="bg-white rounded-xl p-5 shadow-sm border border-gray-100 space-y-5">
              <div className="flex items-center gap-2 text-gray-700">
                <Filter size={16} />
                <span className="font-medium text-sm">Filter Armada</span>
              </div>

              {/* Select Armada */}
              <div>
                <div className="flex items-center justify-between mb-2">
                  <label className="text-sm text-gray-700">Select Armada</label>
                  <button onClick={handleSelectAll} className="text-xs text-blue-600 hover:underline">
                    {selectAll ? "Deselect All" : "Select All"}
                  </button>
                </div>
                <div className="border border-gray-200 rounded-lg divide-y divide-gray-100 max-h-48 overflow-y-auto">
                  {allArmada.map(a => (
                    <label key={a} className="flex items-center gap-2.5 px-3 py-2 hover:bg-gray-50 cursor-pointer">
                      <input
                        type="checkbox"
                        checked={selectedArmada.includes(a)}
                        onChange={() => {
                          setSelectedArmada(prev =>
                            prev.includes(a) ? prev.filter(x => x !== a) : [...prev, a]
                          );
                        }}
                        className="accent-blue-600"
                      />
                      <span className="text-sm text-gray-700">{a}</span>
                    </label>
                  ))}
                </div>
                {selectedArmada.length < 2 && selectedArmada.length > 0 && (
                  <p className="text-xs text-red-500 mt-1">* Minimum 2 armada must be selected.</p>
                )}
                {selectedArmada.length === 0 && (
                  <p className="text-xs text-gray-400 mt-1">* Minimum 2 armada must be selected.</p>
                )}
              </div>

              {/* Period */}
              <div>
                <label className="block text-sm text-gray-700 mb-3 font-medium">Period</label>
                <div className="space-y-3">
                  <div>
                    <label className="text-xs text-gray-500 block mb-1">Start Month / Year</label>
                    <input
                      type="month"
                      value={startDate}
                      onChange={e => setStartDate(e.target.value)}
                      className="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                  <div>
                    <label className="text-xs text-gray-500 block mb-1">End Month / Year</label>
                    <input
                      type="month"
                      value={endDate}
                      onChange={e => setEndDate(e.target.value)}
                      className="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                  </div>
                </div>
              </div>

              <button
                onClick={handleRun}
                disabled={selectedArmada.length < 2}
                className="w-full flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors"
              >
                <Play size={14} />
                Run DEA Analysis
              </button>
            </div>

            {/* Info Card */}
            <div className="mt-4 bg-blue-50 rounded-xl p-4 border border-blue-100">
              <div className="flex items-center gap-2 mb-2">
                <Info size={14} className="text-blue-600" />
                <span className="text-sm font-medium text-blue-800">DEA Variables</span>
              </div>
              <div className="space-y-1.5 text-xs text-blue-700">
                <div className="flex gap-2">
                  <span className="font-semibold w-14">Input:</span>
                  <span>Operational Cost</span>
                </div>
                <div className="flex gap-2">
                  <span className="font-semibold w-14">Output 1:</span>
                  <span>Distance (km)</span>
                </div>
                <div className="flex gap-2">
                  <span className="font-semibold w-14">Output 2:</span>
                  <span>Revenue (Rp)</span>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* Results */}
        <div className={showFilter ? "xl:col-span-3" : "xl:col-span-4"}>
          {!hasRun ? (
            <div className="bg-white rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center py-24">
              <div className="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                <TrendingUp size={28} className="text-blue-400" />
              </div>
              <h3 className="text-gray-700 mb-2">Start DEA Analysis</h3>
              <p className="text-sm text-gray-400 text-center max-w-xs">
                Select armada and period from the filter panel, then click <strong>Run DEA Analysis</strong> to view efficiency results.
              </p>
            </div>
          ) : (
            <div className="bg-white rounded-xl shadow-sm border border-gray-100">
              {/* Summary */}
              <div className="grid grid-cols-3 divide-x divide-gray-100 border-b border-gray-100">
                {[
                  { label: "Total DMU", value: mockResults.length },
                  { label: "Efficient", value: mockResults.filter(r => r.status === "Efficient").length, color: "text-green-600" },
                  { label: "Inefficient", value: mockResults.filter(r => r.status === "Inefficient").length, color: "text-red-600" },
                ].map(s => (
                  <div key={s.label} className="px-5 py-4 text-center">
                    <p className={`text-2xl font-semibold ${s.color ?? "text-gray-900"}`}>{s.value}</p>
                    <p className="text-xs text-gray-500 mt-0.5">{s.label}</p>
                  </div>
                ))}
              </div>

              {/* Table */}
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
                    {mockResults.map(r => (
                      <tr key={r.fleet} className="hover:bg-gray-50 transition-colors">
                        <td className="px-4 py-3 font-medium text-gray-800 whitespace-nowrap">{r.fleet}</td>
                        <td className="px-4 py-3 text-gray-600 whitespace-nowrap">{r.plate}</td>
                        <td className="px-4 py-3 text-gray-700 whitespace-nowrap">Rp {(r.cost / 1000000).toFixed(1)}M</td>
                        <td className="px-4 py-3 text-gray-700 whitespace-nowrap">Rp {(r.revenue / 1000000).toFixed(1)}M</td>
                        <td className="px-4 py-3 text-gray-700 whitespace-nowrap">{r.distance.toLocaleString()} km</td>
                        <td className="px-4 py-3 whitespace-nowrap">{scoreBar(r.score)}</td>
                        <td className="px-4 py-3 whitespace-nowrap">{statusBadge(r.status)}</td>
                        <td className="px-4 py-3 text-gray-500 text-xs whitespace-nowrap max-w-28 truncate" title={r.peers}>{r.peers}</td>
                        <td className="px-4 py-3 text-gray-700 whitespace-nowrap">Rp {(r.idealCost / 1000000).toFixed(1)}M</td>
                        <td className="px-4 py-3 whitespace-nowrap">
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
          )}
        </div>
      </div>
    </div>
  );
}
