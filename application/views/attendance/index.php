<div class="main">

<h2>📅 Attendance System</h2>

<div class="card p-3 mb-3">

<button class="btn btn-success" id="punchIn">🟢 Punch In</button>
<button class="btn btn-danger" id="punchOut">🔴 Punch Out</button>

<div id="msg" class="mt-2"></div>

</div>

<table class="table table-bordered" id="attTable">
<thead>
<tr>
<th>ID</th>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>
</tr>
</thead>
<tbody></tbody>
</table>

</div>

<script>

$(document).ready(function(){

    loadAttendance();

    function loadAttendance(){
        $.ajax({
            url: "<?= base_url('attendance/fetch_all') ?>",
            type: "GET",
            dataType: "json",
            success: function(data){

                var rows = '';
                $.each(data, function(i, item){
                    
                if(<?=  $emp_id = $this->session->userdata('id'); ?> == item.emp_id){
                    rows += `
                        <tr>
                            <td>${item.id}</td>
                            <td>${item.date}</td>
                            <td>${item.check_in ?? '-'}</td>
                            <td>${item.check_out ?? '-'}</td>
                            <td>${item.status}</td>
                        </tr>
                    `;
                }
                });

                $('#attTable tbody').html(rows);
            }
        });
    }

    // PUNCH IN
    $('#punchIn').click(function(){

        $.ajax({
            url: "<?= base_url('attendance/punch_in') ?>",
            type: "POST",
            dataType: "json",
            success: function(res){

                if(res.status == 'in'){
                    $('#msg').html('<div class="alert alert-success">Punched In Successfully</div>');
                } else {
                    $('#msg').html('<div class="alert alert-warning">Already Punched In</div>');
                }

                loadAttendance();
            }
        });

    });

    // PUNCH OUT
    $('#punchOut').click(function(){

        $.ajax({
            url: "<?= base_url('attendance/punch_out') ?>",
            type: "POST",
            dataType: "json",
            success: function(res){

                $('#msg').html('<div class="alert alert-danger">Punched Out Successfully</div>');
                loadAttendance();
            }
        });

    });

});
</script>