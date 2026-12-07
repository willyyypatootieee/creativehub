document.addEventListener('DOMContentLoaded', () => {
    const dashboard = document.querySelector('[data-buyer-dashboard]');

    if (!dashboard) {
        return;
    }

    const tabs = [...dashboard.querySelectorAll('[data-dashboard-tab]')];
    const panels = [...dashboard.querySelectorAll('[data-dashboard-panel]')];

    const selectPanel = () => {
        const panelName = window.location.hash.slice(1) || 'overview';
        const activePanel = panels.some((panel) => panel.dataset.dashboardPanel === panelName)
            ? panelName
            : 'overview';

        tabs.forEach((tab) => tab.classList.toggle('active', tab.dataset.dashboardTab === activePanel));
        panels.forEach((panel) => {
            panel.hidden = panel.dataset.dashboardPanel !== activePanel;
        });
    };

    window.addEventListener('hashchange', selectPanel);
    selectPanel();
});
