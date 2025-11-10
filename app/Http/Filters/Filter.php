<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;

abstract class Filter implements IFilter
{
    /** @var array */
    private array $queryParams = [];

    /**
     * Filter constructor
     *
     * @param array $queryParams
     */
    public function __construct(array $queryParams) {
        $this->queryParams = $queryParams;
    }

    protected function getCallbacks(): array {
        $reflection = new \ReflectionClass($this);
        $callbacks = [];

        foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            $callbacks[$method->getName()] = [$this, $method->getName()];
        }

        return $callbacks;
    }

    public function apply(Builder $builder): void
    {
        $this->before($builder);

        foreach ($this->getCallbacks() as $name => $callback) {
            if(isset($this->queryParams[$name])) {
                call_user_func($callback, $builder, $this->queryParams[$name]);
            }
        }
    }
    /**
     * @param Builder $builder
     */
    protected function before(Builder $builder)
    {
    }

    /**
     * @param string $key
     * @param mixed|null $default
     *
     * @return mixed|null
     */
    protected function getQueryParam(string $key, $default = null)
    {
        return $this->queryParams[$key] ?? $default;
    }

    /**
     * @param string[] $keys
     *
     * @return Filter
     */
    protected function removeQueryParam(string ...$keys)
    {
        foreach ($keys as $key) {
            unset($this->queryParams[$key]);
        }

        return $this;
    }
}

