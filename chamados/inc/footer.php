</main>
<footer class="foot"><div class="foot-in">
  <div class="foot-logo"><?php if (file_exists(__DIR__ . '/../assets/img/rodape-esquerda.png')): ?><img src="<?= asset_v('assets/img/rodape-esquerda.png') ?>" alt="Governo do Estado do Rio de Janeiro · Secretaria de Saúde · IECérebro"><?php endif; ?></div>
  <div class="foot-txt"><?= h(HOSPITAL) ?><br><?= h(APP_NAME) ?> · Sistema de uso interno · <?= date('Y') ?></div>
  <div class="foot-logo right"><?php if (file_exists(__DIR__ . '/../assets/img/rodape-direita.png')): ?><img src="<?= asset_v('assets/img/rodape-direita.png') ?>" alt="Antisa Consultoria, Administração e Condomínio"><?php endif; ?></div>
</div></footer>
<script src="<?= asset_v('assets/js/app.js') ?>"></script>
</body>
</html>
