  </main>
  <footer class="foot">© <?= date('Y') ?> <?= e(SITE_NAME) ?> · Admin panel</footer>
</div><!-- /main -->
</div><!-- /app -->
<?php if (!empty($useEditor)): ?>
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<?php endif; ?>
<script src="<?= asset('js/admin.js') ?>?v=1"></script>
</body>
</html>
