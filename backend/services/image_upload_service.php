<?php

class ImageUploadService
{
    private const MAX_BYTES = 5242880;

    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    public function upload(?array $file, string $category): ?string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (!in_array($category, ['perfis', 'produtos'], true)) {
            throw new InvalidArgumentException('Destino de imagem inválido.');
        }
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException($this->uploadErrorMessage((int) $file['error']));
        }

        $temporaryPath = (string) ($file['tmp_name'] ?? '');
        if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
            throw new RuntimeException('O arquivo enviado não é válido.');
        }
        $fileSize = filesize($temporaryPath);
        if ($fileSize === false) {
            throw new RuntimeException('Não foi possível verificar o tamanho da imagem.');
        }
        if ($fileSize < 1 || $fileSize > self::MAX_BYTES) {
            throw new RuntimeException('A imagem deve ter no máximo 5 MB.');
        }

        $fileInfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $fileInfo->file($temporaryPath);
        if (!is_string($mimeType) || !isset(self::TYPES[$mimeType])) {
            throw new RuntimeException('Envie uma imagem JPG, PNG ou WEBP.');
        }

        $imageInfo = getimagesize($temporaryPath);
        if (
            $imageInfo === false
            || ($imageInfo['mime'] ?? '') !== $mimeType
            || (int) ($imageInfo[0] ?? 0) < 1
            || (int) ($imageInfo[1] ?? 0) < 1
            || (int) ($imageInfo[0] ?? 0) > 6000
            || (int) ($imageInfo[1] ?? 0) > 6000
        ) {
            throw new RuntimeException('O arquivo não contém uma imagem válida ou excede as dimensões permitidas.');
        }

        $directory = __DIR__ . '/../../frontend/uploads/' . $category;
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Não foi possível preparar o armazenamento de imagens.');
        }

        $relativePath = 'uploads/' . $category . '/' . bin2hex(random_bytes(16)) . '.' . self::TYPES[$mimeType];
        if (!move_uploaded_file($temporaryPath, __DIR__ . '/../../frontend/' . $relativePath)) {
            throw new RuntimeException('Não foi possível salvar a imagem enviada.');
        }

        return $relativePath;
    }

    public function publicUrl(?string $relativePath): ?string
    {
        if (!is_string($relativePath) || !preg_match(
            '~^uploads/(?:perfis|produtos)/[a-f0-9]{32}\.(?:jpg|png|webp)$~',
            $relativePath
        )) {
            return null;
        }

        $scriptPath = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $marker = '/frontend/';
        $position = stripos($scriptPath, $marker);
        if ($position === false) {
            // Sem "/frontend/" no caminho (raiz pública em frontend/pages): URL relativa à página.
            $nivel = stripos($scriptPath, '/admin/') !== false ? '../../' : '../';
            return $nivel . $relativePath;
        }

        $frontendBase = substr($scriptPath, 0, $position + strlen('/frontend'));
        return $frontendBase . '/' . $relativePath;
    }

    public function delete(?string $relativePath): void
    {
        if (!is_string($relativePath) || !preg_match(
            '~^uploads/(?:perfis|produtos)/[a-f0-9]{32}\.(?:jpg|png|webp)$~',
            $relativePath
        )) {
            return;
        }

        $filePath = __DIR__ . '/../../frontend/' . $relativePath;
        if (is_file($filePath) && !unlink($filePath)) {
            throw new RuntimeException('Não foi possível remover a imagem antiga.');
        }
    }

    private function uploadErrorMessage(int $error): string
    {
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            return 'A imagem deve ter no máximo 5 MB.';
        }
        if ($error === UPLOAD_ERR_PARTIAL) {
            return 'O envio da imagem foi interrompido. Tente novamente.';
        }

        return 'Não foi possível receber a imagem enviada.';
    }
}
