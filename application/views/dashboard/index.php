<div class="main">

<h2>Welcome, <?= $this->session->userdata('name'); ?> 👋</h2>

<div class="row mt-4">

<div class="col-md-3">
<div class="card text-white bg-primary p-3">
<h5>Total Employees</h5>
<h3>120</h3>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-success p-3">
<h5>Today Attendance</h5>
<h3>98</h3>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-warning p-3">
<h5>Pending Leaves</h5>
<h3>12</h3>
</div>
</div>

<div class="col-md-3">
<div class="card text-white bg-danger p-3">
<h5>Salary Pending</h5>
<h3>5</h3>
</div>
</div>

</div>

<!-- CHART SECTION -->
<div class="card mt-4 p-3">
<h5>📊 Employee Analytics</h5>
<canvas id="empChart"></canvas>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
var ctx = document.getElementById('empChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May'],
        datasets: [{
            label: 'Employees Joined',
            data: [10, 20, 15, 30, 25],
            backgroundColor: '#4f46e5'
        }]
    }
});
</script>