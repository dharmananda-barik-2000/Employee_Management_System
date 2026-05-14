<div class="main">

<h2>👥 Employee Management</h2>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#empModal">
➕ Add Employee
</button>

<table class="table table-bordered" id="empTable">
<thead>
<tr>
<th>ID</th>
<th>Code</th>
<th>Name</th>
<th>Department</th>
<th>Salary</th>
<th>Action</th>
</tr>
</thead>
<tbody></tbody>
</table>

</div>

<!-- MODAL -->
<div class="modal fade" id="empModal">
<div class="modal-dialog">
<div class="modal-content p-3">

<h5>Employee Form</h5>

<input type="hidden" id="id">

<input type="text" id="emp_code" class="form-control mt-2" placeholder="Emp Code">
<input type="text" id="name" class="form-control mt-2" placeholder="Name">
<input type="text" id="department" class="form-control mt-2" placeholder="Department">
<input type="number" id="salary" class="form-control mt-2" placeholder="Salary">
<input type="date" id="join_date" class="form-control mt-2">

<button class="btn btn-success mt-3 w-100" id="saveBtn">Save</button>

</div>
</div>
</div>

<script>
$(document).ready(function(){

    loadTable();

    function loadTable(){
        $.ajax({
            url: "<?= base_url('employee/fetch') ?>",
            type: "GET",
            dataType: "json",
            success: function(data){

                var rows = '';
                $.each(data, function(i, item){

                    rows += `
                        <tr>
                            <td>${item.id}</td>
                            <td>${item.emp_code}</td>
                            <td>${item.name}</td>
                            <td>${item.department}</td>
                            <td>${item.salary}</td>
                            <td>
                                <button class="btn btn-sm btn-warning editBtn"
                                data-id="${item.id}"
                                data-code="${item.emp_code}"
                                data-name="${item.name}"
                                data-dept="${item.department}"
                                data-salary="${item.salary}"
                                data-date="${item.join_date}">
                                Edit</button>

                                <button class="btn btn-sm btn-danger deleteBtn"
                                data-id="${item.id}">
                                Delete</button>
                            </td>
                        </tr>
                    `;
                });

                $('#empTable tbody').html(rows);
            }
        });
    }

    // SAVE (INSERT)
    $('#saveBtn').click(function(){

        var id = $('#id').val();
        var url = id ? "employee/update" : "employee/insert";

        $.ajax({
            url: "<?= base_url() ?>"+url,
            type: "POST",
            dataType: "json",
            data: {
                id: id,
                emp_code: $('#emp_code').val(),
                name: $('#name').val(),
                department: $('#department').val(),
                salary: $('#salary').val(),
                join_date: $('#join_date').val()
            },
            success: function(res){
                $('#empModal').modal('hide');
                loadTable();
            }
        });

    });

    // EDIT
    $(document).on('click','.editBtn',function(){

        $('#id').val($(this).data('id'));
        $('#emp_code').val($(this).data('code'));
        $('#name').val($(this).data('name'));
        $('#department').val($(this).data('dept'));
        $('#salary').val($(this).data('salary'));
        $('#join_date').val($(this).data('date'));

        $('#empModal').modal('show');
    });

    // DELETE
    $(document).on('click','.deleteBtn',function(){

        var id = $(this).data('id');

        if(confirm('Delete employee?')){

            $.ajax({
                url: "<?= base_url('employee/delete') ?>",
                type: "POST",
                data: {id:id},
                success: function(){
                    loadTable();
                }
            });

        }

    });

});
</script>