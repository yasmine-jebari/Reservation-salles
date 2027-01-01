<section class="dash-kpis" aria-label="Indicateurs clés">
    <article class="dash-kpi dash-kpi--violet">
        <div class="dash-kpi__icone" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4.5" width="18" height="16" rx="2"/>
                <path d="M3 9.5h18M8 2.5v4M16 2.5v4"/>
            </svg>
        </div>
        <div>
            <p class="dash-kpi__valeur">{{ $kpis['reservations_jour'] }}</p>
            <p class="dash-kpi__titre">Réservations aujourd'hui</p>
        </div>
    </article>

    <article @class(['dash-kpi', 'dash-kpi--vert' => $kpis['taux_annulation'] <= 30, 'dash-kpi--rouge' => $kpis['taux_annulation'] > 30])>
        <div class="dash-kpi__icone" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M9 9l6 6M15 9l-6 6"/>
            </svg>
        </div>
        <div>
            <p class="dash-kpi__valeur">{{ $kpis['taux_annulation'] }} %</p>
            <p class="dash-kpi__titre">Taux d'annulation</p>
            <p class="dash-kpi__note">30 derniers jours</p>
        </div>
    </article>

    <a href="{{ url('/admin/abus') }}" @class(['dash-kpi', 'dash-kpi--lien', 'dash-kpi--vert' => $kpis['comptes_signales'] == 0, 'dash-kpi--rouge' => $kpis['comptes_signales'] > 0])>
        <div class="dash-kpi__icone" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3l9.5 17h-19L12 3z"/>
                <path d="M12 10v4.5M12 17.5h.01"/>
            </svg>
        </div>
        <div>
            <p class="dash-kpi__valeur">{{ $kpis['comptes_signales'] }}</p>
            <p class="dash-kpi__titre">Comptes signalés</p>
            <p class="dash-kpi__note">Voir la liste</p>
        </div>
    </a>
</section>