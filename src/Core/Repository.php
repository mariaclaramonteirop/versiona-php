<?php

declare(strict_types=1);

namespace Versiona\Core;

use RuntimeException;

final class Repository
{
    public const DIRECTORY_NAME = '.versiona';

    public function init(string $directory): string
    {
        $path = realpath($directory);
        if ($path === false || !is_dir($path)) {
            throw new RuntimeException('o diretório informado não existe.');
        }

        $repositoryPath = $path . DIRECTORY_SEPARATOR . self::DIRECTORY_NAME;
        if (file_exists($repositoryPath)) {
            throw new RuntimeException('o diretório já contém um repositório Versiona.');
        }

        $temporaryPath = $path . DIRECTORY_SEPARATOR . '.versiona-' . bin2hex(random_bytes(8));

        try {
            $this->createStructure($temporaryPath);
            if (!rename($temporaryPath, $repositoryPath)) {
                throw new RuntimeException('não foi possível concluir a inicialização do repositório.');
            }
        } catch (\Throwable $exception) {
            $this->removeDirectory($temporaryPath);
            throw $exception;
        }

        return $repositoryPath;
    }

    private function createStructure(string $repositoryPath): void
    {
        $directories = [
            $repositoryPath,
            $repositoryPath . DIRECTORY_SEPARATOR . 'refs',
            $repositoryPath . DIRECTORY_SEPARATOR . 'refs' . DIRECTORY_SEPARATOR . 'heads',
            $repositoryPath . DIRECTORY_SEPARATOR . 'objects',
            $repositoryPath . DIRECTORY_SEPARATOR . 'objects' . DIRECTORY_SEPARATOR . 'blobs',
            $repositoryPath . DIRECTORY_SEPARATOR . 'objects' . DIRECTORY_SEPARATOR . 'trees',
            $repositoryPath . DIRECTORY_SEPARATOR . 'objects' . DIRECTORY_SEPARATOR . 'commits',
        ];

        foreach ($directories as $directory) {
            if (!mkdir($directory, 0777) && !is_dir($directory)) {
                throw new RuntimeException(sprintf('não foi possível criar "%s".', $directory));
            }
        }

        $this->writeFile($repositoryPath . DIRECTORY_SEPARATOR . 'HEAD', "ref: refs/heads/main\n");
        $this->writeFile($repositoryPath . DIRECTORY_SEPARATOR . 'index', '');
        $this->writeFile($repositoryPath . DIRECTORY_SEPARATOR . 'config', "version=1\n");
        $this->writeFile(
            $repositoryPath . DIRECTORY_SEPARATOR . 'refs' . DIRECTORY_SEPARATOR . 'heads' . DIRECTORY_SEPARATOR . 'main',
            ''
        );
    }

    private function writeFile(string $path, string $contents): void
    {
        if (file_put_contents($path, $contents, LOCK_EX) === false) {
            throw new RuntimeException(sprintf('não foi possível criar "%s".', $path));
        }
    }

    private function removeDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $entries = scandir($directory);
        if ($entries === false) {
            return;
        }

        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }

            $entryPath = $directory . DIRECTORY_SEPARATOR . $entry;
            is_dir($entryPath) ? $this->removeDirectory($entryPath) : @unlink($entryPath);
        }

        @rmdir($directory);
    }
}
