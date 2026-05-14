<div class="sidebar p-3">

<h4>🔥EMS</h4>

<hr>

<a href="<?= base_url('dashboard') ?>">📊 Dashboard</a>

<?php if($role == 'admin'){ ?>

<a href="<?= base_url('employee') ?>">👥 Employees</a>
<a href="<?= base_url('attendance') ?>">📅 Attendance</a>
<a href="<?= base_url('salary') ?>">💰 Salary</a>
<a href="<?= base_url('notification') ?>">🔔 Notifications</a>

<?php } ?>

<a href="<?= base_url('logout') ?>">🚪 Logout</a>

</div>