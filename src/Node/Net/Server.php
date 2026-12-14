<?php
declare(strict_types=1);

namespace Node\Net\Server;

// Event-only TCP server placeholder. Listening emits events without opening
// a socket; HTTP servers delegate through their httpListen callback.
if (!\class_exists(MockNetServer::class, false)) {
    class MockNetServer
    {
        /** @var array<string, list<callable>> */
        public array $handlers = [];

        public mixed $any = null;

        public function on(string $event, callable $cb): self
        {
            $key = \str_starts_with($event, 'Symbol(') ? \substr($event, 7, -1) : $event;
            $this->handlers[$key][] = $cb;
            return $this;
        }

        public function emit(string $event, mixed ...$args): bool
        {
            foreach ($this->handlers[$event] ?? [] as $cb) {
                $cb(...$args);
            }
            return true;
        }
    }
}

function newServerImpl(): MockNetServer
{
    return new MockNetServer();
}

function newServerOptionsImpl(object $options): MockNetServer
{
    return new MockNetServer();
}

function listenImpl(object $server, object $options): void
{
    if (isset($server->httpListen) && \is_callable($server->httpListen)) {
        ($server->httpListen)($options);
        return;
    }
    if ($server instanceof MockNetServer) {
        $server->any = (object) ['port' => 0, 'host' => 'localhost'];
        if (\class_exists(\Revolt\EventLoop::class)) {
            \Revolt\EventLoop::queue(static function () use ($server): void {
                $server->emit('listening');
            });
        } else {
            $server->emit('listening');
        }
        return;
    }
    if (
        isset($server->requestListener) &&
        \class_exists(\Psr\Log\NullLogger::class) &&
        \class_exists(\Amp\Http\Server\SocketHttpServer::class)
    ) {
        $logger = new \Psr\Log\NullLogger();
        $serverHandler = \Amp\Http\Server\SocketHttpServer::createForDirectAccess($logger);
        $host = (string) ($options->host ?? '0.0.0.0');
        $port = (int) ($options->port ?? 80);
        $serverHandler->expose($host . ':' . $port);
        $server->amphpServer = $serverHandler;
    }
}

function closeImpl(object $server): void
{
    if (isset($server->httpListen) && \method_exists($server, 'close')) {
        $server->close();
        return;
    }
    if ($server instanceof MockNetServer) {
        $server->emit('close');
        return;
    }
    if (isset($server->amphpServer)) {
        $server->amphpServer->stop();
    }
}

function addressTcpImpl(object $server): ?array
{
    return null;
}

function addressIpcImpl(object $server): ?string
{
    return null;
}

function getConnectionsImpl(object $server, callable $cb): void {}

function listeningImpl(object $server): bool
{
    return true;
}

function maxConnectionsImpl(object $server): int
{
    return 0;
}

function refImpl(object $server): void {}

function unrefImpl(object $server): void {}
