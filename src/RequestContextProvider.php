<?php

declare(strict_types=1);

namespace Ruvelo\DumpServer;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\VarDumper\Cloner\VarCloner;
use Symfony\Component\VarDumper\Dumper\ContextProvider\ContextProviderInterface;

/**
 * The request a dump was made in: its URL, method and controller, shown above
 * the dump by the server.
 *
 * Given a closure, it asks for the request at each dump, so long-running
 * workers (Octane, queues) report the request being handled, not the first.
 */
class RequestContextProvider implements ContextProviderInterface
{
    private VarCloner $cloner;

    /**
     * @param  Request|(Closure(): ?Request)|null  $currentRequest
     */
    public function __construct(private Request|Closure|null $currentRequest = null)
    {
        $this->cloner = new VarCloner;
        $this->cloner->setMaxItems(0);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getContext(): ?array
    {
        $request = $this->currentRequest instanceof Closure ? ($this->currentRequest)() : $this->currentRequest;

        if ($request === null) {
            return null;
        }

        $controller = null;

        if ($route = $request->route()) {
            $controller = $route->controller;

            if (! $controller && ! is_string($route->action['uses'] ?? null)) {
                $controller = $route->action['uses'] ?? null;
            }
        }

        return [
            'uri' => $request->getUri(),
            'method' => $request->getMethod(),
            'controller' => $this->cloner->cloneVar($controller ? class_basename($controller) : null),
            'identifier' => spl_object_hash($request),
        ];
    }
}
