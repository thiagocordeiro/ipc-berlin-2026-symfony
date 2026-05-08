<?php

namespace App\Presenter\Http;

use DateTimeImmutable;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Tcds\Io\Jackson\Symfony\Attributes\JacksonInject;
use Tcds\Io\Jackson\Symfony\Attributes\JacksonResponse;

readonly class SomethingRequest
{
    public function __construct(public string $name, public int $age)
    {
    }
}

readonly class SomethingResponse
{
    public function __construct(
        public int $id,
        public string $name,
        public int $age,
        public DateTimeImmutable $createdAt,
    ) {
    }
}

#[Route('/foo', methods: ['get'])]
readonly class CreateSomethingController
{
    #[JacksonResponse(
        status: Response::HTTP_CREATED,
        headers: ['Content-Type' => 'application/json'],
    )]
    public function __invoke(#[JacksonInject] SomethingRequest $request): SomethingResponse
    {
        return new SomethingResponse(
            id: 1,
            name: $request->name,
            age: $request->age,
            createdAt: new DateTimeImmutable(),
        );
    }
}
