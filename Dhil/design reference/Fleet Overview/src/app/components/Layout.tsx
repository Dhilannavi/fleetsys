import { useState } from "react";
import { NavLink, useLocation } from "react-router";
import {
  LayoutDashboard, TrendingUp, History, Users, FileText,
  Truck, Package, ClipboardList, Wrench, Map, UserCog,
  Shield, Settings, ChevronDown, ChevronRight, Monitor,
  LogOut, Menu, X, Bell
} from "lucide-react";

interface NavItem {
  label: string;
  icon: React.ReactNode;
  path?: string;
  children?: { label: string; path: string }[];
}

const navGroups: { group?: string; items: NavItem[] }[] = [
  {
    items: [
      { label: "Dashboard", icon: <LayoutDashboard size={16} />, path: "/" },
    ],
  },
  {
    group: "DEA",
    items: [
      {
        label: "DEA",
        icon: <TrendingUp size={16} />,
        children: [
          { label: "DEA Analysis", path: "/dea/analysis" },
          { label: "DEA History", path: "/dea/history" },
        ],
      },
    ],
  },
  {
    group: "Master Data",
    items: [
      {
        label: "Master Data",
        icon: <Package size={16} />,
        children: [
          { label: "Clients", path: "/master/clients" },
          { label: "Contracts", path: "/master/contracts" },
          { label: "Drivers", path: "/master/drivers" },
          { label: "Armada", path: "/master/armada" },
        ],
      },
    ],
  },
  {
    group: "Operasional",
    items: [
      {
        label: "Operasional",
        icon: <ClipboardList size={16} />,
        children: [
          { label: "Delivery Orders", path: "/ops/delivery-orders" },
          { label: "Maintenance", path: "/ops/maintenance" },
        ],
      },
    ],
  },
  {
    items: [
      { label: "Fleet Overview", icon: <Map size={16} />, path: "/fleet-overview" },
    ],
  },
  {
    group: "Admin",
    items: [
      {
        label: "Admin",
        icon: <UserCog size={16} />,
        children: [
          { label: "Users", path: "/admin/users" },
          { label: "Roles", path: "/admin/roles" },
          { label: "Maintenance Types", path: "/admin/maintenance-types" },
        ],
      },
    ],
  },
];

function SidebarNavItem({ item }: { item: NavItem }) {
  const location = useLocation();
  const isChildActive = item.children?.some(c => location.pathname === c.path || location.pathname.startsWith(c.path));
  const [open, setOpen] = useState(isChildActive ?? false);

  if (item.path) {
    return (
      <NavLink
        to={item.path}
        className={({ isActive }) =>
          `flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors cursor-pointer ${
            isActive
              ? "bg-blue-600 text-white"
              : "text-gray-600 hover:bg-gray-100 hover:text-gray-900"
          }`
        }
      >
        {item.icon}
        <span>{item.label}</span>
      </NavLink>
    );
  }

  return (
    <div>
      <button
        onClick={() => setOpen(!open)}
        className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors cursor-pointer ${
          isChildActive ? "text-blue-600" : "text-gray-600 hover:bg-gray-100 hover:text-gray-900"
        }`}
      >
        {item.icon}
        <span className="flex-1 text-left">{item.label}</span>
        {open ? <ChevronDown size={14} /> : <ChevronRight size={14} />}
      </button>
      {open && (
        <div className="ml-6 mt-1 space-y-1 border-l border-gray-200 pl-3">
          {item.children?.map(child => (
            <NavLink
              key={child.path}
              to={child.path}
              className={({ isActive }) =>
                `block px-2 py-1.5 rounded-md text-sm transition-colors ${
                  isActive
                    ? "text-blue-600 bg-blue-50"
                    : "text-gray-600 hover:text-gray-900 hover:bg-gray-50"
                }`
              }
            >
              {child.label}
            </NavLink>
          ))}
        </div>
      )}
    </div>
  );
}

export function Layout({ children }: { children: React.ReactNode }) {
  const [sidebarOpen, setSidebarOpen] = useState(true);

  return (
    <div className="flex h-screen bg-gray-50 overflow-hidden">
      {/* Sidebar */}
      <aside
        className={`${sidebarOpen ? "w-60" : "w-0 overflow-hidden"} transition-all duration-200 flex-shrink-0 bg-white border-r border-gray-200 flex flex-col`}
      >
        {/* Logo */}
        <div className="flex items-center gap-3 px-5 py-4 border-b border-gray-100">
          <div className="p-1.5 bg-blue-600 rounded-lg">
            <Monitor size={18} className="text-white" />
          </div>
          <div>
            <div className="text-sm font-semibold text-gray-900 leading-tight">Fleet</div>
            <div className="text-sm font-semibold text-gray-900 leading-tight">Management</div>
          </div>
        </div>

        {/* Nav */}
        <nav className="flex-1 overflow-y-auto px-3 py-4 space-y-4">
          {navGroups.map((group, gi) => (
            <div key={gi}>
              {group.group && (
                <div className="px-3 mb-1">
                  <span className="text-xs font-semibold uppercase tracking-wider text-gray-400">
                    {group.group}
                  </span>
                </div>
              )}
              <div className="space-y-1">
                {group.items.map((item, ii) => (
                  <SidebarNavItem key={ii} item={item} />
                ))}
              </div>
            </div>
          ))}
        </nav>

        {/* Bottom */}
        <div className="px-3 py-3 border-t border-gray-100">
          <button className="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition-colors">
            <LogOut size={16} />
            <span>Logout</span>
          </button>
        </div>
      </aside>

      {/* Main */}
      <div className="flex-1 flex flex-col min-w-0 overflow-hidden">
        {/* Header */}
        <header className="bg-white border-b border-gray-200 flex items-center px-6 py-3 gap-4 flex-shrink-0">
          <button
            onClick={() => setSidebarOpen(!sidebarOpen)}
            className="p-1.5 rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors"
          >
            {sidebarOpen ? <X size={18} /> : <Menu size={18} />}
          </button>
          <div className="flex-1" />
          <button className="p-1.5 rounded-md text-gray-500 hover:bg-gray-100 relative">
            <Bell size={18} />
            <span className="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full" />
          </button>
          <div className="flex items-center gap-3">
            <div className="text-right">
              <div className="text-sm font-medium text-gray-900 leading-tight">Administrator</div>
              <div className="text-xs text-gray-500">Admin</div>
            </div>
            <div className="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
              A
            </div>
          </div>
        </header>

        {/* Content */}
        <main className="flex-1 overflow-y-auto">
          {children}
        </main>
      </div>
    </div>
  );
}
