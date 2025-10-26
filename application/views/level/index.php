<style>
  #table td .form-check {
    display: flex;
    justify-content: center;
    align-items: center;
  }
</style>
<div class="card">
  <div class="card-header">
    <h5 class="card-title"><?php
                            $last = array_key_last($breadcrumb);
                            foreach ($breadcrumb as $name => $link):
                              if ($link) echo '<a href="' . $link . '">' . $name . '</a>';
                              else echo $name;
                              if ($name !== $last) echo ' / ';
                            endforeach;
                            ?></h5>
  </div>
  <div class="card-body">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Daftar Level <?= $this->akses['c'] == '1' ? '<button type="button" class="btn btn-sm btn-primary float-end" onclick="ModalForm()">Tambah Data</button>' : '' ?> </h5>
      </div>
      <div class="card-body">
        <table class="table table-bordered" id="table">
          <thead>
            <tr>
              <th>No</th>
              <th>Level</th>
              <th>Keterangan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
  <div class="modal" id="modalform" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Form Level</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="form">
          <div class="modal-body">
            <div class="row">
              <div class="col mb-6 mt-2">
                <div class="form-floating form-floating-outline mb-2">
                  <input type="text" id="level" name="level" class="form-control" placeholder="Level">
                  <label for="level">Level</label>
                </div>
                <div class="form-floating form-floating-outline mb-2">
                  <textarea id="keterangan" name="keterangan" class="form-control" placeholder="Keterangan"></textarea>
                  <label for="keterangan">Keterangan</label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <input type="hidden" id="id" name="id">
            <button type="button" class="btn btn-outline-secondary waves-effect" data-bs-dismiss="modal">
              Tutup
            </button>
            <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal" id="modalakses" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel1">Form Level</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="table-responsive">
            <table class="table table-responsive table-bordered" id="table-akses">
              <thead>
                <tr>
                  <th>Station</th>
                  <th>Modul</th>
                  <th>Menu</th>
                  <th>Read</th>
                  <th>Create</th>
                  <th>Edit</th>
                  <th>Delete</th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <input type="hidden" id="idlevel" name="idlevel">
          <button type="button" class="btn btn-outline-secondary waves-effect" data-bs-dismiss="modal">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
  <script>
    var table = $('#table').DataTable({
      searching: true,
      "processing": true,
      "autoWidth": false,
      "serverSide": true,
      "ajax": {
        url: "<?= base_url($menu) . "/table" ?>",
        type: "post",
        data: function(aData) {},
        error: function() {
          $("#table").append('<tbody><tr><td>Belum ada data</td></tr></tbody>');
          $("#dynamic-table_processing").css("display", "none");
        }
      },
      "pagingType": "simple_numbers",
      "iDisplayLength": 10,
      "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [0, 2, 3, 4]
        },
        {
          "bSearchable": false,
          "aTargets": [0, 2, 3, 4]
        },
        {
          "className": "dt-center dt-nowrap",
          "aTargets": [0, 3, 4]
        }
      ],
      "order": [
        [1, "asc"]
      ],
      "scrollY": true,
      "scrollY": "500px",
      "scrollX": true,
      "scrollCollapse": true
    });
    var table_akses = $('#table-akses').DataTable({
      searching: true,
      "processing": true,
      "autoWidth": false,
      "serverSide": true,
      "ajax": {
        url: "<?= base_url($menu) . "/table_akses" ?>",
        type: "post",
        data: function(aData) {
          aData.idlevel = $("#idlevel").val()
        },
        error: function() {
          $("#table-akses").append('<tbody><tr><td>Belum ada data</td></tr></tbody>');
          $("#dynamic-table_processing").css("display", "none");
        }
      },
      "pagingType": "simple_numbers",
      "iDisplayLength": 10,
      "aoColumnDefs": [{
          "bSortable": false,
          "aTargets": [3, 4, 5, 6]
        },
        {
          "bSearchable": false,
          "aTargets": [0, 3, 4, 5, 6]
        },
        {
          "className": "dt-center dt-nowrap",
          "aTargets": [3, 4, 5, 6]
        }
      ],
      "order": [
        [0, "asc"]
      ],
      "scrollY": true,
      "scrollY": "500px",
      "scrollX": true,
      "scrollCollapse": true
    });
    $("#form").validate({
      rules: {
        level: {
          required: true
        },
      },
      messages: {
        level: {
          required: "Level wajib diisi"
        },
      },
      errorElement: "div",
      errorPlacement: function(error, element) {
        error.addClass("invalid-feedback");
        if (element.parent(".input-group").length) {
          error.insertAfter(element.parent());
        } else {
          error.insertAfter(element);
        }
      },
      highlight: function(element) {
        $(element).addClass("is-invalid").removeClass("is-valid");
      },
      unhighlight: function(element) {
        $(element).removeClass("is-invalid").addClass("is-valid");
      },
      submitHandler: function(form, event) {

        let id = $("#id").val();
        let url = id ?
          '<?= base_url($menu) ?>/update' :
          '<?= base_url($menu) ?>/add';
        $.ajax({
          url: url,
          type: "POST",
          data: $(form).serialize(),
          dataType: "json",
          beforeSend: function() {
            Swal.fire({
              title: "Menyimpan...",
              text: "Silakan tunggu",
              allowOutsideClick: false,
              didOpen: () => {
                Swal.showLoading();
              }
            });
          },
          success: function(res) {
            Swal.close();
            if (res.msg === 'OK') {
              Swal.fire({
                icon: "success",
                title: "Berhasil",
                text: ""
              }).then(() => {
                table.ajax.reload();
                $("#modalform").modal("hide");
                form.reset();
                $(".is-valid, .is-invalid").removeClass("is-valid is-invalid");
              });
            } else {
              Swal.fire({
                icon: "error",
                title: "Gagal",
                text: res.msg
              });
            }
          },
          error: function() {
            Swal.close();
            Swal.fire({
              icon: "error",
              title: "Error",
              text: "Terjadi kesalahan pada server"
            });
          }
        });
      }
    });

    function ModalForm(id) {
      if (id) {
        Swal.fire({
          title: "Memuat data...",
          text: "Harap tunggu sebentar",
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        $.ajax({
          url: "<?= base_url($menu . '/get_data?sub=data') ?>", // ganti sesuai route backend
          type: "POST",
          data: {
            id: id
          },
          dataType: "json",
          success: function(response) {
            Swal.close();
            $("#id").val(id);
            $("#level").val(response.level);
            $("#keterangan").val(response.keterangan);
            $("#modalform").modal('show');
          },
          error: function() {
            Swal.close();
            Swal.fire({
              icon: "error",
              title: "Error",
              text: "Tidak dapat terhubung ke server!"
            });
          }
        });
      } else {
        $("#modalform").modal("show");
      }
    }

    function ModalAkses(id) {
      if (id) {
        Swal.fire({
          title: "Memuat data...",
          text: "Harap tunggu sebentar",
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        $.ajax({
          url: "<?= base_url($menu . '/get_data?sub=data') ?>", // ganti sesuai route backend
          type: "POST",
          data: {
            id: id
          },
          dataType: "json",
          success: function(response) {
            Swal.close();
            $("#idlevel").val(id);
            table_akses.ajax.reload();
            $("#modalakses").modal('show');
          },
          error: function() {
            Swal.close();
            Swal.fire({
              icon: "error",
              title: "Error",
              text: "Tidak dapat terhubung ke server!"
            });
          }
        });
      } else {
        $("#modalform").modal("show");
      }
    }

    function Deleted(id) {
      Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data level akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          // Tampilkan loading
          Swal.fire({
            title: 'Menghapus...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          $.ajax({
            url: "<?= base_url($menu . '/delete'); ?>",
            type: "POST",
            data: {
              id: id
            },
            dataType: "json",
            success: function(response) {
              Swal.close();
              if (response.msg == "OK") {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil',
                  text: "",
                }).then(function() {
                  table.ajax.reload();
                });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Gagal',
                  text: response.msg
                });
              }
            },
            error: function(xhr, status, error) {
              Swal.close();
              Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Terjadi kesalahan koneksi!'
              });
            }
          });
        }
      });
    }

    function UpdateStatus(id) {
      Swal.fire({
        title: 'Apakah Anda yakin untuk mengubah status?',
        text: "",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, ubah!',
        cancelButtonText: 'Batal',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          // Tampilkan loading
          Swal.fire({
            title: 'Mengubah...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });

          $.ajax({
            url: "<?= base_url($menu . '/update?sub=status'); ?>",
            type: "POST",
            data: {
              id: id
            },
            dataType: "json",
            success: function(response) {
              Swal.close();
              if (response.msg == "OK") {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil',
                  text: "",
                }).then(function() {
                  table.ajax.reload();

                });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Gagal',
                  text: response.msg
                });
              }
            },
            error: function(xhr, status, error) {
              Swal.close();
              Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Terjadi kesalahan koneksi!'
              });
            }
          });
        }
      });
    }

    function UpdateAkses(id, jenis) {
      Swal.fire({
        title: 'Apakah Anda yakin untuk mengubah akses?',
        text: "",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, ubah!',
        cancelButtonText: 'Batal',
        reverseButtons: true
      }).then((result) => {
        if (result.isConfirmed) {
          // Tampilkan loading
          Swal.fire({
            title: 'Mengubah...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });
          $.ajax({
            url: "<?= base_url($menu . '/update?sub=akses'); ?>",
            type: "POST",
            data: {
              id: id,
              jenis: jenis
            },
            dataType: "json",
            success: function(response) {
              Swal.close();
              if (response.msg == "OK") {
                Swal.fire({
                  icon: 'success',
                  title: 'Berhasil',
                  text: "",
                }).then(function() {
                  table_akses.ajax.reload();
                });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Gagal',
                  text: response.msg
                });
              }
            },
            error: function(xhr, status, error) {
              Swal.close();
              Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Terjadi kesalahan koneksi!'
              });
            }
          });
        }
      });
    }
  </script>