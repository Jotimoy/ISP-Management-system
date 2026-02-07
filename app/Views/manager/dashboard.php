<?php
$areaDist = $areaDist ?? ['labels'=>[],'data'=>[]];
$packageSales = $packageSales ?? ['labels'=>[],'data'=>[]];
$revenue = $revenue ?? ['labels'=>[],'data'=>[]];
?>
<?php include __DIR__ . '/../partials/header.php'; ?>
  <h3>Manager Dashboard</h3>
  <div class="row g-3">
    <div class="col-md-6"><div class="card p-3"><h5>Area Distribution</h5><canvas id="areaChart"></canvas></div></div>
    <div class="col-md-6"><div class="card p-3"><h5>Package Sales</h5><canvas id="packageChart"></canvas></div></div>
  </div>
  <div class="row mt-4"><div class="col-12"><div class="card p-3"><h5>Revenue</h5><canvas id="revenueChart"></canvas></div></div></div>

  <div class="mt-4"><a class="btn btn-primary" href="?r=manager/export_payments">Export Payments (Excel)</a></div>
</div>

<script>
const areaLabels = <?php echo json_encode($areaDist['labels']); ?>;
const areaData = <?php echo json_encode($areaDist['data']); ?>;
new Chart(document.getElementById('areaChart'), {type:'pie', data:{labels:areaLabels, datasets:[{data:areaData}]}});

const pkgLabels = <?php echo json_encode($packageSales['labels']); ?>;
const pkgData = <?php echo json_encode($packageSales['data']); ?>;
new Chart(document.getElementById('packageChart'), {type:'bar', data:{labels:pkgLabels,datasets:[{label:'Sales',data:pkgData}]}});

const revLabels = <?php echo json_encode($revenue['labels']); ?>;
const revData = <?php echo json_encode($revenue['data']); ?>;
new Chart(document.getElementById('revenueChart'), {type:'line', data:{labels:revLabels, datasets:[{label:'Revenue',data:revData, borderColor:'rgb(75,192,192)', fill:false}]}});
</script>
<?php include __DIR__ . '/../partials/footer.php'; ?>
