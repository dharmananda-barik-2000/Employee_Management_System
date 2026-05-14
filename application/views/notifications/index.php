<div class="main">

<h2>🔔 Notifications</h2>

<table class="table table-bordered" id="notTable">
<thead>
<tr>
<th>Message</th>
<th>Type</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody></tbody>
</table>

</div>


<script>
$(document).ready(function(){

    loadNot();

    function loadNot(){
        $.ajax({
            url: "<?= base_url('notification/fetch') ?>",
            type: "GET",
            dataType: "json",
            success: function(data){

                var rows = '';
                $.each(data, function(i, item){

                    rows += `
                        <tr>
                            <td>${item.message}</td>
                            <td>${item.type}</td>
                            <td>${item.is_read == 1 ? 'Read' : 'Unread'}</td>
                            <td>
                                <button class="btn btn-sm btn-primary readBtn" data-id="${item.id}">
                                    Mark Read
                                </button>
                            </td>
                        </tr>
                    `;
                });

                $('#notTable tbody').html(rows);
            }
        });
    }

    $(document).on('click','.readBtn',function(){

        var id = $(this).data('id');

        $.ajax({
            url: "<?= base_url('notification/mark_read') ?>",
            type: "POST",
            data: {id:id},
            success: function(){
                loadNot();
            }
        });

    });

});
</script>