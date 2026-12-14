# medas-di-tests

Part of the [Medas framework](https://github.com/tarantuli/medas-core).

The tests of `medas-service-manager` and `medas-object-instantiator` that need both packages: a service manager can't
run without an object instantiator, and the object instantiator's tests resolve services through a service manager.
Before this package, each listed the other in `require-dev`, so each package's tests ran against the other's last
release, and a change to their shared contract couldn't be tested before both were released.

## How it works

- The path repositories in `composer.json` point at the working copies of `core`, `object-instantiator` and
  `service-manager` next to this directory, so the tests run against the code as it is, not against releases.
  `medas-core` is required as `dev-dev as 5.0.0`, because the other two require `^5`; raise the alias with core's major
  version.
- Neither package requires this one. Keep it that way: requiring it would bring the circular dependency back.
- The tests keep their own namespaces, `Medas\ObjectInstantiatorTest` in `tests/ObjectInstantiator/` and
  `Medas\ServiceManagerTest` in `tests/ServiceManager/`, and one bootstrap registers the mock-ups of both.
- `medas-service-manager` keeps its tests that need no container (`tests/Unit`, `tests/Functional/DataTreeTest.php`).

## Running the tests

```
composer update
php vendor/bin/phpunit --bootstrap phpunit.bootstrap.php tests
```
