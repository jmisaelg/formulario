            </div><!-- /container-fluid -->
        </main>

        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">FSF 2026 &copy; <?= date('Y') ?></div>
                </div>
            </div>
        </footer>
    </div><!-- /layoutSidenav_content -->
</div><!-- /layoutSidenav -->

<!-- SB Admin JS (Bootstrap 5 bundle incluido) -->
<script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin@7.0.7/dist/js/scripts.js"></script>
<?php if (!empty($extraJs)) echo $extraJs; ?>
</body>
</html>
