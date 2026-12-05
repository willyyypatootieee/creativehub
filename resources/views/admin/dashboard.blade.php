@extends('layouts.app')

@section('content')
    <main class="role-dashboard"><p class="eyebrow">CREATIVEHUB ADMIN</p><h1>Marketplace operations</h1><div class="role-stats"><article><i data-lucide="users"></i><span>Active freelancers</span><strong>0</strong></article><article><i data-lucide="shopping-bag"></i><span>Open orders</span><strong>0</strong></article><article><i data-lucide="shield-check"></i><span>Pending reviews</span><strong>0</strong></article></div><section class="dashboard-section chart-card"><div><h2>Marketplace activity</h2><p>Orders and sign-ups over the last seven days.</p></div><canvas id="admin-chart" aria-label="Marketplace activity chart"></canvas></section></main>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script src="https://unpkg.com/lucide@latest"></script><script>lucide.createIcons();new Chart(document.getElementById('admin-chart'),{type:'bar',data:{labels:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],datasets:[{label:'Orders',data:[0,0,0,0,0,0,0],backgroundColor:'#7560a8',borderRadius:6}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}},x:{grid:{display:false}}}}});</script>
@endsection
