<div class="main">

<h2>👤 Employee Profile</h2>

<div class="card p-3">

<h4>Upload Document</h4>

<select id="doc_type" class="form-control">
    <option value="ID Proof">ID Proof</option>
    <option value="Offer Letter">Offer Letter</option>
    <option value="Certificate">Certificate</option>
</select>

<input type="file" id="file" class="form-control mt-2">

<button class="btn btn-success mt-3" id="uploadBtn">Upload</button>

<div id="msg"></div>

</div>

<hr>

<h4>📂 Uploaded Documents</h4>

<table class="table table-bordered" id="docTable">
<thead>
<tr>
<th>File</th>
<th>Type</th>
<th>Date</th>
</tr>
</thead>
<tbody></tbody>
</table>

</div>

<script>
$(document).ready(function(){

    loadDocs();

    // UPLOAD DOCUMENT
    $('#uploadBtn').click(function(){

        var formData = new FormData();
        formData.append('file', $('#file')[0].files[0]);
        formData.append('type', $('#doc_type').val());

        $.ajax({
            url: "<?= base_url('employee/upload_doc') ?>",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                $('#msg').html('<div class="alert alert-success">Uploaded Successfully</div>');
                loadDocs();
            }
        });

    });

    // LOAD DOCUMENTS
    function loadDocs(){

        $.ajax({
            url: "<?= base_url('employee/fetch_docs') ?>",
            type: "GET",
            dataType: "json",
            success: function(data){

                var rows = '';

                $.each(data, function(i, item){

                    rows += `
                        <tr>
                            <td>
                                <a href="<?= base_url('uploads/documents/') ?>${item.file_name}" target="_blank">
                                    View File
                                </a>
                            </td>
                            <td>${item.file_type}</td>
                            <td>${item.uploaded_at}</td>
                        </tr>
                    `;
                });

                $('#docTable tbody').html(rows);
            }
        });

    }

});
</script>