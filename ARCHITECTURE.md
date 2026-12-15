# Architecture Decision

## Tenancy (Selected: Single-Database, Tenant-Scoped)

**Decision:** Use a single database with `tenant_id` scoping as the canonical tenancy model for the application.

**Why this is best here:**
- The codebase already uses `BelongsToTenant` and `tenant_id` columns on domain models.
- Central routes/controllers are the active, working surface.
- DB-per-tenant (stancl bootstrapped tenancy) adds operational complexity (provisioning, migrations per tenant, connection switching) that is not justified until scale/compliance requires it.

**Implementation guidelines:**
- Treat `routes/web.php` as the canonical application route file.
- All tenant-owned data must include `tenant_id` and be scoped by the authenticated user's tenant.
- Use Policies/Gates for authorization; never rely on UI hiding alone.
- Tenant provisioning should create tenant records + admin users consistently in the same data model.
- `routes/tenant.php` and DB-per-tenant bootstrappers are legacy/optional until a deliberate migration is planned.

**Migration path to DB-per-tenant (future):**
- Extract tenant-owned tables into tenant migrations only.
- Provision tenant databases on registration.
- Move canonical routes behind tenancy middleware.
- Add data migration tooling and per-tenant backups.
