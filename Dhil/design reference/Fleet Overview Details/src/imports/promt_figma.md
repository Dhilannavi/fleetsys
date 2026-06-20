Create a modern, clean, professional UI/UX design for a web-based Fleet Management System used by a logistics/trucking company. The system is built for managing fleet operations and vehicle efficiency analysis using DEA. Design the interface as a responsive Laravel-style admin dashboard with a left sidebar navigation, top header, card-based layout, clear typography, and informative data visualization.

Use English labels for the UI. The application structure must follow this sidebar navigation exactly:

Dashboard

DEA

* DEA Analysis
* DEA History

Master Data

* Clients
* Contracts
* Drivers
* Armada

Operasional

* Delivery Orders
* Maintenance

Fleet Overview

Admin

* Users
* Roles
* Maintenance Types

Main design direction:

* Use a clean SaaS/admin dashboard style.
* Use a professional logistics theme.
* Use a white or very light gray background.
* Use navy/blue as the primary color.
* Use green for success/efficient/active status.
* Use amber/yellow for warning/maintenance/caution status.
* Use red for inefficient/high expense/error status.
* Use soft shadows, rounded cards, consistent spacing, and readable tables.
* Make the UI informative but not overcrowded.
* The design should feel suitable for a final-year academic project and a real internal company system.

Create the following screens/frames:

1. Main Dashboard
   Design a main dashboard that is not focused only on DEA, but gives a general operational overview and shortcuts.

Content:

* Page title: Dashboard
* Welcome section with user name placeholder and short description.
* KPI cards:

  * Total Armada
  * Active Armada
  * Maintenance Armada
  * Delivery Orders This Month
  * Total Revenue This Month
  * Total Operational Expense
  * Operational Margin
* Quick shortcut cards/buttons:

  * Add Delivery Order
  * Add Maintenance
  * Run DEA Analysis
  * View Fleet Overview
* Chart section:

  * Revenue vs Expense chart by month
  * Armada Status distribution chart
* Recent activity section:

  * Recent Delivery Orders
  * Recent Maintenance Records
* Use card layout, icons, badges, and clean tables.

2. DEA Analysis
   Design the page for running DEA efficiency analysis.

Content:

* Page title: DEA Analysis
* Short description: Analyze vehicle efficiency using DEA BCC Input-Oriented.
* Filter/form section:

  * Start Date
  * End Date
  * Select Armada / Select All Armada
  * Button: Run DEA Analysis
* Information card explaining DEA input and output:

  * Input: Operational Cost
  * Output 1: Distance
  * Output 2: Revenue
* Results section:

  * Table columns:

    * Fleet Number
    * Plate Number
    * Operational Cost
    * Revenue
    * Distance
    * Efficiency Score
    * Status
    * Peers
    * Ideal Cost
    * Potential Savings
  * Status badges:

    * Efficient
    * Quite Efficient
    * Inefficient
* Add empty state for when analysis has not been run yet.

3. DEA History
   Design a page to view previous DEA analysis sessions.

Content:

* Page title: DEA History
* Summary cards:

  * Total Analysis Sessions
  * Latest Analysis
  * Average Efficiency
  * Total Efficient Armada
* Filter section:

  * Date range
  * Search by analysis period
* DEA history table columns:

  * Analysis Date
  * Period
  * Total DMU
  * Average Efficiency
  * Efficient Armada
  * Inefficient Armada
  * Created By
  * Action
* Action buttons:

  * View Detail
  * Export CSV
  * Delete, only as admin action
* Use a professional table with badges and compact action buttons.

4. DEA History Detail
   Design the detail page for one saved DEA analysis session.

Content:

* Page title: DEA Analysis Detail
* Header information:

  * Analysis Date
  * Period
  * Total DMU
  * Created By
* Summary cards:

  * Average Efficiency
  * Efficient Armada
  * Inefficient Armada
  * Total Potential Savings
* Result table columns:

  * Fleet Number
  * Plate Number
  * Operational Cost
  * Revenue
  * Distance
  * Efficiency Score
  * Status
  * Peers
  * Ideal Cost
  * Potential Savings
* Add export button.
* Do not design it as recalculating the analysis. This page is for viewing stored DEA results.

5. Fleet Overview
   Design a new high-quality page named Fleet Overview. This page gives an overview of all armada performance based on Delivery Orders and Maintenance data. It is not a DEA page.

Content:

* Page title: Fleet Overview
* Short description: Monitor revenue, expenses, distance, and operational margin for each fleet.
* Filter section:

  * Search fleet
  * Date range
  * Status Armada
* Summary cards:

  * Total Revenue
  * Total Expense
  * Total Operational Margin
  * Total Distance
  * Total Delivery Orders
  * Total Maintenance Cost
* Main fleet performance table or card-list:

  * Fleet Number
  * Plate Number
  * Armada Status
  * Total Revenue
  * Total Expense
  * Operational Margin
  * Total Distance
  * Total DO
  * Maintenance Cost
  * Action: View Detail
* Use visual indicators:

  * Positive margin = green
  * Low/negative margin = red
  * Maintenance status = amber
* Add a ranking or highlight section:

  * Top Revenue Fleet
  * Highest Expense Fleet
  * Best Operational Margin Fleet

6. Fleet Performance Detail
   Design a detailed and informative UI for one selected armada.

Content:

* Page title: Fleet Performance Detail
* Header card:

  * Fleet Number
  * Plate Number
  * Vehicle Type
  * Vehicle Brand
  * Armada Status badge
* Filter section:

  * Start Date
  * End Date
  * Client
  * Delivery Order Status
  * Maintenance Type
* KPI cards:

  * Total Revenue
  * Total Expense
  * Total Uang Jalan
  * Total Maintenance Cost
  * Operational Margin
  * Total Distance
  * Total Delivery Orders
  * Total Maintenance Records
* Charts:

  * Revenue vs Expense by month
  * Expense composition: Uang Jalan vs Maintenance Cost
  * Distance trend by month
* Detail tabs:

  * Summary
  * Delivery Order History
  * Maintenance History
* Delivery Order History table columns:

  * Date
  * Client
  * Loading Area
  * Destination
  * Distance
  * Uang Jalan
  * Income
  * Status
* Maintenance History table columns:

  * Date
  * Maintenance Type
  * Odometer
  * Maintenance Cost
  * Description
* Add export CSV button.
* Add empty state if no data exists in selected period.

Important calculation labels:

* Total Revenue = sum of delivery order income.
* Total Uang Jalan = sum of delivery order uang_jalan.
* Total Maintenance Cost = sum of maintenance cost.
* Total Expense = Total Uang Jalan + Total Maintenance Cost.
* Operational Margin = Total Revenue - Total Expense.

Important constraints:

* Do not include GPS tracking, live map, fuel automation, payroll, external logistics integration, or full accounting features.
* Do not call it net profit or accounting profit. Use “Operational Margin”.
* Keep the UI simple enough to be implemented in Laravel Blade with TailwindCSS and Vanilla JavaScript.
* Make sure the design is consistent across all pages.
* Generate desktop screens first, preferably 1440px width.
* Also suggest responsive behavior for tablet/mobile if supported.
* Include clear component naming and frame naming.
