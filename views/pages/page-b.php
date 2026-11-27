<div class="panel">
  <h1>Download file</h1>
  <p class="lead">Click the button below to download the file.</p>
  <a class="button" id="download-file" href="/download">Download file</a>
  <p class="thanks" id="thanks" hidden>Thank you for downloading the file.</p>
</div>
<script>
  document.getElementById('download-file').addEventListener('click', function () {
    this.hidden = true;
    document.getElementById('thanks').hidden = false;
  });
</script>
