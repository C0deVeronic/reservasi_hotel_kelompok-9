document.addEventListener('DOMContentLoaded', function () {
    // 0. Toggle menu responsif untuk mobile
    document.querySelectorAll('.nav-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-target');
            var target = targetId ? document.getElementById(targetId) : null;
            if (target) {
                var isOpen = target.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
        });
    });

    // 1. Pengeluaran operasional dinamis pada form Laporan Harian Karyawan
    var expBody = document.getElementById('expense-rows');
    var addExpBtn = document.getElementById('add-expense-row');

    if (expBody && addExpBtn) {
        addExpBtn.addEventListener('click', function () {
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td><input type="text" name="exp_category[]" placeholder="Contoh: Kebersihan" maxlength="50" required></td>' +
                '<td><input type="text" name="exp_description[]" placeholder="Keterangan pengeluaran" maxlength="150" required></td>' +
                '<td><input type="number" name="exp_amount[]" min="0" step="100" value="0" required></td>' +
                '<td><button type="button" class="btn btn-sm btn-danger remove-expense-row">Hapus</button></td>';
            expBody.appendChild(tr);
        });

        expBody.addEventListener('click', function (e) {
            if (e.target && e.target.classList.contains('remove-expense-row')) {
                var row = e.target.closest('tr');
                if (row) {
                    row.remove();
                }
            }
        });
    }

    // 2. Render SVG Diagram Batang Berkelompok (Pemasukan & Pengeluaran)
    var chartContainer = document.getElementById('cashflow-chart-container');
    if (chartContainer && chartContainer.dataset.series) {
        var series = [];
        try {
            series = JSON.parse(chartContainer.dataset.series);
        } catch (err) {
            series = [];
        }
        if (series.length > 0) {
            renderCashflowSvg(chartContainer, series);
        }
    }
});

function formatRupiahSingkat(val) {
    var abs = Math.abs(val);
    if (abs >= 1000000) {
        return (Math.round((val / 1000000) * 10) / 10).toString().replace('.', ',') + ' jt';
    }
    if (abs >= 1000) {
        return Math.round(val / 1000) + ' rb';
    }
    return Math.round(val).toString();
}

function formatRupiahFull(val) {
    return 'Rp ' + Number(val).toLocaleString('id-ID');
}

function renderCashflowSvg(container, series) {
    var width = 760;
    var height = 260;
    var padLeft = 58;
    var padRight = 16;
    var padTop = 14;
    var padBottom = 38;
    var plotW = width - padLeft - padRight;
    var plotH = height - padTop - padBottom;

    var maxVal = 0;
    series.forEach(function (d) {
        if (d.income > maxVal) maxVal = d.income;
        if (d.expense > maxVal) maxVal = d.expense;
    });
    if (maxVal <= 0) maxVal = 100000;
    maxVal = maxVal * 1.15;

    var svgNS = 'http://www.w3.org/2000/svg';
    var svg = document.createElementNS(svgNS, 'svg');
    svg.setAttribute('viewBox', '0 0 ' + width + ' ' + height);
    svg.setAttribute('width', '100%');
    svg.setAttribute('style', 'max-width:100%;height:auto;display:block;');

    // Grid horizontal & label sumbu Y (4 langkah)
    var steps = 4;
    for (var i = 0; i <= steps; i++) {
        var val = (maxVal / steps) * i;
        var y = padTop + plotH - (plotH * i) / steps;

        var line = document.createElementNS(svgNS, 'line');
        line.setAttribute('x1', padLeft);
        line.setAttribute('x2', width - padRight);
        line.setAttribute('y1', y);
        line.setAttribute('y2', y);
        line.setAttribute('stroke', '#e5e7eb');
        line.setAttribute('stroke-width', '1');
        svg.appendChild(line);

        var label = document.createElementNS(svgNS, 'text');
        label.setAttribute('x', padLeft - 6);
        label.setAttribute('y', y + 4);
        label.setAttribute('text-anchor', 'end');
        label.setAttribute('font-size', '10');
        label.setAttribute('fill', '#5a6270');
        label.textContent = formatRupiahSingkat(val);
        svg.appendChild(label);
    }

    var tooltip = document.getElementById('chart-tooltip');
    var groupW = plotW / series.length;
    var barW = Math.min(18, Math.max(4, (groupW - 8) / 2));

    series.forEach(function (d, idx) {
        var gx = padLeft + idx * groupW + groupW / 2;

        // Batang Pemasukan
        var incH = (d.income / maxVal) * plotH;
        var incRect = document.createElementNS(svgNS, 'rect');
        incRect.setAttribute('x', gx - barW - 1);
        incRect.setAttribute('y', padTop + plotH - incH);
        incRect.setAttribute('width', barW);
        incRect.setAttribute('height', Math.max(0, incH));
        incRect.setAttribute('fill', '#1e4d6b');
        attachTooltip(incRect, tooltip, container, d.label + ' | Pemasukan: ' + formatRupiahFull(d.income));
        svg.appendChild(incRect);

        // Batang Pengeluaran
        var expH = (d.expense / maxVal) * plotH;
        var expRect = document.createElementNS(svgNS, 'rect');
        expRect.setAttribute('x', gx + 1);
        expRect.setAttribute('y', padTop + plotH - expH);
        expRect.setAttribute('width', barW);
        expRect.setAttribute('height', Math.max(0, expH));
        expRect.setAttribute('fill', '#4a515d');
        attachTooltip(expRect, tooltip, container, d.label + ' | Pengeluaran: ' + formatRupiahFull(d.expense));
        svg.appendChild(expRect);

        // Label sumbu X (tampilkan sebagian jika terlalu rapat)
        var showLabel = series.length <= 14 || idx % 2 === 0 || idx === series.length - 1;
        if (showLabel) {
            var xText = document.createElementNS(svgNS, 'text');
            xText.setAttribute('x', gx);
            xText.setAttribute('y', padTop + plotH + 16);
            xText.setAttribute('text-anchor', 'middle');
            xText.setAttribute('font-size', '10');
            xText.setAttribute('fill', '#5a6270');
            xText.textContent = d.short_label;
            svg.appendChild(xText);
        }
    });

    container.appendChild(svg);
}

function attachTooltip(el, tooltip, container, text) {
    if (!tooltip) return;
    el.addEventListener('mouseenter', function (e) {
        tooltip.textContent = text;
        tooltip.style.display = 'block';
    });
    el.addEventListener('mousemove', function (e) {
        var rect = container.getBoundingClientRect();
        tooltip.style.left = (e.clientX - rect.left + 10) + 'px';
        tooltip.style.top = (e.clientY - rect.top - 28) + 'px';
    });
    el.addEventListener('mouseleave', function () {
        tooltip.style.display = 'none';
    });
}
