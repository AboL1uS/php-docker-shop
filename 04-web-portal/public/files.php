<?php
// Страница «Мои PDF»: загрузка, список и удаление файлов текущего пользователя.
require_once __DIR__ . '/../src/app.php';

requireLogin();
$userId = currentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Если размер запроса больше post_max_size, PHP отбрасывает всё тело: $_POST и $_FILES пустые
    if ($_POST === [] && $_FILES === []) {
        $flash = ['text' => t('err_too_big'), 'type' => 'error'];
    } else {
        $action = isset($_POST['action']) ? (string)$_POST['action'] : '';
        $flash = null;

        if ($action === 'upload') {
            $error = uploadPdf($db, $userId, isset($_FILES['pdf']) ? $_FILES['pdf'] : []);
            $flash = $error === null
                ? ['text' => t('files_uploaded'), 'type' => 'ok']
                : ['text' => $error, 'type' => 'error'];
        } elseif ($action === 'delete') {
            $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id !== false && deleteFile($db, $id, $userId)) {
                $flash = ['text' => t('files_deleted'), 'type' => 'ok'];
            } else {
                $flash = ['text' => t('files_not_found'), 'type' => 'error'];
            }
        }
    }

    // Сообщение кладём в сессию (flash): оно покажется один раз после редиректа
    if ($flash !== null) {
        $_SESSION['flash'] = $flash;
    }
    header('Location: /files.php');
    exit;
}

// GET: достаём сообщение из сессии и сразу удаляем, чтобы не показывать повторно
$flash = null;
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

$files = listFiles($db, $userId);

renderHeader('title_files');
?>
    <div class="card">
        <h1><?= e(t('files_title')) ?></h1>

        <?php if ($flash !== null): ?>
            <?php if ($flash['type'] === 'ok'): ?>
                <div class="msg-ok"><b>&#10003; <?= e(t('flash_ok')) ?>:</b> <?= e($flash['text']) ?></div>
            <?php else: ?>
                <div class="msg-error"><b>&#10007; <?= e(t('flash_error')) ?>:</b> <?= e($flash['text']) ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <h2><?= e(t('files_upload')) ?></h2>
        <form method="post" action="/files.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="upload">
            <label>
                <?= e(t('files_choose')) ?>
                <input type="file" name="pdf" accept="application/pdf,.pdf" required>
            </label>
            <button type="submit"><?= e(t('files_upload_button')) ?></button>
        </form>

        <?php if ($files === []): ?>
            <p><?= e(t('files_empty')) ?></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th><?= e(t('files_name')) ?></th>
                        <th><?= e(t('files_size')) ?></th>
                        <th><?= e(t('files_date')) ?></th>
                        <th><?= e(t('files_actions')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($files as $file): ?>
                        <tr>
                            <td><?= e($file['original_name']) ?></td>
                            <td><?= e(formatSize((int)$file['size'])) ?></td>
                            <td><?= e($file['uploaded_at']) ?></td>
                            <td>
                                <a href="/download.php?id=<?= (int)$file['id'] ?>&amp;mode=inline" target="_blank"><?= e(t('files_open')) ?></a>
                                <a href="/download.php?id=<?= (int)$file['id'] ?>"><?= e(t('files_download')) ?></a>
                                <form method="post" action="/files.php" class="inline">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$file['id'] ?>">
                                    <button type="submit"><?= e(t('files_delete')) ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php
renderFooter();
