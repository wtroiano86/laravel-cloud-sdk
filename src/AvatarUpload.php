<?php

declare(strict_types=1);

namespace WTroiano\Cloud;

use InvalidArgumentException;
use Psr\Http\Message\StreamInterface;

final readonly class AvatarUpload
{
    public function __construct(public string|StreamInterface $contents, public string $filename)
    {
        if ($filename === '' || strpbrk($filename, "\r\n\"") !== false) {
            throw new InvalidArgumentException('Supply a filename suitable for a multipart header.');
        }
    }
}
