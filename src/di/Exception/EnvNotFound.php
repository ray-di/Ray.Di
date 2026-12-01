<?php

declare(strict_types=1);

namespace Ray\Di\Exception;

use RuntimeException;

/**
 * Message format: {environment variable name}
 */
final class EnvNotFound extends RuntimeException implements ExceptionInterface
{
}
