        </main>
        <!-- End Main Content Area -->
    </div>

    <!-- JavaScript -->
    <script src="<?= BASE_URL ?>/assets/js/app.js"></script>
    
    <!-- Tambahan JS khusus admin jika diperlukan -->
    <script>
        // Preview gambar sebelum diupload
        function previewImage(input, targetId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(targetId);
                    if (img) {
                        img.src = e.target.result;
                        img.style.display = 'block';
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
