<?php
?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="dashboard-hero">
  <div class="hero-left">
    <div class="dashboard-banner" aria-hidden="true"></div>
    <div>
      <h1>Fiber@Home</h1>
      <div class="muted-small">Welcome back<?php echo isset($currentUser['name']) ? ', '.htmlspecialchars($currentUser['name']) : ''; ?></div>
    </div>
  </div>
  <div class="hero-right">
    <div class="muted-small">Company Dashboard</div>
    <div style="font-weight:700;font-size:18px;">ISP Management</div>
  </div>
</div>

<h3 class="mb-3">Admin Dashboard</h3>
  <div class="row g-3">
    <div class="col-md-3">
      <div class="card p-3">
        <div class="kpi-card">
          <div class="kpi-icon kpi-blue"><i class="bi bi-people-fill"></i></div>
          <div>
            <div class="kpi-title">Total Customers</div>
            <div class="kpi-value"><?php echo (int)($totalCustomers??0); ?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3">
        <div class="kpi-card">
          <div class="kpi-icon kpi-green"><i class="bi bi-wifi"></i></div>
          <div>
            <div class="kpi-title">Active Connections</div>
            <div class="kpi-value"><?php echo (int)($activeConnections??0); ?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3">
        <div class="kpi-card">
          <div class="kpi-icon kpi-blue"><i class="bi bi-cash-stack"></i></div>
          <div>
            <div class="kpi-title">Paid Bills</div>
            <div class="kpi-value"><?php echo (int)($paidUnpaid['paid']??0); ?></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3">
        <div class="kpi-card">
          <div class="kpi-icon kpi-red"><i class="bi bi-exclamation-circle"></i></div>
          <div>
            <div class="kpi-title">Unpaid Bills</div>
            <div class="kpi-value"><?php echo (int)($paidUnpaid['unpaid']??0); ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-md-6"><div class="card p-3"><h5>Package Sales</h5><canvas id="packageChart"></canvas></div></div>
    <div class="col-md-6"><div class="card p-3"><h5>Paid vs Unpaid</h5><canvas id="paidChart"></canvas></div></div>
  </div>

  <div class="row mt-4">
    <div class="col-12"><div class="card p-3"><h5>Monthly Revenue</h5><canvas id="revenueChart"></canvas></div></div>
  </div>
</div>

<script>
</script>
<?php include __DIR__ . '/../partials/footer.php'; ?>
const revenueLabels = <?php echo json_encode($monthlyRevenue['labels'] ?? []); ?>;
const revenueData = <?php echo json_encode($monthlyRevenue['data'] ?? []); ?>;

new Chart(document.getElementById('packageChart'), {
  type: 'bar',
  data: { labels: packageLabels, datasets: [{ label: 'Sales', data: packageData, backgroundColor: 'rgba(54, 162, 235, 0.6)' }] },
  options: { responsive: true }
});

new Chart(document.getElementById('paidChart'), {
  type: 'pie',
  data: { labels: ['Paid','Unpaid'], datasets: [{ data: paidUnpaid, backgroundColor: ['#4CAF50','#F44336'] }] },
  options: { responsive: true }
});

new Chart(document.getElementById('revenueChart'), {
  type: 'line',
  data: { labels: revenueLabels, datasets: [{ label: 'Revenue', data: revenueData, borderColor: 'rgb(75,192,192)', fill: false }] },
  options: { responsive: true }
});
</script>
</body></html>
