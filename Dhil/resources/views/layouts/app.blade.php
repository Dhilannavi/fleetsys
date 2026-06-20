<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fleet Management</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        #app-sidebar {
            width: 16rem;
            transition: width 200ms ease, border-color 200ms ease;
        }
        html.sidebar-collapsed #app-sidebar {
            width: 0;
            border-right-color: transparent;
        }
        html.sidebar-collapsed #sidebar-icon-close {
            display: none;
        }
        html:not(.sidebar-collapsed) #sidebar-icon-menu {
            display: none;
        }
        #app-sidebar [data-sidebar-group-toggle] {
            cursor: pointer;
        }
        #app-sidebar [data-sidebar-group-items][hidden] {
            display: none;
        }
        #app-sidebar [data-sidebar-group-items] a {
            min-height: 2.25rem;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        #app-sidebar [data-sidebar-group-items] a svg {
            display: none;
        }
    </style>
    <script>
        (function () {
            try {
                if (localStorage.getItem('fleet.sidebar.collapsed') === 'true') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (error) {}
        })();

        window.renderFleetBarChart = function (canvasId, config) {
            const canvas = document.getElementById(canvasId);
            if (!canvas || !canvas.getContext) return;

            const ctx = canvas.getContext('2d');
            const labels = config.labels || [];
            const datasets = config.datasets || [];
            const currency = config.currency !== false;
            const emptyText = config.emptyText || 'Belum ada data grafik';

            function formatValue(value) {
                if (typeof config.formatValue === 'function') {
                    return config.formatValue(value);
                }

                const abs = Math.abs(value);
                const prefix = value < 0 ? '-' : '';
                const suffix = config.suffix || '';

                if (!currency) {
                    return prefix + abs.toLocaleString('id-ID') + suffix;
                }

                if (abs >= 1000000000) return prefix + 'Rp ' + (abs / 1000000000).toFixed(1).replace('.', ',') + 'M';
                if (abs >= 1000000) return prefix + 'Rp ' + (abs / 1000000).toFixed(1).replace('.', ',') + 'Jt';
                if (abs >= 1000) return prefix + 'Rp ' + (abs / 1000).toFixed(0) + 'Rb';
                return prefix + 'Rp ' + abs.toLocaleString('id-ID');
            }

            function niceCeil(value) {
                if (value <= 0) return 1;
                const exponent = Math.floor(Math.log10(value));
                const power = Math.pow(10, exponent);
                const fraction = value / power;
                let niceFraction = 10;

                if (fraction <= 1) niceFraction = 1;
                else if (fraction <= 2) niceFraction = 2;
                else if (fraction <= 5) niceFraction = 5;

                return niceFraction * power;
            }

            function roundedRect(x, y, width, height, radius) {
                const safeRadius = Math.min(radius, Math.abs(height) / 2, Math.abs(width) / 2);
                if (ctx.roundRect) {
                    ctx.beginPath();
                    ctx.roundRect(x, y, width, height, safeRadius);
                    ctx.fill();
                    return;
                }
                ctx.fillRect(x, y, width, height);
            }

            function draw() {
                const parent = canvas.parentElement;
                const cssWidth = Math.max(parent ? parent.clientWidth : canvas.clientWidth, 320);
                const cssHeight = Math.max(parent ? parent.clientHeight : canvas.clientHeight, 220);
                const dpr = window.devicePixelRatio || 1;

                canvas.width = cssWidth * dpr;
                canvas.height = cssHeight * dpr;
                canvas.style.width = cssWidth + 'px';
                canvas.style.height = cssHeight + 'px';
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, cssWidth, cssHeight);

                const values = datasets.flatMap(dataset => dataset.data || []).map(Number);
                const hasValue = values.some(value => value !== 0);
                const margin = { top: 36, right: 20, bottom: 50, left: 74 };
                const plotLeft = margin.left;
                const plotTop = margin.top;
                const plotRight = cssWidth - margin.right;
                const plotBottom = cssHeight - margin.bottom;
                const plotWidth = Math.max(plotRight - plotLeft, 1);
                const plotHeight = Math.max(plotBottom - plotTop, 1);

                ctx.font = '12px Inter, Arial, sans-serif';
                ctx.textBaseline = 'middle';

                if (!labels.length || !datasets.length || !hasValue) {
                    ctx.fillStyle = '#9ca3af';
                    ctx.textAlign = 'center';
                    ctx.fillText(emptyText, cssWidth / 2, cssHeight / 2);
                    return;
                }

                const maxAbs = niceCeil(Math.max(...values.map(value => Math.abs(value))) * 1.15);
                let minValue = Math.min(...values, 0) < 0 ? -maxAbs : 0;
                let maxValue = Math.max(...values, 0) > 0 ? maxAbs : 0;
                if (minValue === maxValue) maxValue = 1;

                const yFor = value => plotBottom - ((value - minValue) / (maxValue - minValue)) * plotHeight;
                const zeroY = yFor(0);
                const ticks = 4;

                ctx.strokeStyle = '#eef2f7';
                ctx.fillStyle = '#6b7280';
                ctx.lineWidth = 1;
                ctx.textAlign = 'right';

                for (let i = 0; i <= ticks; i++) {
                    const value = minValue + ((maxValue - minValue) / ticks) * i;
                    const y = yFor(value);
                    ctx.beginPath();
                    ctx.moveTo(plotLeft, y);
                    ctx.lineTo(plotRight, y);
                    ctx.stroke();
                    ctx.fillText(formatValue(value), plotLeft - 10, y);
                }

                ctx.strokeStyle = '#d1d5db';
                ctx.beginPath();
                ctx.moveTo(plotLeft, zeroY);
                ctx.lineTo(plotRight, zeroY);
                ctx.stroke();

                const groupWidth = plotWidth / labels.length;
                const barGap = Math.min(10, groupWidth * 0.12);
                const availableBarWidth = Math.max(groupWidth - barGap * 2, 12);
                const barWidth = Math.max(6, Math.min(34, availableBarWidth / datasets.length * 0.78));
                const firstBarOffset = (groupWidth - barWidth * datasets.length) / 2;

                labels.forEach((label, labelIndex) => {
                    const labelX = plotLeft + groupWidth * labelIndex + groupWidth / 2;
                    ctx.fillStyle = '#6b7280';
                    ctx.textAlign = labelIndex === 0
                        ? 'left'
                        : (labelIndex === labels.length - 1 ? 'right' : 'center');
                    ctx.fillText(String(label).slice(0, 12), labelX, plotBottom + 24);

                    datasets.forEach((dataset, datasetIndex) => {
                        const value = Number((dataset.data || [])[labelIndex] || 0);
                        const barX = plotLeft + groupWidth * labelIndex + firstBarOffset + datasetIndex * barWidth;
                        const barY = value >= 0 ? yFor(value) : zeroY;
                        const barHeight = Math.max(Math.abs(zeroY - yFor(value)), value === 0 ? 0 : 2);

                        ctx.fillStyle = dataset.color || '#2563eb';
                        roundedRect(barX, barY, barWidth * 0.86, barHeight, 5);
                    });
                });

                let legendX = plotLeft;
                datasets.forEach(dataset => {
                    ctx.fillStyle = dataset.color || '#2563eb';
                    roundedRect(legendX, 15, 10, 10, 3);
                    ctx.fillStyle = '#374151';
                    ctx.textAlign = 'left';
                    ctx.fillText(dataset.label || '', legendX + 16, 20);
                    legendX += ctx.measureText(dataset.label || '').width + 48;
                });
            }

            draw();
            if (window.ResizeObserver && canvas.parentElement) {
                const observer = new ResizeObserver(draw);
                observer.observe(canvas.parentElement);
                return observer;
            }

            window.addEventListener('resize', draw);
        };

        window.renderFleetLineChart = function (canvasId, config) {
            const canvas = document.getElementById(canvasId);
            if (!canvas || !canvas.getContext) return;

            const ctx = canvas.getContext('2d');
            const labels = config.labels || [];
            const datasets = config.datasets || [];
            const currency = config.currency !== false;
            const emptyText = config.emptyText || 'Belum ada data grafik';

            function formatValue(value) {
                if (typeof config.formatValue === 'function') {
                    return config.formatValue(value);
                }

                const abs = Math.abs(value);
                const prefix = value < 0 ? '-' : '';
                const suffix = config.suffix || '';

                if (!currency) {
                    return prefix + abs.toLocaleString('id-ID') + suffix;
                }

                if (abs >= 1000000000) return prefix + 'Rp ' + (abs / 1000000000).toFixed(1).replace('.', ',') + 'M';
                if (abs >= 1000000) return prefix + 'Rp ' + (abs / 1000000).toFixed(1).replace('.', ',') + 'Jt';
                if (abs >= 1000) return prefix + 'Rp ' + (abs / 1000).toFixed(0) + 'Rb';
                return prefix + 'Rp ' + abs.toLocaleString('id-ID');
            }

            function niceCeil(value) {
                if (value <= 0) return 1;
                const exponent = Math.floor(Math.log10(value));
                const power = Math.pow(10, exponent);
                const fraction = value / power;
                let niceFraction = 10;

                if (fraction <= 1) niceFraction = 1;
                else if (fraction <= 2) niceFraction = 2;
                else if (fraction <= 5) niceFraction = 5;

                return niceFraction * power;
            }

            function drawSmoothPath(points) {
                ctx.beginPath();
                points.forEach((point, index) => {
                    if (index === 0) {
                        ctx.moveTo(point.x, point.y);
                        return;
                    }

                    const previous = points[index - 1];
                    const midX = (previous.x + point.x) / 2;
                    ctx.quadraticCurveTo(previous.x, previous.y, midX, (previous.y + point.y) / 2);
                    ctx.quadraticCurveTo(midX, (previous.y + point.y) / 2, point.x, point.y);
                });
            }

            function draw() {
                const parent = canvas.parentElement;
                const cssWidth = Math.max(parent ? parent.clientWidth : canvas.clientWidth, 320);
                const cssHeight = Math.max(parent ? parent.clientHeight : canvas.clientHeight, 240);
                const dpr = window.devicePixelRatio || 1;

                canvas.width = cssWidth * dpr;
                canvas.height = cssHeight * dpr;
                canvas.style.width = cssWidth + 'px';
                canvas.style.height = cssHeight + 'px';
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, cssWidth, cssHeight);

                const values = datasets.flatMap(dataset => dataset.data || []).map(Number);
                const hasValue = values.some(value => value !== 0);
                const margin = { top: 34, right: 20, bottom: 46, left: 62 };
                const plotLeft = margin.left;
                const plotTop = margin.top;
                const plotRight = cssWidth - margin.right;
                const plotBottom = cssHeight - margin.bottom;
                const plotWidth = Math.max(plotRight - plotLeft, 1);
                const plotHeight = Math.max(plotBottom - plotTop, 1);

                ctx.font = '12px Inter, Arial, sans-serif';
                ctx.textBaseline = 'middle';

                if (!labels.length || !datasets.length || !hasValue) {
                    ctx.fillStyle = '#9ca3af';
                    ctx.textAlign = 'center';
                    ctx.fillText(emptyText, cssWidth / 2, cssHeight / 2);
                    return;
                }

                const minRaw = Math.min(...values, 0);
                const maxRaw = Math.max(...values, 0);
                const maxAbs = niceCeil(Math.max(Math.abs(minRaw), Math.abs(maxRaw)) * 1.15);
                const minValue = minRaw < 0 ? -maxAbs : 0;
                const maxValue = maxRaw > 0 ? maxAbs : 1;
                const yFor = value => plotBottom - ((value - minValue) / (maxValue - minValue)) * plotHeight;
                const xFor = index => labels.length === 1
                    ? plotLeft + plotWidth / 2
                    : plotLeft + (plotWidth / (labels.length - 1)) * index;

                ctx.strokeStyle = '#eef2f7';
                ctx.fillStyle = '#6b7280';
                ctx.lineWidth = 1;
                ctx.textAlign = 'right';

                for (let i = 0; i <= 4; i++) {
                    const value = minValue + ((maxValue - minValue) / 4) * i;
                    const y = yFor(value);
                    ctx.beginPath();
                    ctx.moveTo(plotLeft, y);
                    ctx.lineTo(plotRight, y);
                    ctx.stroke();
                    ctx.fillText(formatValue(value), plotLeft - 8, y);
                }

                const labelStep = Math.max(1, Math.ceil(labels.length / 8));
                labels.forEach((label, index) => {
                    if (index % labelStep !== 0 && index !== labels.length - 1) return;
                    ctx.fillStyle = '#6b7280';
                    ctx.textAlign = index === 0
                        ? 'left'
                        : (index === labels.length - 1 ? 'right' : 'center');
                    ctx.fillText(label, xFor(index), plotBottom + 22);
                });

                datasets.forEach(dataset => {
                    const points = labels.map((_, index) => ({
                        x: xFor(index),
                        y: yFor(Number((dataset.data || [])[index] || 0)),
                    }));

                    if (dataset.fillColor) {
                        drawSmoothPath(points);
                        ctx.lineTo(points[points.length - 1].x, plotBottom);
                        ctx.lineTo(points[0].x, plotBottom);
                        ctx.closePath();
                        ctx.fillStyle = dataset.fillColor;
                        ctx.fill();
                    }

                    drawSmoothPath(points);
                    ctx.strokeStyle = dataset.color || '#2563eb';
                    ctx.lineWidth = 2.5;
                    ctx.stroke();

                    if (labels.length <= 12) {
                        points.forEach(point => {
                            ctx.beginPath();
                            ctx.arc(point.x, point.y, 3, 0, Math.PI * 2);
                            ctx.fillStyle = dataset.color || '#2563eb';
                            ctx.fill();
                            ctx.strokeStyle = '#ffffff';
                            ctx.lineWidth = 2;
                            ctx.stroke();
                        });
                    }
                });

                let legendX = plotLeft;
                datasets.forEach(dataset => {
                    ctx.fillStyle = dataset.color || '#2563eb';
                    ctx.beginPath();
                    ctx.arc(legendX + 5, 18, 5, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.fillStyle = '#374151';
                    ctx.textAlign = 'left';
                    ctx.fillText(dataset.label || '', legendX + 16, 18);
                    legendX += ctx.measureText(dataset.label || '').width + 54;
                });
            }

            draw();
            if (window.ResizeObserver && canvas.parentElement) {
                const observer = new ResizeObserver(draw);
                observer.observe(canvas.parentElement);
                return observer;
            }

            window.addEventListener('resize', draw);
        };

        window.renderFleetDonutChart = function (canvasId, config) {
            const canvas = document.getElementById(canvasId);
            if (!canvas || !canvas.getContext) return;

            const ctx = canvas.getContext('2d');
            const items = config.items || [];
            const emptyText = config.emptyText || 'Belum ada data';
            const currency = config.currency === true;

            function formatValue(value) {
                if (typeof config.formatValue === 'function') {
                    return config.formatValue(value);
                }

                if (!currency) {
                    return Number(value).toLocaleString('id-ID');
                }

                const abs = Math.abs(value);
                if (abs >= 1000000000) return 'Rp ' + (abs / 1000000000).toFixed(1).replace('.', ',') + 'M';
                if (abs >= 1000000) return 'Rp ' + (abs / 1000000).toFixed(1).replace('.', ',') + 'Jt';
                if (abs >= 1000) return 'Rp ' + (abs / 1000).toFixed(0) + 'Rb';
                return 'Rp ' + abs.toLocaleString('id-ID');
            }

            function renderLegend() {
                if (!config.legendId) return;
                const legend = document.getElementById(config.legendId);
                if (!legend) return;

                legend.innerHTML = '';
                items.forEach(item => {
                    const row = document.createElement('div');
                    row.className = 'flex items-center justify-between gap-4 text-sm';

                    const label = document.createElement('div');
                    label.className = 'flex items-center gap-2 text-gray-600';

                    const dot = document.createElement('span');
                    dot.className = 'w-3 h-3 rounded-full flex-shrink-0';
                    dot.style.backgroundColor = item.color || '#2563eb';

                    const text = document.createElement('span');
                    text.textContent = item.label || '';

                    const value = document.createElement('span');
                    value.className = 'font-semibold text-gray-900';
                    value.textContent = formatValue(Number(item.value || 0));

                    label.appendChild(dot);
                    label.appendChild(text);
                    row.appendChild(label);
                    row.appendChild(value);
                    legend.appendChild(row);
                });
            }

            function draw() {
                const parent = canvas.parentElement;
                const cssWidth = Math.max(parent ? parent.clientWidth : canvas.clientWidth, 220);
                const cssHeight = Math.max(parent ? parent.clientHeight : canvas.clientHeight, 180);
                const dpr = window.devicePixelRatio || 1;

                canvas.width = cssWidth * dpr;
                canvas.height = cssHeight * dpr;
                canvas.style.width = cssWidth + 'px';
                canvas.style.height = cssHeight + 'px';
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, cssWidth, cssHeight);

                const total = items.reduce((sum, item) => sum + Number(item.value || 0), 0);
                const centerX = cssWidth / 2;
                const centerY = cssHeight / 2;
                const radius = Math.min(cssWidth, cssHeight) * 0.34;
                const lineWidth = Math.max(radius * 0.34, 18);

                if (total <= 0) {
                    ctx.fillStyle = '#9ca3af';
                    ctx.font = '12px Inter, Arial, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(emptyText, centerX, centerY);
                    renderLegend();
                    return;
                }

                let startAngle = -Math.PI / 2;
                items.forEach(item => {
                    const value = Number(item.value || 0);
                    const slice = (value / total) * Math.PI * 2;
                    if (slice <= 0) return;

                    ctx.beginPath();
                    ctx.arc(centerX, centerY, radius, startAngle, startAngle + slice);
                    ctx.strokeStyle = item.color || '#2563eb';
                    ctx.lineWidth = lineWidth;
                    ctx.lineCap = 'butt';
                    ctx.stroke();

                    startAngle += slice;
                });

                ctx.beginPath();
                ctx.arc(centerX, centerY, radius - lineWidth / 2, 0, Math.PI * 2);
                ctx.fillStyle = '#ffffff';
                ctx.fill();

                if (config.centerText) {
                    ctx.fillStyle = '#111827';
                    ctx.font = '600 13px Inter, Arial, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(config.centerText, centerX, centerY);
                }

                renderLegend();
            }

            draw();
            if (window.ResizeObserver && canvas.parentElement) {
                const observer = new ResizeObserver(draw);
                observer.observe(canvas.parentElement);
                return observer;
            }

            window.addEventListener('resize', draw);
        };
    </script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 flex">

    <!-- Sidebar -->
    <aside id="app-sidebar" class="w-64 bg-white border-r border-gray-200 flex flex-col h-screen sticky top-0 overflow-hidden flex-shrink-0">
        <div class="px-6 py-6 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <svg class="w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                <h1 class="text-xl font-bold text-gray-900">Fleet Management</h1>
            </div>
        </div>

        @php
            $deaActive = request()->routeIs('dea.index') || request()->routeIs('dea.calculate') || request()->routeIs('dea.history') || request()->routeIs('dea.history.*');
            $masterDataActive = request()->routeIs('clients.*') || request()->routeIs('contracts.*') || request()->routeIs('drivers.*') || request()->routeIs('armadas.*');
            $operationalActive = request()->routeIs('delivery_orders.*') || request()->routeIs('maintenances.*');
            $adminActive = request()->routeIs('app_users.*') || request()->routeIs('roles.*') || request()->routeIs('maintenance_types.*');
        @endphp

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

            {{-- ── Dashboard ────────────────────────────────────── --}}
            <a href="{{ route('dashboard.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('dashboard.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Dashboard
            </a>

            {{-- ── DEA ──────────────────────────────────────────── --}}
            <div class="pt-3" data-sidebar-group="dea" data-active="{{ $deaActive ? 'true' : 'false' }}">
                <button type="button" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ $deaActive ? 'text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}" data-sidebar-group-toggle aria-expanded="true" aria-controls="sidebar-group-dea">
                    <svg class="w-5 h-5 mr-3 {{ $deaActive ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                    <span class="flex-1 text-left">DEA</span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" data-sidebar-chevron xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"></path></svg>
                </button>
                <div id="sidebar-group-dea" class="mt-1 ml-6 pl-4 border-l border-gray-200 space-y-1" data-sidebar-group-items>

            <a href="{{ route('dea.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('dea.index') || request()->routeIs('dea.calculate') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dea.index') || request()->routeIs('dea.calculate') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                Analisis DEA
            </a>

            <a href="{{ route('dea.history') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('dea.history') || request()->routeIs('dea.history.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dea.history') || request()->routeIs('dea.history.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                Riwayat DEA
            </a>
                </div>
            </div>

            {{-- ── Master Data ──────────────────────────────────── --}}
            <div class="pt-3" data-sidebar-group="master-data" data-active="{{ $masterDataActive ? 'true' : 'false' }}">
                <button type="button" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ $masterDataActive ? 'text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}" data-sidebar-group-toggle aria-expanded="true" aria-controls="sidebar-group-master-data">
                    <svg class="w-5 h-5 mr-3 {{ $masterDataActive ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    <span class="flex-1 text-left">Master Data</span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" data-sidebar-chevron xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"></path></svg>
                </button>
                <div id="sidebar-group-master-data" class="mt-1 ml-6 pl-4 border-l border-gray-200 space-y-1" data-sidebar-group-items>

            <a href="{{ route('clients.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('clients.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('clients.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Klien
            </a>

            <a href="{{ route('contracts.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('contracts.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('contracts.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Kontrak
            </a>

            <a href="{{ route('drivers.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('drivers.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('drivers.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="4"></circle><path d="M5 22v-2a7 7 0 0 1 14 0v2"></path></svg>
                Driver
            </a>

            <a href="{{ route('armadas.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('armadas.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('armadas.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                Armada
            </a>
                </div>
            </div>

            {{-- ── Operasional ──────────────────────────────────── --}}
            <div class="pt-3" data-sidebar-group="operational" data-active="{{ $operationalActive ? 'true' : 'false' }}">
                <button type="button" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ $operationalActive ? 'text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}" data-sidebar-group-toggle aria-expanded="true" aria-controls="sidebar-group-operational">
                    <svg class="w-5 h-5 mr-3 {{ $operationalActive ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="2" width="8" height="4" rx="1"></rect><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><path d="M9 14h6"></path><path d="M9 18h6"></path></svg>
                    <span class="flex-1 text-left">Operasional</span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" data-sidebar-chevron xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"></path></svg>
                </button>
                <div id="sidebar-group-operational" class="mt-1 ml-6 pl-4 border-l border-gray-200 space-y-1" data-sidebar-group-items>

            <a href="{{ route('delivery_orders.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('delivery_orders.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('delivery_orders.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"></path><path d="M16.5 9.4 7.55 4.24"></path><polyline points="3.29 7 12 12 20.71 7"></polyline><line x1="12" y1="22" x2="12" y2="12"></line><circle cx="18.5" cy="15.5" r="2.5"></circle><path d="M20.27 17.27 22 19"></path></svg>
                Delivery Order
            </a>

            <a href="{{ route('maintenances.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('maintenances.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('maintenances.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                Maintenance
            </a>
                </div>
            </div>

            {{-- Menu ringkasan performa armada. --}}
            <a href="{{ route('fleet-overview.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('fleet-overview.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('fleet-overview.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                Ringkasan Armada
            </a>

            {{-- ── Admin ────────────────────────────────────────── --}}
            @if(Auth::check() && strtolower(Auth::user()->role->role_name ?? "") === "admin")
            <div class="pt-3" data-sidebar-group="admin" data-active="{{ $adminActive ? 'true' : 'false' }}">
                <button type="button" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-colors {{ $adminActive ? 'text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}" data-sidebar-group-toggle aria-expanded="true" aria-controls="sidebar-group-admin">
                    <svg class="w-5 h-5 mr-3 {{ $adminActive ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    <span class="flex-1 text-left">Admin</span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" data-sidebar-chevron xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"></path></svg>
                </button>
                <div id="sidebar-group-admin" class="mt-1 ml-6 pl-4 border-l border-gray-200 space-y-1" data-sidebar-group-items>

            <a href="{{ route('app_users.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('app_users.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('app_users.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Pengguna
            </a>

            <a href="{{ route('roles.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('roles.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('roles.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                Role
            </a>

            <a href="{{ route('maintenance_types.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('maintenance_types.*') ? 'bg-blue-50 text-blue-700 rounded-lg' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('maintenance_types.*') ? 'text-blue-600' : 'text-gray-400' }}" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="3" x2="9" y2="21"></line></svg>
                Tipe Maintenance
            </a>
                </div>
            </div>
            @endif
        </nav>
    </aside>

    <!-- Konten utama -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-8 py-5 min-h-[105px] flex items-center justify-between">
            <div class="flex items-center gap-3 min-w-0">
                {{-- Tombol sidebar berada di kiri judul sebagai kontrol utama area navigasi. --}}
                <button type="button" id="sidebar-toggle"
                        class="-ml-4 inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors flex-shrink-0"
                        aria-label="Atur sidebar" aria-expanded="true">
                    <svg id="sidebar-icon-close" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    <svg id="sidebar-icon-menu" class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold text-gray-900 truncate">@yield('header_title', 'Dashboard')</h1>
                    <p class="text-sm text-gray-500 mt-1 truncate">@yield('header_subtitle', 'Ringkasan dan pengelolaan')</p>
                </div>
            </div>
            <!-- Profil pengguna -->
            <div class="flex items-center space-x-4">
                @auth
                <div class="flex flex-col text-right">
                    <span class="text-sm font-bold text-gray-900">{{ Auth::user()->full_name }}</span>
                    <span class="text-xs text-gray-500">{{ Auth::user()->role->role_name ?? 'Pengguna' }}</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
                    {{ substr(Auth::user()->full_name, 0, 1) }}
                </div>
                <div class="border-l border-gray-200 h-8 mx-2"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800 transition-colors">Keluar</button>
                </form>
                @else
                <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Masuk</a>
                @endauth
            </div>
        </header>

        <!-- Area konten yang dapat digulir -->
        <main class="flex-1 p-8 overflow-y-auto bg-gray-50">
            @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const syncSidebarToggle = function () {
                if (!sidebarToggle) return;
                const collapsed = document.documentElement.classList.contains('sidebar-collapsed');
                sidebarToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                sidebarToggle.setAttribute('aria-label', collapsed ? 'Tampilkan sidebar' : 'Sembunyikan sidebar');
            };

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function () {
                    const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
                    try {
                        localStorage.setItem('fleet.sidebar.collapsed', collapsed ? 'true' : 'false');
                    } catch (error) {}
                    syncSidebarToggle();
                });
                syncSidebarToggle();
            }

            const sidebarGroups = document.querySelectorAll('[data-sidebar-group]');
            sidebarGroups.forEach(group => {
                const key = group.getAttribute('data-sidebar-group');
                const isActive = group.getAttribute('data-active') === 'true';
                const button = group.querySelector('[data-sidebar-group-toggle]');
                const items = group.querySelector('[data-sidebar-group-items]');
                const chevron = group.querySelector('[data-sidebar-chevron]');
                if (!key || !button || !items) return;

                const storageKey = `fleet.sidebar.group.${key}.collapsed`;
                let collapsed = false;
                if (!isActive) {
                    try {
                        collapsed = localStorage.getItem(storageKey) === 'true';
                    } catch (error) {}
                }

                const setGroupCollapsed = function (nextCollapsed, persist) {
                    items.hidden = nextCollapsed;
                    button.setAttribute('aria-expanded', nextCollapsed ? 'false' : 'true');
                    if (chevron) {
                        chevron.style.transform = nextCollapsed ? 'rotate(-90deg)' : 'rotate(0deg)';
                    }

                    if (persist !== false) {
                        try {
                            localStorage.setItem(storageKey, nextCollapsed ? 'true' : 'false');
                        } catch (error) {}
                    }
                };

                setGroupCollapsed(collapsed, false);
                button.addEventListener('click', function () {
                    setGroupCollapsed(!items.hidden, true);
                });
            });

            const deleteForms = document.querySelectorAll('.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Hapus data ini?',
                        text: 'Data yang dihapus tidak dapat dikembalikan dari halaman ini.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
