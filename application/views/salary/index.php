<div class="main">

<h2>💰 Salary Management</h2>

<div class="card p-3 mb-3">
    
<select id="emp_id" class="form-control">
<option>Select Employee</option>
   <?php foreach ($empl_id as $emp) { ?>
        <option value="<?= $emp->id; ?>">
            <?= $emp->name; ?>
        </option>
    <?php } ?>
</select>

<input type="month" id="month" class="form-control mt-2">

<button class="btn btn-success mt-2" id="genSalary">Generate Salary</button>

<div id="msg"></div>

</div>

<table class="table table-bordered" id="salTable">
<thead>
<tr>
<th>Emp ID</th>
<th>Month</th>
<th>Present</th>
<th>Absent</th>
<th>Basic</th>
<th>Deduction</th>
<th>Net Salary</th>
</tr>
</thead>
<tbody></tbody>
</table>

</div>

<script>
$(document).ready(function(){

    loadSalary();

    function loadSalary(){
        $.ajax({
            url: "<?= base_url('salary/fetch') ?>",
            type: "GET",
            dataType: "json",
            success: function(data){

                var rows = '';
                $.each(data, function(i, item){

                    rows += `
                        <tr>
                            <td>${item.emp_id}</td>
                            <td>${item.month}</td>
                            <td>${item.present_days}</td>
                            <td>${item.absent_days}</td>
                            <td>${item.basic_salary}</td>
                            <td>${item.deduction}</td>
                            <td>${item.net_salary}</td>
                        </tr>
                    `;
                });

                $('#salTable tbody').html(rows);
            }
        });
    }

    // GENERATE SALARY
    $('#genSalary').click(function(){

        $.ajax({
            url: "<?= base_url('salary/generate') ?>",
            type: "POST",
            data: {
                emp_id: $('#emp_id').val(),
                month: $('#month').val()
            },
            success: function(res){

                $('#msg').html('<div class="alert alert-success">Salary Generated</div>');
                loadSalary();
            }
        });

    });

});
</script>