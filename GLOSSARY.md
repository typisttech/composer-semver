# Composer versions

ComSem uses Composer's terms for versions and constraints.

## Language

**Version**

A release or branch identifier, such as `v1.2.3` or `dev-main`.

**Normalized version**

The form Composer uses to compare a **version**. For example, `1.2.3` and `v1.2.3` both normalize to `1.2.3.0`.

**Constraint**

A condition that a **version** must satisfy. For example, `^1.0` accepts `1.2.3` and excludes `2.0.0`.
