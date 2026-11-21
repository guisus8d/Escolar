<?php
declare(strict_types=1);

/** Se lanza cuando no se puede conectar a la base de datos. */
final class DatabaseUnavailable extends RuntimeException
{
}
