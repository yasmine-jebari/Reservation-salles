<section class="dash-graphs">
    <article class="dash-carte dash-carte--large">
        <h2>Heures de pointe</h2>
        <p class="dash-carte__sous">Réservations confirmées par heure de début, sur 90 jours</p>
        <div id="graph-heures"></div>
    </article>

    <article class="dash-carte dash-carte--petite">
        <h2>Réservations et annulations</h2>
        <p class="dash-carte__sous">30 derniers jours</p>
        <div id="graph-statuts"></div>
    </article>

    <article class="dash-carte dash-carte--pleine">
        <h2>Jours les plus chargés</h2>
        <p class="dash-carte__sous">Réservations confirmées par jour de la semaine, sur 90 jours</p>
        <div id="graph-jours"></div>
    </article>
</section>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    (function () {
        const violet = '#6d4fc2';
        const vert = '#1f9d6b';
        const rouge = '#d64545';

        const commun = {
            chart: { toolbar: { show: false }, fontFamily: 'inherit', foreColor: '#6b6680', animations: { speed: 500 } },
            grid: { borderColor: '#ece8f6', strokeDashArray: 4 },
            dataLabels: { enabled: false },
            noData: { text: 'Aucune donnée pour le moment' },
            tooltip: { theme: 'light' }
        };
        const axeY = { min: 0, labels: { formatter: (v) => Math.round(v) } };

        new ApexCharts(document.querySelector('#graph-heures'), {
            ...commun,
            chart: { ...commun.chart, type: 'area', height: 300 },
            series: [{ name: 'Réservations', data: @json($graphiques['heures']['valeurs']) }],
            xaxis: { categories: @json($graphiques['heures']['labels']), axisBorder: { show: false } },
            yaxis: axeY,
            colors: [violet],
            stroke: { curve: 'smooth', width: 3 },
            markers: { size: 4, strokeWidth: 0 },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.02, stops: [0, 100] } }
        }).render();

        const confirmees = {{ (int) $kpis['mois_confirmees'] }};
        const annulees = {{ (int) $kpis['mois_annulees'] }};

        new ApexCharts(document.querySelector('#graph-statuts'), {
            ...commun,
            chart: { ...commun.chart, type: 'donut', height: 300 },
            series: (confirmees + annulees) > 0 ? [confirmees, annulees] : [],
            labels: ['Confirmées', 'Annulées'],
            colors: [vert, rouge],
            legend: { position: 'bottom' },
            stroke: { width: 0 },
            plotOptions: { pie: { donut: { size: '72%', labels: { show: true, total: { show: true, label: 'Total', fontSize: '14px' } } } } }
        }).render();

        new ApexCharts(document.querySelector('#graph-jours'), {
            ...commun,
            chart: { ...commun.chart, type: 'bar', height: 280 },
            series: [{ name: 'Réservations', data: @json($graphiques['jours']['valeurs']) }],
            xaxis: { categories: @json($graphiques['jours']['labels']), axisBorder: { show: false } },
            yaxis: axeY,
            colors: [violet],
            plotOptions: { bar: { borderRadius: 8, columnWidth: '45%' } }
        }).render();
    })();
</script>