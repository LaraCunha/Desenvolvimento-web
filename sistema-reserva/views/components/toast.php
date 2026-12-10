<?php

// Exibe a notificação somente quando existe uma mensagem
if (!empty($mensagem)):

    // Identifica se a mensagem representa um erro
    $toastErro = stripos($mensagem, 'Erro') === 0;

    // Define a aparência da notificação
    $toastCor = $toastErro ? 'danger' : 'success';

    $toastIcone = $toastErro
        ? 'bi-exclamation-circle-fill'
        : 'bi-check-circle-fill';

    $toastTitulo = $toastErro ? 'Erro!' : 'Sucesso!';

?>

    <!-- Notificação no canto superior direito -->
    <div class="toast-container position-fixed top-0 end-0 p-3">

        <div
            id="toastMensagem"
            class="toast sistema-toast border-0"
            role="<?= $toastErro ? 'alert' : 'status' ?>"
            aria-live="<?= $toastErro ? 'assertive' : 'polite' ?>"
            aria-atomic="true"
            data-bs-autohide="true"
            data-bs-delay="3000"
        >

            <div class="toast-header">

                <i class="bi <?= $toastIcone ?> text-<?= $toastCor ?> fs-5 me-2"></i>

                <strong class="me-auto text-<?= $toastCor ?>">
                    <?= $toastTitulo ?>
                </strong>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="toast"
                    aria-label="Fechar"
                ></button>

            </div>

            <!-- Mensagem do Controller -->
            <div class="toast-body">

                <?= htmlspecialchars(
                    (string) $mensagem,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

            <!-- Barra colorida inferior -->
            <div class="toast-barra bg-<?= $toastCor ?>"></div>

        </div>

    </div>

    <script>

        // Aguarda o carregamento completo da página
        window.addEventListener('load', function () {

            const elemento = document.getElementById('toastMensagem');

            // Inicializa a notificação
            const toast = bootstrap.Toast.getOrCreateInstance(elemento, {
                autohide: true,
                delay: 3000
            });

            // Exibe a notificação
            toast.show();

            // Garante o fechamento automático após 3 segundos
            setTimeout(function () {
                toast.hide();
            }, 3000);

        });

    </script>

<?php endif; ?>