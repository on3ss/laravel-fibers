<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use Closure;
use Illuminate\Contracts\Auth\Authenticatable;
use InvalidArgumentException;
use LogicException;

class Panel
{
    protected string $path = '';

    protected ?string $domain = null;

    /**
     * @var array<int, class-string|string>
     */
    protected array $middleware = [];

    protected ?string $authGuard = null;

    /**
     * @var Closure(Authenticatable): bool|null
     */
    protected ?Closure $accessCallback = null;

    protected bool $authenticationEnabled = true;

    protected bool $frozen = false;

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
        $this->ensureMutable();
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
        $this->ensureMutable();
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
        $this->ensureMutable();
        $this->authGuard = $guard;

        return $this;
    }

    public function getAuthGuard(): ?string
    {
        return $this->authGuard;
    }

    public function domain(?string $domain): static
    {
        $this->ensureMutable();
        $this->domain = $domain;

        return $this;
    }

    public function getDomain(): ?string
    {
        return $this->domain;
    }

    /**
     * Define the callback used to authorize panel access.
     *
     * @param  Closure(Authenticatable): bool  $callback
     */
    public function canAccessUsing(Closure $callback): static
    {
        $this->ensureMutable();
        $this->accessCallback = $callback;

        return $this;
    }

    public function canAccess(Authenticatable $user): bool
    {
        return $this->accessCallback === null
            || ($this->accessCallback)($user);
    }

    /**
     * Disable authentication for this panel.
     */
    public function withoutAuthentication(): static
    {
        $this->ensureMutable();
        $this->authenticationEnabled = false;

        return $this;
    }

    public function hasAuthentication(): bool
    {
        return $this->authenticationEnabled;
    }

    /**
     * Freeze the panel configuration after registration.
     *
     * @internal
     */
    public function freeze(): void
    {
        $this->frozen = true;
    }

    public function isFrozen(): bool
    {
        return $this->frozen;
    }

    protected function ensureMutable(): void
    {
        if ($this->frozen) {
            throw new LogicException(
                "Panel [{$this->id}] configuration cannot be modified after registration.",
            );
        }
    }
}
