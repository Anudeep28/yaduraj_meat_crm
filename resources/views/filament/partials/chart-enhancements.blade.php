<script>
(function () {
    if (window.__emspChartEnhancements) {
        return;
    }
    window.__emspChartEnhancements = true;

    var GRID = '#efe6da';
    var MUTED = '#8b7666';
    var LEGEND = '#6f5a49';
    var INK = '#2c1b1d';
    var numberFormatter = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 2 });
    var integerFormatter = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 });

    function numeric(value) {
        var number = Number(value);

        return Number.isFinite(number) ? number : 0;
    }

    function trim(value) {
        return Number(value.toFixed(1)).toString();
    }

    function compactRupee(value) {
        var number = numeric(value);
        var absolute = Math.abs(number);
        var body;

        if (absolute >= 10000000) {
            body = trim(absolute / 10000000) + 'Cr';
        } else if (absolute >= 100000) {
            body = trim(absolute / 100000) + 'L';
        } else if (absolute >= 1000) {
            body = trim(absolute / 1000) + 'k';
        } else {
            body = integerFormatter.format(absolute);
        }

        return (number < 0 ? '−' : '') + '₹' + body;
    }

    function rupee(value) {
        var number = numeric(value);

        return (number < 0 ? '−' : '') + '₹' + numberFormatter.format(Math.abs(number));
    }

    function count(value) {
        return integerFormatter.format(numeric(value));
    }

    function temperature(value) {
        var number = numeric(value);

        return (Number.isInteger(number) ? String(number) : number.toFixed(1)) + '°C';
    }

    window.emspChart = {
        compactRupee: compactRupee,
        rupee: rupee,
        count: count,
        temperature: temperature,
        number: numeric,
    };

    function legend(show) {
        return {
            display: !!show,
            position: 'bottom',
            labels: {
                color: LEGEND,
                usePointStyle: true,
                pointStyle: 'circle',
                boxWidth: 8,
                boxHeight: 8,
                padding: 14,
                font: { size: 11, weight: '500' },
            },
        };
    }

    function tooltip(labelCallback, mode, intersect, filter) {
        var config = {
            backgroundColor: '#2a1a1b',
            titleColor: '#fff8f0',
            bodyColor: '#fff8f0',
            borderColor: 'rgba(199, 154, 82, 0.38)',
            borderWidth: 1,
            padding: 12,
            cornerRadius: 10,
            displayColors: true,
            boxWidth: 8,
            boxHeight: 8,
            boxPadding: 4,
            titleFont: { size: 12, weight: '600' },
            bodyFont: { size: 12 },
            callbacks: { label: labelCallback },
        };

        if (mode) {
            config.mode = mode;
        }

        if (typeof intersect === 'boolean') {
            config.intersect = intersect;
        }

        if (filter) {
            config.filter = filter;
        }

        return config;
    }

    function currencyLabel(context) {
        var value = context.parsed && context.parsed.y !== undefined ? context.parsed.y : context.parsed;
        var label = context.dataset && context.dataset.label ? context.dataset.label + ': ' : '';

        return ' ' + label + rupee(value);
    }

    function doughnutCurrencyLabel(context) {
        return ' ' + context.label + ': ' + rupee(context.parsed);
    }

    function doughnutCountLabel(context) {
        var value = numeric(context.parsed);

        return ' ' + context.label + ': ' + count(value) + (value === 1 ? ' product' : ' products');
    }

    function categoryX(maxRotation, maxTicksLimit) {
        var ticks = {
            color: MUTED,
            font: { size: 11 },
            padding: 6,
            maxRotation: maxRotation,
            autoSkip: true,
            autoSkipPadding: 12,
        };

        if (maxTicksLimit) {
            ticks.maxTicksLimit = maxTicksLimit;
        }

        return {
            grid: { display: false, drawBorder: false },
            ticks: ticks,
        };
    }

    function currencyY() {
        return {
            beginAtZero: true,
            grid: {
                color: GRID,
                borderDash: [4, 4],
                drawBorder: false,
                drawTicks: false,
                tickLength: 0,
            },
            ticks: {
                color: MUTED,
                font: { size: 11 },
                padding: 8,
                callback: function (value) {
                    return window.emspChart.compactRupee(value);
                },
            },
        };
    }

    function currencyLine(showLegend) {
        return {
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: legend(showLegend),
                tooltip: tooltip(currencyLabel, 'index', false),
            },
            scales: {
                x: categoryX(0),
                y: currencyY(),
            },
        };
    }

    function currencyBar(showLegend) {
        return {
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: legend(showLegend),
                tooltip: tooltip(currencyLabel, 'index', false),
            },
            scales: {
                x: categoryX(32),
                y: currencyY(),
            },
        };
    }

    function stackedCurrencyBar() {
        var nonZero = function (item) {
            return numeric(item.raw) !== 0;
        };
        var x = categoryX(0);
        var y = currencyY();
        x.stacked = true;
        y.stacked = true;

        return {
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: legend(true),
                tooltip: tooltip(currencyLabel, 'index', false, nonZero),
            },
            scales: { x: x, y: y },
        };
    }

    function currencyDoughnut() {
        return {
            cutout: '68%',
            plugins: {
                legend: legend(true),
                tooltip: tooltip(doughnutCurrencyLabel, 'nearest', true),
                emspCenterText: { format: 'currency', label: 'this month' },
            },
            scales: {
                x: { display: false },
                y: { display: false },
            },
        };
    }

    function stockHealthDoughnut() {
        return {
            cutout: '68%',
            plugins: {
                legend: legend(true),
                tooltip: tooltip(doughnutCountLabel, 'nearest', true),
                emspCenterText: { format: 'count', label: 'products' },
            },
            scales: {
                x: { display: false },
                y: { display: false },
            },
        };
    }

    function temperatureLine(min, max) {
        var safeLabel = 'Safe zone: ' + temperature(min) + ' to ' + temperature(max);
        var isExcursion = function (value) {
            return numeric(value) < min || numeric(value) > max;
        };
        var y = currencyY();
        y.beginAtZero = false;
        y.suggestedMin = min - 3;
        y.suggestedMax = max + 5;
        y.ticks = {
            color: MUTED,
            font: { size: 11 },
            padding: 8,
            callback: function (value) {
                return window.emspChart.temperature(value);
            },
        };

        return {
            interaction: { mode: 'nearest', intersect: false },
            plugins: {
                legend: legend(true),
                tooltip: tooltip(function (context) {
                    var raw = context.parsed && context.parsed.y !== undefined ? context.parsed.y : context.parsed;

                    return ' ' + context.dataset.label + ': ' + temperature(raw) + (isExcursion(raw) ? ' · OUTSIDE SAFE RANGE' : '');
                }, 'nearest', false),
                emspSafeZone: {
                    min: min,
                    max: max,
                    color: 'rgba(47, 125, 91, 0.09)',
                    borderColor: 'rgba(47, 125, 91, 0.42)',
                    labelColor: '#4c7761',
                    label: safeLabel,
                },
            },
            scales: {
                x: categoryX(0, 8),
                y: y,
            },
        };
    }

    window.emspChartOptions = {
        currencyLine: currencyLine,
        currencyBar: currencyBar,
        stackedCurrencyBar: stackedCurrencyBar,
        currencyDoughnut: currencyDoughnut,
        stockHealthDoughnut: stockHealthDoughnut,
        temperatureLine: temperatureLine,
    };

    // Doughnut centre totals: every doughnut chart carries its own centre text
    // in options.plugins.emspCenterText; other chart types are left untouched.
    var centerTextPlugin = {
        id: 'emspCenterText',
        afterDatasetsDraw: function (chart, args, options) {
            if (!options || chart.config.type !== 'doughnut') {
                return;
            }

            var area = chart.chartArea;
            var dataset = chart.data && chart.data.datasets && chart.data.datasets[0];

            if (!area || !dataset) {
                return;
            }

            var total = (dataset.data || []).reduce(function (sum, value) {
                return sum + numeric(value);
            }, 0);
            var text = options.format === 'currency' ? rupee(total) : count(total);
            var ctx = chart.ctx;
            var centerX = (area.left + area.right) / 2;
            var centerY = (area.top + area.bottom) / 2;
            var maxWidth = Math.min(area.right - area.left, area.bottom - area.top) * 0.44;
            var fontSize = 22;

            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = INK;

            do {
                ctx.font = '700 ' + fontSize + 'px Inter, ui-sans-serif, system-ui, sans-serif';
                fontSize -= 1;
            } while (ctx.measureText(text).width > maxWidth && fontSize > 12);

            ctx.fillText(text, centerX, centerY - (options.label ? 7 : 0));

            if (options.label) {
                ctx.font = '600 10px Inter, ui-sans-serif, system-ui, sans-serif';
                ctx.fillStyle = MUTED;
                ctx.fillText(options.label, centerX, centerY + 14);
            }

            ctx.restore();
        },
    };

    // Shaded cold-chain safe band. Drawn before the data so the readings stay
    // on top and out-of-range points remain easy to spot.
    var safeZonePlugin = {
        id: 'emspSafeZone',
        beforeDatasetsDraw: function (chart, args, options) {
            if (!options || !chart.chartArea || !chart.scales || !chart.scales.y) {
                return;
            }

            var area = chart.chartArea;
            var ctx = chart.ctx;
            var y = chart.scales.y;
            var top = Math.max(area.top, Math.min(area.bottom, y.getPixelForValue(options.max)));
            var bottom = Math.max(area.top, Math.min(area.bottom, y.getPixelForValue(options.min)));

            if (bottom <= top) {
                return;
            }

            ctx.save();
            ctx.fillStyle = options.color;
            ctx.fillRect(area.left, top, area.right - area.left, bottom - top);

            ctx.strokeStyle = options.borderColor;
            ctx.lineWidth = 1;
            ctx.setLineDash([4, 4]);
            [top, bottom].forEach(function (position) {
                ctx.beginPath();
                ctx.moveTo(area.left, position);
                ctx.lineTo(area.right, position);
                ctx.stroke();
            });
            ctx.setLineDash([]);

            if (options.label) {
                ctx.fillStyle = options.labelColor;
                ctx.font = '600 10px Inter, ui-sans-serif, system-ui, sans-serif';
                ctx.textAlign = 'right';
                ctx.textBaseline = 'top';
                ctx.fillText(options.label, area.right - 8, top + 6);
            }

            ctx.restore();
        },
    };

    window.filamentChartJsPlugins = window.filamentChartJsPlugins || [];

    [centerTextPlugin, safeZonePlugin].forEach(function (plugin) {
        if (!window.filamentChartJsPlugins.some(function (existing) {
            return existing && existing.id === plugin.id;
        })) {
            window.filamentChartJsPlugins.push(plugin);
        }
    });
})();
</script>
