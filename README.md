# ipc-berlin · Symfony

A Symfony scaffold built around **Clean Architecture / Onion Architecture**, used as a live-coding template for a talk on *clean architecture + AI-driven development* at IPC Berlin. A sibling [Laravel project](../laravel) is wired the same way; both exist so the audience can pick the framework, and watch the same architectural patterns hold up underneath.

## What it's for

Two goals, in this order:

1. **Show that Clean Architecture is a framework-agnostic idea.** The same layering — Domain, Application, Infrastructure, Presenter — works in Symfony, in Laravel, and in any PHP setup that lets you organize files into folders and inject dependencies through a constructor. The framework choice is a delivery detail, not an architectural one.
2. **Show that AI agents can produce sound code *inside* a strong architecture.** Strict layer rules give an agent (or a junior, or your future self) a stable structure to lean against. The rules are written down in [AGENTS.md](AGENTS.md) so an agent picking up the repo cold can produce code that fits.

## Architecture in one paragraph

The codebase is organized as concentric layers — **Domain** at the center, **Application** around it, **Infrastructure** and **Presenter** on the outside. Code can only depend on things *closer to the center than itself*: Presenter and Infrastructure both depend on Application; Application depends on Domain; Domain depends on nothing but plain PHP. That single rule — *dependencies point inward* — is what makes the architecture portable, testable, and resistant to framework drift.

The terms **Clean Architecture** (Robert C. Martin) and **Onion Architecture** (Jeffrey Palermo) describe slightly different framings of the same insight: business logic at the center, transport and persistence at the edges, abstraction at the boundaries. We treat them as interchangeable here — the layer names matter, not the brand.

## The layers

| Layer | What it holds | Read more |
|---|---|---|
| **Domain** | Business model — entities, value objects, enums, domain services, repository interfaces, domain exceptions | [src/Domain/](src/Domain/README.md) |
| **Application** | Use cases — one class per user-facing operation, plus their commands, queries, results, and ports | [src/Application/](src/Application/README.md) |
| **Infrastructure** | Adapters — Doctrine entities, repository implementations, DI wiring, external clients | [src/Infrastructure/](src/Infrastructure/README.md) |
| **Presenter** | Delivery — HTTP controllers, request/response DTOs, CLI commands | [src/Presenter/](src/Presenter/README.md) |

Each layer's README covers its purpose, what belongs in it, the dependency rule, best practices, and the things that go wrong.

## Tooling

- **PHP 8.x**, **Symfony 8**
- **[php-jackson](https://github.com/tcds-io/php-jackson-symfony)** for HTTP I/O — request DTOs deserialized via `#[JacksonInject]`, response DTOs serialized via `#[JacksonResponse]`
- **PHPUnit** for tests — Domain and Application tests run on plain PHPUnit, with no kernel boot
- **Doctrine ORM** is not yet installed; run `composer require doctrine/orm doctrine/doctrine-bundle` before adding the first entity

## Getting started

```bash
composer install
symfony serve                  # dev server at http://localhost:8000
bin/phpunit                    # run the suite
bin/console debug:router       # inspect the public API
bin/console debug:container    # inspect DI bindings
```

## For agents

If you're an AI agent contributing to this repo, start at [AGENTS.md](AGENTS.md). It lays out the layering rules, where to put new code, the hard rules, and a pre-commit checklist that catches the common ways agent-generated code drifts out of the architecture.
