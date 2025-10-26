<div class="card">
  <div class="card-header">
    <h5 class="card-title"><?php
                            $last = array_key_last($breadcrumb);
                            foreach ($breadcrumb as $name => $link):
                              if ($link) echo '<a href="' . $link . '">' . $name . '</a>';
                              else echo $name;
                              if ($name !== $last) echo ' / ';
                            endforeach;
                            if ($this->akses['c'] == '1') {
                              echo '<button type="button" class="btn btn-sm btn-primary float-end">Tambah Data</button>';
                            }
                            ?>
    </h5>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Username</th>
            <th>Level</th>
            <th>Aksi</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>
<script>
  $("#table").DataTable();
</script>