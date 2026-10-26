<?php

declare(strict_types=1);

namespace Versiona;

use Versiona\Commands\InitCommand;
use Versiona\Core\Repository;
use Throwable;

final class Application
{
    public function run(array $arguments): int
    {
        $command = $arguments[1] ?? null;

        if ($command === 'init') {
            try {
                return (new InitCommand(new Repository()))->execute(array_slice($arguments, 2));
            } catch (Throwable $exception) {
                fwrite(STDERR, 'Erro: ' . $exception->getMessage() . PHP_EOL);

                return 1;
            }
        }

        fwrite(STDERR, $command === null
            ? "Erro: informe um comando. Use \"versiona init\"." . PHP_EOL
            : sprintf('Erro: comando desconhecido "%s".' . PHP_EOL, $command));

        return 1;
    }
}
