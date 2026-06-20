import { BrowserRouter, Routes, Route, Navigate } from "react-router";
import { Layout } from "./components/Layout";
import { Dashboard } from "./components/pages/Dashboard";
import { DEAAnalysis } from "./components/pages/DEAAnalysis";
import { DEAHistory } from "./components/pages/DEAHistory";
import { DEAHistoryDetail } from "./components/pages/DEAHistoryDetail";
import { FleetOverview } from "./components/pages/FleetOverview";
import { FleetPerformanceDetail } from "./components/pages/FleetPerformanceDetail";
import { Clients, Contracts, Drivers, Armada } from "./components/pages/MasterData";
import { DeliveryOrders, Maintenance } from "./components/pages/Operational";
import { Users, Roles, MaintenanceTypes } from "./components/pages/Admin";

export default function App() {
  return (
    <BrowserRouter>
      <Layout>
        <Routes>
          <Route path="/" element={<Dashboard />} />

          {/* DEA */}
          <Route path="/dea/analysis" element={<DEAAnalysis />} />
          <Route path="/dea/history" element={<DEAHistory />} />
          <Route path="/dea/history/:id" element={<DEAHistoryDetail />} />

          {/* Master Data */}
          <Route path="/master/clients" element={<Clients />} />
          <Route path="/master/contracts" element={<Contracts />} />
          <Route path="/master/drivers" element={<Drivers />} />
          <Route path="/master/armada" element={<Armada />} />

          {/* Operational */}
          <Route path="/ops/delivery-orders" element={<DeliveryOrders />} />
          <Route path="/ops/maintenance" element={<Maintenance />} />

          {/* Fleet */}
          <Route path="/fleet-overview" element={<FleetOverview />} />
          <Route path="/fleet-overview/:id" element={<FleetPerformanceDetail />} />

          {/* Admin */}
          <Route path="/admin/users" element={<Users />} />
          <Route path="/admin/roles" element={<Roles />} />
          <Route path="/admin/maintenance-types" element={<MaintenanceTypes />} />

          {/* Fallback */}
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </Layout>
    </BrowserRouter>
  );
}
