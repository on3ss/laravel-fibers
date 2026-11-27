<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use InvalidArgumentException;

class Panel
{
    protected string $path = '';

    protected ?string $domain = null;

    /**
     * @var array<int, class-string|string>
     */
    protected array $middleware = [];

    protected ?string $authGuard = null;

    protected function __construct(
        protected readonly string $id,
    ) {
        if (! preg_match('/^[a-z][a-z0-9_-]*$/', $id)) {
            throw new InvalidArgumentException(
                "Invalid panel identifier [{$id}].",
            );
        }

        $this->path = $id;
    }

    public static function make(string $id): self
    {
        return new self($id);
    }

    public function id(): string
    {
        return $this->id;
    }

    public function path(string $path): static
    {
        $this->path = trim($path, '/');

        return $this;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @param  array<int, class-string|string>  $middleware
     */
    public function middleware(array $middleware): static
    {
        $this->middleware = $middleware;

        return $this;
    }

    /**
     * @return array<int, class-string|string>
     */
    public function getMiddleware(): array
    {
        return $this->middleware;
    }

    public function authGuard(?string $guard): static
    {
        $this->authGuard = $guard;

        return $this;
    }

    public function getAuthGuard(): ?string
    {
        return $this->authGuard;
    }

    public function domain(?string $domain): static
    {
        $this->domain = $domain;

        return $this;
    }

    public function getDomain(): ?string
    {
        return $this->domain;
    }
}
