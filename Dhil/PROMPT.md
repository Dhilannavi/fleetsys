You are an AI coding agent working inside an existing Laravel Fleet Management System project.

Your task is to IMPLEMENT the plan in:

`plan/revisi-dashboard-dea-history-fleet-overview-plan.md`

Before coding, read the plan file completely and inspect the existing project structure. Follow the plan carefully.

Important project context:
- This is a Laravel Fleet Management System for PT. Fesa Antaran Logistik.
- Stack: Laravel, MySQL, Blade, TailwindCSS, Vanilla JavaScript, and Python/FastAPI for DEA calculation.
- Existing modules include Clients, Contracts, Drivers, Armada, Delivery Orders, Maintenance, Maintenance Types, Users, Roles, DEA Analysis, DEA Results, and RBAC for Admin and Staff.
- Preserve existing DEA calculation logic unless you find a real bug.
- Do not add unrelated features such as GPS tracking, live map, route optimization, payroll, invoice management, tax, full accounting, fuel automation, or external logistics integration.
- Use the term “Operational Margin” or “Margin Operasional”, not “net profit”, “laba bersih”, or “accounting profit”.

Implementation goals:
1. Update sidebar navigation structure.
2. Add a proper Main Dashboard.
3. Separate DEA into:
   - DEA Analysis
   - DEA History
4. Add DEA History list page.
5. Add DEA History Detail page.
6. Add Fleet Overview page.
7. Add Fleet Performance Detail page.
8. Preserve RBAC.
9. Preserve existing Blade/Tailwind/Vanilla JS style.
10. Use `design reference` as UI/UX guidance, but do not copy React components directly.

Required sidebar structure:

Dashboard

DEA
- DEA Analysis
- DEA History

Master Data
- Clients
- Contracts
- Drivers
- Armada

Operasional
- Delivery Orders
- Maintenance

Fleet Overview

Admin
- Users
- Roles
- Maintenance Types

Rules:
- Read `plan/revisi-dashboard-dea-history-fleet-overview-plan.md` first.
- Inspect current routes, controllers, models, views, migrations, and design reference files before editing.
- Work incrementally.
- Keep changes scoped to the plan.
- Do not rewrite unrelated CRUD modules.
- Do not break existing route names unless you provide compatibility redirects or aliases.
- Do not change the DEA solver logic unless a real bug is confirmed.
- DEA History must show stored results from `dea_analyses` and `dea_results`; it must not recalculate DEA.
- Fleet Overview must calculate:
  - Total Expense = Total Uang Jalan + Total Maintenance Cost
  - Operational Margin = Total Revenue - Total Expense
- Avoid duplicate counting when aggregating Delivery Orders and Maintenance. Do not directly join both detail tables in a way that multiplies rows. Use separate grouped aggregates and merge by `armada_id`.
- Use MySQL as the database assumption.
- Preserve Admin/Staff role behavior.
- Admin-only menus remain hidden from Staff.
- Delete actions must be Admin-only if implemented.

Recommended implementation order:
1. Read the plan file fully.
2. Inspect existing system files.
3. Add or update routes.
4. Create `DashboardController`.
5. Create Dashboard Blade view.
6. Update root redirect to Dashboard.
7. Update sidebar in `resources/views/layouts/app.blade.php`.
8. Keep existing DEA Analysis working.
9. Add DEA History routes, controller methods, and views.
10. Add DEA History Detail view.
11. Create `FleetOverviewController`.
12. Add Fleet Overview index view.
13. Add Fleet Performance Detail view.
14. Add needed model relationships.
15. Add CSV export only if consistent and safe.
16. Run tests or at least basic route/view validation.
17. Summarize all changed files and verification results.

Expected files likely involved:
- `routes/web.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/DeaAnalysisController.php`
- `app/Http/Controllers/FleetOverviewController.php`
- `app/Models/Armada.php`
- `app/Models/DeaAnalysis.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/dashboard.blade.php`
- `resources/views/dea/index.blade.php`
- `resources/views/dea/history.blade.php`
- `resources/views/dea/history-detail.blade.php`
- `resources/views/fleet_overview/index.blade.php`
- `resources/views/fleet_overview/show.blade.php`

Verification requirements:
- Confirm Dashboard loads.
- Confirm sidebar structure is correct for Admin.
- Confirm sidebar hides Admin section for Staff.
- Confirm DEA Analysis still works.
- Confirm DEA History displays saved sessions.
- Confirm DEA History Detail uses stored `dea_results` and does not call Python/FastAPI.
- Confirm Fleet Overview aggregate calculations are correct.
- Confirm Fleet Detail filters work.
- Confirm empty data states do not error.
- Confirm Operational Margin terminology is used consistently.
- Run available tests if possible.

Final response:
- Summarize what was implemented.
- List files changed.
- Mention tests/checks run.
- Mention anything not implemented and why.