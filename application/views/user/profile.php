<div class="card">
  <div class="card-header">
    <h5 class="card-title">My Profile</h5>
  </div>
  <div class="card-body">
    <div class="row g-0">
      <div class="col-md-8">
        <form id="form">
          <div class="card-body container-fluid">
            <div class="form-floating form-floating-outline mb-3">
              <input type="text" class="form-control form-control-sm" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" value="<?= decrypt($user['nama_lengkap']) ?>">
              <label for="nama_lengkap">Nama Lengkap</label>
            </div>
            <div class="form-floating form-floating-outline mb-3">
              <input type="text" class="form-control form-control-sm" id="username" name="username" placeholder="Username" value="<?= decrypt($user['username']) ?>">
              <label for="username">Username</label>
            </div>
            <div class="form-floating form-floating-outline mb-3">
              <input type="email" class="form-control form-control-sm" id="email" name="email" placeholder="Email" value="<?= decrypt($user['email']) ?>">
              <label for="email">Email</label>
            </div>
            <div class="mb-3">
              <div class="form-password-toggle form-control-validation">
                <div class="input-group input-group-merge">
                  <div class="form-floating form-floating-outline">
                    <input
                      type="password"
                      id="password"
                      class="form-control"
                      name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password" value="" />
                    <label for="password">Password</label>
                  </div>
                  <span class="input-group-text cursor-pointer"><i class="icon-base ri ri-eye-off-line icon-20px"></i></span>
                </div>
              </div>
            </div>
            <div class="form-floating form-floating-outline mb-3 position-relative">
              <input type="file"
                class="form-control form-control-sm"
                id="img"
                name="img"
                accept="image/*"
                placeholder="Pilih Foto Profile">
              <label for="img">Upload Foto Profile</label>

              <div class="mt-2 text-center">
                <img id="preview-img"
                  class="img-thumbnail"
                  src=""
                  alt="Preview Foto Profile"
                  style="max-height: 250px; object-fit: cover;">
                <br>
                <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="reset-img">
                  <i class="ri-refresh-line"></i> Reset Gambar
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="col-md-4">
        <img class="card-img card-img-right" src="<?= base_url($user['img']) ?>" alt="Card image">
      </div>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const inputFile = document.getElementById('img');
    const previewImg = document.getElementById('preview-img');
    const resetBtn = document.getElementById('reset-img');

    // Simpan URL default (misal dari database atau default image)
    const defaultImg = previewImg.src;

    // Saat user pilih gambar baru
    inputFile.addEventListener('change', function(event) {
      const file = event.target.files[0];
      if (file) {
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
          alert('Hanya file gambar (jpg, png, gif, webp) yang diperbolehkan.');
          inputFile.value = '';
          return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
          previewImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });

    // Tombol reset gambar
    resetBtn.addEventListener('click', function() {
      previewImg.src = defaultImg; // Kembalikan ke gambar awal
      inputFile.value = ''; // Hapus file yang sudah dipilih
    });
  });
</script>