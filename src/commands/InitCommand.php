<?php

declare(strict_types=1);

namespace Versiona\Commands;

use Versiona\Core\Repository;

final class InitCommand
{
    public function __construct(private readonly Repository $repository)
    {
    }

    public function execute(array $arguments): int
    {
        if (count($arguments) > 1) {
            throw new \InvalidArgumentException('init aceita no máximo um diretório.');
        }

        $directory = $arguments[0] ?? getcwd();
        if ($directory === false) {
            throw new \RuntimeException('não foi possível determinar o diretório atual.');
        }

        $repositoryPath = $this->repository->init($directory);
        fwrite(STDOUT, sprintf(
            'Repositório Versiona inicializado em %s' . PHP_EOL,
            $repositoryPath
        ));

        return 0;
    }
}
