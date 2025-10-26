 </div>
 </div>
 <footer class="content-footer footer bg-footer-theme">
   <div class="container-fluid">
     <div
       class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
       <div class="mb-2 mb-md-0">
         &#169;
         <script>
           document.write(new Date().getFullYear());
         </script>
         made with Digital Transformation Group
       </div>
     </div>
   </div>
 </footer>
 <div class="content-backdrop fade"></div>
 </div>
 </div>
 </div>
 <div class="layout-overlay layout-menu-toggle"></div>
 </div>

 <script src="<?= base_url() ?>assets/vendor/libs/popper/popper.js"></script>
 <script src="<?= base_url() ?>assets/vendor/js/bootstrap.js"></script>
 <script src="<?= base_url() ?>assets/vendor/libs/node-waves/node-waves.js"></script>

 <script src="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

 <script src="<?= base_url() ?>assets/vendor/js/menu.js"></script>

 <script src="<?= base_url() ?>assets/js/main.js"></script>

 <script async="async" defer="defer" src="https://buttons.github.io/buttons.js"></script>
 <script>
   function logout() {
     location.href = "<?= base_url('welcome/logout') ?>"
   }
 </script>
 </body>

 </html>