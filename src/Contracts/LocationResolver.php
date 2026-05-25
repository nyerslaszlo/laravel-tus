<?php

namespace ArthurPatriot\Tus\Contracts;

interface LocationResolver
{
    public function resolve(string $id): string;
}
