document.addEventListener('DOMContentLoaded', () => {
    const source = document.getElementById('dashboard-data');
    if (!source) {
        return;
    }

    const data = JSON.parse(source.textContent);
    const blue = '#1d4ed8';
    const teal = '#0f766e';
    const ink = '#132033';
    const muted = '#8b98a8';
    const grid = '#e6ebf2';

    const draw = () => {
        drawBars(document.getElementById('chart-departments'), data.departments, blue, true);
        drawDoughnut(document.getElementById('chart-statuses'), data.statuses, ['#1d4ed8', '#94a3b8']);
        drawLine(document.getElementById('chart-leaves'), data.leaves, blue);
        drawBars(document.getElementById('chart-evaluations'), data.evaluations, teal, false, 20);
        renderLegend('legend-statuses', data.statuses, ['#1d4ed8', '#94a3b8']);
    };

    draw();
    window.addEventListener('resize', debounce(draw, 120));

    function surface(canvas) {
        const ratio = window.devicePixelRatio || 1;
        const width = canvas.clientWidth || 640;
        const height = canvas.clientHeight || 280;
        canvas.width = Math.floor(width * ratio);
        canvas.height = Math.floor(height * ratio);
        const context = canvas.getContext('2d');
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        context.clearRect(0, 0, width, height);
        context.font = '12px "IBM Plex Sans", sans-serif';
        return { context, width, height };
    }

    function empty(context, width, height) {
        context.fillStyle = muted;
        context.textAlign = 'center';
        context.fillText('Aucune donnée', width / 2, height / 2);
    }

    function drawBars(canvas, series, color, horizontal, ceiling = null) {
        if (!canvas) {
            return;
        }
        const { context, width, height } = surface(canvas);
        const labels = series.labels || [];
        const values = (series.values || []).map(Number);

        if (!values.length || values.every((value) => value === 0)) {
            empty(context, width, height);
            return;
        }

        const max = ceiling || Math.max(...values, 1);
        const padding = { top: 16, right: 16, bottom: horizontal ? 16 : 48, left: horizontal ? 148 : 36 };
        const plotWidth = width - padding.left - padding.right;
        const plotHeight = height - padding.top - padding.bottom;

        context.strokeStyle = grid;
        context.fillStyle = muted;
        context.textAlign = 'right';
        context.textBaseline = 'middle';

        if (horizontal) {
            const band = plotHeight / labels.length;
            labels.forEach((label, index) => {
                const y = padding.top + (band * index) + (band / 2);
                const bar = (values[index] / max) * plotWidth;
                context.fillStyle = muted;
                context.fillText(truncate(label, 22), padding.left - 8, y);
                roundRect(context, padding.left, y - 8, Math.max(bar, 2), 16, 6, color);
                context.fillStyle = ink;
                context.textAlign = 'left';
                context.fillText(String(values[index]), padding.left + bar + 6, y);
                context.textAlign = 'right';
            });
            return;
        }

        const band = plotWidth / labels.length;
        for (let step = 0; step <= 4; step += 1) {
            const y = padding.top + (plotHeight * (1 - (step / 4)));
            context.beginPath();
            context.moveTo(padding.left, y);
            context.lineTo(width - padding.right, y);
            context.stroke();
            context.fillStyle = muted;
            context.fillText(String(Math.round((max * step) / 4)), padding.left - 8, y);
        }

        labels.forEach((label, index) => {
            const barHeight = (values[index] / max) * plotHeight;
            const x = padding.left + (band * index) + (band * 0.22);
            const barWidth = band * 0.56;
            roundRect(context, x, padding.top + plotHeight - barHeight, barWidth, barHeight, 6, color);
            context.save();
            context.fillStyle = muted;
            context.textAlign = 'right';
            context.translate(x + (barWidth / 2), height - 10);
            context.rotate(-0.6);
            context.fillText(truncate(label, 14), 0, 0);
            context.restore();
        });
    }

    function drawDoughnut(canvas, series, colors) {
        if (!canvas) {
            return;
        }
        const { context, width, height } = surface(canvas);
        const values = (series.values || []).map(Number);
        const total = values.reduce((sum, value) => sum + value, 0);

        if (!total) {
            empty(context, width, height);
            return;
        }

        const radius = Math.min(width, height) * 0.34;
        const centerX = width * 0.42;
        const centerY = height / 2;
        let angle = -Math.PI / 2;

        values.forEach((value, index) => {
            const slice = (value / total) * Math.PI * 2;
            context.beginPath();
            context.moveTo(centerX, centerY);
            context.arc(centerX, centerY, radius, angle, angle + slice);
            context.closePath();
            context.fillStyle = colors[index % colors.length];
            context.fill();
            angle += slice;
        });

        context.beginPath();
        context.arc(centerX, centerY, radius * 0.62, 0, Math.PI * 2);
        context.fillStyle = '#ffffff';
        context.fill();
        context.fillStyle = ink;
        context.textAlign = 'center';
        context.textBaseline = 'middle';
        context.font = '700 22px "IBM Plex Sans", sans-serif';
        context.fillText(String(total), centerX, centerY - 6);
        context.font = '12px "IBM Plex Sans", sans-serif';
        context.fillStyle = muted;
        context.fillText('employés', centerX, centerY + 14);
    }

    function drawLine(canvas, series, color) {
        if (!canvas) {
            return;
        }
        const { context, width, height } = surface(canvas);
        const labels = series.labels || [];
        const values = (series.values || []).map(Number);

        if (!values.length) {
            empty(context, width, height);
            return;
        }

        const max = Math.max(...values, 1);
        const padding = { top: 20, right: 16, bottom: 36, left: 32 };
        const plotWidth = width - padding.left - padding.right;
        const plotHeight = height - padding.top - padding.bottom;
        const step = labels.length === 1 ? 0 : plotWidth / (labels.length - 1);
        const points = values.map((value, index) => ({
            x: padding.left + (step * index),
            y: padding.top + plotHeight - ((value / max) * plotHeight),
        }));

        context.strokeStyle = grid;
        context.beginPath();
        context.moveTo(padding.left, padding.top + plotHeight);
        context.lineTo(width - padding.right, padding.top + plotHeight);
        context.stroke();

        context.beginPath();
        points.forEach((point, index) => {
            if (index === 0) {
                context.moveTo(point.x, point.y);
            } else {
                context.lineTo(point.x, point.y);
            }
        });
        context.strokeStyle = color;
        context.lineWidth = 2.5;
        context.stroke();

        context.lineTo(points[points.length - 1].x, padding.top + plotHeight);
        context.lineTo(points[0].x, padding.top + plotHeight);
        context.closePath();
        context.fillStyle = 'rgba(29, 78, 216, 0.12)';
        context.fill();

        points.forEach((point, index) => {
            context.beginPath();
            context.arc(point.x, point.y, 4, 0, Math.PI * 2);
            context.fillStyle = color;
            context.fill();
            context.fillStyle = muted;
            context.textAlign = 'center';
            context.fillText(truncate(labels[index], 12), point.x, height - 12);
            context.fillStyle = ink;
            context.fillText(String(values[index]), point.x, point.y - 10);
        });
    }

    function roundRect(context, x, y, width, height, radius, color) {
        const r = Math.min(radius, width / 2, height / 2);
        context.beginPath();
        context.moveTo(x + r, y);
        context.arcTo(x + width, y, x + width, y + height, r);
        context.arcTo(x + width, y + height, x, y + height, r);
        context.arcTo(x, y + height, x, y, r);
        context.arcTo(x, y, x + width, y, r);
        context.closePath();
        context.fillStyle = color;
        context.fill();
    }

    function renderLegend(id, series, colors) {
        const list = document.getElementById(id);
        if (!list) {
            return;
        }
        list.innerHTML = '';
        (series.labels || []).forEach((label, index) => {
            const item = document.createElement('li');
            const swatch = document.createElement('i');
            const name = document.createElement('span');
            const value = document.createElement('strong');
            swatch.style.background = colors[index % colors.length];
            name.textContent = label;
            value.textContent = String(series.values[index] ?? 0);
            item.append(swatch, name, value);
            list.append(item);
        });
    }

    function truncate(value, size) {
        const text = String(value ?? '');
        return text.length > size ? `${text.slice(0, size - 1)}…` : text;
    }

    function debounce(callback, delay) {
        let timer;
        return () => {
            window.clearTimeout(timer);
            timer = window.setTimeout(callback, delay);
        };
    }
});
