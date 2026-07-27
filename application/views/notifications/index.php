<div class="main">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
<style>
h2{
    font-weight:700;
    margin-bottom:20px;
    color:#343a40;
}

#notTable{
    background:#fff;
    border-radius:15px;
    overflow:hidden;
    border:none;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}

#notTable thead{
    background:linear-gradient(90deg,#4f46e5,#7c3aed);
    color:#fff;
}

#notTable thead th{
    border:none;
    padding:15px;
    font-size:15px;
    letter-spacing:.5px;
}

#notTable tbody td{
    padding:15px;
    vertical-align:middle;
    border-color:#f1f1f1;
}

#notTable tbody tr{
    transition:.3s;
}

#notTable tbody tr:hover{
    background:#f8f9ff;
    transform:scale(1.005);
}

.badge-read{
    background:#198754;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}

.badge-unread{
    background:#dc3545;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}

.readBtn{
    border-radius:25px;
    padding:6px 16px;
    font-weight:600;
    transition:.3s;
}

.readBtn:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 12px rgba(13,110,253,.3);
}

.type-badge{
    background:#eef2ff;
    color:#4f46e5;
    padding:5px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}
</style>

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

                                <td>
                                    <span class="type-badge">
                                        ${item.type}
                                    </span>
                                </td>

                                <td>
                                    ${
                                        item.is_read == 1
                                        ? '<span class="badge-read">✔ Read</span>'
                                        : '<span class="badge-unread">🔔 Unread</span>'
                                    }
                                </td>

                                <td>
                                    ${
                                        item.is_read == 0
                                        ? `<button class="btn btn-primary btn-sm readBtn" data-id="${item.id}">
                                                Mark Read
                                        </button>`
                                        : '-'
                                    }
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