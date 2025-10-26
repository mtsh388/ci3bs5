<style>
  #table-station td .form-check {
    display: flex;
    justify-content: center;
    align-items: center;
  }

  #table-modul td .form-check {
    display: flex;
    justify-content: center;
    align-items: center;
  }

  #table-menu td .form-check {
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .fade.in {
    opacity: 1;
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
    <!-- Nav Pills -->
    <ul class="nav nav-pills nav-fill mb-3" id="pills-tab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link fs-5 active" id="station-tab" data-bs-toggle="pill" data-bs-target="#station" type="button" role="tab" aria-controls="station" aria-selected="true">Station</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link fs-5" id="modul-tab" data-bs-toggle="pill" data-bs-target="#modul" type="button" role="tab" aria-controls="modul" aria-selected="false">Modul</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link fs-5" id="menu-tab" data-bs-toggle="pill" data-bs-target="#menu" type="button" role="tab" aria-controls="menu" aria-selected="false">Menu</button>
      </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="pills-tabContent">
      <div class="tab-pane fade show active" id="station" role="tabpanel" aria-labelledby="station-tab">
        <h5 class="mb-3">Daftar Station <button type="button" class="btn btn-sm btn-primary float-end" onclick="ModalStation()">Tambah Data</button></h5>
        <table class="table table-bordered" id="table-station">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Station</th>
              <th>Icon</th>
              <th>Keterangan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
        </table>

      </div>
      <div class="tab-pane fade" id="modul" role="tabpanel" aria-labelledby="modul-tab">
        <h5 class="mb-3">Daftar Modul <button type="button" class="btn btn-sm btn-primary float-end" onclick="ModalModul()">Tambah Data</button></h5>
        <table class="table table-bordered" id="table-modul">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Modul</th>
              <th>Icon</th>
              <th>Keterangan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
        </table>
      </div>
      <div class="tab-pane fade" id="menu" role="tabpanel" aria-labelledby="menu-tab">
        <h5 class="mb-3">Daftar Menu <button type="button" class="btn btn-sm btn-primary float-end" onclick="ModalMenu()">Tambah Data</button></h5>
        <table class="table table-bordered" id="table-menu">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Station</th>
              <th>Nama Modul</th>
              <th>Nama Menu</th>
              <th>Link</th>
              <th>Icon</th>
              <th>Keterangan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
<div class="modal" id="modalstation" tabindex="-1" aria-modal="true" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">Form Station</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formstation">
        <div class="modal-body">
          <div class="row">
            <div class="col mb-6 mt-2">
              <div class="form-floating form-floating-outline mb-2">
                <input type="text" id="station_nama_station" name="station_nama_station" class="form-control" placeholder="Nama Station">
                <label for="station_nama_station">Nama Station</label>
              </div>
              <div class="form-floating form-floating-outline mb-2">
                <div class="input-group">
                  <input type="text" id="station_icon" name="station_icon"
                    class="form-control"
                    placeholder="Klik pilih ikon">
                  <button class="btn btn-outline-secondary" type="button" id="btnIconPicker"
                    data-iconpicker-input="input#station_icon"
                    data-iconpicker-preview="#previewIcon">
                    <i id="previewIcon" class="fa-solid fa-icons"></i>
                  </button>
                </div>
              </div>
              <div class="form-floating form-floating-outline mb-2">
                <textarea id="station_keterangan" name="station_keterangan" class="form-control" placeholder="Keterangan"></textarea>
                <label for="station_keterangan">Keterangan</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <input type="hidden" id="station_idstation" name="station_idstation">
          <button type="button" class="btn btn-outline-secondary waves-effect" data-bs-dismiss="modal">
            Tutup
          </button>
          <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="modal" id="modalmodul" tabindex="-1" aria-modal="true" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">Form modul</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formmodul">
        <div class="modal-body">
          <div class="row">
            <div class="col mb-6 mt-2">
              <div class="form-floating form-floating-outline mb-2">
                <input type="text" id="modul_nama_modul" name="modul_nama_modul" class="form-control" placeholder="Nama modul">
                <label for="modul_nama_modul">Nama Modul</label>
              </div>
              <div class="form-floating form-floating-outline mb-2">
                <div class="input-group">
                  <input type="text" id="modul_icon" name="modul_icon"
                    class="form-control"
                    placeholder="Klik pilih ikon">
                  <button class="btn btn-outline-secondary" type="button" id="modulbtnIconPicker"
                    data-iconpicker-input="input#modul_icon"
                    data-iconpicker-preview="#previewIcon">
                    <i id="modulpreviewIcon" class="fa-solid fa-icons"></i>
                  </button>
                </div>
              </div>
              <div class="form-floating form-floating-outline mb-2">
                <textarea id="modul_keterangan" name="modul_keterangan" class="form-control" placeholder="Keterangan"></textarea>
                <label for="modul_keterangan">Keterangan</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <input type="hidden" id="modul_idmodul" name="modul_idmodul">
          <button type="button" class="btn btn-outline-secondary waves-effect" data-bs-dismiss="modal">
            Tutup
          </button>
          <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<div class="modal" id="modalmenu" tabindex="-1" aria-modal="true" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">Form Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formmenu">
        <div class="modal-body">
          <div class="row">
            <div class="col mb-6 mt-2">
              <div class="form-floating form-floating-outline mb-3">
                <select id="idstation" name="idstation" class="form-control" style="width: 100%;">
                  <option value=""></option>
                </select>
                <label for="idstation">Nama Staion</label>
              </div>
              <div class="form-floating form-floating-outline mb-3">
                <select id="idmodul" name="idmodul" class="form-control" style="width: 100%;">
                  <option value=""></option>
                </select>
                <label for="idmodul">Nama Modul</label>
              </div>
              <div class="form-floating form-floating-outline mb-3">
                <input type="text" id="nama_menu" name="nama_menu" class="form-control" placeholder="Nama menu">
                <label for="nama_menu">Nama Menu</label>
              </div>
              <div class="form-floating form-floating-outline mb-3">
                <input type="text" id="link" name="link" class="form-control" placeholder="Link">
                <label for="link">Link</label>
              </div>
              <div class="form-floating form-floating-outline mb-3">
                <div class="input-group">
                  <input type="text" id="modul_icon" name="menu_icon"
                    class="form-control"
                    placeholder="Klik pilih ikon">
                  <button class="btn btn-outline-secondary" type="button" id="menubtnIconPicker"
                    data-iconpicker-input="input#menu_icon"
                    data-iconpicker-preview="#previewIcon">
                    <i id="menupreviewIcon" class="fa-solid fa-icons"></i>
                  </button>
                </div>
              </div>
              <div class="form-floating form-floating-outline mb-3">
                <textarea id="menu_keterangan" name="menu_keterangan" class="form-control" placeholder="Keterangan"></textarea>
                <label for="menu_keterangan">Keterangan</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <input type="hidden" id="idmenu" name="idmenu">
          <button type="button" class="btn btn-outline-secondary waves-effect" data-bs-dismiss="modal">
            Tutup
          </button>
          <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  $('#modalstation').on('shown.bs.modal', function() {
    // destroy dulu biar tidak dobel
    $('#btnIconPicker').iconpicker('destroy');

    // inisialisasi ulang
    $('#btnIconPicker').iconpicker({
      align: 'center',
      arrowClass: 'btn-primary',
      arrowPrevIconClass: 'fa fa-angle-left',
      arrowNextIconClass: 'fa fa-angle-right',
      cols: 10,
      icon: 'fa fa-home', // default
      iconset: 'fontawesome5',
      labelHeader: '{0} / {1}',
      labelFooter: '{0} - {1} of {2} icons',
      placement: 'bottom',
      rows: 5,
      search: true,
      container: 'body' // wajib biar tidak ketutup modal
    }).on('iconpickerSelected', function(event) {
      // update input + tombol preview
      $('#station_icon').val(event.iconpickerValue);
      $('#previewIcon').attr('class', event.iconpickerValue);
    });
  });
  $('#modalmodul').on('shown.bs.modal', function() {
    // destroy dulu biar tidak dobel
    $('#modulbtnIconPicker').iconpicker('destroy');

    // inisialisasi ulang
    $('#modulbtnIconPicker').iconpicker({
      align: 'center',
      arrowClass: 'btn-primary',
      arrowPrevIconClass: 'fa fa-angle-left',
      arrowNextIconClass: 'fa fa-angle-right',
      cols: 10,
      icon: 'fa fa-home', // default
      iconset: 'fontawesome5',
      labelHeader: '{0} / {1}',
      labelFooter: '{0} - {1} of {2} icons',
      placement: 'bottom',
      rows: 5,
      search: true,
      container: 'body' // wajib biar tidak ketutup modal
    }).on('iconpickerSelected', function(event) {
      // update input + tombol preview
      $('#modul_icon').val(event.iconpickerValue);
      $('#modulpreviewIcon').attr('class', event.iconpickerValue);
    });
  });
  $('#modalmenu').on('shown.bs.modal', function() {
    // destroy dulu biar tidak dobel
    $('#menubtnIconPicker').iconpicker('destroy');

    // inisialisasi ulang
    $('#menubtnIconPicker').iconpicker({
      align: 'center',
      arrowClass: 'btn-primary',
      arrowPrevIconClass: 'fa fa-angle-left',
      arrowNextIconClass: 'fa fa-angle-right',
      cols: 10,
      icon: 'fa fa-home', // default
      iconset: 'fontawesome5',
      labelHeader: '{0} / {1}',
      labelFooter: '{0} - {1} of {2} icons',
      placement: 'bottom',
      rows: 5,
      search: true,
      container: 'body' // wajib biar tidak ketutup modal
    }).on('iconpickerSelected', function(event) {
      // update input + tombol preview
      $('#menu_icon').val(event.iconpickerValue);
      $('#menupreviewIcon').attr('class', event.iconpickerValue);
    });
  });
  var table_station = $('#table-station').DataTable({
    searching: true,
    "processing": true,
    "autoWidth": false,
    "serverSide": true,
    "ajax": {
      url: "<?= base_url($menu) . "/table_station" ?>",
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
        "aTargets": [0, 2, 3, 5]
      },
      {
        "bSearchable": false,
        "aTargets": [0, 2, 3, 5]
      },
      {
        "className": "dt-center dt-nowrap",
        "aTargets": [0, 2, 4, 5]
      }
    ],
    "order": [
      [1, "desc"]
    ],
    "scrollY": true,
    "scrollY": "500px",
    "scrollX": true,
    "scrollCollapse": true
  });
  var table_modul = $('#table-modul').DataTable({
    searching: true,
    "processing": true,
    "autoWidth": false,
    "serverSide": true,
    "ajax": {
      url: "<?= base_url($menu) . "/table_modul" ?>",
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
        "aTargets": [0, 2, 3, 5]
      },
      {
        "bSearchable": false,
        "aTargets": [0, 2, 3, 5]
      },
      {
        "className": "dt-center dt-nowrap",
        "aTargets": [0, 2, 4, 5]
      }
    ],
    "order": [
      [1, "desc"]
    ],
    "scrollY": true,
    "scrollY": "500px",
    "scrollX": true,
    "scrollCollapse": true
  });
  var table_menu = $('#table-menu').DataTable({
    searching: true,
    "processing": true,
    "autoWidth": false,
    "serverSide": true,
    "ajax": {
      url: "<?= base_url($menu) . "/table_menu" ?>",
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
        "aTargets": [0, 5, 6, 8]
      },
      {
        "bSearchable": false,
        "aTargets": [0, 5, 6, 8]
      },
      {
        "className": "dt-center dt-nowrap",
        "aTargets": [0, 5, 7, 8]
      }
    ],
    dom: 'Bfrtip', // 🔹 ini pengganti layout
    buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
    "order": [
      [1, "desc"]
    ],
    "scrollY": true,
    "scrollY": "500px",
    "scrollX": true,
    "scrollCollapse": true
  });
  $("#modul-station").click(function() {
    table_station.ajax.reload();
  })
  $("#modul-tab").click(function() {
    table_modul.ajax.reload();
  })
  $("#menu-tab").click(function() {
    table_menu.ajax.reload();
  })
  $("#formstation").validate({
    rules: {
      station_nama_station: {
        required: true
      },
      station_icon: {
        required: true
      }
    },
    messages: {
      station_nama_station: {
        required: "Nama station wajib diisi"
      },
      station_icon: {
        required: "Ikon wajib dipilih"
      }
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

      let idstation = $("#station_idstation").val();
      let url = idstation ?
        '<?= base_url($menu) ?>/update?sub=station' :
        '<?= base_url($menu) ?>/add?sub=station';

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
              text: "Data station berhasil disimpan"
            }).then(() => {
              table_station.ajax.reload();
              $("#modalstation").modal("hide");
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
  $("#formmodul").validate({
    rules: {
      modul_nama_modul: {
        required: true
      },
      modul_icon: {
        required: true
      }
    },
    messages: {
      modul_nama_modul: {
        required: "Nama modul wajib diisi"
      },
      modul_icon: {
        required: "Ikon wajib dipilih"
      }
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

      let idmodul = $("#modul_idmodul").val();
      let url = idmodul ?
        '<?= base_url($menu) ?>/update?sub=modul' :
        '<?= base_url($menu) ?>/add?sub=modul';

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
              text: "Data modul berhasil disimpan"
            }).then(() => {
              table_modul.ajax.reload();
              $("#modalmodul").modal("hide");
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
  $("#formmenu").validate({
    rules: {
      nama_menu: {
        required: true
      },
      link: {
        required: true
      },
    },
    messages: {
      nama_menu: {
        required: "Nama menu wajib diisi"
      },
      link: {
        required: "Link wajib diisi"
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

      let idmenu = $("#idmenu").val();
      let url = idmenu ?
        '<?= base_url($menu) ?>/update?sub=menu' :
        '<?= base_url($menu) ?>/add?sub=menu';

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
              text: "Data menu berhasil disimpan"
            }).then(() => {
              table_menu.ajax.reload();
              $("#modalmenu").modal("hide");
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
  $("#idstation").select2({
    placeholder: "Pilih Station",
    theme: "bootstrap-5",
    allowClear: true,
    dropdownParent: $("#modalmenu"),
    ajax: {
      dataType: 'json',
      type: "POST",
      url: '<?= base_url() . $menu ?>/get_data?sub=list-station',
      delay: 600,
      data: function(params) {
        return {
          search: params.term
        }
      },
      processResults: function(data) {
        return {
          results: data
        };
      },
      cache: true
    }
  })
  $("#idmodul").select2({
    placeholder: "Pilih Modul",
    theme: "bootstrap-5",
    allowClear: true,
    dropdownParent: $("#modalmenu"),
    ajax: {
      dataType: 'json',
      type: "POST",
      url: '<?= base_url() . $menu ?>/get_data?sub=list-modul',
      delay: 600,
      data: function(params) {
        return {
          search: params.term
        }
      },
      processResults: function(data) {
        return {
          results: data
        };
      },
      cache: true
    }
  })

  function ModalStation(id) {
    ModalClear();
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
        url: "<?= base_url($menu . '/get_data?sub=station') ?>", // ganti sesuai route backend
        type: "POST",
        data: {
          id: id
        },
        dataType: "json",
        success: function(response) {
          Swal.close();
          $("#station_idstation").val(id);
          $("#station_nama_station").val(response.nama_station);
          $("#station_icon").val(response.icon);
          $("#station_keterangan").val(response.keterangan);
          $("#modalstation").modal('show');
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
      $("#modalstation").modal("show");
    }
  }

  function ModalModul(id) {
    ModalClear();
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
        url: "<?= base_url($menu . '/get_data?sub=modul') ?>", // ganti sesuai route backend
        type: "POST",
        data: {
          id: id
        },
        dataType: "json",
        success: function(response) {
          Swal.close();
          $("#modul_idmodul").val(id);
          $("#modul_nama_modul").val(response.nama_modul);
          $("#modul_icon").val(response.icon_modul);
          $("#modul_keterangan").val(response.keterangan);
          $("#modalmodul").modal('show');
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
      $("#modalmodul").modal("show");
    }
  }

  function ModalMenu(id) {
    ModalClear();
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
        url: "<?= base_url($menu . '/get_data?sub=menu') ?>",
        type: "POST",
        data: {
          id: id
        },
        dataType: "json",
        success: function(response) {
          Swal.close();
          $("#idmenu").val(id);
          if (response.idstation) {
            const stationOption = new Option(response.nama_station, response.idstation, true, true);
            $("#idstation").append(stationOption).trigger("change");
          }

          if (response.idmodul) {
            const modulOption = new Option(response.nama_modul, response.idmodul, true, true);
            $("#idmodul").append(modulOption).trigger("change");
          }
          $("#nama_menu").val(response.nama_menu);
          $("#icon_menu").val(response.icon_menu);
          $("#menu_keterangan").val(response.keterangan);
          $("#modalmenu").modal('show');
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
      $("#modalmenu").modal("show");
    }
  }

  function ModalClear() {
    $("#station_idstation").val('');
    $("#station_nama_station").val('');
    $("#station_icon").val('');
    $("#station_keterangan").val('');
  }

  function DeleteStation(id) {
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: "Data station akan dihapus permanen!",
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
          url: "<?= base_url($menu . '/delete?sub=station'); ?>",
          type: "POST",
          data: {
            idstation: id
          },
          dataType: "json",
          success: function(response) {
            Swal.close(); // tutup loading

            if (response.msg == "OK") {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "",
              }).then(function() {
                table_station.ajax.reload();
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

  function DeleteModul(id) {
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: "Data modul akan dihapus permanen!",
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
          url: "<?= base_url($menu . '/delete?sub=modul'); ?>",
          type: "POST",
          data: {
            idmodul: id
          },
          dataType: "json",
          success: function(response) {
            Swal.close(); // tutup loading

            if (response.msg == "OK") {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "",
              }).then(function() {
                table_modul.ajax.reload();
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

  function DeleteMenu(id) {
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: "Data menu akan dihapus permanen!",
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
          url: "<?= base_url($menu . '/delete?sub=menu'); ?>",
          type: "POST",
          data: {
            idmenu: id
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
                table_menu.ajax.reload();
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

  function UpdateStatus(id, jenis) {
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
          url: "<?= base_url($menu . '/update?sub=update-status&jenis='); ?>" + jenis,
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
                if (jenis == 'station') {
                  table_station.ajax.reload();
                } else if (jenis == 'modul') {
                  table_modul.ajax.reload();
                } else if (jenis == 'menu') {
                  table_menu.ajax.reload();
                }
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