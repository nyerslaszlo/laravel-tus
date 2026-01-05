<?php

namespace KalynaSolutions\Tus\Contracts;

interface LocationResolver
{
    public function resolve(string $id): string;
}
